<?php

namespace App\Models;

use App\Models\Driver;
use App\Models\ApiClient;
use App\Models\TransportMode;
use App\Enums\TransportModeEnums;
use App\Enums\DeliveryStatusEnums;
use App\Models\FundReconciliation;
use App\Models\DeliveryAssignmentLog;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Concerns\HasUuids;

class Delivery extends Model
{

    use HasUuids;

    protected $table = 'deliveries';

    protected $primaryKey = 'id';

    public $incrementing = false;

    protected $keyType = 'string';

    protected $fillable = [
        'customer_id',
        'driver_assigned_at',
        'pickup_location',
        'dropoff_location',
        'mode_of_transportation',
        'package_type',
        'other_package_type',
        'package_description',
        'package_weight',
        'delivery_date',
        'tracking_number',
        'delivery_time',
        'special_instructions',
        'sender_name',
        'sender_phone',
        'receiver_name',
        'receiver_phone',
        'subtotal',
        'tax',
        'total_price',
        'status',
        'delivery_type',
        'estimated_days',
        'distance_km',
        'duration_minutes',
        'pickup_latitude',
        'pickup_longitude',
        'dropoff_latitude',
        'dropoff_longitude',

        'api_client_id',
        'customer_name',
        'customer_email',
        'customer_phone',
        'customer_whatsapp_number',
        'external_reference',
        'source_channel',
    ];

    protected $casts = [
        'delivery_date' => 'date:Y-m-d',
        'delivery_time' => 'datetime:H:i',
        'driver_assigned_at' => 'datetime',
        'subtotal' => 'float',
        'tax' => 'float',
        'total_price' => 'float',
        'mode_of_transportation' => TransportModeEnums::class,
        'status' => DeliveryStatusEnums::class,
    ];

    public function customer()
    {
        return $this->belongsTo(User::class, 'customer_id');
    }

    public function payment()
    {
        return $this->hasOne(Payment::class);
    }

    public function transportMode()
    {
        return $this->belongsTo(TransportMode::class, 'transport_mode_id');
    }

    public function driver()
    {
        return $this->belongsTo(Driver::class);
    }


    public function partner()
    {
        return $this->belongsTo(User::class, 'partner_id');
    }

    public function investor()
    {
        return $this->belongsTo(User::class, 'investor_id');
    }


    public function apiClient()
    {
        return $this->belongsTo(ApiClient::class, 'api_client_id');
    }

    // Delivery.php
    public function fundReconciliation()
    {
        return $this->hasOne(FundReconciliation::class, 'api_client_id', 'api_client_id');
    }


    public function getRouteKeyName()
    {
        return 'id';
    }


    public function assignmentLogs()
    {
        return $this->hasMany(DeliveryAssignmentLog::class);
    }
}
