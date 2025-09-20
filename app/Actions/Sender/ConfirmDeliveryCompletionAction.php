<?php
namespace App\Actions\Sender;



use App\Models\Delivery;
use App\Services\TwilioService;
use App\Services\WalletService;
use App\Enums\DeliveryStatusEnums;
use App\Services\TextNgService;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;
use App\Mail\DeliveryCompletedNotification;
use App\DTOs\Sender\ConfirmDeliveryCompletionDTO;
use Illuminate\Database\Eloquent\ModelNotFoundException;

class ConfirmDeliveryCompletionAction
{
    public function execute(ConfirmDeliveryCompletionDTO $dto, TextNgService $textNg, TwilioService $twilio): array
    {
        $delivery = Delivery::with(['driver.user', 'customer'])
            ->where('id', $dto->deliveryId)
            ->where('customer_id', $dto->customerId)
            ->where('status', DeliveryStatusEnums::DELIVERED)
            ->first();

        if (!$delivery) {
            throw new ModelNotFoundException("Delivery not found or not marked as delivered.");
        }

        $delivery->status = DeliveryStatusEnums::COMPLETED;
        $delivery->save();

        $driver = $delivery->driver?->user;
        $customer = $delivery->customer;
        $tracking = $delivery->tracking_number;

        //Release driver's commission
        WalletService::creditCommissions($driver->user, $delivery);


        if ($driver) {
            $driver->notify(new DeliveryCompletedNotification($delivery, 'driver'));
        }
        if ($customer) {
            $customer->notify(new DeliveryCompletedNotification($delivery, 'customer'));
        }

        $message = "Delivery (Tracking No: {$tracking}) has been confirmed completed.";

        try {
            //Email
            if ($customer->email) {
                Mail::to($customer->email)->send(new DeliveryCompletedNotification($delivery, 'customer'));
            }

            if ($driver->email) {
                Mail::to($driver->email)->send(new DeliveryCompletedNotification($delivery, 'driver'));
            }

            //SMS
            if ($driver->phone) {
                $textNg->sendOtp($driver->phone, $message);
            }

            if ($customer->phone) {
                $textNg->sendOtp($customer->phone, $message);
            }

            //WhatsApp
            if ($driver->whatsapp_number) {
                $twilio->sendWhatsAppMessage($driver->whatsapp_number, $message);
            }

            if ($customer->whatsapp_number) {
                $twilio->sendWhatsAppMessage($customer->whatsapp_number, $message);
            }
        } catch (\Throwable $e) {
            Log::error('Completion notifications failed', ['error' => $e->getMessage()]);
        }

        return ['message' => 'Delivery is completed.'];
    }
}
