<?php

namespace Webkul\FedExShipping\Providers;

use Konekt\Concord\BaseModuleServiceProvider;
use Webkul\FedExShipping\Models\FedexPickup;

class ModuleServiceProvider extends BaseModuleServiceProvider
{
    protected $models = [
        FedexPickup::class,
    ];
}
