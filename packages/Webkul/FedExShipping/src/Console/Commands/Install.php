<?php

namespace Webkul\FedExShipping\Console\Commands;

use Illuminate\Console\Command;
use Webkul\FedExShipping\Providers\FedExShippingServiceProvider;

class Install extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'fedexshipping:install';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Installs and configures the FedEx Shipping package.';

    /**
     * Execute the console command.
     */
    public function handle()
    {
        $this->info('Installing FedEx Shipping package...');

        $this->call('migrate', [
            '--path' => 'packages/Webkul/FedExShipping/src/Database/Migrations',
        ]);

        $this->call('vendor:publish', [
            '--provider' => FedExShippingServiceProvider::class,
            '--force' => true,
        ]);

        $this->call('optimize:clear');

        $this->components->info('🎉 FedEx Shipping package installed successfully!');
    }
}
