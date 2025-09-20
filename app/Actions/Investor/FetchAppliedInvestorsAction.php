<?php

namespace App\Actions\Investor;

use App\Models\Investor;
use App\DTOs\Investor\AppliedInvestorsDTO;
use App\Enums\InvestorApplicationStatusEnums;

class FetchAppliedInvestorsAction
{
    public function execute(AppliedInvestorsDTO $dto)
    {
        return Investor::with('user')
            ->where('application_status', InvestorApplicationStatusEnums::REVIEW)
            ->orderByDesc('created_at')
            ->paginate($dto->perPage, ['*'], 'page', $dto->page);
    }
}
