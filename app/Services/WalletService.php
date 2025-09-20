<?php

namespace App\Services;

use App\Models\User;
use App\Models\Wallet;
use App\Models\Delivery;
use App\Models\Commission;
use Illuminate\Support\Str;
use App\Enums\CurrencyEnums;
use App\Models\WalletTransaction;

class WalletService
{
    public function createForUser(
        int|string $userId,
        ?string $currency = null,
        bool $isVirtual = false,
        ?string $provider = null
    ): Wallet {
        $currencyEnum = CurrencyEnums::tryFrom($currency) ?? CurrencyEnums::NGN;

        do {
            $accountNumber = (string) mt_rand(1000000000, 9999999999);
        } while (Wallet::where('account_number', $accountNumber)->exists());

        return Wallet::create([
            'user_id'            => $userId,
            'account_number'     => $accountNumber,
            'bank_name'          => 'LoopFreight Wallet',
            'available_balance'  => 0,
            'total_balance'      => 0,
            'currency'           => $currencyEnum,
            'is_virtual_account' => $isVirtual,
            'provider'           => $provider,
        ]);
    }

    public static function creditCommissions(User $driverUser, Delivery $delivery)
    {
        $total = (float) $delivery->total_price;

        // Fetch latest commission settings
        $settings = Commission::latest()->first();

        $driverPercentage = Commission::where('role', 'driver')->latest()->value('percentage') ?? 10;
        $partnerPercentage = Commission::where('role', 'partner')->latest()->value('percentage') ?? 10;
        $investorPercentage = Commission::where('role', 'investor')->latest()->value('percentage') ?? 30;
        $platformPercentage = Commission::where('role', 'platform')->latest()->value('percentage') ?? 50;


        $driverCommission   = self::calculateCommission($total, $driverPercentage);
        $partnerCommission  = self::calculateCommission($total, $partnerPercentage);
        $investorCommission = self::calculateCommission($total, $investorPercentage);
        $platformCommission = self::calculateCommission($total, $platformPercentage);


        //  Credit Driver
        if ($driverUser->hasRole('driver')) {
            $wallet = $driverUser->wallet;
            $wallet->available_balance += $driverCommission;
            $wallet->save();

            WalletTransaction::create([
                'wallet_id'  => $wallet->id,
                'user_id'    => $driverUser->id,
                'amount'     => $driverCommission,
                'type'       => 'credit',
                'role'       => 'driver',
                'reference'  => self::generateTransactionReference(),
                'description' => "Driver commission for delivery {$delivery->tracking_number}",
            ]);
        }

        $partner = $delivery->partner;
        if ($partner && $partner->hasRole('partner')) {
            $wallet = $partner->wallet;
            $wallet->available_balance += $partnerCommission;
            $wallet->save();

            WalletTransaction::create([
                'wallet_id'  => $wallet->id,
                'user_id'    => $partner->id,
                'amount'     => $partnerCommission,
                'type'       => 'credit',
                'role'       => 'partner',
                'reference'  => self::generateTransactionReference(),
                'description' => "Partner commission for delivery {$delivery->tracking_number}",
            ]);
        }

        $investor = $delivery->investor;
        if ($investor && $investor->hasRole('investor')) {
            $wallet = $investor->wallet;
            $wallet->available_balance += $investorCommission;
            $wallet->save();

            WalletTransaction::create([
                'wallet_id'  => $wallet->id,
                'user_id'    => $investor->id,
                'amount'     => $investorCommission,
                'type'       => 'credit',
                'role'       => 'investor',
                'reference'  => self::generateTransactionReference(),
                'description' => "Investor commission for delivery {$delivery->tracking_number}",
            ]);
        }

        $platform = $delivery->platform;
        if ($platform && $platform->hasRole('platform')) {
            $wallet = $platform->wallet;
            $wallet->available_balance += $platformCommission;
            $wallet->save();

            WalletTransaction::create([
                'wallet_id'  => $wallet->id,
                'user_id'    => $platform->id,
                'amount'     => $platformCommission,
                'type'       => 'credit',
                'role'       => 'platform',
                'reference'  => self::generateTransactionReference(),
                'description' => "Platform commission for delivery {$delivery->tracking_number}",
            ]);
        }
    }

    public static function generateTransactionReference(): string
    {
        return 'TRF-' . strtoupper(Str::random(10));
    }

    private static function calculateCommission(float $total, float $percentage): float
    {
        return round(($percentage / 100) * $total, 2);
    }
}
