<?php

namespace App\Models;

use App\Models\User;
use App\Models\Driver;
use App\Models\Delivery;
use App\Enums\TransportModeEnums;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Concerns\HasUuids;

class TransportMode extends Model
{
    use HasUuids;

    protected $fillable = [
        'driver_id',
        'partner_id',
        'type',
        'manufacturer',
        'model',
        'registration_number',
        'year_of_manufacture',
        'color',
        'passenger_capacity',
        'max_weight_capacity',
        'photo_path',
        'registration_document',
    ];

    protected $casts = [
        'type' => TransportModeEnums::class,
    ];

    public function driver()
    {
        return $this->belongsTo(Driver::class);
    }

    public function deliveries()
    {
        return $this->hasMany(Delivery::class, 'transport_mode_id');
    }


    public function partner()
    {
        return $this->belongsTo(Partner::class, 'partner_id');
    }
}
