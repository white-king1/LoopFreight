<?php

namespace App\DTOs\Partner;

use App\Models\User;
use Illuminate\Http\UploadedFile;

class AddFleetMemberDTO
{
    public function __construct(
        public readonly array $transportInfo,
        public readonly array $driverInfo
    ) {}

    public static function fromRequest(User $partner, array $transportInfo, array $driverInfo): self
    {
        return new self(
            transportInfo: [
                'type'                  => $transportInfo['type'] ?? null,
                'manufacturer'          => $transportInfo['manufacturer'] ?? null,
                'model'                 => $transportInfo['model'] ?? null,
                'registration_number'   => $transportInfo['registration_number'] ?? null,
                'year_of_manufacture'   => $transportInfo['year_of_manufacture'] ?? null,
                'color'                 => $transportInfo['color'] ?? null,
                'passenger_capacity'   => $transportInfo['passenger_capacity'] ?? null,
                'max_weight_capacity'   => $transportInfo['max_weight_capacity'] ?? null,
                'image'                 => $transportInfo['image'] ?? null,
                'registration_document' => $transportInfo['registration_document'] ?? null,
            ],
            driverInfo: [
                'name'                  => $driverInfo['name'] ?? null,
                'email'                 => $driverInfo['email'] ?? null,
                'phone'                 => $driverInfo['phone'] ?? null,
                'password'              => $driverInfo['password'] ?? null,
                'gender'               => $driverInfo['gender'] ?? null,
                'address'               => $driverInfo['address'] ?? null,
                'transport_mode'       => $driverInfo['transport_mode'] ?? null,
                'driver_license_number' => $driverInfo['driver_license_number'] ?? null,
                'license_expiry_date'   => $driverInfo['license_expiry_date'] ?? null,
                'license_image'         => $driverInfo['license_image'] ?? null,
                'national_id_number'    => $driverInfo['national_id_number'] ?? null,
                'national_id_image'     => $driverInfo['national_id_image'] ?? null,
                'profile_photo'        => $driverInfo['profile_photo'] ?? null,
                'bank_name'            => $driverInfo['bank_name'] ?? null,
                'bank_code'            => $driverInfo['bank_code'] ?? null,
                'account_number'       => $driverInfo['account_number'] ?? null,
                'date_of_birth'        => $driverInfo['date_of_birth'] ?? null,
                'years_of_experience'  => $driverInfo['years_of_experience'] ?? null,
                'next_of_kin_name'     => $driverInfo['next_of_kin_name'] ?? null,
                'next_of_kin_phone'    => $driverInfo['next_of_kin_phone'] ?? null,
            ]
        );
    }
}
