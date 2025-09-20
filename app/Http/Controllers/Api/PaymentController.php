<?php

namespace App\Http\Controllers\Api;


use Throwable;
use App\Models\Payment;
use App\Models\Delivery;
use Illuminate\Http\Request;
use App\Services\DriverService;
use App\Services\TextNgService;
use App\Services\TwilioService;
use App\Enums\PaymentStatusEnums;
use Illuminate\Http\JsonResponse;
use App\Enums\DeliveryStatusEnums;
use Illuminate\Support\Facades\Log;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Auth;
use App\DTOs\Payment\PayWithWalletDTO;
use App\Enums\DeliveryAssignmentLogsEnums;
use App\Services\DeliveryAssignmentService;
use App\Actions\Payment\PayWithWalletAction;
use App\Events\Payment\PaymentSummaryViewed;
use App\Services\Payments\ShanonoPayService;
use App\Services\Payments\MockPaymentService;
use App\Events\Delivery\DeliveryAssignedEvent;
use App\Actions\Payment\GetPaymentSummaryAction;


class PaymentController extends Controller
{
    protected $textNg;
    protected $twilio;

    private DeliveryAssignmentService $assignmentService;

    public function __construct(
        TextNgService $textNg,
        TwilioService $twilio,
        DeliveryAssignmentService $assignmentService
    ) {
        $this->textNg = $textNg;
        $this->twilio = $twilio;
        $this->assignmentService = $assignmentService;
    }


    public function initiate(Request $request)
    {
        $request->validate([
            'delivery_id' => 'required|uuid|exists:deliveries,id',
        ]);

        $delivery = Delivery::findOrFail($request->delivery_id);

        $gateway = config('payments.gateway', 'mock');

        $serviceClass = match ($gateway) {
            'shanono' => ShanonoPayService::class,
            default   => MockPaymentService::class,
        };

        $service = app($serviceClass);

        $paymentData = $service->initiate($delivery);

        $reference   = $paymentData['reference'] ?? null;
        $amount      = $paymentData['data']['data']['amount']
            ?? $paymentData['data']['amount']
            ?? $delivery->total_price
            ?? 0;

        $callbackUrl = $paymentData['data']['data']['callbackUrl']
            ?? ($paymentData['data']['callbackUrl'] ?? null);

        $webhookUrl  = $paymentData['data']['data']['webhookUrl']
            ?? ($paymentData['data']['webhookUrl'] ?? null);

        $payment = Payment::updateOrCreate(
            ['delivery_id' => $delivery->id],
            [
                'user_id'      => $delivery->customer_id,
                'status'       => PaymentStatusEnums::PENDING->value,
                'reference'    => $reference,
                'amount'       => $amount,
                'currency'     => 'NGN',
                'gateway'      => $serviceClass,
                'callback_url' => $callbackUrl,
                'meta'         => $paymentData['data'] ?? null,
            ]
        );

        $verifyUrl = route('payment.verify', [
            'reference'   => $reference,
            'delivery_id' => $delivery->id,
        ]);

        return response()->json([
            'success' => true,
            'message' => 'Payment initialized (widget mode)',
            'data'    => array_merge($paymentData, [
                'verify_url' => $verifyUrl,
                'payment_id' => $payment->id,
            ]),
        ]);
    }

    /**
     * GET callback from Shanono after checkout redirect
     */
    public function redirectHandler(Request $request)
    {
        $reference  = $request->query('reference');
        $deliveryId = $request->query('delivery_id');

        Log::info('Shanono redirect callback', [
            'reference'   => $reference,
            'delivery_id' => $deliveryId,
            'all' => $request->all()
        ]);

        return response()->json([
            'success'     => true,
            'message'     => 'Redirect callback received. Waiting for confirmation.',
            'reference'   => $reference,
            'delivery_id' => $deliveryId,
        ]);
    }

    /**
     * POST webhook from Shanono
     */

    public function webhookHandler(Request $request)
    {
        Log::info('Shanono webhook payload', $request->all());

        $gatewayReference = $request->input('reference');
        $deliveryId       = $request->input('delivery_id');

        $payment = Payment::where('delivery_id', $deliveryId)->first();

        if (!$payment) {
            Log::warning('Webhook payment not found', ['delivery_id' => $deliveryId]);
            return response()->json(['error' => 'Payment not found'], 404);
        }

        $paymentStatus = $payment->status instanceof \App\Enums\PaymentStatusEnums
            ? $payment->status->value
            : (string) $payment->status;

        if (strtolower($paymentStatus) === 'paid') {
            Log::info('Webhook payment already marked as paid, skipping', ['payment_id' => $payment->id]);
            return response()->json(['message' => 'Already processed'], 200);
        }

        $payment->reference = $gatewayReference;

        $meta = is_array($payment->meta)
            ? $payment->meta
            : (is_string($payment->meta) ? json_decode($payment->meta, true) : []);

        $meta['gateway_reference'] = $gatewayReference;
        $payment->meta = json_encode($meta);

        $payment->save();

        $req = new Request([
            'reference'   => $gatewayReference,
            'delivery_id' => $deliveryId,
        ]);

        return $this->verify($req);
    }


