<?php

namespace App\Actions\Driver;

use App\DTOs\Driver\DriverEarningsDTO;
use App\Models\Delivery;
use Carbon\Carbon;

class GetDriverEarningsAction
{
    public function execute(DriverEarningsDTO $dto): array
    {
        $today = Carbon::today();
        $weekStart = Carbon::now()->startOfWeek();
        $weekEnd = Carbon::now()->endOfWeek();
        $monthStart = Carbon::now()->startOfMonth();
        $monthEnd = Carbon::now()->endOfMonth();

        // Only include completed deliveries for the driver
        $query = Delivery::query()
            ->where('driver_id', $dto->driverId)
            ->where('status', 'completed');

        $todayTotal = (clone $query)
            ->whereDate('updated_at', $today)
            ->sum('total_price');

        $weekTotal = (clone $query)
            ->whereBetween('updated_at', [$weekStart, $weekEnd])
            ->sum('total_price');

        $monthTotal = (clone $query)
            ->whereBetween('updated_at', [$monthStart, $monthEnd])
            ->sum('total_price');

        $allTimeTotal = (clone $query)->sum('total_price');

        $totalTrips = (clone $query)->count();

        // Apply driver commission %
        $todayEarnings = ($dto->commissionPercentage / 100) * $todayTotal;
        $weekEarnings  = ($dto->commissionPercentage / 100) * $weekTotal;
        $monthEarnings = ($dto->commissionPercentage / 100) * $monthTotal;
        $totalEarnings = ($dto->commissionPercentage / 100) * $allTimeTotal;

        return [
            'today_earnings' => round($todayEarnings, 2),
            'week_earnings'  => round($weekEarnings, 2),
            'month_earnings' => round($monthEarnings, 2),
            'total_earnings' => round($totalEarnings, 2),
            'total_trips'    => $totalTrips,
        ];
    }
}
