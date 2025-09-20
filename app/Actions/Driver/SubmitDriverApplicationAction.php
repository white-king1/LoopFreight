<?php

namespace App\Actions\Driver;

use Exception;
use App\Models\User;
use App\Models\Driver;
use App\Enums\DriverStatusEnums;
use App\Services\PaystackService;
use Illuminate\Support\Facades\Storage;
use App\DTOs\Driver\DriverApplicationDTO;
use App\Enums\DriverApplicationStatusEnums;

class SubmitDriverApplicationAction
{
    public function execute(DriverApplicationDTO $dto, User $user): Driver
    {
        $data = $dto->data;

        // Always fetch verified account name from Paystack
        $paystack = app(PaystackService::class);
        $result = $paystack->resolveAccountName(
            $data['account_number'],
            $data['bank_code']
        );

        if (! $result['success']) {
            throw new Exception("Unable to verify bank account: {$result['error']}");
        }

        $accountName = $result['account_name'];
        if (strcasecmp(trim($user->name), trim($accountName)) !== 0) {
            throw new Exception(
                "Profile name mismatch with account name. " .
                    "Profile: {$user->name}, Bank: {$accountName}"
            );
        }


        $licenseImagePath = $data['license_image']->store('driver_ids', 'public');
        $profilePhotoPath = $data['profile_photo']->store('driver_profiles', 'public');
        $nationalIdImagePath = $data['national_id_image']?->store('national_ids', 'public');

        $driver = Driver::create([
            'user_id' => $user->id,
            'name' => $user->name,
            'gender' => $data['gender'],
            'email' => $user->email,
            'phone' => $user->phone,
            'whatsapp_number' => $user->whatsapp_number,
            'address' => $data['address'] ?? null,
            'transport_mode' => $data['transport_mode'],
            'status' => $data['status'] ?? DriverStatusEnums::INACTIVE,
            'driver_license_number' => $data['driver_license_number'],
            'license_expiry_date' => $data['license_expiry_date'] ?? null,
            'license_image_path' => $licenseImagePath,
            'national_id_number' => $data['national_id_number'] ?? null,
            'national_id_image_path' => $nationalIdImagePath,
            'profile_photo' => $profilePhotoPath,
            'latitude' => $data['latitude'] ?? null,
            'longitude' => $data['longitude'] ?? null,
            'application_status' => DriverApplicationStatusEnums::REVIEW,
            'bank_name' => $data['bank_name'] ?? null,
            'account_name' => $accountName,
            'account_number' => $data['account_number'] ?? null,
            'date_of_birth' => $data['date_of_birth'] ?? null,
            'years_of_experience' => $data['years_of_experience'] ?? null,
            'next_of_kin_name' => $data['next_of_kin_name'],
            'next_of_kin_phone' => $data['next_of_kin_phone'],
        ]);

        return $driver;
    }
}
