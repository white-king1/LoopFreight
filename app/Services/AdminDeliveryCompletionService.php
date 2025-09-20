<?php

namespace App\Services;


use App\Models\User;
use App\Models\Delivery;
use App\Enums\DeliveryStatusEnums;
use Illuminate\Support\Facades\DB;
use App\Enums\FundsReconcilationStatusEnums;
use App\Notifications\User\DeliveryCompletedNotification;
use App\Notifications\Admin\DeliveryMarkedCompletedNotification;

class AdminDeliveryCompletionService
{
    public static function completeDeliveriesWithBankReference(): array
    {
        $deliveries = Delivery::query()
            ->where('status', DeliveryStatusEnums::DELIVERED)
            ->whereHas('payment', function ($q) {
                $q->where('reference', 'LIKE', 'BANK%');
            })
            ->whereHas('fundReconciliation', function ($q) {
                $q->where('status', FundsReconcilationStatusEnums::PARTLY_PAID_OFF);
            })
            ->with(['driver.user', 'partner', 'investor'])
            ->get();

        $count = 0;

        DB::transaction(function () use ($deliveries, &$count) {
            foreach ($deliveries as $delivery) {
                $delivery->status = DeliveryStatusEnums::COMPLETED;
                $delivery->save();

                WalletService::creditCommissions($delivery->driver->user, $delivery);

                //Notify Driver
                $delivery->driver->user->notify(new DeliveryCompletedNotification($delivery, 'driver'));

                //Notify Admins
                User::role('admin')->get()->each(function (User $admin) use ($delivery) {
                    $admin->notify(new DeliveryMarkedCompletedNotification($delivery));
                });

                $count++;
            }
        });

        if ($count > 0) {
            return [
                'count'   => $count,
                'message' => "{$count} deliveries marked as completed and commissions released.",
            ];
        }

        return [
            'count'   => 0,
            'message' => "No new deliveries found to complete. All eligible deliveries are already completed.",
        ];
    }
}
