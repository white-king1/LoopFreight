<?php
namespace App\Actions\Payment;

use App\Models\Payment;
use App\Models\Commission;
use App\DTOs\Payment\PaymentSummaryDTO;

class GetPaymentSummaryAction
{
    public function execute(): PaymentSummaryDTO
    {
        $totalAmount = Payment::sum('amount');

        $deliveryTotal = Payment::whereNotNull('delivery_id')->sum('amount');
        $investmentTotal = Payment::whereNull('delivery_id')->sum('amount');

        $commissions = Commission::pluck('percentage', 'role');

        $deliveryBreakdown = [
            'driver'   => round(($commissions['driver'] ?? 0) * $deliveryTotal / 100, 2),
            'partner'  => round(($commissions['partner'] ?? 0) * $deliveryTotal / 100, 2),
            'investor' => round(($commissions['investor'] ?? 0) * $deliveryTotal / 100, 2),
            'platform' => round(($commissions['platform'] ?? 0) * $deliveryTotal / 100, 2),
        ];

        return new PaymentSummaryDTO(
            totalAmount: $totalAmount,
            deliveryTotal: $deliveryTotal,
            investmentTotal: $investmentTotal,
            deliveryBreakdown: $deliveryBreakdown,
            investmentBreakdown: [] //Add logic later
        );
    }
}
