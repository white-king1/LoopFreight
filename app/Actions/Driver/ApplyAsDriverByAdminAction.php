<?php

namespace App\Actions\Driver;

use Carbon\Carbon;
use App\Models\User;
use App\Models\Driver;
use App\Services\TwilioService;
use App\Enums\DriverStatusEnums;
use App\Services\TextNgService;
use Illuminate\Support\Facades\Mail;
use App\Mail\DriverApplicationReceived;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Notification;
use App\Enums\DriverApplicationStatusEnums;
use App\DTOs\Driver\ApplyAsDriverByAdminDTO;
use App\Notifications\Admin\NewDriverApplicationNotification;

class ApplyAsDriverByAdminAction
{
    public function execute(
        ApplyAsDriverByAdminDTO $dto,
        TextNgService $textNg,
        TwilioService $twilio
    ): Driver {
        $user = User::where('email', $dto->identifier)
            ->orWhere('phone', $dto->identifier)
            ->orWhere('whatsapp_number', $dto->identifier)
            ->firstOrFail();

        if (Driver::where('user_id', $user->id)->exists()) {
            abort(409, 'This user has already submitted a driver application.');
        }

        if ($dto->license_expiry_date) {
            $expiry = Carbon::parse($dto->license_expiry_date);
            if ($expiry->lt(now()->addMonths(4))) {
                abort(422, 'The license expiry date must be at least 4 months from today.');
            }
        }

        $paystack = app(\App\Services\PaystackService::class);

        if ($dto->account_number && $dto->bank_code) {
            $result = $paystack->resolveAccountName($dto->account_number, $dto->bank_code);

            if (! $result['success']) {
                throw new \Exception("Unable to verify bank account: {$result['error']}");
            }

            $accountName = $result['account_name'];

            //Enforce name match with the user's existing name
            if (strcasecmp(trim($user->name), trim($accountName)) !== 0) {
                throw new \Exception(
                    "User name does not match the bank account name. " .
                        "Profile: {$user->name}, Bank: {$accountName}"
                );
            }
        } else {
            $accountName = $dto->account_name;
        }

        $driver = Driver::create([
            'user_id' => $user->id,
            'name' => $user->name,
            'gender' => $dto->gender,
            'email' => $user->email,
            'phone' => $user->phone,
            'whatsapp_number' => $user->whatsapp_number,
            'address' => $dto->address,
            'transport_mode' => $dto->transport_mode,
            'status' => $dto->status ?? DriverStatusEnums::INACTIVE,
            'driver_license_number' => $dto->driver_license_number,
            'license_expiry_date' => $dto->license_expiry_date,
            'license_image_path' => $dto->license_image->store('driver_ids', 'public'),
            'national_id_number' => $dto->national_id_number,
            'national_id_image_path' => $dto->national_id_image?->store('driver_ids', 'public'),
            'profile_photo' => $dto->profile_photo->store('driver_profiles', 'public'),
            'latitude' => $dto->latitude,
            'longitude' => $dto->longitude,
            'bank_name' => $dto->bank_name,
            'account_name' => $accountName,
            'account_number' => $dto->account_number,
            'date_of_birth' => $dto->date_of_birth,
            'years_of_experience' => $dto->years_of_experience,
            'next_of_kin_name' => $dto->next_of_kin_name,
            'next_of_kin_phone' => $dto->next_of_kin_phone,
            'application_status' => DriverApplicationStatusEnums::REVIEW,
        ]);

        //Notifications
        
        //In-app Notification for user
        $user->notify(new \App\Notifications\User\DriverApplicationReceivedNotification($driver->name));

        if ($driver->email) {
            try {
                Mail::to($driver->email)->send(new DriverApplicationReceived($driver));
            } catch (\Throwable $e) {
                logError('AdminApplyDriver email failed', $e);
            }
        }

        Notification::send(User::role('admin')->get(), new NewDriverApplicationNotification($driver));

        $msg = "Hi {$driver->name}, your driver application has been received. We’ll review and get back to you shortly.";

        try {
            $textNg->sendOtp($driver->phone, $msg);
            $twilio->sendWhatsAppMessage($driver->phone, $msg);
        } catch (\Throwable $e) {
            logError("SMS/WhatsApp error", $e);
        }

        $driver->license_image_path = Storage::disk('public')->url($driver->license_image_path);
        $driver->profile_photo = Storage::disk('public')->url($driver->profile_photo);
        if ($driver->national_id_image_path) {
            $driver->national_id_image_path = Storage::disk('public')->url($driver->national_id_image_path);
        }

        return $driver;
    }
}
