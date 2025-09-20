<?php

namespace App\Actions\Delivery;

use App\Models\Delivery;
use App\Services\PricingService;
use App\Enums\TransportModeEnums;
use App\Enums\DeliveryStatusEnums;
use App\Services\GoogleMapsService;
use App\Services\DeliveryTimeService;
use App\DTOs\Delivery\ExternalBookDeliveryDTO;

class ExternalBookDeliveryAction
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
    public function execute(ExternalBookDeliveryDTO $dto): Delivery
    {
        //Convert string mode to TransportModeEnums
        $mode = TransportModeEnums::from($dto->modeOfTransportation);

        //Use correct PricingService method
        $pricing = $this->pricingService->calculatePriceAndETA(
            $dto->pickupLocation,
            $dto->dropoffLocation,
            $mode,
            $dto->deliveryType
        );

        // Convert Google duration (minutes) → estimated days
        $estimatedDays = $this->deliveryTimeService->calculateEstimatedDays(
            $pricing['duration_minutes'] ?? 0
        );

        $coordinates = app(GoogleMapsService::class)->getCoordinatesAndDistance(
            pickupAddress: $dto->pickupLocation,
            dropoffAddress: $dto->dropoffLocation,
            mode: $mode
        );

        $delivery = Delivery::create([
            'customer_id'              => $dto->customerId ?? config('services.logistics.external_customer_id'),
            'external_customer_ref'    => $dto->externalCustomerRef,
            'pickup_location'          => $dto->pickupLocation,
            'dropoff_location'         => $dto->dropoffLocation,
            'customer_name'            => $dto->customerName,
            'customer_phone'           => $dto->customerPhone,
            'customer_whatsapp_number' => $dto->customerWhatsappNumber,
            'package_description'      => $dto->packageDescription,
            'package_weight'           => $dto->packageWeight,
            'mode_of_transportation'   => $dto->modeOfTransportation,
            'delivery_type'            => $dto->deliveryType,
            'delivery_date'            => $dto->deliveryDate,
            'delivery_time'            => $dto->deliveryTime,
            'receiver_name'            => $dto->receiverName,
            'receiver_phone'           => $dto->receiverPhone,
            'package_type'             => $dto->packageType,
            'other_package_type'       => $dto->otherPackageType,
            'subtotal'                 => $pricing['subtotal'],
            'tax'                      => $pricing['tax'],
            'total_price'              => $pricing['total'],
            'estimated_days'           => $estimatedDays,
            'status'                   => DeliveryStatusEnums::PENDING_PAYMENT->value,
            'api_client_id'            => $dto->apiClientId,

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
