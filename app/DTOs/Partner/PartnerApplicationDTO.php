<?php

namespace App\DTOs\Partner;


use App\Models\User;
use Illuminate\Http\UploadedFile;

class PartnerApplicationDTO
{
    public array $partnerInfo;
    public array $transportInfo;
    public array $driverInfo;
    public ?string $partner_bank_code;
    public ?string $partner_account_number;
    public ?string $driver_bank_code;
    public ?string $driver_account_number;

    public function __construct(User $partner, array $partnerInfo, array $transportInfo, array $driverInfo)
    {
        $this->partnerInfo = [
            'full_name'       => $partnerInfo['full_name'] ?? $partner->name,
            'email'           => $partnerInfo['email'] ?? $partner->email,
            'phone'           => $partnerInfo['phone'] ?? $partner->phone,
            'whatsapp_number' => $partnerInfo['whatsapp_number'] ?? $partner->whatsapp_number,
            'business_name'   => $partnerInfo['business_name'] ?? null,
            'address'         => $partnerInfo['address'] ?? null,
            'bank_name'       => $partnerInfo['bank_name'] ?? null,
            'account_name'    => $partnerInfo['account_name'] ?? null,
            'account_number'  => $partnerInfo['account_number'] ?? null,
        ];

        $this->transportInfo = [
            'type'                  => $transportInfo['type'] ?? null,
            'manufacturer'          => $transportInfo['manufacturer'] ?? null,
            'model'                 => $transportInfo['model'] ?? null,
            'registration_number'   => $transportInfo['registration_number'] ?? null,
            'year_of_manufacture'   => $transportInfo['year_of_manufacture'] ?? null,
            'color'                 => $transportInfo['color'] ?? null,
            'passenger_capacity'    => $transportInfo['passenger_capacity'] ?? null,
            'max_weight_capacity'   => $transportInfo['max_weight_capacity'] ?? null,
            'image'                 => isset($transportInfo['image']) && $transportInfo['image'] instanceof UploadedFile ? $transportInfo['image'] : null,
            'registration_document' => isset($transportInfo['registration_document']) && $transportInfo['registration_document'] instanceof UploadedFile ? $transportInfo['registration_document'] : null,
        ];

        $this->driverInfo = [
            'name'                 => $driverInfo['name'] ?? null,
            'email'                => $driverInfo['email'] ?? null,
            'phone'                => $driverInfo['phone'] ?? null,
            'password'             => $driverInfo['password'] ?? null,
            'gender'               => $driverInfo['gender'] ?? null,
            'address'              => $driverInfo['address'] ?? null,
            'transport_mode'       => $driverInfo['transport_mode'] ?? null,
            'status'               => $driverInfo['status'] ?? null,
            'driver_license_number' => $driverInfo['driver_license_number'] ?? $driverInfo['license_number'] ?? null,
            'license_expiry_date'  => $driverInfo['license_expiry_date'] ?? null,
            'license_image'        => isset($driverInfo['license_image']) && $driverInfo['license_image'] instanceof UploadedFile ? $driverInfo['license_image'] : null,
            'national_id_number'   => $driverInfo['national_id_number'] ?? null,
            'national_id_image'    => isset($driverInfo['national_id_image']) && $driverInfo['national_id_image'] instanceof UploadedFile ? $driverInfo['national_id_image'] : null,
            'profile_photo'        => isset($driverInfo['profile_photo']) && $driverInfo['profile_photo'] instanceof UploadedFile ? $driverInfo['profile_photo'] : null,
            'latitude'             => $driverInfo['latitude'] ?? null,
            'longitude'            => $driverInfo['longitude'] ?? null,
            'bank_name'            => $driverInfo['bank_name'] ?? null,
            'account_name'         => $driverInfo['account_name'] ?? null,
            'account_number'       => $driverInfo['account_number'] ?? null,
            'date_of_birth'        => $driverInfo['date_of_birth'] ?? null,
            'years_of_experience'  => $driverInfo['years_of_experience'] ?? null,
            'next_of_kin_name'     => $driverInfo['next_of_kin_name'] ?? null,
            'next_of_kin_phone'    => $driverInfo['next_of_kin_phone'] ?? null,
        ];

         // Extract bank verification inputs
        $this->partner_bank_code     = $partnerInfo['bank_code'] ?? null;
        $this->partner_account_number = $partnerInfo['account_number'] ?? null;

        $this->driver_bank_code      = $driverInfo['bank_code'] ?? null;
        $this->driver_account_number  = $driverInfo['account_number'] ?? null;
    }
}
