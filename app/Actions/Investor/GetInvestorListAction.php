<?php

namespace App\Actions\Investor;

use App\Models\Investor;
use App\DTOs\Investor\InvestorListDTO;

class GetInvestorListAction
{
    public function execute(InvestorListDTO $dto)
    {
        return Investor::with('user')
            ->when($dto->status, fn($query) => $query->where('application_status', $dto->status))
            ->latest()
            ->paginate($dto->perPage);
    }
}
