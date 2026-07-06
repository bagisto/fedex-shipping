# AGENTS.md

Guidance for AI coding agents working on the `Webkul/FedExShipping` package. Keep changes idiomatic to Bagisto, avoid exposing secrets, and follow the project's conventions.

## What this package is

An integration module that adds FedEx-specific shipping functionality to a Bagisto store. It implements carrier logic, pickup scheduling, and admin configuration for FedEx shipments and pickup points. The package expects to be installed into `packages/Webkul/FedExShipping/` on top of an existing Bagisto install.

Stack:

- **PHP 8.3+**, **Laravel 12**
- No frontend bundle required by default (server-side logic + Blade views).
- Uses Bagisto's repository patterns and service providers.
- Playwright e2e tests are provided under `tests/e2e-pw/`.

## Directory tour

```
packages/Webkul/FedExShipping/
├── composer.json
├── src/
│   ├── Carriers/
│   │   └── FedEx.php                 # Carrier implementation used by Bagisto's shipping layer
│   ├── Config/
│   │   ├── carriers.php
│   │   └── system.php                # Admin config fields
│   ├── Console/Commands/
│   │   └── Install.php               # Publish assets / views
│   ├── Contracts/
│   │   └── FedexPickup.php           # Interfaces for pickup handling
│   ├── Database/Migrations/
│   │   └── 2024_05_10_173243_create_fedex_pickups_table.php
│   ├── Helpers/
│   │   └── FedExShippingHelper.php
│   ├── Http/Controllers/Admin/
│   │   └── FedExShippingController.php
│   ├── Listeners/
│   │   ├── Configuration.php
│   │   └── Shipment.php
│   ├── Models/
│   │   ├── FedexPickup.php
│   │   └── FedexPickupProxy.php
│   ├── Providers/
│   │   ├── EventServiceProvider.php
│   │   ├── FedExShippingServiceProvider.php
│   │   └── ModuleServiceProvider.php
│   ├── Repositories/
│   │   ├── FedexPickupRepository.php
│   │   └── FedExRepository.php
│   └── Resources/
│       ├── lang/                      # 22 locale folders
│       └── views/                     # admin + shop views
└── tests/
    └── e2e-pw/                       # Playwright E2E tests and fixtures
```

## Installation:

1. Merge the `FedExShipping` folder into the Bagisto project root.

2. Add the package namespace to `composer.json` under `autoload.psr-4`:

~~~json
"Webkul\\FedExShipping\\": "packages/Webkul/FedExShipping/src"
~~~

3. Run composer dump-autoload:

~~~bash
composer dump-autoload
~~~

4. Register the Service Provider

Open the `bootstrap/providers.php` file and register the FedEx Shipping service provider.

First, import the service provider at the top of the file:

```php
use Webkul\FedExShipping\Providers\FedExShippingServiceProvider;
```

Then, add the service provider to the providers array:

```php
return [
    // ...

    FedExShippingServiceProvider::class,
];
```

5. Run the package install command:

~~~bash
php artisan fedexshipping:install
~~~
Do NOT commit API keys or credentials to the repository. Prefer environment variables and Bagisto's config storage.

## Core patterns to follow

- Reuse Bagisto repositories and service containers rather than instantiating models directly.
- Keep carrier logic in `src/Carriers/FedEx.php` and surface only simple DTOs to controllers.
- Validate and sanitize any third-party responses before storing or rendering data.
- Place admin configuration in `src/Config/system.php` and read it via `core()->getConfigData(...)`.

## Security and secrets

- Never store FedEx credentials in code or checked-in config files. Use `.env` and `config/services.php` or the admin configuration UI.
- Limit logs that contain full shipment payloads; mask API keys and personal data.

## Landmines to avoid

- Do not commit API credentials or certificates. If the integration requires certificates, document how to provision them outside the repo.
- Handle rate limits and transient FedEx API errors gracefully — retry with backoff and surface meaningful admin notices.
- Avoid exposing raw carrier responses in Blade templates; escape all values.

## Common change patterns

- Adding admin config: add fields to `src/Config/system.php`, add translation keys under `Resources/lang/*/app.php`, then run `php artisan bagisto:translations:check`.
- Adding pickup fields: migrate the `fedex_pickups` table in `src/Database/Migrations`, update `FedexPickup` model and repository.
- Adding behaviour: add listeners in `src/Providers/EventServiceProvider.php` and ensure tests cover the flow.

## Testing

- Playwright e2e tests live in `tests/e2e-pw/`. They require a running Bagisto instance and seeded DB.

```bash
# Run Playwright e2e
cd packages/Webkul/FedExShipping/tests/e2e-pw
npm install
npx playwright install --with-deps chromium
npx playwright test
```

## When in doubt

- Check the repository-level `CLAUDE.md` or project conventions for Bagisto.
- Review `packages/Webkul/Shop` examples for patterns on carriers and checkout integration.

