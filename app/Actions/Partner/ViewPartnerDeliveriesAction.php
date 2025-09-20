<?php

namespace App\Actions\Partner;

use App\Models\Delivery;
use App\DTOs\Partner\ViewPartnerDeliveriesDTO;

class ViewPartnerDeliveriesAction
{
    public function execute(ViewPartnerDeliveriesDTO $dto)
    {
        return Delivery::whereIn('driver_id', function ($query) use ($dto) {
                $query->select('driver_id')
                      ->from('transport_modes')
                      ->where('partner_id', $dto->partner->id);
            })
            ->latest()
            ->paginate($dto->perPage);
    }
}
