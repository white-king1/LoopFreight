<?php

namespace App\Actions\Delivery;

use App\Models\Driver;
use App\Models\Delivery;
use App\Services\TextNgService;
use App\Services\TwilioService;
use App\Enums\DriverStatusEnums;
use App\Enums\DeliveryStatusEnums;
use App\Mail\DeliveryAssignedToUser;
use App\Mail\DriverReassignedToUser;
use Illuminate\Support\Facades\Mail;
use App\Mail\DriverAssignedToDelivery;
use App\Mail\DriverUnassignedFromDelivery;
use Illuminate\Validation\ValidationException;
use App\Notifications\User\DriverAssignedToDeliveryNotification;
use App\Notifications\User\DeliveryAssignedToCustomerNotification;
use App\Notifications\User\DeliveryReassignedToCustomerNotification;
use App\Notifications\User\DriverUnassignedFromDeliveryNotification;

class AssignDeliveryToDriverAction
{
    public function __construct(
        protected TextNgService $textNg,
        protected TwilioService $twilio
    ) {}

    public function execute(string $trackingNumber, string $identifier): Delivery
    {
        $delivery = Delivery::with('customer')->where('tracking_number', $trackingNumber)->firstOrFail();

        if (in_array($delivery->status, [
            DeliveryStatusEnums::DELIVERED,
            DeliveryStatusEnums::COMPLETED,
            DeliveryStatusEnums::CANCELLED,
        ])) {
            throw ValidationException::withMessages([
                'tracking_number' => ["Cannot assign driver. Delivery status is '{$delivery->status->value}'."]
            ]);
        }

        $driver = Driver::with('user')
            ->where('email', $identifier)
            ->orWhere('phone', $identifier)
            ->orWhere('whatsapp_number', $identifier)
            ->first();

        if (!$driver) {
            throw ValidationException::withMessages([
                'identifier' => ['No driver found with the provided identifier.']
            ]);
        }

        if (!in_array($driver->status, [DriverStatusEnums::ACTIVE, DriverStatusEnums::AVAILABLE])) {
            throw ValidationException::withMessages([
                'identifier' => ['Driver is not available for assignment.']
            ]);
        }

        $driverChanged = $delivery->driver_id && $delivery->driver_id !== $driver->id;

        // Notify and release old driver
        if ($driverChanged) {
            $oldDriver = Driver::with('user')->find($delivery->driver_id);
            if ($oldDriver) {
                $this->notifyDriverUnassigned($oldDriver, $delivery);
                $oldDriver->status = DriverStatusEnums::AVAILABLE;
                $oldDriver->save();
            }
        }

        // Assign and notify new driver
        $delivery->driver_id = $driver->id;
        $delivery->save();

        $driver->status = DriverStatusEnums::UNAVAILABLE;
        $driver->save();

        $this->notifyDriverAssigned($driver, $delivery);

        // Notify customer
        $this->notifyCustomer($delivery, $driver, $driverChanged);

        return $delivery->fresh();
    }

    protected function notifyDriverUnassigned($driver, $delivery)
    {
        $message = "Hi {$driver->name}, the delivery with tracking number {$delivery->tracking_number} has been reassigned.";

        try {

            //In-app notification
            $driver->notify(new DriverUnassignedFromDeliveryNotification($driver, $delivery));

            Mail::to($driver->email)->send(new DriverUnassignedFromDelivery($driver, $delivery));
            $this->textNg->sendOtp($driver->phone, $message);
            $this->twilio->sendWhatsAppMessage($driver->whatsapp_number, $message);
        } catch (\Throwable $e) {
            logError('Driver unassign notify failed', $e);
        }
    }

    protected function notifyDriverAssigned($driver, $delivery)
    {
        $message = "Hi {$driver->name},
        you have been assigned a delivery: {$delivery->tracking_number},
        Pickup Location: {$delivery->pickup_location},
        Dropoff Location: {$delivery->dropoff_location},
        Delivery Date: {$delivery->delivery_date},
        Delivery Time: {$delivery->delivery_time},
        Receiver's Name: {$delivery->receiver_name},
        Receiver's Phone Number: {$delivery->receiver_phone}.
        ";

        try {
            //In-app notification
            $driver->notify(new DriverAssignedToDeliveryNotification($driver, $delivery));

            Mail::to($driver->email)->send(new DriverAssignedToDelivery($driver, $delivery));
            $this->textNg->sendOtp($driver->phone, $message);
            $this->twilio->sendWhatsAppMessage($driver->whatsapp_number, $message);
        } catch (\Throwable $e) {
            logError('Driver assign notify failed', $e);
        }
    }

    protected function notifyCustomer($delivery, $driver, $driverChanged)
    {
        $customer = $delivery->customer;
        $transport = $driver->transportModeDetails()->first();
        if (!$customer || !$transport) return;

        $vehicle = ucfirst($transport->type->value) . " - {$transport->model} ({$transport->registration_number})";
        $contacts = collect([
            $driver->phone ? "Phone: {$driver->phone}" : null,
            $driver->email ? "Email: {$driver->email}" : null,
            $driver->whatsapp_number ? "WhatsApp: {$driver->whatsapp_number}" : null,
        ])->filter()->implode(', ');

        $message = "Hi {$customer->name}, your delivery (Tracking: {$delivery->tracking_number}) is assigned to {$driver->name}. Vehicle: {$vehicle}. Driver Contact: {$contacts}";

        try {
            $payment = $delivery->payment;

            //In-app notification
            if ($driverChanged) {
                $customer->notify(new DeliveryReassignedToCustomerNotification($delivery, $driver, $vehicle, $contacts));
            } else {
                $customer->notify(new DeliveryAssignedToCustomerNotification($delivery, $driver, $vehicle, $contacts));
            }

            if ($customer->email) {
                Mail::to($customer->email)->send(
                    $driverChanged
                        ? new DriverReassignedToUser($delivery, $driver, $transport)
                        : new DeliveryAssignedToUser($delivery, $driver, $transport, $payment)
                );
            }

            if ($customer->phone) {
                $this->textNg->sendOtp($customer->phone, $message);
            }

            if ($customer->whatsapp_number) {
                $this->twilio->sendWhatsAppMessage($customer->whatsapp_number, $message);
            }
        } catch (\Throwable $e) {
            logError('Customer notify failed', $e);
        }
    }
}
