<?php

namespace App\Actions\Delivery;

use App\Models\Payment;
use App\Models\Delivery;
use App\Services\DriverService;
use App\Services\PricingService;
use App\Enums\PaymentStatusEnums;
use App\Enums\TransportModeEnums;
use App\Enums\DeliveryStatusEnums;
use App\Services\GoogleMapsService;
use App\Services\DeliveryTimeService;
use App\Services\NotificationService;
use App\DTOs\Delivery\ShanonoBookDeliveryDTO;

class ShanonoBookDeliveryAction
{
    protected PricingService $pricingService;
    protected DeliveryTimeService $deliveryTimeService;
    protected DriverService $driverService;
    protected NotificationService $notificationService;

    public function __construct(
        PricingService $pricingService,
        DeliveryTimeService $deliveryTimeService,
        DriverService $driverService,
        NotificationService $notificationService
    ) {
        $this->pricingService = $pricingService;
        $this->deliveryTimeService = $deliveryTimeService;
        $this->driverService = $driverService;
        $this->notificationService = $notificationService;
    }

    /**
     * Execute booking and create both Delivery + Payment
     *
     * @return array [delivery, payment]
     */
    public function execute(ShanonoBookDeliveryDTO $dto): array
    {
        $mode = TransportModeEnums::from($dto->modeOfTransportation);

        // 🔹 Banking flow
        $isBankingFlow = stripos($dto->apiClientName, 'shanono') !== false;

        if ($isBankingFlow) {
            $coordinates = app(GoogleMapsService::class)->getCoordinatesAndDistance(
                pickupAddress: 'No.3 John Great Court, Chevron, Alternative Rte, Lekki, Lagos.',
                dropoffAddress: $dto->dropoffLocation,
                mode: $mode
            );

            $delivery = Delivery::create([
                'api_client_id'            => $dto->apiClientId,
                'customer_id'              => $dto->customerId ?? config('services.logistics.bank_customer_id'),
                'external_customer_ref'    => $dto->externalCustomerRef,
                'pickup_location'          => 'No.3 John Great Court, Chevron, Alternative Rte, Lekki, Lagos.',
                'dropoff_location'         => $dto->dropoffLocation,
                'customer_name'            => 'Shanono Bank',
                'customer_phone'           => '+2348000322367',
                'customer_whatsapp_number' => '+2348000322367',
                'sender_name'              => 'Shanono Bank',
                'sender_phone'             => '+2348000322367',
                'package_description'      => 'ATM CARD',
                'package_weight'           => '1.5',
                'mode_of_transportation'   => 'bike',
                'delivery_type'            => 'standard',
                'delivery_date'            => now()->addDay()->toDateString(),
                'delivery_time'            => '09:00:00',
                'receiver_name'            => $dto->receiverName,
                'receiver_phone'           => $dto->receiverPhone,
                'package_type'             => 'document',
                'other_package_type'       => $dto->otherPackageType,
                'subtotal'                 => $dto->amount,
                'tax'                      => 0,
                'total_price'              => $dto->amount,
                'estimated_days'           => 1,
                'status'                   => DeliveryStatusEnums::BOOKED,
                'api_client_name'          => $dto->apiClientName,
                'tracking_number'          => $this->generateTrackingNumber(),
                'pickup_latitude'          => $coordinates['pickup_latitude'],
                'pickup_longitude'         => $coordinates['pickup_longitude'],
                'dropoff_latitude'         => $coordinates['dropoff_latitude'],
                'dropoff_longitude'        => $coordinates['dropoff_longitude'],
                'distance_km'              => $coordinates['distance_km'],
                'duration_minutes'         => $coordinates['duration_minutes'],
                'estimated_arrival'        => $coordinates['eta'],
            ]);

            $payment = Payment::create([
                'api_client_id' => $delivery->api_client_id,
                'delivery_id'   => $delivery->id,
                'user_id'       => $dto->customerId ?? config('services.logistics.bank_customer_id'),
                'reference'     => strtoupper(uniqid("BANK-")),
                'status'        => PaymentStatusEnums::PAID,
                'currency'      => 'NGN',
                'amount'        => $delivery->total_price,
                'meta'          => ['banking_flow' => true],
            ]);

            //Assign nearest driver immediately
            $driver = $this->driverService->findNearestAvailable($delivery);

            if ($driver) {
                $this->notificationService->notifyDriver($driver, $delivery);
                $this->notificationService->notifyCustomerWithDriver($delivery->customer, $delivery, $driver, $payment);
            } else {
                $this->notificationService->notifyCustomerNoDriver($delivery->customer, $delivery, $payment);
                $this->notificationService->notifyAdminsNoDriver($delivery);
            }

            return ['delivery' => $delivery->fresh(), 'payment' => $payment];
        }

        throw new \LogicException("ShanonoBookDeliveryAction only supports Shanono banking flow.");
    }

    private function generateTrackingNumber(): string
    {
        return 'LPF-' . now()->format('Ymd') . '-' . strtoupper(uniqid());
    }
}
