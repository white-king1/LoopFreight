<?php

namespace App\Actions\Partner;

use App\Models\Partner;
use App\DTOs\Partner\PartnerIndexDTO;
use Illuminate\Pagination\LengthAwarePaginator;

class GetPartnerListAction
{
    public function execute(PartnerIndexDTO $dto): LengthAwarePaginator
    {
        return Partner::orderBy('created_at', 'desc')
            ->paginate($dto->perPage, ['*'], 'page', $dto->page);
    }
}
