<?php

namespace App\Actions\TransportMode;

use App\Models\TransportMode;
use Illuminate\Pagination\LengthAwarePaginator;


class AdminViewTransportModesAction
{
    public function execute(int $perPage = 10): LengthAwarePaginator
    {
        return TransportMode::with('driver')
            ->latest()
            ->paginate($perPage);
    }
}
