<?php

namespace App\Services;

use App\Models\Driver;
use App\Models\Payment;
use App\Models\Delivery;
use App\Services\TextNgService;
use App\Services\TwilioService;
use Illuminate\Support\Facades\Log;
use App\Mail\DeliveryAssignedToUser;
use Illuminate\Support\Facades\Mail;
use App\Mail\DeliveryAssignedToDriver;
use App\Mail\PaymentSuccessButNoDriverYet;
use App\Notifications\User\DriverAssignedNotification;
use App\Notifications\User\CustomerNoDriverYetNotification;
use App\Notifications\User\CustomerAssignedDriverNotification;

class NotificationService
{
    public function __construct(
        private TextNgService $textNg,
        private TwilioService $twilio
    ) {}

    /**
     * Notify driver when assigned a delivery
     */
    public function notifyDriver(Driver $driver, Delivery $delivery): void
    {
        $customer = $delivery->customer;

        $msg = "Hi {$driver->name}, you have a new delivery for {$delivery->delivery_date} at {$delivery->delivery_time}.
        From: {$delivery->pickup_location} to {$delivery->dropoff_location}.

        Customer: {$customer->name}
        Contact: " . ($customer->phone ?? $customer->email ?? $customer->whatsapp_number ?? 'N/A') . "

       Receiver: {$delivery->receiver_name}
       Receiver Contact: {$delivery->receiver_phone}";

        // Email
        $this->sendEmail($driver->email, new DeliveryAssignedToDriver($delivery, $driver));

        // SMS
        $this->sendSms($driver->phone, $msg);

        // WhatsApp
        $this->sendWhatsapp($driver->whatsapp_number, $msg);

        $driver->notify(new DriverAssignedNotification($delivery));
    }


    /**
     * Notify customer when payment successful and driver assigned
     */
    public function notifyCustomerWithDriver($customer, Delivery $delivery, Driver $driver, ?Payment $payment): void
    {
        $tracking = $delivery->tracking_number;
        $amount   = $delivery->total_price;

        $msg = "Hi {$customer->name}, your payment of {$amount} was successful.
        Tracking No: {$tracking}.
        Driver: {$driver->name}, Phone: {$driver->phone}, WhatsApp: {$driver->whatsapp_number}.";

        $transport = $delivery->transport_mode ?? $driver->transportModeDetails;
        // Email
        $this->sendEmail($customer->email, new DeliveryAssignedToUser($delivery, $driver, $transport, $payment));

        // SMS
        $this->sendSms($customer->phone, $msg);

        // WhatsApp
        $this->sendWhatsapp($customer->whatsapp_number, $msg);

        $customer->notify(new CustomerAssignedDriverNotification($delivery, $driver));
    }

    /**
     * Notify customer when no driver is available yet
     */
    public function notifyCustomerNoDriver($customer, Delivery $delivery, ?Payment $payment): void
    {
        $tracking = $delivery->tracking_number;
        $amount   = $delivery->total_price;

        $msg = "Hi {$customer->name}, your payment of {$amount} was successful. Tracking No: {$tracking}.
        We will assign a driver shortly and notify you.";

         $payment = $delivery->payment;

        $this->sendEmail($customer->email, new PaymentSuccessButNoDriverYet($delivery, $payment));
        $this->sendSms($customer->phone, $msg);
        $this->sendWhatsapp($customer->whatsapp_number, $msg);

         $customer->notify(new CustomerNoDriverYetNotification($delivery));
    }

    /**
     * Notify Admin when no driver is available yet
     */
    public function notifyAdminsNoDriver(Delivery $delivery): void
    {
        try {
            $admins = \App\Models\User::role('admin')->get();
            \Illuminate\Support\Facades\Notification::send(
                $admins,
                new \App\Notifications\Admin\NoAvailableDriverNotification($delivery)
            );
        } catch (\Throwable $e) {
            Log::error('Admin no-driver notification failed', [
                'error' => $e->getMessage(),
                'delivery_id' => $delivery->id
            ]);
        }
    }


    /**
     * Utility: Send Email
     */
    private function sendEmail(?string $email, $mailable): void
    {
        if (!$email) return;

        try {
            Mail::to($email)->send($mailable);
        } catch (\Throwable $e) {
            Log::error('Email failed', ['error' => $e->getMessage(), 'to' => $email]);
        }
    }

    /**
     * Utility: Send SMS
     */
    private function sendSms(?string $phone, string $msg): void
    {
        if (!$phone) return;

        try {
            $this->textNg->sendOtp($phone, $msg);
        } catch (\Throwable $e) {
            Log::error('SMS failed', ['error' => $e->getMessage(), 'to' => $phone]);
        }
    }

    /**
     * Utility: Send WhatsApp
     */
    private function sendWhatsapp(?string $number, string $msg): void
    {
        if (!$number) return;

        try {
            $this->twilio->sendWhatsAppMessage($number, $msg);
        } catch (\Throwable $e) {
            Log::error('WhatsApp failed', ['error' => $e->getMessage(), 'to' => $number]);
        }
    }
}
