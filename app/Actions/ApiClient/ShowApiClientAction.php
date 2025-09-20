<?php
namespace App\Actions\ApiClient;

use App\Models\ApiClient;
use App\DTOs\ApiClient\ShowApiClientDTO;
use Illuminate\Database\Eloquent\ModelNotFoundException;

class ShowApiClientAction
{
   public function execute(ShowApiClientDTO $dto)
    {
        return ApiClient::with('customer')
            ->orderBy('created_at', 'desc')
            ->paginate($dto->perPage);
    }
}
