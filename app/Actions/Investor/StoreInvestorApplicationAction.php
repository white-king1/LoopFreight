<?php

namespace App\Actions\Investor;

use Exception;
use App\Models\Investor;
use App\Models\InvestmentPlan;
use App\Services\PaystackService;
use App\Enums\InvestorStatusEnums;
use Illuminate\Support\Facades\Auth;
use App\DTOs\Investor\InvestorApplicationDTO;
use App\Enums\InvestorApplicationStatusEnums;
use App\Events\Investor\InvestorApplicationSubmitted;

class StoreInvestorApplicationAction
{
    public function execute(InvestorApplicationDTO $dto): Investor
    {
        $user = Auth::user();
        //bank account with Paystack
        $paystack = app(PaystackService::class);
        $result = $paystack->resolveAccountName(
            $dto->account_number,
            $dto->bank_code
        );

        if (! $result['success']) {
            throw new Exception("Unable to verify bank account: {$result['error']}");
        }

        $accountName = $result['account_name'];

        if (strcasecmp(trim($user->name), trim($accountName)) !== 0) {
            throw new Exception(
                "Profile name mismatch with account name." .
                    "Profile: {$user->name}, Bank: {$accountName}"
            );
        }

        $plan = InvestmentPlan::findOrFail($dto->investment_plan_id);

        $application = Investor::create([
            'user_id'           => $user->id,
            'full_name'         => $dto->full_name,
            'email'             => $dto->email,
            'phone'             => $dto->phone,
            'whatsapp_number'   => $dto->whatsapp_number,
            'business_name'     => $dto->business_name,
            'address'           => $dto->address,
            'gender'            => $dto->gender,
            'bank_name'         => $dto->bank_name,
            'account_name'      => $accountName,
            'account_number'    => $dto->account_number,
            'next_of_kin_name'  => $dto->next_of_kin_name,
            'next_of_kin_phone' => $dto->next_of_kin_phone,
            'investment_amount' => $plan->amount,
            'payment_method'    => $dto->payment_method?->value,
            'status'            => InvestorStatusEnums::INACTIVE,
            'application_status' => InvestorApplicationStatusEnums::REVIEW,
        ]);

        event(new InvestorApplicationSubmitted($application));

        return $application;
    }
}
