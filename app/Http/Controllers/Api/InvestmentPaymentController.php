<?php

namespace App\Http\Controllers\Api;

use App\Models\Payment;
use App\Models\Investor;
use Illuminate\Http\Request;
use App\Services\TwilioService;
use App\Enums\PaymentStatusEnums;
use App\Enums\InvestorStatusEnums;
use App\Services\TextNgService;
use Illuminate\Support\Facades\App;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;
use App\Mail\InvestmentPaymentSuccessfulMail;
use App\Http\Controllers\Controller;
use App\Services\Payments\ShanonoPayService;
use App\Services\Payments\PaymentServiceInterface;

class InvestmentPaymentController extends Controller
{
    protected PaymentServiceInterface $paymentGateway;
    protected $textNg;
    protected $twilio;

    public function __construct(TextNgService $textNg, TwilioService $twilio)
    {
        $gatewayClass = config('payments.gateway_class', ShanonoPayService::class);
        $this->paymentGateway = App::make($gatewayClass);
        $this->textNg = $textNg;
        $this->twilio = $twilio;
    }

    // public function initiate(Request $request)
    // {
    //     Log::info('Investment initiate request received', $request->all());

    //     try {
    //         $investor = Investor::findOrFail($request->investor_id);
    //         $user = $investor->user;

    //         Log::info('Investor and user found', [
    //             'investor_id' => $investor->id,
    //             'investor_status' => $investor->status ?? null,
    //             'user_id' => $user->id,
    //             'user_email' => $user->email,
    //         ]);

    //         $investment = (object) [
    //             'id' => $investor->id,
    //             'sender_name' => $user->name,
    //             'total_price' => $investor->investment_amount->value,
    //             'customer' => (object) [
    //                 'email' => $user->email,
    //                 'phone' => $user->phone,
    //             ],
    //         ];

    //         Log::info('Prepared investment payload for ShanonoPayService', (array) $investment);

    //         $data = $this->paymentGateway->initiate($investment);

    //         Log::info('Shanono initiate response', ['response' => $data]);

    //         return response()->json($data);
    //     } catch (\Exception $e) {
    //         Log::error('Error in Investment initiate', [
    //             'message' => $e->getMessage(),
    //             'trace'   => $e->getTraceAsString(),
    //         ]);

    //         return response()->json([
    //             'success' => false,
    //             'message' => 'Error initiating investment payment',
    //             'error'   => $e->getMessage(),
    //         ], 500);
    //     }
    // }


    public function initiate(Request $request)
    {
        Log::info('Investment initiate request received', $request->all());

        try {
            $investor = Investor::findOrFail($request->investor_id);
            $user = $investor->user;

            Log::info('Investor and user found', [
                'investor_id'     => $investor->id,
                'investor_status' => $investor->status ?? null,
                'user_id'         => $user->id,
                'user_email'      => $user->email,
            ]);

            $totalPrice = (float) $investor->investment_amount;

            $investment = (object) [
                'id'          => $investor->id,
                'sender_name' => $user->name,
                'total_price' => $totalPrice,
                'customer'    => (object) [
                    'email' => $user->email,
                    'phone' => $user->phone,
                ],
            ];

            Log::info('Prepared investment payload for ShanonoPayService', (array) $investment);

            $data = $this->paymentGateway->initiate($investment);

            Log::info('Shanono initiate response', ['response' => $data]);

            $gatewayRef = $data['reference'] ?? ($data['data']['referecne'] ?? null);
            $localRef   = $data['local_reference'] ?? $gatewayRef;

            if (!$gatewayRef) {
                throw new \Exception('No gateway reference returned from Shanono');
            }

            $payment = Payment::create([
                'user_id'      => $user->id,
                'amount'       => $investor->investment_amount->value,
                'reference'    => $localRef,
                'status'       => PaymentStatusEnums::PENDING->value,
                'payment_type' => 'investment',
                'meta'         => [
                    'investor_id'       => $investor->id,
                    'gateway_reference' => $gatewayRef,
                    'raw_initiate'      => $data,
                ],
            ]);

            Log::info('Pending investment payment created', [
                'payment_id'  => $payment->id,
                'investor_id' => $investor->id,
                'local_ref'   => $localRef,
                'gateway_ref' => $gatewayRef,
            ]);

            $data['verify_url'] = route('payments.verify', [
                'reference'   => $localRef,
                'delivery_id' => $investor->id,
            ]);

            return response()->json($data);
        } catch (\Exception $e) {
            Log::error('Error in Investment initiate', [
                'message' => $e->getMessage(),
                'trace'   => $e->getTraceAsString(),
            ]);

            return response()->json([
                'success' => false,
                'message' => 'Error initiating investment payment',
                'error'   => $e->getMessage(),
            ], 500);
        }
    }


