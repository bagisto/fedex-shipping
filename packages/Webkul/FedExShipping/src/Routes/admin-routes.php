<?php

use Illuminate\Support\Facades\Route;
use Webkul\FedExShipping\Http\Controllers\Admin\FedExShippingController;

/**
 * Admin
 */
Route::group(['middleware' => ['web', 'admin'], 'prefix' => config('app.admin_url').'/shipping-fedex'], function () {
    /**
     * Pickup Order.
     */
    Route::controller(FedExShippingController::class)->prefix('pickup')->group(function () {
        Route::post('order', 'pickUpOrder')->name('admin.shipping_fedex.pickup.order');

        Route::post('cancel', 'cancelPickUpOrder')->name('admin.shipping_fedex.pickup.cancel_order');
    });
});
