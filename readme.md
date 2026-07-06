### 1. Introduction:

Bagisto FedEx Shipping module provides FedEx Shipping method for shipping the product. By using this, you can provide FedEx (Federal Express) shipping. FedEx is widely acknowledged as a world-class company and now it is with the bagisto.

It packs in lots of demanding features that allows your business to scale in no time:

* The admin can enable or disable the FedEx Shipping method.
* The admin can set the FedEx shipping method name that will be shown from the front side.
* The admin can define the allowed methods and weight units.
* The admin can set packaging type and drop off type.
* Add "Create Shipment" feature from admin dashboard.
* Add "Track Shipment" feature from admin dashboard.


### 2. Requirements:

* **Bagisto**: v2.4.4


### 3. Installation:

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


> now execute the project on your specified domain.