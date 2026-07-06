<?php

namespace Webkul\FedExShipping\Providers;

use Illuminate\Support\Facades\Blade;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\ServiceProvider;
use Webkul\FedExShipping\Console\Commands\Install;

class FedExShippingServiceProvider extends ServiceProvider
{
    /**
     * Bootstrap services.
     *
     * @return void
     */
    public function boot()
    {
        Route::middleware('web')->group(__DIR__.'/../Routes/web.php');

        $this->loadTranslationsFrom(__DIR__.'/../Resources/lang', 'fedex');

        $this->loadViewsFrom(__DIR__.'/../Resources/views', 'fedex');

        $this->loadPublishableAssets();

        $this->loadMigrationsFrom(__DIR__.'/../Database/Migrations');

        $this->app->register(EventServiceProvider::class);

        $this->app->register(ModuleServiceProvider::class);

        Blade::anonymousComponentPath(__DIR__.'/../Resources/views/components', 'fedex');
    }

    /**
     * Register services.
     *
     * @return void
     */
    public function register()
    {
        $this->registerConfig();
        $this->registerCommands();
    }

    /**
     * Register package config.
     *
     * @return void
     */
    protected function registerConfig()
    {
        $this->mergeConfigFrom(
            dirname(__DIR__).'/Config/carriers.php', 'carriers'
        );

        $this->mergeConfigFrom(
            dirname(__DIR__).'/Config/system.php', 'core'
        );
    }

    /**
     * This method will load all publishables.
     */
    public function loadPublishableAssets(): void
    {
        $this->publishes([
            __DIR__.'/../Resources/views/shop/checkout/onepage/shipping.blade.php' => resource_path('themes/default/views/checkout/onepage/shipping.blade.php'),
        ]);

        $this->publishes([
            __DIR__.'/../Resources/views/shop/customers/account/orders/view.blade.php' => resource_path('themes/default/views/customers/account/orders/view.blade.php'),
        ]);

        $this->publishes([
            __DIR__.'/../Resources/views/admin/sales/shipments/view.blade.php' => resource_path('admin-themes/default/views/sales/shipments/view.blade.php'),
        ]);

        $this->publishes([
            __DIR__.'/../Resources/views/shop/emails/orders/shipped.blade.php' => resource_path('themes/default/views/emails/orders/shipped.blade.php'),
        ]);

        $this->publishes([
            __DIR__.'/../Resources/views/admin/emails/orders/shipped.blade.php' => resource_path('admin-themes/default/views/emails/orders/shipped.blade.php'),
        ]);
    }

    /**
     * Register the commands.
     */
    protected function registerCommands(): void
    {
        if ($this->app->runningInConsole()) {
            $this->commands([
                Install::class,
            ]);
        }
    }
}
