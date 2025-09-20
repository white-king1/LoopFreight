<?php

namespace App\Actions\Payment;


use App\Models\Payment;
use App\Models\Delivery;
use Illuminate\Support\Str;
use App\Models\TransportMode;
use App\Services\TwilioService;
use App\Enums\DriverStatusEnums;
use App\Enums\PaymentStatusEnums;
use App\Models\WalletTransaction;
use App\Enums\DeliveryStatusEnums;
use App\Services\TextNgService;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use App\Mail\DeliveryAssignedToUser;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Mail;
use App\DTOs\Payment\PayWithWalletDTO;
use App\Mail\DeliveryAssignedToDriver;
use App\Mail\PaymentSuccessButNoDriverYet;
use App\Services\DriverService;
use App\Services\NotificationService;


class PayWithWalletAction
{
    public function __construct(
        private TextNgService $textNg,
        private TwilioService $twilio,
        private DriverService $driverService,
        private NotificationService $notificationService
    ) {}

    public function execute(PayWithWalletDTO $dto): Delivery
    {
        $user = Auth::user();

        $delivery = Delivery::where('id', $dto->delivery_id)
            ->where('customer_id', $user->id)
            ->with('customer')
            ->firstOrFail();

        if ($delivery->status !== DeliveryStatusEnums::PENDING_PAYMENT) {
            throw new \Exception('This delivery has already been paid for or is not payable.');
        }

        $wallet = $user->wallet;
        if (!$wallet || $wallet->available_balance < $delivery->total_price) {
            throw new \Exception('Insufficient wallet balance.');
        }

        DB::beginTransaction();

        try {
            //wallet balances
            $wallet->available_balance -= $delivery->total_price;
            $wallet->total_balance -= $delivery->total_price;
            $wallet->save();

            //Create wallet transaction
            $transaction = WalletTransaction::create([
                'id' => Str::uuid(),
                'wallet_id' => $wallet->id,
                'user_id' => $user->id,
                'type' => 'debit',
                'amount' => $delivery->total_price,
                'description' => 'Payment for delivery',
                'reference' => 'WALTX-' . strtoupper(Str::random(10)),
                'status' => 'success',
                'method' => 'wallet',
            ]);

            //Update delivery status
            $delivery->tracking_number = $this->generateTrackingNumber();
            $delivery->status = DeliveryStatusEnums::BOOKED;
            $delivery->save();

            //Update payment status
            $payment = Payment::where('delivery_id', $delivery->id)->first();
            if ($payment) {
                $payment->status = PaymentStatusEnums::PAID->value;
                $payment->gateway = 'wallet';
                $payment->reference = $transaction->reference;
                $payment->save();
            }

            //driver assignment
            $driver = $this->driverService->findNearestAvailable($delivery);

            //notifications
            if ($driver) {
                $this->notificationService->notifyDriver($driver, $delivery);
                $this->notificationService->notifyCustomerWithDriver($delivery->customer, $delivery, $driver, $payment);
            } else {
                $this->notificationService->notifyCustomerNoDriver($delivery->customer, $delivery);
                $this->notificationService->notifyAdminsNoDriver($delivery);
            }

            DB::commit();
            return $delivery->fresh();
        } catch (\Throwable $e) {
            DB::rollBack();
            Log::error('Wallet payment failed', ['error' => $e->getMessage()]);
            throw $e;
        }
    }

    protected function generateTrackingNumber(): string
    {
        return 'LPF-' . now()->format('Ymd') . '-' . strtoupper(uniqid());
    }
}

