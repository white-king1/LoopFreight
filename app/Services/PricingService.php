<?php

namespace App\Services;

use App\Services\GoogleMapsService;
use App\Enums\TransportModeEnums;
use App\Enums\DeliveryTypeEnums;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;

class PricingService
{
    public function __construct(
        protected GoogleMapsService $googleMaps
    ) {}

    /**
     * Calculate delivery price and ETA
     */
    public function calculatePriceAndETA(
        array|string $pickup,
        array|string $dropoff,
        TransportModeEnums $mode = TransportModeEnums::CAR,
        ?string $deliveryType = null
    ): array {
        // Geocode if needed
        if (is_string($pickup)) {
            $pickup = $this->googleMaps->geocodeAddress($pickup);
        }
        if (is_string($dropoff)) {
            $dropoff = $this->googleMaps->geocodeAddress($dropoff);
        }

        if (!is_array($pickup) || !isset($pickup['lat'], $pickup['lng'])) {
            throw new \InvalidArgumentException('Pickup location is invalid.');
        }
        if (!is_array($dropoff) || !isset($dropoff['lat'], $dropoff['lng'])) {
            throw new \InvalidArgumentException('Dropoff location is invalid.');
        }

        // Fetch route info
        $routeData = $this->googleMaps->getDistanceInKm($pickup, $dropoff, $mode);

        if (!$routeData || empty($routeData['distance_km'])) {
            throw new \Exception("No route found between given coordinates.");
        }

        $distanceKm      = $routeData['distance_km'];
        $durationMinutes = $routeData['duration_minutes'];

        //Log the distance + mode for debugging
        Log::info('Google Maps Distance Calculation', [
            'pickup'            => $pickup,
            'dropoff'           => $dropoff,
            'mode'              => $mode->value,
            'distance_km'       => $distanceKm,
            'duration_minutes'  => $durationMinutes,
        ]);

        $baseRate = $this->getRateForLocations($pickup, $dropoff, $mode);

        Log::info("Base rate for {$mode->value} from pickup to dropoff: ₦{$baseRate}");

        $subtotal = $distanceKm * $baseRate;

        $deliveryTypeFactor = match ($deliveryType) {
            DeliveryTypeEnums::QUICK->value     => 1.5,
            DeliveryTypeEnums::NEXT_DAY->value  => 1.2,
            default                             => 1,
        };

        $subtotal *= $deliveryTypeFactor;

        $isInternational = $this->isInternational($pickup, $dropoff);

        if ($isInternational) {
            $importCharges = 0.35; // 35% for international
            $tax = round($subtotal * $importCharges, 2);
        } else {
            $vatRate = 0.075; // 7.5% VAT
            $tax = round($subtotal * $vatRate, 2);
        }

        $total = round($subtotal + $tax, 2);

        $estimatedDays = $this->getEstimatedDays($deliveryType, $isInternational, $mode);

        $eta = $this->formatDuration($durationMinutes * 60);

        return [
            'distance_km'      => round($distanceKm, 2),
            'duration_minutes' => $durationMinutes,
            'estimated_days'   => $estimatedDays,
            'eta'              => $eta,
            'subtotal'         => round($subtotal, 2),
            'tax'              => $tax,
            'total'            => $total,
        ];
    }


    private function getRateForLocations(array $pickup, array $dropoff, TransportModeEnums $mode): float
    {
        $rate = DB::table('transport_mode_pricings')
            ->where('mode', $mode->value)
            ->value('price_per_km');

        if (!$rate) {
            throw new \Exception("No pricing rate found for mode: {$mode->value}");
        }

        return (float) $rate;
    }

    private function isInternational(array $pickup, array $dropoff): bool
    {
        return ($pickup['country'] ?? null) !== ($dropoff['country'] ?? null);
    }

    private function getEstimatedDays(?string $deliveryType, bool $isInternational, TransportModeEnums $mode): int
    {
        return match ($deliveryType) {
            DeliveryTypeEnums::QUICK->value     => $isInternational ? 3 : 1,
            DeliveryTypeEnums::NEXT_DAY->value  => $isInternational ? 5 : 2,
            default                             => $isInternational ? 7 : 3,
        };
    }

    private function formatDuration(int $seconds): string
    {
        $hours   = floor($seconds / 3600);
        $minutes = floor(($seconds % 3600) / 60);

        return $hours > 0
            ? "{$hours}h {$minutes}m"
            : "{$minutes}m";
    }
}
