<?php

namespace App\Actions\Partner;

use App\Models\Partner;
use App\DTOs\Partner\AppliedPartnersDTO;
use App\Enums\PartnerApplicationStatusEnums;

class FetchAppLIedPartnersAction
{
    public function execute(AppliedPartnersDTO $dto)
    {
        return Partner::with('user', 'transportModes')
            ->where('application_status', PartnerApplicationStatusEnums::REVIEW)
            ->orderByDesc('created_at')
            ->paginate($dto->perPage, ['*'], 'page', $dto->page);
    }
}
