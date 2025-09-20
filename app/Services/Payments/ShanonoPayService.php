<?php

namespace App\Services\Payments;

use App\Models\Payment;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Http;
use App\Services\Payments\PaymentServiceInterface;


class ShanonoPayService implements PaymentServiceInterface
{
    protected string $baseUrl;
    protected string $publicKey;
    protected string $secretKey;

    public function __construct()
    {
        $this->baseUrl   = config('services.shanono.base_url');
        $this->publicKey = config('services.shanono.public');
        $this->secretKey = config('services.shanono.secret');
    }

    /**
     * Initiate a payment request with Shanono
     */

    public function initiate($delivery): array
    {
        try {

            $reference = 'SHPG' . uniqid() . rand(1000, 9999);

            $callbackUrl = route('payments.callback', [
                'delivery_id' => $delivery->id,
                'reference'   => $reference,
            ]);
            $webhookUrl = route('payments.webhook', [
                'delivery_id' => $delivery->id,
                'reference'   => $reference,
            ]);

            $names = explode(' ', $delivery->sender_name ?? 'Customer User', 2);
            $firstName = $names[0] ?? 'Customer';
            $lastName  = $names[1] ?? 'User';

            $payload = [
                'firstName'   => $firstName,
                'lastName'    => $lastName,
                'email'       => $delivery->customer->email ?? 'test@example.com',
                'mobile'      => $delivery->customer->phone ?? '08000000000',
                'country'     => 'NG',
                'currency'    => 'NGN',
                'amount'      => (string) round($delivery->total_price, 2),
                'reference'   => $reference,
                'description' => "Payment for Delivery {$delivery->id}",
                'apiKey'      => config('services.shanono.public'),
                'callbackUrl' => $callbackUrl,
                'webhookUrl'  => $webhookUrl,
            ];

            Log::info('Shanono initiate request', ['payload' => $payload]);

            $response = Http::withHeaders([
                'Authorization' => "Bearer " . config('services.shanono.secret'),
                'Content-Type'  => 'application/json',
            ])->post("{$this->baseUrl}/merchant/initiate-payment", $payload);

            Log::info('Shanono initiate response', [
                'status' => $response->status(),
                'body'   => $response->json(),
            ]);

            $json = $response->json();

            if (!$response->successful()) {
                return ['status' => false, 'message' => $json['message'] ?? 'Failed to initiate payment'];
            }

            return [
                'status'    => true,
                'reference' => $reference,
                'data'      => $json,
                'verify_url' => route('payment.verify', [
                    'reference'   => $reference,
                    'delivery_id' => $delivery->id,
                ]),
            ];
        } catch (\Throwable $e) {
            Log::error('Shanono initiate exception: ' . $e->getMessage());
            return ['status' => false, 'message' => $e->getMessage()];
        }
    }

    /**
     * Verify transaction status with Shanono
     */

    public function verify(string $reference, ?string $deliveryId = null): array
    {
        try {

            $payment = Payment::where('reference', $reference)
                ->orWhere('delivery_id', $deliveryId)
                ->orWhereRaw("JSON_UNQUOTE(JSON_EXTRACT(meta, '$.gateway_reference')) = ?", [$reference])
                ->first();


            if (!$payment) {
                Log::warning("Payment not found in verify()", ['reference' => $reference, 'deliveryId' => $deliveryId]);
                return [
                    'status' => false,
                    'message' => 'Payment not found',
                    'data' => [],
                    'raw' => [],
                ];
            }

            $meta = $payment->meta;

            if (is_array($meta)) {
            } elseif (is_string($meta)) {
                $meta = json_decode($meta, true);
            } else {
                $meta = [];
            }

            if (!empty($meta['gateway_reference']) && str_starts_with($meta['gateway_reference'], 'TXN_')) {
                $reference = $meta['gateway_reference'];
            }


            $payload = ['reference' => $reference];
            $secretKey = config('services.shanono.secret');

            Log::info('Shanono verify request', [
                'url'         => "{$this->baseUrl}/checkout/verify-payment",
                'payload'     => $payload,
                'headers'     => [
                    'Authorization' => 'Bearer *****' . substr($secretKey, -6),
                    'Content-Type'  => 'application/json',
                ],
                'delivery_id' => $deliveryId,
                'local_reference' => $reference,
            ]);

            $response = Http::withHeaders([
                'Authorization' => "Bearer {$secretKey}",
                'Content-Type'  => 'application/json',
            ])->post("{$this->baseUrl}/checkout/verify-payment", $payload);

            Log::info('Shanono verify raw response', [
                'status' => $response->status(),
                'body'   => $response->body(),
            ]);

            $json = $response->json();

            $data = $json['data'] ?? [];
            $rawDataStatus = $data['status'] ?? null;

            $dataStatus = is_string($rawDataStatus)
                ? strtolower($rawDataStatus)
                : (is_bool($rawDataStatus) ? ($rawDataStatus ? 'true' : 'false') : (string) $rawDataStatus);

            $globalStatus = $json['status'] ?? false;

            $successStatuses = ['success', 'successful', 'paid', 'true', 'approved', 'completed', 'settled'];
            $isSuccess = ($globalStatus === true) && in_array(strtolower($dataStatus), $successStatuses);

            Log::info('Shanono verify normalized', [
                'globalStatus' => $globalStatus,
                'dataStatus' => $dataStatus,
                'isSuccess' => $isSuccess,
                'reference' => $reference,
                'delivery_id' => $deliveryId,
            ]);

            return [
                'status'  => $isSuccess,
                'data'    => $data,
                'raw'     => $json,
                'message' => $json['message'] ?? null,
            ];
        } catch (\Throwable $e) {
            Log::error('Shanono verify exception', ['error' => $e->getMessage()]);
            return ['status' => false, 'message' => $e->getMessage()];
        }
    }
}
