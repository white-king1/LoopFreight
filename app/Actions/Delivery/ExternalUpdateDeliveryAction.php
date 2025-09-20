<?php

namespace App\Actions\Delivery;

use App\Models\Delivery;
use App\Enums\DeliveryTypeEnums;
use App\Services\PricingService;
use App\Enums\TransportModeEnums;
use App\Services\GoogleMapsService;
use App\Services\DeliveryTimeService;
use App\DTOs\Delivery\ExternalUpdateDeliveryDTO;

class ExternalUpdateDeliveryAction
{
    protected PricingService $pricingService;
    protected DeliveryTimeService $deliveryTimeService;

    public function __construct(
        PricingService $pricingService,
        DeliveryTimeService $deliveryTimeService
    ) {
        $this->pricingService = $pricingService;
        $this->deliveryTimeService = $deliveryTimeService;
    }

    public function execute(ExternalUpdateDeliveryDTO $dto): Delivery
    {
        $delivery = $dto->delivery;

        $pickup   = $dto->pickupLocation ?? $delivery->pickup_location;
        $dropoff  = $dto->dropoffLocation ?? $delivery->dropoff_location;
        $weight   = $dto->packageWeight ?? $delivery->package_weight;
        $mode     = $dto->modeOfTransportation ?? $delivery->mode_of_transportation;
        $type     = $dto->deliveryType ?? $delivery->delivery_type;

        if (!$mode instanceof TransportModeEnums) {
            $mode = TransportModeEnums::from($mode);
        }

        if ($type && $type instanceof DeliveryTypeEnums) {
            $type = $type->value;
        }

        // Recalculate pricing
        $pricing = $this->pricingService->calculatePriceAndETA(
            $pickup,
            $dropoff,
            $mode,
            $type
        );

        // Convert Google duration (in minutes) → days
        $estimatedDays = $this->deliveryTimeService->calculateEstimatedDays(
            $pricing['duration_minutes'] ?? 0
        );

         $coordinates = app(GoogleMapsService::class)->getCoordinatesAndDistance(
            pickupAddress: $pickup,
            dropoffAddress: $dropoff,
            mode: $mode
        );

        // Update delivery with recalculated values
        $delivery->update([
            'pickup_location'   => $pickup,
            'dropoff_location'  => $dropoff,
            'customer_name'     => $dto->customerName ?? $delivery->customer_name,
            'customer_phone'    => $dto->customerPhone ?? $delivery->customer_phone,
            'customer_whatsapp_number' => $dto->customerWhatsappNumber ?? $delivery->customer_whatsapp_number,
            'package_description'      => $dto->packageDescription ?? $delivery->package_description,
            'package_weight'    => $weight,
            'mode_of_transportation'   => $mode->value,
            'delivery_type'     => $type,
            'subtotal'          => $pricing['subtotal'],
            'tax'               => $pricing['tax'],
            'total_price'       => $pricing['total'],
            'estimated_days'    => $estimatedDays,

            'pickup_latitude'   => $coordinates['pickup_latitude'],
            'pickup_longitude'  => $coordinates['pickup_longitude'],
            'dropoff_latitude'  => $coordinates['dropoff_latitude'],
            'dropoff_longitude' => $coordinates['dropoff_longitude'],
            'distance_km'       => $coordinates['distance_km'],
            'duration_minutes'  => $coordinates['duration_minutes'],
        ]);

        return $delivery->fresh();
    }
}
