<?php

namespace Webkul\FedExShipping\Carriers;

use Illuminate\Support\Facades\Log;
use Webkul\Checkout\Facades\Cart;
use Webkul\Checkout\Models\CartShippingRate;
use Webkul\FedExShipping\Helpers\FedExShippingHelper;
use Webkul\Shipping\Carriers\AbstractShipping;

class FedEx extends AbstractShipping
{
    /**
     * Shipping method carrier code
     *
     * @var string
     */
    protected $code = 'fedex';

    /**
     * Shipping method code
     *
     * @var string
     */
    protected $method = 'fedex';

    /**
     * Get pounds in 1 kilogram
     *
     * @var float
     */
    const ONE_KG_TO_LBS = 2.20462;

    /**
     * Payment method services
     *
     * @var array
     */
    protected $services = [
        'ELECTRONIC_SIGNATURE_SERVICE' => 'Electronic Signature Service',
        'EUROPE_FIRST_INTERNATIONAL_PRIORITY' => 'Europe First Priority',
        'FEDEX_1_DAY_FREIGHT' => '1 Day Freight',
        'FEDEX_2_DAY' => '2 Day',
        'FEDEX_2_DAY_AM' => '2 Day AM',
        'FEDEX_2_DAY_FREIGHT' => '2 Day Freight',
        'FEDEX_3_DAY_FREIGHT' => '3 Day Freight',
        'FEDEX_EXPRESS_SAVER' => 'Express Saver',
        'FEDEX_FREIGHT' => 'Freight',
        'FEDEX_GROUND' => 'Ground',
        'FEDEX_INTERNATIONAL_CONNECT_PLUS' => 'FedEx International Connect Plus',
        'FEDEX_INTERNATIONAL_PRIORITY' => 'FedEx International Priority',
        'FEDEX_INTERNATIONAL_PRIORITY_EXPRESS' => 'FedEx International Priority Express',
        'FEDEX_NATIONAL_FREIGHT' => 'National Freight',
        'FIRST_OVERNIGHT' => 'First Overnight',
        'GROUND_HOME_DELIVERY' => 'Ground Home Delivery',
        'HOLD_AT_LOCATION' => 'Hold At Location',
        'INTERNATIONAL_ECONOMY' => 'International Economy',
        'INTERNATIONAL_ECONOMY_FREIGHT' => 'International Economy Freight',
        'INTERNATIONAL_FIRST' => 'International First',
        'INTERNATIONAL_GROUND' => 'International Ground',
        'INTERNATIONAL_PRIORITY' => 'International Priority',
        'INTERNATIONAL_PRIORITY_FREIGHT' => 'International Priority Freight',
        'PRIORITY_OVERNIGHT' => 'Priority Overnight',
        'SMART_POST' => 'Smart Post',
        'STANDARD_OVERNIGHT' => 'Standard Overnight',
    ];

    /**
     * Returns rate
     *
     * @return array|bool
     */
    public function calculate()
    {
        try {
            if (! $this->isAvailable()) {
                return false;
            }

            if (empty(core()->getConfigData('sales.carriers.fedex.active'))) {
                return false;
            }

            $cart = Cart::getCart();

            if (! $cart) {
                return false;
            }

            if ($cart->items->count() == 0) {
                return false;
            }

            if (! $cart->shipping_address) {
                return false;
            }

            $fedExHelper = app(FedExShippingHelper::class);
            $allServices = $fedExHelper->ratesRequest();

            if (empty($allServices) || ! is_array($allServices)) {
                return false;
            }

            $shippingMethods = [];
            $cartItemCount = $cart->items->count();

            foreach ($allServices as $key => $fedexServices) {
                if (empty($fedexServices) || ! is_array($fedexServices)) {
                    continue;
                }

                if (count($fedexServices) != $cartItemCount) {
                    continue;
                }

                $totalShippingCost = 0;
                $fedexMethod = ucwords(strtolower(str_replace('_', ' ', $key)));

                foreach ($fedexServices as $fedexRate) {
                    if (! isset($fedexRate['totalNetCharges']) || ! isset($fedexRate['itemQuantity'])) {
                        continue;
                    }

                    $totalShippingCost += $fedexRate['totalNetCharges'] * $fedexRate['itemQuantity'];
                }

                if ($totalShippingCost <= 0) {
                    continue;
                }

                $object = new CartShippingRate;

                $object->carrier = $this->method;
                $object->carrier_title = core()->getConfigData('sales.carriers.fedex.title') ?: 'FedEx';
                $object->method = $this->method.'_'.$key;
                $object->method_title = $fedexMethod;
                $object->method_description = core()->getConfigData('sales.carriers.fedex.title').' - '.$fedexMethod;
                $object->price = core()->convertPrice($totalShippingCost);
                $object->base_price = core()->convertPrice($totalShippingCost);

                $shippingMethods[] = $object;
            }

            if (empty($shippingMethods)) {
                return false;
            }

            return $shippingMethods;

        } catch (\Throwable $e) {
            Log::error('FedEx calculate error: '.$e->getMessage());

            return false;
        }
    }

    /**
     * Checks if payment method is available
     *
     * @return bool
     */
    public function isAvailable()
    {
        try {
            $isActive = core()->getConfigData('sales.carriers.fedex.active');
            $accountId = core()->getConfigData('sales.carriers.fedex.account_id');
            $clientId = core()->getConfigData('sales.carriers.fedex.client_id');
            $clientSecret = core()->getConfigData('sales.carriers.fedex.client_secret');

            if ($isActive && empty($accountId)) {
                return false;
            }

            if ($isActive && empty($clientId)) {
                return false;
            }

            if ($isActive && empty($clientSecret)) {
                return false;
            }

            return (bool) $isActive;
        } catch (\Throwable $e) {
            Log::error('FedEx isAvailable error: '.$e->getMessage());

            return false;
        }
    }

    /**
     * Return shipping method code.
     *
     * @return string
     */
    public function getMethod()
    {
        return $this->method;
    }

    /**
     * Return all services for making dropdown
     *
     * @return array
     */
    public static function dropdownServices()
    {
        $dropdownServices = [];

        foreach (self::$services as $serviceCode => $serviceName) {
            $dropdownServices[] = [
                'title' => trans('fedex::app.admin.'.str_replace(' ', '-', $serviceName)),
                'value' => $serviceCode,
            ];
        }

        return $dropdownServices;
    }

    /**
     * Return track url.
     *
     * @param  int|string  $trackId
     */
    public function returnTrackUrl($trackId): string
    {
        return 'https://www.fedex.com/wtrk/track/?trknbr='.urlencode($trackId);
    }
}
