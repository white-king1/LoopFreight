<?php

namespace App\DTOs\Payment;

class PaymentSummaryDTO
{
    public function __construct(
        public float $totalAmount,
        public float $deliveryTotal,
        public float $investmentTotal,
        public array $deliveryBreakdown,
        public array $investmentBreakdown
    ) {}
}
