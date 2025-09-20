<?php

namespace App\DTOs\Delivery;

use Illuminate\Http\Request;
use App\Models\ApiClient;
use App\Models\Delivery;

class ExternalUpdateDeliveryDTO
{
    public function __construct(
        public readonly Delivery $delivery,  
        public readonly ?string $pickupLocation,
        public readonly ?string $dropoffLocation,
        public readonly ?string $customerName,
        public readonly ?string $customerPhone,
        public readonly ?string $customerWhatsappNumber,
        public readonly ?string $packageDescription,
        public readonly ?float $packageWeight,
        public readonly ?string $modeOfTransportation,
        public readonly ?string $deliveryType,
        public readonly string $apiClientId,
    ) {}

    public static function fromRequest(Request $request, ApiClient $apiClient, Delivery $delivery): self
    {
        return new self(
            delivery: $delivery,
            pickupLocation: $request->input('pickup_location'),
            dropoffLocation: $request->input('dropoff_location'),
            customerName: $request->input('customer_name'),
            customerPhone: $request->input('customer_phone'),
            customerWhatsappNumber: $request->input('customer_whatsapp_number'),
            packageDescription: $request->input('package_description'),
            packageWeight: $request->has('package_weight') ? (float) $request->input('package_weight') : null,
            modeOfTransportation: $request->input('mode_of_transportation'),
            deliveryType: $request->input('delivery_type'),
            apiClientId: $apiClient->id,
        );
    }
}
