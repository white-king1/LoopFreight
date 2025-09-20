<?php

namespace App\Providers;

use App\Events\Ratings\DriverRated;
use App\Events\Delivery\DeliveryAssignedEvent;
use App\Listeners\Ratings\NotifyDriverOfRating;
use App\Listeners\Delivery\LogDeliveryAssignment;
use Illuminate\Foundation\Support\Providers\EventServiceProvider as ServiceProvider;

class EventServiceProvider extends ServiceProvider
{
    protected $listen = [
        DeliveryAssignedEvent::class => [
            LogDeliveryAssignment::class,
        ],

        DriverRated::class => [
            NotifyDriverOfRating::class,
        ],
    ];
}
