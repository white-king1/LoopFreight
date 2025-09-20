<?php
namespace App\Actions\Driver;


use App\Models\Driver;
use App\DTOs\Driver\AppliedDriversDTO;
use App\Enums\DriverApplicationStatusEnums;

class FetchAppliedDriversAction
{
    public function execute(AppliedDriversDTO $dto)
    {
        return Driver::with('user', 'transportModeDetails')
            ->where('application_status', DriverApplicationStatusEnums::REVIEW)
            ->orderByDesc('created_at')
            ->paginate($dto->perPage, ['*'], 'page', $dto->page);
    }
}