    public function verify(Request $request)
    {
        $reference  = $request->input('reference') ?? $request->query('reference');
        $deliveryId = $request->input('delivery_id') ?? $request->query('delivery_id');

        Log::info('verify() called from redirect', compact('reference', 'deliveryId'));

        $gateway = config('payments.gateway', 'mock');
        $serviceClass = match ($gateway) {
            'shanono' => ShanonoPayService::class,
            default   => MockPaymentService::class,
        };

        $service = app($serviceClass);
        $verification = $service->verify($reference, $deliveryId);

        Log::info('verify() service response', ['verification' => $verification]);

        if (!($verification['status'] ?? false)) {
            return $this->handleFailedPayment($reference, $deliveryId);
        }

        $payment  = Payment::where('reference', $reference)->first();
        if (!$payment) {
            $payment = Payment::whereRaw("JSON_UNQUOTE(JSON_EXTRACT(meta, '$.gateway_reference')) = ?", [$reference])->first();
        }

        $delivery = $payment ? Delivery::with('customer')->find($payment->delivery_id) : null;

        if (!$delivery) {
            Log::error('verify(): delivery not found', ['reference' => $reference]);
            return $this->failed();
        }

        $status = strtolower($verification['data']['status'] ?? '');
        $successStatuses = ['success', 'successful', 'paid', 'true', 'approved', 'completed', 'settled'];
        $isSuccess = in_array($status, $successStatuses);

        if ($isSuccess) {
            $this->handleSuccessfulPayment($delivery, $payment, $reference);
            return $this->success($delivery);
        }

        return $this->handleFailedPayment($reference, $delivery->id, $payment);
    }


    private function handleSuccessfulPayment(Delivery $delivery, ?Payment $payment, string $reference): void
    {
        if (!$delivery->tracking_number) {
            $delivery->tracking_number = $this->generateTrackingNumber();
            $delivery->status = DeliveryStatusEnums::BOOKED->value;
            $delivery->save();

            $driver = app(DriverService::class)->findNearestAvailable($delivery);

            if ($driver) {
                Log::info("Driver {$driver->id} assigned to Delivery {$delivery->id}");

                // Set driver assignment time
                $delivery->driver_assigned_at = now();
                $delivery->save();

                event(new DeliveryAssignedEvent($delivery, $driver, DeliveryAssignmentLogsEnums::SUCCESS));

                // Notify
                $this->assignmentService->notifyParties($delivery, $driver, $payment);
            } else {
                Log::warning("No driver found for Delivery {$delivery->id}, queued for later retry.");

                $delivery->status = DeliveryStatusEnums::QUEUED->value;
                $delivery->driver_assigned_at = now();
                $delivery->save();

                event(new DeliveryAssignedEvent($delivery, null, DeliveryAssignmentLogsEnums::QUEUED));

                // Notify
                $this->assignmentService->notifyParties($delivery, null, $payment);
            }
        }

        if ($payment) {
            $payment->status = PaymentStatusEnums::PAID->value;
            $payment->reference = $reference;
            $payment->save();
        }
    }


    /**
     * Handle failed payments
     */
    private function handleFailedPayment(string $reference, ?string $deliveryId, ?Payment $payment = null)
    {
        if ($payment) {
            $payment->status = PaymentStatusEnums::FAILED->value;
            $payment->reference = $reference;
            $payment->save();
        }

        return $this->failed();
    }

    /**
     * Notify driver, customer, and fallback admins if no driver
     */

    public function success($delivery = null)
    {
        if (!$delivery) {
            $deliveryId = request()->query('delivery_id');
            $delivery = Delivery::with('customer')->findOrFail($deliveryId);
        }

        return successResponse('Payment successful.', [
            'delivery_id' => $delivery->id,
            'tracking_number' => $delivery->tracking_number,
            'delivery' => $delivery,
            'status' => 'success',
        ]);
    }

    public function failed()
    {
        $deliveryId = request()->query('delivery_id');

        return failureResponse([
            'message' => 'Payment failed.',
            'delivery_id' => $deliveryId,
            'status' => 'failed',
        ]);
    }


    public function payWithWallet(Request $request, PayWithWalletAction $payWithWalletAction)
    {
        try {
            $dto = PayWithWalletDTO::fromRequest($request);
            $delivery = $payWithWalletAction->execute($dto);
            return successResponse('Payment successful via wallet.', $delivery);
        } catch (\Throwable $e) {
            return failureResponse($e->getMessage(), 422);
        }
    }

    public function getPaymentSummary(GetPaymentSummaryAction $action): JsonResponse
    {
        try {
            $summary = $action->execute();

            event(new PaymentSummaryViewed(Auth::id(), [
                'total_amount'       => $summary->totalAmount,
                'total_delivery'     => $summary->deliveryTotal,
                'total_investment'   => $summary->investmentTotal,
                'delivery_breakdown' => $summary->deliveryBreakdown,
            ]));

            return successResponse('Platform summary fetched successfully.', [
                'total_amount'         => $summary->totalAmount,
                'total_delivery'       => $summary->deliveryTotal,
                'total_investment'     => $summary->investmentTotal,
                'delivery_breakdown'   => $summary->deliveryBreakdown,
                'investment_breakdown' => $summary->investmentBreakdown,
            ]);
        } catch (Throwable $th) {
            return failureResponse('Error fetching platform summary.', 500, 'payment_summary_error', $th);
        }
    }


    protected function generateTrackingNumber(): string
    {
        return 'LPF-' . now()->format('Ymd') . '-' . strtoupper(uniqid());
    }
}
