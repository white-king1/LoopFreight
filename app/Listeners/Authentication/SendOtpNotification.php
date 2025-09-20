<?php

namespace App\Listeners\Authentication;

use App\Mail\SendOtpMail;
use App\Services\TwilioService;
use App\Services\TextNgSmsService;
use Illuminate\Support\Facades\Mail;
use Illuminate\Queue\InteractsWithQueue;
use App\Events\Authentication\OtpRequestedEvent;

class SendOtpNotification
{
    use InteractsWithQueue;
    protected TwilioService $twilioService;

    public function __construct(TwilioService $twilioService)
    {
        $this->twilioService = $twilioService;
    }

    public function handle(OtpRequestedEvent $event): void
    {
        $channel = $event->channel;
        $identifier = $event->identifier;
        $otp = $event->otp;

        switch ($channel) {
            case 'phone':
                (new TextNgSmsService())->sendSms($identifier, "{$otp}");
                break;

            case 'email':
                Mail::to($identifier)->send(new SendOtpMail($otp, $event->name));
                break;


            case 'whatsapp':
                $this->twilioService->sendWhatsAppMessage(
                    $identifier,
                    "Your verification code is: {$otp}"
                );
                break;
        }
    }
}