    public function redirectHandler(Request $request)
    {
        $reference  = $request->query('reference');
        $investorId = $request->query('delivery_id');

        Log::info('Investment redirect callback', compact('reference', 'investorId'));

        return response()->json([
            'success'     => true,
            'message'     => 'Redirect callback received. Waiting for confirmation.',
            'reference'   => $reference,
            'investor_id' => $investorId,
        ]);
    }

    // public function webhookHandler(Request $request)
    // {
    //     Log::info('Investment webhook payload', $request->all());

    //     $gatewayReference = $request->input('reference');
    //     $investorId       = $request->input('delivery_id');

    //     $investor = Investor::with('user')->find($investorId);
    //     if (!$investor) {
    //         return response()->json(['error' => 'Investor not found'], 404);
    //     }

    //     $req = new Request([
    //         'reference'   => $gatewayReference,
    //         'delivery_id' => $investorId,
    //     ]);

    //     return $this->verify($req);
    // }

    public function webhookHandler(Request $request)
    {
        Log::info('Investment webhook payload', $request->all());

        $gatewayReference = $request->input('reference'); // SHPG...
        $deliveryId       = $request->input('delivery_id'); // investor_id

        $investor = Investor::with('user')->find($deliveryId);
        if (!$investor) {
            return response()->json(['error' => 'Investor not found'], 404);
        }

        // Forward into verify with both refs
        $req = new Request([
            'reference'         => $gatewayReference,
            'gateway_reference' => $gatewayReference,
            'delivery_id'       => $deliveryId,
        ]);

        return $this->verify($req);
    }

    public function verify(Request $request)
    {
        $reference   = $request->query('reference') ?? $request->input('reference');
        $gatewayRef  = $request->query('gateway_reference') ?? $request->input('gateway_reference');
        $deliveryId  = $request->query('delivery_id') ?? $request->input('delivery_id');

        Log::info('Investment verify called', [
            'reference'    => $reference,
            'gateway_ref'  => $gatewayRef,
            'delivery_id'  => $deliveryId,
        ]);

        $payment = Payment::where('reference', $reference)
            ->orWhereRaw("JSON_UNQUOTE(JSON_EXTRACT(meta, '$.gateway_reference')) = ?", [$gatewayRef])
            ->first();

        if (!$payment) {
            Log::warning('Payment not found in verify()', [
                'reference'   => $reference,
                'gateway_ref' => $gatewayRef,
                'deliveryId'  => $deliveryId,
            ]);
            return failureResponse(['message' => 'Payment not found']);
        }

        if ($payment->status !== PaymentStatusEnums::PAID->value) {
            $verification = $this->paymentGateway->verify($gatewayRef ?? $reference, $deliveryId);
            Log::info('Verification response', $verification);

            if (
                $verification['status'] &&
                strtolower($verification['data']['status'] ?? '') === 'successful'
            ) {
                $investor = Investor::with('user')->find($deliveryId);

                if ($investor) {
                    if ($investor->status !== InvestorStatusEnums::ACTIVE) {
                        $investor->status = InvestorStatusEnums::ACTIVE;
                        $investor->save();
                    }

                    $payment->update([
                        'status' => PaymentStatusEnums::PAID->value,
                        'meta'   => array_merge($payment->meta ?? [], [
                            'gateway_reference' => $verification['data']['reference'] ?? $gatewayRef,
                        ]),
                    ]);

                    Log::info('Investment payment successful', [
                        'investor_id' => $investor->id,
                        'payment_id'  => $payment->id,
                        'local_ref'   => $payment->reference,
                        'gateway_ref' => $payment->meta['gateway_reference'] ?? null,
                    ]);

                    try {
                        if ($investor->user->email) {
                            Mail::to($investor->user->email)
                                ->send(new InvestmentPaymentSuccessfulMail($investor));
                        }

                        if (!empty($investor->phone)) {
                            $this->textNg->sendOtp(
                                $investor->phone,
                                "Hi {$investor->full_name}, your investment payment of ₦{$investor->investment_amount->value} was successful. Ref: {$payment->reference}"
                            );
                        }

                        if (!empty($investor->whatsapp_number)) {
                            $this->twilio->sendWhatsAppMessage(
                                $investor->whatsapp_number,
                                "Investment payment successful!\nAmount: ₦{$investor->investment_amount->value}\nReference: {$payment->reference}"
                            );
                        }

                        if ($investor->user) {
                            $investor->user->notify(
                                new \App\Notifications\User\InvestmentPaymentSuccessfulNotification(
                                    (string) $investor->investment_amount->value,
                                    $payment->reference
                                )
                            );
                        }
                    } catch (\Throwable $e) {
                        Log::error('Failed to send notifications', [
                            'error' => $e->getMessage(),
                            'investor_id' => $investor->id,
                        ]);
                    }

                    return successResponse('Investment payment verified successfully.', [
                        'investor_id' => $investor->id,
                        'reference'   => $payment->reference,
                        'gateway_ref' => $payment->meta['gateway_reference'] ?? null,
                        'status'      => 'success',
                    ]);
                }
            }

            $payment->update(['status' => PaymentStatusEnums::FAILED->value]);
            return failureResponse([
                'message'   => 'Investment payment failed.',
                'reference' => $payment->reference,
                'status'    => 'failed',
            ]);
        }

        return successResponse('Payment already verified.', [
            'investor_id' => $payment->user->investor->id ?? null,
            'reference'   => $payment->reference,
            'gateway_ref' => $payment->meta['gateway_reference'] ?? null,
            'status'      => 'success',
        ]);
    }




