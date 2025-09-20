<?php

namespace App\Actions\Partner;


use Exception;
use App\Models\User;
use App\Models\Driver;
use Illuminate\Support\Str;
use App\Models\TransportMode;
use App\Services\WalletService;
use App\Enums\DriverStatusEnums;
use App\Enums\PartnerStatusEnums;
use App\Services\PaystackService;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use App\DTOs\Partner\PartnerApplicationDTO;
use App\Enums\DriverApplicationStatusEnums;
use App\DTOs\Authentication\RegisterUserDTO;
use App\Enums\PartnerApplicationStatusEnums;
use App\Actions\Authentication\RegisterUserAction;
use App\Events\Partner\PartnerApplicationSubmitted;

class PartnerApplicationAction
{
    public function __construct(
        protected RegisterUserAction $registerUserAction,
        protected WalletService $walletService,
        protected PaystackService $paystackService,
    ) {}

    public function execute(PartnerApplicationDTO $dto, User $user): array
    {
        return DB::transaction(function () use ($dto, $user) {
            $partner = $user->partner;

            //Verify partner bank account
            $partnerBank = $this->verifyPartnerBank($dto, $user);

            if (!$partner) {
                $partner = $user->partner()->create([
                    'full_name'         => $dto->partnerInfo['full_name'],
                    'email'             => $dto->partnerInfo['email'],
                    'phone'             => $dto->partnerInfo['phone'],
                    'bank_name'         => $dto->partnerInfo['bank_name'],
                    'account_number'    => $dto->partnerInfo['account_number'],
                    'account_name'      => $partnerBank['account_name'],
                    'whatsapp_number'   => $dto->partnerInfo['whatsapp_number'],
                    'business_name'     => $dto->partnerInfo['business_name'],
                    'address'           => $dto->partnerInfo['address'],
                    'status'            => PartnerStatusEnums::INACTIVE,
                    'application_status' => PartnerApplicationStatusEnums::REVIEW,
                ]);
            } else {
                $partner->update([
                    'status'             => PartnerStatusEnums::INACTIVE,
                    'application_status' => PartnerApplicationStatusEnums::REVIEW,
                    'bank_name'          => $dto->partnerInfo['bank_name'],
                    'account_number'     => $dto->partnerInfo['account_number'],
                    'account_name'       => $partnerBank['account_name'],
                ]);
            }

            //Register driver as user
            $driverUserDto = new RegisterUserDTO([
                'name'               => $dto->driverInfo['name'],
                'email'              => $dto->driverInfo['email'],
                'phone'              => $dto->driverInfo['phone'],
                'whatsapp_number'    => $dto->driverInfo['phone'],
                'password'           => $dto->driverInfo['password'] ?? Str::random(8),
                'currency'           => 'NGN',
                'is_virtual_account' => true,
                'provider'           => 'default',
            ]);

            $driverRegistration = $this->registerUserAction->execute($driverUserDto);
            $driverUser = $driverRegistration['user'];

            //Verify driver bank account
            $driverBank = $this->verifyDriverBank($dto, $driverUser);

            // Upload files
            $licenseImagePath = $dto->driverInfo['license_image']?->store('licenses', 'public');
            $nationalIdImagePath = $dto->driverInfo['national_id_image']?->store('national_ids', 'public');
            $profilePhotoPath = $dto->driverInfo['profile_photo']?->store('profile_photos', 'public');

            //Create driver
            $driver = Driver::create([
                'user_id'               => $driverUser->id,
                'name'                  => $driverUser->name,
                'gender'                => $dto->driverInfo['gender'],
                'email'                 => $driverUser->email,
                'phone'                 => $driverUser->phone,
                'whatsapp_number'       => $driverUser->whatsapp_number,
                'address'               => $dto->driverInfo['address'],
                'transport_mode'        => $dto->driverInfo['transport_mode'],
                'status'                => $dto->driverInfo['status'] ?? DriverStatusEnums::INACTIVE,
                'driver_license_number' => $dto->driverInfo['driver_license_number'],
                'license_expiry_date'   => $dto->driverInfo['license_expiry_date'],
                'license_image_path'    => $licenseImagePath,
                'national_id_number'    => $dto->driverInfo['national_id_number'],
                'national_id_image_path' => $nationalIdImagePath,
                'profile_photo'         => $profilePhotoPath,
                'latitude'              => $dto->driverInfo['latitude'],
                'longitude'             => $dto->driverInfo['longitude'],
                'application_status'    => DriverApplicationStatusEnums::REVIEW,
                'bank_name'             => $dto->driverInfo['bank_name'],
                'account_number'        => $dto->driverInfo['account_number'],
                'account_name'          => $driverBank['account_name'],
                'date_of_birth'         => $dto->driverInfo['date_of_birth'],
                'years_of_experience'   => $dto->driverInfo['years_of_experience'],
                'next_of_kin_name'      => $dto->driverInfo['next_of_kin_name'],
                'next_of_kin_phone'     => $dto->driverInfo['next_of_kin_phone'],
            ]);

            //Upload transport files
            $photoPath = $dto->transportInfo['image']?->store('transport_photos', 'public');
            $documentPath = $dto->transportInfo['registration_document']?->store('transport_documents', 'public');

            //Create transport mode
            $transport = TransportMode::create([
                'driver_id'             => $driver->id,
                'partner_id'            => $partner->id,
                'type'                  => $dto->transportInfo['type'],
                'manufacturer'          => $dto->transportInfo['manufacturer'],
                'model'                 => $dto->transportInfo['model'],
                'registration_number'   => $dto->transportInfo['registration_number'],
                'year_of_manufacture'   => $dto->transportInfo['year_of_manufacture'],
                'color'                 => $dto->transportInfo['color'],
                'passenger_capacity'    => $dto->transportInfo['passenger_capacity'],
                'max_weight_capacity'   => $dto->transportInfo['max_weight_capacity'],
                'photo_path'            => $photoPath,
                'registration_document' => $documentPath,
            ]);

            Log::info('Transport mode created', [
                'transport_id' => $transport->id,
                'driver_id'    => $driver->id,
                'partner_id'   => $partner->id,
                'type'         => $transport->type,
            ]);

            PartnerApplicationSubmitted::dispatch($partner, $driver, $transport);

            return [
                'driver_user' => $driverUser,
                'partner'     => $partner,
                'driver'      => $driver,
                'transport'   => $transport,
            ];
        });
    }

