<?php
namespace App\Actions\Delivery;
use App\Models\Delivery;
use App\DTOs\Delivery\ExternalTrackDeliveryDTO;
use Illuminate\Database\Eloquent\ModelNotFoundException;

class ExternalTrackDeliveryAction
{
    public function execute(ExternalTrackDeliveryDTO $dto): Delivery
    {
        $delivery = Delivery::where('tracking_number', $dto->trackingNumber)->first();

        if (!$delivery) {
            throw new ModelNotFoundException("Delivery not found for tracking number: {$dto->trackingNumber}");
        }

        return $delivery;
    }
}
