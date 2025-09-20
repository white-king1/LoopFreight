<?php

namespace App\Actions\Driver;

use App\Models\Delivery;
use App\DTOs\Driver\AssignedDeliveriesDTO;

class GetAssignedDeliveriesAction
{
    public function execute(AssignedDeliveriesDTO $dto, int $perPage = 10)
    {
        return Delivery::with('transportMode')
            ->where('driver_id', $dto->driver->id)
            ->latest()
            ->paginate($perPage); 
    }
}
