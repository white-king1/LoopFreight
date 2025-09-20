<?php

namespace App\Actions\Delivery;

use App\Models\User;
use App\Models\Delivery;

class GetUserDeliveriesAction
{
    public function execute(User $user, int $perPage = 10)
    {
        return Delivery::where('customer_id', $user->id)
            ->latest()
            ->paginate($perPage);
    }
}
