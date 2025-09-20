<?php

namespace App\Actions\Delivery;

use App\Models\User;
use App\Models\Payment;
use App\Models\Delivery;
use Illuminate\Support\Str;
use App\Enums\PackageTypeEnums;
use App\Services\PricingService;
use App\Enums\PaymentStatusEnums;
use App\Enums\TransportModeEnums;
use App\Enums\DeliveryStatusEnums;
use App\Services\GoogleMapsService;
use App\Services\DeliveryTimeService;
use App\DTOs\Delivery\BookDeliveryDTO;

class BookDeliveryAction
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


    public function execute(BookDeliveryDTO $dto, User $user): Delivery
    {
        $validated = $dto->validated;

        // Restriction logic
        $restrictedModes = [
            PackageTypeEnums::DOCUMENTS->value   => ['bike', 'van', 'air'],
            PackageTypeEnums::ELECTRONICS->value => ['van', 'truck', 'air'],
            PackageTypeEnums::CLOTHING->value    => ['bike', 'van', 'truck', 'air', 'ship', 'bus', 'boat'],
            PackageTypeEnums::FOOD_ITEMS->value  => ['bike', 'van'],
            PackageTypeEnums::FRAGILE_ITEMS->value => ['van', 'truck', 'air'],
            PackageTypeEnums::OTHERS->value      => ['bike', 'van', 'truck', 'air', 'ship', 'bus', 'boat'],
        ];

        $packageType = $validated['package_type'];
        $transportModeEnum = TransportModeEnums::from($validated['mode_of_transportation']);

        if (
            array_key_exists($packageType, $restrictedModes) &&
            !in_array($transportModeEnum->value, $restrictedModes[$packageType])
        ) {
            throw new \Exception(
                "The selected mode of transportation ('{$transportModeEnum->value}') is not allowed for package type '$packageType'.",
                422
            );
        }

        //Calculate price + ETA (new PricingService)
        $pricing = $this->pricingService->calculatePriceAndETA(
            pickup: $validated['pickup_location'],
            dropoff: $validated['dropoff_location'],
            mode: $transportModeEnum,
            deliveryType: $validated['delivery_type'] ?? null
        );

        // Convert duration_minutes → estimated_days using DeliveryTimeService
        $estimatedDays = $this->deliveryTimeService->calculateEstimatedDays(
            $pricing['duration_minutes'] ?? 0
        );

        $finalSenderName = $validated['sender_name'] ?? $user->name;
        $finalSenderPhone = $validated['sender_phone'] ?? $user->phone ?? null;

        $coordinates = app(GoogleMapsService::class)->getCoordinatesAndDistance(
            pickupAddress: $validated['pickup_location'],
            dropoffAddress: $validated['dropoff_location'],
            mode: $transportModeEnum
        );

        $delivery = Delivery::create([
            'customer_id'        => $user->id,
            'pickup_location'    => $validated['pickup_location'],
            'dropoff_location'   => $validated['dropoff_location'],
            'package_description' => $validated['package_description'],
            'mode_of_transportation' => $transportModeEnum->value,
            'package_weight'     => $validated['package_weight'],
            'delivery_date'      => $validated['delivery_date'],
            'delivery_time'      => $validated['delivery_time'],
            'receiver_name'      => $validated['receiver_name'],
            'receiver_phone'     => $validated['receiver_phone'],
            'sender_name'        => $finalSenderName,
            'sender_phone'       => $finalSenderPhone,
            'package_type'       => $packageType,
            'other_package_type' => $validated['other_package_type'] ?? null,
            'subtotal'           => $pricing['subtotal'],
            'tax'                => $pricing['tax'],
            'total_price'        => $pricing['total'],
            'delivery_type'      => $validated['delivery_type'],
            'estimated_days'     => $estimatedDays,
            'estimated_arrival'  => $pricing['eta'],
            'status'             => DeliveryStatusEnums::PENDING_PAYMENT->value,
            'pickup_latitude'   => $coordinates['pickup_latitude'],
            'pickup_longitude'  => $coordinates['pickup_longitude'],
            'dropoff_latitude'  => $coordinates['dropoff_latitude'],
            'dropoff_longitude' => $coordinates['dropoff_longitude'],
            'distance_km'       => $coordinates['distance_km'],
            'duration_minutes'  => $coordinates['duration_minutes'],
        ]);

        Payment::create([
            'id'        => Str::uuid(),
            'delivery_id' => $delivery->id,
            'user_id'   => $user->id,
            'status'    => PaymentStatusEnums::PENDING->value,
            'reference' => 'REF-' . strtoupper(Str::random(10)),
            'amount'    => $delivery->total_price,
            'gateway'   => config('payments.gateway_class'),
        ]);

        return $delivery->fresh();
    }
}
