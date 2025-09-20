<?php
namespace App\DTOs\Payment;


use Illuminate\Http\Request;

class PayWithWalletDTO
{
    public string $delivery_id;

    public static function fromRequest(Request $request): self
    {
        $request->validate([
            'delivery_id' => 'required|uuid',
        ]);

        $dto = new self();
        $dto->delivery_id = $request->delivery_id;

        return $dto;
    }
}
