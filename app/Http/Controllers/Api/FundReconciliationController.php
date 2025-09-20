<?php

namespace App\Http\Controllers\Api;

use App\Models\Payment;
use Illuminate\Http\Request;
use App\Mail\FundReceivedMail;
use App\Enums\PaymentStatusEnums;
use App\Models\FundReconciliation;
use App\Mail\FundPaymentLoggedMail;
use Illuminate\Support\Facades\Log;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Mail;
use App\Enums\FundsReconcilationStatusEnums;


class FundReconciliationController extends Controller
{
    public function index(Request $request)
    {
        try {
            $bankClientId = config('services.logistics.bank_client_id');

            $fromDate       = $request->query('from_date');
            $toDate         = $request->query('to_date');
            $customerName   = $request->query('customer_name');
            $receiverName   = $request->query('receiver_name');
            $trackingNumber = $request->query('tracking_number');

            $baseQuery = Payment::query()
                ->where('status', PaymentStatusEnums::PAID)
                ->whereNotNull('api_client_id')
                ->where('api_client_id', $bankClientId)
                ->when($fromDate, fn($q) => $q->whereDate('created_at', '>=', $fromDate))
                ->when($toDate, fn($q) => $q->whereDate('created_at', '<=', $toDate))
                ->whereHas('delivery', function ($q) use ($customerName, $receiverName, $trackingNumber) {
                    $q->when($customerName, fn($q) => $q->where('customer_name', 'like', "%{$customerName}%"))
                        ->when($receiverName, fn($q) => $q->where('receiver_name', 'like', "%{$receiverName}%"))
                        ->when($trackingNumber, fn($q) => $q->where('tracking_number', 'like', "%{$trackingNumber}%"));
                })
                ->with('delivery');

            $payments = (clone $baseQuery)
                ->orderByDesc('created_at')
                ->paginate(10);

            // Total sum
            $totalAmount = (clone $baseQuery)->sum('amount');

            //Update or create reconciliation record
            $fundReconciliation = FundReconciliation::where('api_client_id', $bankClientId)->first();

            if ($fundReconciliation) {
                $fundReconciliation->update([
                    'total_amount_owed' => $totalAmount,
                    'balance_owed'      => $totalAmount - $fundReconciliation->paid_amount, // recalc balance
                ]);
            } else {
                $fundReconciliation = FundReconciliation::create([
                    'api_client_id'      => $bankClientId,
                    'total_amount_owed'  => $totalAmount,
                    'paid_amount'        => 0,
                    'balance_owed'       => $totalAmount,
                    'received_amount'    => 0,
                    'status'             => FundsReconcilationStatusEnums::NOT_PAID_OFF,
                ]);
            }

            return successResponse('Banking reconciliation fetched.', [
                'total_amount'     => $totalAmount,
                'currency'         => 'NGN',
                'total_deliveries' => $payments->total(),
                'payments'         => $payments,
                'fund_reconciliation' => $fundReconciliation,
            ]);
        } catch (\Throwable $th) {
            return failureResponse($th->getMessage());
        }
    }

    public function viewFunds(Request $request)
    {
        $clientId = $request->header('X-External-User-Id');

        if (!$clientId) {
            return failureResponse('Missing X-External-User-Id header', 400);
        }

        try {
            $funds = FundReconciliation::with('apiClient')
                ->where('api_client_id', $clientId)
                ->orderByDesc('created_at')
                ->paginate(20);

            return successResponse('Fund reconciliations fetched', $funds);
        } catch (\Throwable $th) {
            return failureResponse('Unable to fetch fund reconciliations', 500, 'Exception', $th);
        }
    }

    public function pay(Request $request, $id)
    {
        $request->validate([
            'paid_amount' => 'required|numeric|min:1',
        ]);

        $fund = FundReconciliation::with('apiClient')->findOrFail($id);

        //If balance_owed is null or 0, recalc it from total_amount_owed - paid_amount
        if ($fund->balance_owed === null || $fund->balance_owed == 0) {
            $fund->balance_owed = (float) $fund->total_amount_owed - (float) $fund->paid_amount;
        }

        //Strictly block overpayment
        if ($request->paid_amount > $fund->balance_owed) {
            return failureResponse("Payment amount ({$request->paid_amount}) exceeds balance owed ({$fund->balance_owed}).");
        }

        $fund->paid_amount = (float) $fund->paid_amount + (float) $request->paid_amount;

        //Recalculate balance_owed
        $fund->balance_owed = (float) $fund->total_amount_owed - (float) $fund->paid_amount;
        $fund->save();

        //Build payload for notification
        $payload = [
            'fund_id'           => $fund->id,
            'api_client'        => optional($fund->apiClient)->name,
            'paid_amount'      => (float) $request->paid_amount,
            'total_paid_amount' => (float) $fund->paid_amount,
            'total_amount_owed' => (float) $fund->total_amount_owed,
            'balance_owed'      => (float) $fund->balance_owed,
        ];

        foreach (config('services.logistics.logistics_admins', []) as $email) {
            Mail::to($email)->send(new FundPaymentLoggedMail($payload));
        }

        return successResponse('Payment recorded successfully', $payload);
    }

    public function viewAllFunds(Request $request)
    {
        $reconciliations = FundReconciliation::with('apiClient')
            ->orderBy('created_at', 'desc')
            ->paginate(10);

        return response()->json([
            'success' => true,
            'message' => 'Fund reconciliations fetched successfully.',
            'data'    => $reconciliations
        ]);
    }

    public function receive(Request $request, $id)
    {
        $request->validate([
            'received_amount' => 'required|numeric|min:1'
        ]);

        $fund = FundReconciliation::with('apiClient')->findOrFail($id);

        if ((float)$fund->received_amount === (float)$fund->paid_amount) {
            return failureResponse("This fund reconciliation has already been received.", 422);
        }

        if ((float)$request->received_amount !== (float)$fund->paid_amount) {
            return failureResponse("Received amount must equal paid amount", 422);
        }



        $fund->received_amount = (float)$fund->paid_amount;
        $fund->balance_owed    = (float)$fund->total_amount_owed - (float)$fund->received_amount;

        if ($fund->balance_owed > 0) {
            $fund->status = FundsReconcilationStatusEnums::PARTLY_PAID_OFF->value;
        } else {
            $fund->status = FundsReconcilationStatusEnums::TOTALY_PAID_OFF->value;
        }

        $fund->save();

        $payload = [
            'fund_id'               => $fund->id,
            'api_client'            => optional($fund->apiClient)->name,
            'received_amount_delta' => (float)$request->received_amount,
            'received_amount'       => (float)$fund->received_amount,
            'paid_amount'           => (float)$fund->paid_amount,
            'total_amount_owed'     => (float)$fund->total_amount_owed,
            'balance_owed'          => (float)$fund->balance_owed,
            'status'                => $fund->status,
        ];

        foreach (config('services.logistics.logistics_admins', []) as $email) {
            try {
                Mail::to($email)->queue(new FundReceivedMail($payload));
            } catch (\Throwable $e) {
                Log::error("Failed to queue FundReceivedMail to {$email}: " . $e->getMessage());
            }
        }

        return successResponse('Fund reconciliation updated', $payload);
    }
}
