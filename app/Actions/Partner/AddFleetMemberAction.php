<?php

namespace App\Actions\Partner;


use App\Models\User;
use App\Models\Driver;
use Illuminate\Support\Str;
use App\Models\TransportMode;
use App\Services\TextNgService;
use App\Services\TwilioService;
use App\Services\WalletService;
use App\Enums\DriverStatusEnums;
use App\Services\PaystackService;
use Illuminate\Support\Facades\DB;
use App\DTOs\Partner\AddFleetMemberDTO;
use App\Events\Partner\FleetMemberAdded;
use App\Enums\DriverApplicationStatusEnums;
use App\DTOs\Authentication\RegisterUserDTO;
use App\Actions\Authentication\RegisterUserAction;

class AddFleetMemberAction
{
    public function __construct(
        protected RegisterUserAction $registerUserAction,
        protected WalletService $walletService,
        protected TextNgService $textNg,
        protected TwilioService $twilio
    ) {}

    public function execute(AddFleetMemberDTO $dto, User $partnerUser): array
    {
        return DB::transaction(function () use ($dto, $partnerUser) {
            $partner = $partnerUser->partner;

            if (!$partner) {
                throw new \Exception('Partner record not found');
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

            $paystack = app(PaystackService::class);
            $result = $paystack->resolveAccountName(
                $dto->driverInfo['account_number'],
                $dto->driverInfo['bank_code']
            );

            if (! $result['success']) {
                throw new \Exception("Unable to verify bank account: {$result['error']}");
            }

            $accountName = $result['account_name'];

            //match against driver's provided name
            if (strcasecmp(trim($dto->driverInfo['name']), trim($accountName)) !== 0) {
                throw new \Exception(
                    "Driver profile name does not match the bank account name. " .
                        "Profile: {$dto->driverInfo['name']}, Bank: {$accountName}"
                );
            }

            //Upload files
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
                'status'                => DriverStatusEnums::INACTIVE,
                'driver_license_number' => $dto->driverInfo['driver_license_number'],
                'license_expiry_date'   => $dto->driverInfo['license_expiry_date'],
                'license_image_path'   => $licenseImagePath,
                'national_id_number'    => $dto->driverInfo['national_id_number'],
                'national_id_image_path' => $nationalIdImagePath,
                'profile_photo'        => $profilePhotoPath,
                'application_status'    => DriverApplicationStatusEnums::REVIEW,
                'bank_name'            => $dto->driverInfo['bank_name'],
                'account_name'          => $accountName,
                'account_number'       => $dto->driverInfo['account_number'],
                'date_of_birth'       => $dto->driverInfo['date_of_birth'],
                'years_of_experience'  => $dto->driverInfo['years_of_experience'],
                'next_of_kin_name'     => $dto->driverInfo['next_of_kin_name'],
                'next_of_kin_phone'    => $dto->driverInfo['next_of_kin_phone'],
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
                'approval_status'       => 'pending',
            ]);

            FleetMemberAdded::dispatch($partner, $driver, $transport, $partnerUser);

            // SMS and WhatsApp messages
            $messageToDriver = "Hi {$driver->name}, your fleet application has been received and is under review.";
            $messageToPartner = "Hi {$partnerUser->name}, you have successfully added a new fleet member: {$driver->name}.";

            try {
                // Send SMS to driver
                if ($driver->phone) {
                    $this->textNg->sendOtp($driver->phone, $messageToDriver);
                }

                // Send WhatsApp to driver
                if ($driver->whatsapp_number) {
                    $this->twilio->sendWhatsAppMessage($driver->whatsapp_number, $messageToDriver);
                }

                // Send SMS to partner
                if ($partnerUser->phone) {
                    $this->textNg->sendOtp($partnerUser->phone, $messageToPartner);
                }

                // Send WhatsApp to partner
                if ($partnerUser->whatsapp_number) {
                    $this->twilio->sendWhatsAppMessage($partnerUser->whatsapp_number, $messageToPartner);
                }
            } catch (\Throwable $e) {
                logError('Fleet member SMS or WhatsApp notification failed', $e);
            }


            return [
                'driver_user' => $driverUser,
                'driver'      => $driver,
                'transport'   => $transport,
            ];
        });
    }
}
