<?php

namespace App\Actions\Delivery;

use App\Models\Payment;
use App\Models\Delivery;
use App\Services\PricingService;
use App\Enums\TransportModeEnums;
use App\Enums\DeliveryStatusEnums;
use App\Services\GoogleMapsService;
use App\Services\DeliveryTimeService;
use App\DTOs\Delivery\AdminUpdateDeliveryDTO;

class AdminUpdateDeliveryAction
{
    public function __construct(
        protected PricingService $pricingService,
        protected DeliveryTimeService $deliveryTimeService
    ) {}

    public function execute(AdminUpdateDeliveryDTO $dto, Delivery $delivery): Delivery
    {
        if ($delivery->status === DeliveryStatusEnums::BOOKED) {
            throw new \Exception('This delivery has already been booked and cannot be updated.', 403);
        }

        $pricingFields = [
            'pickup_location',
            'dropoff_location',
            'mode_of_transportation',
            'delivery_type',
            'package_weight',
        ];

        $shouldRecalculate = collect($pricingFields)->contains(function ($field) use ($dto, $delivery) {
            return array_key_exists($field, $dto->data) && $dto->data[$field] != $delivery->{$field};
        });

        if ($shouldRecalculate) {
            // Latest values
            $pickupLocation  = $dto->data['pickup_location'] ?? $delivery->pickup_location;
            $dropoffLocation = $dto->data['dropoff_location'] ?? $delivery->dropoff_location;
            $modeEnum        = TransportModeEnums::from(
                $dto->data['mode_of_transportation'] ?? $delivery->mode_of_transportation
            );
            $deliveryType    = $dto->data['delivery_type'] ?? $delivery->delivery_type;

            $pricing = $this->pricingService->calculatePriceAndETA(
                $pickupLocation,
                $dropoffLocation,
                $modeEnum,
                $deliveryType
            );

            //ETA → days
            $estimatedDays = $this->deliveryTimeService->calculateEstimatedDays(
                $pricing['duration_minutes'] ?? 0
            );

            //Coordinates, distance & duration
            $coordinates = app(GoogleMapsService::class)->getCoordinatesAndDistance(
                pickupAddress: $pickupLocation,
                dropoffAddress: $dropoffLocation,
                mode: $modeEnum
            );

            $dto->data = array_merge($dto->data, [
                'subtotal'          => $pricing['subtotal'],
                'tax'               => $pricing['tax'],
                'total_price'       => $pricing['total'],
                'estimated_days'    => $estimatedDays,
                'estimated_arrival' => $pricing['eta'],

                'pickup_latitude'   => $coordinates['pickup_latitude'],
                'pickup_longitude'  => $coordinates['pickup_longitude'],
                'dropoff_latitude'  => $coordinates['dropoff_latitude'],
                'dropoff_longitude' => $coordinates['dropoff_longitude'],
                'distance_km'       => $coordinates['distance_km'],
                'duration_minutes'  => $coordinates['duration_minutes'],
            ]);


            Payment::where('delivery_id', $delivery->id)->first()?->update([
                'amount' => $pricing['total'],
            ]);
        }


        if (isset($dto->data['amount'])) {
            Payment::where('delivery_id', $delivery->id)->first()?->update([
                'amount' => $dto->data['amount'],
            ]);
        }

        $delivery->update($dto->data);

        return $delivery->fresh();
    }
}
