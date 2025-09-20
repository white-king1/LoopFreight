<?php
namespace App\DTOs\Delivery;


class ExternalTrackDeliveryDTO
{
    public function __construct(
        public readonly string $trackingNumber,
    ) {}

    public static function fromRequest($request): self
    {
        return new self(
            trackingNumber: $request->input('tracking_number')
        );
    }
}
