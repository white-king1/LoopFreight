<?php

namespace App\Actions\Dispute;


use App\Models\Dispute;
use App\DTOs\Dispute\ListDisputesDTO;
use App\Events\Dispute\DisputesListedEvent;
use Illuminate\Pagination\LengthAwarePaginator;

class ListDisputesAction
{
    public function execute(ListDisputesDTO $dto): LengthAwarePaginator
    {
        $query = Dispute::query();

        if ($dto->status) {
            $query->where('status', $dto->status);
        }

        $disputes = $query
            ->with('user') 
            ->latest()
            ->paginate(
                perPage: $dto->perPage,
                page: $dto->page
            );

        new DisputesListedEvent($disputes);

        return $disputes;
    }
}