    /**
     * Verify Partner's Bank Account
     */

    private function verifyPartnerBank(PartnerApplicationDTO $dto, User $user): array
    {
        $result = $this->paystackService->resolveAccountName(
            $dto->partner_account_number,
            $dto->partner_bank_code
        );

        if (! $result['success']) {
            throw new Exception("Unable to verify partner bank account: {$result['error']}");
        }

        $accountName = $result['account_name'];

        //name match with user
        if (strcasecmp(trim($user->name), trim($accountName)) !== 0) {
            throw new Exception(
                "Partner profile name does not match the bank account name. " .
                    "Profile: {$user->name}, Bank: {$accountName}"
            );
        }

        return [
            'account_name'   => $accountName,
            'account_number' => $result['account_number'],
            'bank_code'      => $result['bank_code'],
        ];
    }

    /**
     * Verify Driver's Bank Account
     */
    private function verifyDriverBank(PartnerApplicationDTO $dto, User $driverUser): array
    {
        $result = $this->paystackService->resolveAccountName(
            $dto->driver_account_number,
            $dto->driver_bank_code
        );

        if (! $result['success']) {
            throw new Exception("Unable to verify driver bank account: {$result['error']}");
        }

        $accountName = $result['account_name'];

        //name match with driver user
        if (strcasecmp(trim($driverUser->name), trim($accountName)) !== 0) {
            throw new Exception(
                "Driver profile name does not match the bank account name. " .
                    "Profile: {$driverUser->name}, Bank: {$accountName}"
            );
        }

        return [
            'account_name'   => $accountName,
            'account_number' => $result['account_number'],
            'bank_code'      => $result['bank_code'],
        ];
    }
}
