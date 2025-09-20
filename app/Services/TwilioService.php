<?php
// app/Services/TwilioService.php
namespace App\Services;

use Illuminate\Support\Facades\Http;

class TwilioService
{
    public function sendWhatsAppMessage($to, $message)
    {
        $twilioSid = config('services.twilio.sid');
        $twilioToken = config('services.twilio.token');
        $whatsappFrom = config('services.twilio.whatsapp_from');

        $url = "https://api.twilio.com/2010-04-01/Accounts/{$twilioSid}/Messages.json";

        $data = [
            'From' => $whatsappFrom,
            'To' => "whatsapp:$to",
            'Body' => $message,
        ];

        $response = Http::withBasicAuth($twilioSid, $twilioToken)
                        ->withoutVerifying()
                        ->asForm()
                        ->post($url, $data);

        return $response->json();
    }


}

