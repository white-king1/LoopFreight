<?php

namespace App\Services;

use App\Models\Driver;
use App\Models\Delivery;
use App\Models\TransportMode;
use App\Enums\DriverStatusEnums;
use Illuminate\Support\Facades\DB;
use App\Enums\DriverApplicationStatusEnums;

class DriverService
{
    /**
     * Find and assign the nearest available driver atomically.
     */

    public function findNearestAvailable(Delivery $delivery, float $radiusInKm = 10): ?Driver
    {
        return DB::transaction(function () use ($delivery, $radiusInKm) {

            $lat = $delivery->pickup_latitude;
            $lng = $delivery->pickup_longitude;

            // Haversine formula with parameter bindings
            $driverRow = DB::table('driver_locations as dl')
                ->join('drivers as d', 'dl.driver_id', '=', 'd.id')
                ->join('transport_modes as tm', 'tm.driver_id', '=', 'd.id')
                ->where('tm.type', $delivery->mode_of_transportation)
                ->where('d.application_status', DriverApplicationStatusEnums::APPROVED->value)
                ->whereIn('d.status', [
                    DriverStatusEnums::ACTIVE->value,
                    DriverStatusEnums::AVAILABLE->value,
                ])
                ->select(
                    'd.id',
                    'tm.id as transport_mode_id',
                    DB::raw("
                    (6371 * acos(
                        cos(radians(?))
                        * cos(radians(dl.latitude))
                        * cos(radians(dl.longitude) - radians(?))
                        + sin(radians(?))
                        * sin(radians(dl.latitude))
                    )) as distance
                ")
                )
                ->addBinding([$lat, $lng, $lat], 'select')
                ->having('distance', '<=', $radiusInKm)
                ->orderBy('distance')
                ->lockForUpdate()
                ->first();

            if (!$driverRow) {
                // No driver found within radius
                return null;
            }

            $driver = Driver::find($driverRow->id);

            if ($driver) {
                // Assign + mark unavailable atomically
                $driver->status = DriverStatusEnums::UNAVAILABLE;
                $driver->save();

                $delivery->driver_id = $driver->id;
                $delivery->transport_mode_id = $driverRow->transport_mode_id;
                $delivery->save();
            }

            return $driver;
        });
    }
}
