<?php
namespace App\DTOs\Wallet;

class BulkDebitDTO
{
    public float $amount;
    public ?string $description;
    public ?string $method;

    public function __construct(array $validated)
    {
        $this->amount = (float) $validated['amount'];
        $this->description = $validated['description'] ?? null;
        $this->method = $validated['method'] ?? null;
    }
}