    // public function verify(Request $request)
    // {
    //     $reference = $request->query('reference') ?? $request->input('reference');
    //     Log::info('Investment verify called', ['reference' => $reference]);

    //     $existingPayment = Payment::where('reference', $reference)->first();
    //     if ($existingPayment) {
    //         Log::warning('Duplicate payment attempt ignored', [
    //             'reference' => $reference,
    //             'payment_id' => $existingPayment->id,
    //         ]);

    //         return successResponse('Payment already processed.', [
    //             'investor_id' => $existingPayment->user->investor->id ?? null,
    //             'reference'   => $reference,
    //             'status'      => $existingPayment->status,
    //         ]);
    //     }

    //     $verification = $this->paymentGateway->verify($reference);
    //     Log::info('Verification response:', $verification);

    //     $investorId = $verification['data']['metadata']['investor_id']
    //         ?? $request->query('delivery_id')
    //         ?? $request->input('delivery_id');

    //     $investor = $investorId ? Investor::with('user')->find($investorId) : null;

    //     if (
    //         $verification['status']
    //         && strtolower($verification['data']['status']) === 'successful'
    //         && $investor
    //     ) {
    //         if ($investor->status !== InvestorStatusEnums::ACTIVE) {
    //             $investor->status = InvestorStatusEnums::ACTIVE;
    //             $investor->save();
    //         }

    //         $payment = Payment::create([
    //             'user_id'       => $investor->user_id,
    //             'amount'        => $investor->investment_amount->value,
    //             'reference'     => $reference,
    //             'status'        => PaymentStatusEnums::PAID->value,
    //             'payment_type'  => 'investment',
    //             'meta' => [
    //                 'gateway_reference' => $gatewayReference,
    //             ],
    //         ]);

    //         Log::info('Investment payment successful', [
    //             'investor_id' => $investor->id,
    //             'payment_id'  => $payment->id,
    //         ]);

    //         return successResponse('Investment payment verified successfully.', [
    //             'investor_id' => $investor->id,
    //             'reference'   => $reference,
    //             'status'      => 'success',
    //         ]);
    //     }

    //     return failureResponse([
    //         'message'   => 'Investment payment failed.',
    //         'reference' => $reference,
    //         'status'    => 'failed',
    //     ]);
    // }


    public function success()
    {
        $investorId = request()->query('investor_id');
        $investor = Investor::with('user')->findOrFail($investorId);

        return successResponse('Investment payment successful.', [
            'investor_id' => $investor->id,
            'status'      => 'success',
        ]);
    }

    public function failed()
    {
        $investorId = request()->query('investor_id');

        return failureResponse([
            'message'     => 'Investment payment failed.',
            'investor_id' => $investorId,
            'status'      => 'failed',
        ]);
    }
}
