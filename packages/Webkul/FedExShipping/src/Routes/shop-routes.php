<?php

use Illuminate\Support\Facades\Route;

/**
 * Shop
 */
Route::group(['middleware' => ['web', 'locale', 'theme', 'currency', 'customer'], 'prefix' => config('app.admin_url').'/shipping/fedex'], function () {

});