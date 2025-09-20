<?php

namespace App\Actions\Driver;

use App\Models\Driver;
use Illuminate\Support\Facades\Storage;

class AdminListDriversAction
{
    public function execute(int $perPage = 10)
    {
        $drivers = Driver::orderBy('created_at', 'desc')
            ->paginate($perPage);
            
        return $drivers;
    }
}
