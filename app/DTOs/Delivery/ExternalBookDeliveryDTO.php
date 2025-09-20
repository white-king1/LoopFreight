<?php

namespace App\DTOs\Delivery;

use Illuminate\Http\Request;
use App\Models\ApiClient;

class ExternalBookDeliveryDTO
{
    public function __construct(
        public readonly string $pickupLocation,
        public readonly string $dropoffLocation,
        public readonly string $customerName,
        public readonly string $customerPhone,
        public readonly ?string $customerWhatsappNumber,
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
        public readonly string $apiClientId, 
        public readonly ?string $customerId,
        public readonly ?string $externalCustomerRef,
    ) {}

    public static function fromRequest(Request $request, ApiClient $apiClient): self
    {
        return new self(
            pickupLocation: $request->input('pickup_location'),
            dropoffLocation: $request->input('dropoff_location'),
            customerName: $request->input('customer_name'),
            customerPhone: $request->input('customer_phone'),
            customerWhatsappNumber: $request->input('customer_whatsapp_number'),
            packageDescription: $request->input('package_description'),
            packageWeight: (float) $request->input('package_weight'),
            modeOfTransportation: $request->input('mode_of_transportation'),
            deliveryType: $request->input('delivery_type'),
            deliveryDate: $request->input('delivery_date'),
            deliveryTime: $request->input('delivery_time'),
            receiverName: $request->input('receiver_name'),
            receiverPhone: $request->input('receiver_phone'),
            packageType: $request->input('package_type'),
            otherPackageType: $request->input('other_package_type'),
            apiClientId: $apiClient->id,
            customerId: $request->user()->id
            ?? $request->header('X-External-User-Id')
            ?? $request->input('customer_id'),
            externalCustomerRef:  $request->header('X-External-User-Id'),
        );
    }
}
