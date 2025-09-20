<?php

namespace App\DTOs\Delivery;

use Illuminate\Http\Request;
use App\Models\ApiClient;

class ShanonoBookDeliveryDTO
{
    public function __construct(
        public readonly string $pickupLocation,
        public readonly string $dropoffLocation,
        public readonly string $customerName,
        public readonly string $customerPhone,
        public readonly string $customerWhatsappNumber,
        public readonly string $senderName,
        public readonly string $senderPhone,
        public readonly ?string $packageDescription,
        public readonly float $packageWeight,
        public readonly string $modeOfTransportation,
        public readonly string $deliveryType,
        public readonly string $deliveryDate,
        public readonly string $deliveryTime,
        public readonly string $receiverName,
        public readonly string $receiverPhone,
        public readonly string $packageType,
        public readonly ?string $otherPackageType,
        public readonly string $apiClientName,
        public readonly string $apiClientId,
        public readonly ?string $customerId,
        public readonly ?string $externalCustomerRef,
        public readonly ?float $amount,
    ) {}

    public static function fromRequest(Request $request, ApiClient $apiClient): self
    {
        $isBankingFlow = stripos($apiClient->name, 'shanono') !== false;

        return new self(
            pickupLocation: $isBankingFlow
                ? 'No.3 John Great Court, Chevron, Alternative Rte, Lekki, Lagos.'
                : $request->input('pickup_location'),

            dropoffLocation: $request->input('dropoff_location'),

            customerName: $isBankingFlow
                ? 'Shanono Bank'
                : $request->input('customer_name'),

            customerPhone: $isBankingFlow
                ? '+2348000322367'
                : $request->input('customer_phone'),

            customerWhatsappNumber: $isBankingFlow
                ? '+2348000322367'
                : $request->input('customer_whatsapp_number'),

            senderName: $isBankingFlow
                ? 'Shanono Bank'
                : $request->input('sender_name'),

            senderPhone: $isBankingFlow
                ? '+2348000322367'
                : $request->input('sender_phone'),

            packageDescription: $isBankingFlow
                ? 'ATM CARD'
                : $request->input('package_description'),

            packageWeight: $isBankingFlow
                ? 1.5
                : (float) $request->input('package_weight'),

            modeOfTransportation: $isBankingFlow
                ? 'bike'
                : $request->input('mode_of_transportation'),

            deliveryType: $isBankingFlow
                ? 'standard'
                : $request->input('delivery_type'),

            deliveryDate: $isBankingFlow
                ? now()->addDay()->toDateString()
                : $request->input('delivery_date'),

            deliveryTime: $isBankingFlow
                ? '09:00:00'
                : $request->input('delivery_time'),

            receiverName: $request->input('receiver_name'),
            receiverPhone: $request->input('receiver_phone'),

            packageType: $isBankingFlow
                ? 'document'
                : $request->input('package_type'),

            otherPackageType: $request->input('other_package_type'),

            apiClientName: $request->input('api_client_name', $apiClient->name),
            apiClientId: $apiClient->id,

            customerId: $request->user()->id
                ?? $request->header('X-External-User-Id')
                ?? config('services.logistics.bank_customer_id'),

            externalCustomerRef: $request->header('X-External-User-Id'),

            amount: $request->input('amount'),
        );
    }
}
