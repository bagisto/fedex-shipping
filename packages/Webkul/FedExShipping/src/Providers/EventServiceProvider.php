<?php

namespace Webkul\FedExShipping\Providers;

use Illuminate\Support\Facades\Event;
use Illuminate\Support\ServiceProvider;
use Webkul\FedExShipping\Listeners\Configuration;
use Webkul\FedExShipping\Listeners\Order;
use Webkul\FedExShipping\Listeners\Shipment;

class EventServiceProvider extends ServiceProvider
{
    /**
     * Bootstrap services.
     *
     * @return void
     */
    public function boot()
    {
        Event::listen('sales.shipment.save.after', [Shipment::class, 'afterCreated']);
        Event::listen('sales.shipment.save.before', [Shipment::class, 'beforeCreated']);
        Event::listen('checkout.order.save.after', [Order::class, 'afterCreated']);
        Event::listen('core.configuration.save.after', [Configuration::class, 'afterUpdate']);
    }
}
