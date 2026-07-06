<?php

namespace Webkul\FedExShipping\Helpers;

use Carbon\Carbon;
use GuzzleHttp\Client;
use Illuminate\Support\Facades\Log;
use Webkul\Checkout\Facades\Cart;
use Webkul\Core\Repositories\ChannelRepository as Channel;
use Webkul\FedExShipping\Carriers\FedEx as FedExShippingMethod;
use Webkul\FedExShipping\Repositories\FedexPickupRepository;
use Webkul\FedExShipping\Repositories\FedExRepository;
use Webkul\Inventory\Repositories\InventorySourceRepository;
use Webkul\Sales\Repositories\OrderItemRepository;
use Webkul\Sales\Repositories\OrderRepository;
use Webkul\Sales\Repositories\ShipmentRepository;

class FedExShippingHelper
{
    /**
     * Create a new instance.
     */
    public function __construct(
        protected Channel $channel,
        protected OrderRepository $orderRepository,
        protected OrderItemRepository $orderItemRepository,
        protected ShipmentRepository $shipmentRepository,
        protected FedExRepository $fedexRepository,
        protected FedExShippingMethod $fedExShippingMethod,
        protected FedexPickupRepository $fedexPickupRepository,
        protected InventorySourceRepository $inventorySourceRepository,
    ) {}

    public function resolveInventorySourceForCartItem(object $cartItem): ?object
    {
        $channel = $this->channel->findOneWhere(['code' => core()->getCurrentChannelCode()]);
        $channelInventorySources = $channel->inventory_sources()->where('status', 1)->orderBy('priority', 'ASC')->get();

        $productToEvaluate = $cartItem->product;
        if ($cartItem->product->getTypeInstance()->isComposite() && $cartItem->children->count()) {
            $productToEvaluate = $cartItem->children->first()->product;
        }

        foreach ($channelInventorySources as $inventorySource) {
            $qty = $productToEvaluate->inventories()->where('inventory_source_id', $inventorySource->id)->sum('qty');
            if ($qty > 0) {
                return $inventorySource;
            }
        }

        return $channelInventorySources->first();
    }

    /**
     * Create rates request.
     *
     * @return array|bool
     */
    public function ratesRequest()
    {
        $allServices = [];

        $cart = Cart::getCart();

        if (empty($cart->shipping_address->state)
            || empty($cart->shipping_address->country)
            || empty($cart->shipping_address->postcode)
        ) {
            return false;
        }

        $itemsBySource = [];

        foreach ($cart->items as $cartProduct) {
            if (! $cartProduct->product->getTypeInstance()->isStockable()) {
                continue;
            }

            $inventorySource = $this->resolveInventorySourceForCartItem($cartProduct);

            $additional = $cartProduct->additional;
            $additional['inventory_source_id'] = $inventorySource->id;
            $cartProduct->additional = $additional;
            $cartProduct->save();

            $itemsBySource[$inventorySource->id]['source'] = $inventorySource;
            $itemsBySource[$inventorySource->id]['items'][] = $cartProduct;
        }

        foreach ($itemsBySource as $sourceData) {
            $inventorySource = $sourceData['source'];

            foreach ($sourceData['items'] as $cartProduct) {
                try {
                    $response = $this->createRatesRequest($cartProduct, $cart->shipping_address, $inventorySource);

                    if (isset($response['output']['rateReplyDetails']) && is_array($response['output']['rateReplyDetails'])) {
                        $allServices = $this->fedexRepository->optimizeRateRepliesResources($response['output']['rateReplyDetails'], $cartProduct, $allServices);
                    }
                } catch (\Throwable $e) {
                    $this->addErrorsLog($e->getMessage());
                }
            }
        }

        return $allServices;
    }

    /**
     * Create rates request.
     */
    public function createRatesRequest(object $cartProduct, object $customerAddress, object $inventorySource): array
    {
        $attributes = $this->fedexRepository->getCartItemAttributes($cartProduct);

        $ratesRequest = [
            'accountNumber' => [
                'value' => core()->getConfigData('sales.carriers.fedex.account_id'),
            ],

            'requestedShipment' => [
                'preferredCurrency' => $cartProduct->cart->base_currency_code,
                'totalPackageCount' => '1',
                'packagingType' => core()->getConfigData('sales.carriers.fedex.packaging_type'),
                'pickupType' => core()->getConfigData('sales.carriers.fedex.dropoff_type'),
                'shipDateStamp' => date('Y-m-d'),

                'rateRequestType' => [
                    'LIST',
                ],

                'shippingChargesPayment' => [
                    'paymentType' => 'SENDER',
                    'payor' => [
                        'responsibleParty' => [
                            'accountNumber' => [
                                'value' => core()->getConfigData('sales.carriers.fedex.account_id'),
                            ],
                        ],
                    ],
                ],

                'shipper' => [
                    'address' => $this->shipperAddress($inventorySource),
                ],

                'recipient' => [
                    'address' => $this->recipientAddress($customerAddress->toArray()),
                ],

                'requestedPackageLineItems' => [
                    [
                        'groupPackageCount' => 1,

                        'weight' => [
                            'units' => core()->getConfigData('sales.carriers.fedex.weight_unit'),
                            'value' => $this->convertWeight($cartProduct->weight),
                        ],

                        'dimensions' => [
                            'height' => empty($attributes['height']) ? core()->getConfigData('sales.carriers.fedex.box_dimensions_height') : $attributes['height'],
                            'length' => empty($attributes['length']) ? core()->getConfigData('sales.carriers.fedex.box_dimensions_length') : $attributes['length'],
                            'units' => strtoupper(core()->getConfigData('sales.carriers.fedex.length_class')),
                            'width' => empty($attributes['width']) ? core()->getConfigData('sales.carriers.fedex.box_dimensions_width') : $attributes['width'],
                        ],

                        'declaredValue' => [
                            'amount' => $cartProduct->base_price,
                            'currency' => $cartProduct->cart->base_currency_code,
                        ],
                    ],
                ],
            ],
        ];

        // for international shipment.
        if ($customerAddress->country != $inventorySource->country) {
            $internationalRequestData = [
                'requestedShipment' => [
                    'totalWeight' => $this->convertWeight($cartProduct->weight),
                ],
            ];
        }

        $ratesRequest = array_merge_recursive($ratesRequest, $internationalRequestData ?? []);

        try {
            return $this->callApi('rate/v1/rates/quotes', $ratesRequest, 'POST');
        } catch (\Throwable $e) {
            $strippedRequest = $this->stripToVirtualSafeRequest($ratesRequest);

            return $this->callApi('rate/v1/rates/quotes', $strippedRequest, 'POST');
        }
    }

    /**
     * Strips payload for virtual test accounts that reject full requests.
     */
    public function stripToVirtualSafeRequest(array $request): array
    {
        // For sandbox virtual accounts, we must send a highly stripped down request,
        // otherwise we get ACCOUNT.NUMBER.MISMATCH errors.
        return [
            'accountNumber' => [
                'value' => $request['accountNumber']['value'] ?? core()->getConfigData('sales.carriers.fedex.account_id'),
            ],
            'requestedShipment' => [
                'pickupType' => $request['requestedShipment']['pickupType'] ?? 'DROPOFF_AT_FEDEX_LOCATION',
                'rateRequestType' => ['LIST'],
                'shipper' => [
                    'address' => [
                        'countryCode' => $request['requestedShipment']['shipper']['address']['countryCode'] ?? '',
                        'postalCode' => $request['requestedShipment']['shipper']['address']['postalCode'] ?? '',
                    ],
                ],
                'recipient' => [
                    'address' => [
                        'countryCode' => $request['requestedShipment']['recipient']['address']['countryCode'] ?? '',
                        'postalCode' => $request['requestedShipment']['recipient']['address']['postalCode'] ?? '',
                    ],
                ],
                'requestedPackageLineItems' => [
                    [
                        'weight' => [
                            'units' => $request['requestedShipment']['requestedPackageLineItems'][0]['weight']['units'] ?? 'LB',
                            'value' => $request['requestedShipment']['requestedPackageLineItems'][0]['weight']['value'] ?? 1.0,
                        ],
                    ],
                ],
            ],
        ];
    }

    /**
     * Create shipment request.
     *
     * @return array
     */
    public function createShipmentRequest(array $data)
    {
        $orderId = request('order_id') ?? $data['order_id'];
        $order = app(OrderRepository::class)->find($orderId);

        $defaultChannel = $this->channel->findOneWhere(['code' => core()->getCurrentChannelCode()]);

        $shippingAddress = $order->shipping_address;

        $inventorySource = $this->inventorySourceRepository->find($data['source']);

        $customsValues = $unitPrice = $totalWeight = $itemsQty = 0;

        foreach ($data['items'] as $itemId => $inventorySourceData) {
            $qty = $inventorySourceData[$data['source']];

            if (! $qty) {
                continue;
            }

            $orderItem = $this->orderItemRepository->find($itemId);

            $itemsQty += $qty;

            $totalWeight += $this->convertWeight($orderItem->weight) * $qty;

            $unitPrice += $orderItem->price;

            $customsValues += $orderItem->base_total;



            $commodities[] = [
                'countryOfManufacture' => $inventorySource->country,
                'description' => $orderItem->name,
                'quantity' => $qty,
                'quantityUnits' => core()->getConfigData('sales.carriers.fedex.weight_unit'),

                'unitPrice' => [
                    'amount' => $orderItem->price,
                    'currency' => $order->order_currency_code,
                ],

                'customsValue' => [
                    'amount' => $orderItem->base_total,
                    'currency' => $order->order_currency_code,
                ],

                'weight' => [
                    'units' => core()->getConfigData('sales.carriers.fedex.weight_unit'),
                    'value' => $this->convertWeight($orderItem->weight),
                ],
            ];
        }

        $requestedPackageLineItems = [
            [
                'groupPackageCount' => 1,
                'weight' => [
                    'units' => core()->getConfigData('sales.carriers.fedex.weight_unit'),
                    'value' => max($totalWeight, 0.1),
                ],
            ]
        ];

        $serviceType = str_replace($this->fedExShippingMethod->getMethod().'_', '', $order->shipping_method);
        $isResidential = $shippingAddress->country == core()->getConfigData('sales.shipping.origin.country');
        if ($serviceType == 'FEDEX_GROUND' && $isResidential) {
            $serviceType = 'GROUND_HOME_DELIVERY';
        } elseif ($serviceType == 'GROUND_HOME_DELIVERY' && ! $isResidential) {
            $serviceType = 'FEDEX_GROUND';
        }

        $requestParam = [
            'labelResponseOptions' => 'LABEL',

            'requestedShipment' => [
                'blockInsightVisibility' => false,
                'packagingType' => core()->getConfigData('sales.carriers.fedex.packaging_type'),
                'pickupType' => core()->getConfigData('sales.carriers.fedex.dropoff_type'),
                'preferredCurrency' => $order->order_currency_code,
                'requestedPackageLineItems' => $requestedPackageLineItems,
                'serviceType' => $serviceType,
                'shipDatestamp' => date('Y-m-d'),
                'totalPackageCount' => 1,
                'totalWeight' => $totalWeight,

                'totalDeclaredValue' => [
                    'amount' => $customsValues,
                    'currency' => $order->order_currency_code,
                ],

                'labelSpecification' => [
                    'imageType' => 'PDF',
                    'labelStockType' => 'PAPER_85X11_TOP_HALF_LABEL',
                ],

                'shipper' => [
                    'address' => $this->shipperAddress($inventorySource),

                    'contact' => [
                        'companyName' => $defaultChannel->name,
                        'emailAddress' => $inventorySource->contact_email,
                        'personName' => $inventorySource->contact_name,
                        'phoneExtension' => '',
                        'phoneNumber' => $inventorySource->contact_number,
                    ],
                ],

                'recipients' => [
                    [
                        'address' => $this->recipientAddress($shippingAddress->toArray()),

                        'contact' => [
                            'companyName' => $shippingAddress['company_name'],
                            'emailAddress' => $shippingAddress['email'],
                            'personName' => $shippingAddress['first_name'].' '.$shippingAddress['last_name'],
                            'phoneNumber' => $shippingAddress['phone'],
                        ],
                    ],
                ],

                'shippingChargesPayment' => [
                    'paymentType' => 'SENDER',
                ],

            ],

            'accountNumber' => [
                'value' => core()->getConfigData('sales.carriers.fedex.account_id'),
            ],
        ];

        // for international shipment.
        if ($shippingAddress->country != $inventorySource->country) {
            $requestParam['requestedShipment']['customsClearanceDetail'] = [
                'isDocumentOnly' => false,
                'commodities' => $commodities,

                'dutiesPayment' => [
                    'paymentType' => 'SENDER',
                ],
            ];

            $requestParam['requestedShipment']['shippingDocumentSpecification'] = [
                'shippingDocumentTypes' => [
                    'COMMERCIAL_INVOICE',
                ],

                'commercialInvoiceDetail' => [
                    'documentFormat' => [
                        'docType' => 'PDF',
                        'stockType' => 'PAPER_LETTER',
                    ],
                ],
            ];
        }

        return $this->callApi('ship/v1/shipments', $requestParam, 'POST', [
            'X-locale' => 'en_US',
        ]);
    }

    /**
     * Check pickup available or not.
     */
    public function isPickUpAvailableOnLocation(array $pickUpRequest, array $serverConfig, object $shipment): bool
    {
        $pickUpAvailableCheckRequest = [
            'countryRelationship' => $shipment->order->shipping_address->country == $serverConfig['countryCode'] ? 'DOMESTIC' : 'INTERNATIONAL',
            'customerCloseTime' => Carbon::parse($pickUpRequest['time'])->format('H:i:s'),
            'dispatchDate' => Carbon::parse($pickUpRequest['datetime'])->format('Y-m-d'),
            'packageReadyTime' => Carbon::parse($pickUpRequest['datetime'])->format('H:i:s'),

            'carriers' => [
                $shipment->carrier_code,
            ],

            'pickupAddress' => [
                'city' => $serverConfig['city'],
                'countryCode' => $serverConfig['countryCode'],
                'postalCode' => $serverConfig['postalCode'],
            ],

            'pickupRequestType' => [
                Carbon::parse($pickUpRequest['datetime'])->isToday() ? 'SAME_DAY' : 'FUTURE_DAY',
            ],
        ];

        try {
            $response = $this->callApi(
                permalink: 'pickup/v1/pickups/availabilities',
                data: $pickUpAvailableCheckRequest,
                method: 'POST'
            );
        } catch (\Exception $e) {
            $this->addErrorsLog($e->getMessage());

            return false;
        }

        foreach ($response['output']['options'] ?? [] as $option) {
            if (! empty($option['available'])) {
                return true;
            }
        }

        return false;
    }

    /**
     * Pickup order.
     */
    public function pickUpOrder(array $pickUpRequest): bool|array|object
    {
        $shipment = $this->shipmentRepository->find($pickUpRequest['shipment_id']);

        $inventorySource = $shipment->inventory_source;

        $serverConfig = [
            'postalCode' => $pickUpRequest['default_address'] ? $inventorySource->postcode : $pickUpRequest['zip_code'],
            'countryCode' => $pickUpRequest['default_address'] ? $inventorySource->country : $pickUpRequest['country'],
            'stateCode' => $pickUpRequest['default_address'] ? $inventorySource->state : $pickUpRequest['state'],
            'city' => $pickUpRequest['default_address'] ? $inventorySource->city : $pickUpRequest['city'],
            'address' => $pickUpRequest['default_address'] ? $inventorySource->street : $pickUpRequest['street_address'],
            'buildingType' => core()->getConfigData('sales.carriers.fedex.pickup_building_type'),
            'pickUpPackageLocation' => core()->getConfigData('sales.carriers.fedex.pickup_package_location'),
            'accountNumber' => core()->getConfigData('sales.carriers.fedex.account_id'),
            'companyName' => $inventorySource->name,
            'contact' => $inventorySource->contact_number,
            'shipperName' => $inventorySource->contact_name,
            'phoneExtension' => '',
            'deliveryInstructions' => core()->getConfigData('sales.carriers.fedex.delivery_instructions'),
        ];

        if (! $this->isPickUpAvailableOnLocation($pickUpRequest, $serverConfig, $shipment)) {
            return false;
        }

        $pickUpData = [
            'carrierCode' => $shipment->carrier_code,
            'countryRelationships' => $shipment->order->shipping_address->country == $serverConfig['countryCode'] ? 'DOMESTIC' : 'INTERNATIONAL',
            'remarks' => $pickUpRequest['remarks'] ?? '',
            'trackingNumber' => $shipment->track_number,

            'associatedAccountNumber' => [
                'value' => $serverConfig['accountNumber'],
            ],

            'originDetail' => [
                'buildingPart' => $serverConfig['buildingType'],
                'customerCloseTime' => Carbon::parse($pickUpRequest['time'])->format('H:i:s'),
                'packageLocation' => $serverConfig['pickUpPackageLocation'],
                'pickupAddressType' => $pickUpRequest['default_address'] ? 'SHIPPER' : 'OTHER',
                'pickupDateType' => Carbon::parse($pickUpRequest['datetime'])->isToday() ? 'SAME_DAY' : 'FUTURE_DAY',
                'readyDateTimestamp' => Carbon::parse($pickUpRequest['datetime'])->toIso8601String(),

                'pickupLocation' => [
                    'accountNumber' => [
                        'value' => $serverConfig['accountNumber'],
                    ],
                    'deliveryInstructions' => $serverConfig['deliveryInstructions'],

                    'address' => [
                        'city' => $serverConfig['city'],
                        'countryCode' => $serverConfig['countryCode'],
                        'postalCode' => $serverConfig['postalCode'],
                        'stateOrProvinceCode' => $serverConfig['stateCode'],

                        'streetLines' => [
                            $serverConfig['address'],
                        ],
                    ],

                    'contact' => [
                        'companyName' => $serverConfig['companyName'],
                        'personName' => $serverConfig['shipperName'],
                        'phoneExtension' => $serverConfig['phoneExtension'],
                        'phoneNumber' => $serverConfig['contact'],
                    ],
                ],
            ],
        ];

        try {
            $response = $this->callApi(
                permalink: 'pickup/v1/pickups',
                data: $pickUpData,
                method: 'POST'
            );

            /**
             * Persist the scheduled dispatch date and time so the cancel request can send the
             * exact same date, and the shipment view can display the pickup time.
             * FedEx matches a dispatch on pickupConfirmationCode + scheduledDate,
             * and a mismatched date results in a `NO.DISPATCH.FOUND` error.
             */
            $response['scheduledDate'] = Carbon::parse($pickUpRequest['datetime'])->toDateString();
            $response['scheduledTime'] = Carbon::parse($pickUpRequest['time'])->format('h:i A');

            return $response;
        } catch (\Exception $e) {
            $this->addErrorsLog($e->getMessage());

            return [
                'message' => $e->getMessage(),
                'error' => true,
            ];
        }
    }

    /**
     * Cancel Pickup Request.
     */
    public function cancelPickUpOrder(array $cancelPickUpRequest): bool|array|object
    {
        $pickUp = $this->fedexPickupRepository->latestPickUpRequestAfterCancelByShipmentId($cancelPickUpRequest['shipment_id']);

        if (! (bool) $pickUp) {
            return false;
        }

        $additionalDetails = json_decode($pickUp->additional_details, true);

        try {
            return $this->callApi(
                permalink: 'pickup/v1/pickups/cancel',
                data: [
                    'associatedAccountNumber' => [
                        'value' => core()->getConfigData('sales.carriers.fedex.account_id'),
                    ],
                    'pickupConfirmationCode' => $pickUp?->pickup_confirmation_code,
                    'remarks' => $cancelPickUpRequest['remarks'] ?? '',
                    'carrierCode' => $pickUp?->shipment?->carrier_code,
                    'scheduledDate' => $additionalDetails['scheduledDate'] ?? now()->toDateString(),
                    'location' => $additionalDetails['output']['location'] ?? null,
                ],
                method: 'PUT'
            );
        } catch (\Exception $e) {
            $this->addErrorsLog($e->getMessage());

            return [
                'message' => $e->getMessage(),
                'error' => true,
            ];
        }
    }

    /**
     * Create shipment tracking request.
     *
     * @return array|Exception
     */
    public function shipmentTrackingRequest(int $tracking_number)
    {
        try {
            $request = new Client([
                'headers' => [
                    'Content-Type' => 'application/json',
                    'Authorization' => 'Bearer '.$this->getShipmentTrackingAuthorizationToken(),
                    'X-locale' => 'en_US',
                ],
            ]);

            $result = $request->request('POST', $this->fedexRepository->getShippingModeUrl('track/v1/trackingnumbers'), [
                'body' => json_encode([
                    'includeDetailedScans' => false,
                    'trackingInfo' => [
                        [
                            'trackingNumberInfo' => [
                                'trackingNumber' => $tracking_number,
                            ],
                        ],
                    ],
                ]),
            ]);

            return json_decode($result->getBody()->getContents(), true);
        } catch (\Exception $e) {
            $this->addErrorsLog($e->getMessage());

            throw $e;
        }
    }

    public function callApi(string $permalink, array $data = [], string $method = 'GET', array $headers = [])
    {
        $request = new Client([
            'headers' => array_merge([
                'Authorization' => 'Bearer '.$this->getAuthorizationToken(),
                'Content-Type' => 'application/json',
            ], $headers),
        ]);

        $result = $request->request($method, $this->fedexRepository->getShippingModeUrl($permalink), [
            'body' => json_encode($data),
        ]);

        return json_decode($result->getBody()->getContents(), true);
    }

    /**
     * Get Authorization Token
     *
     * @return string|bool
     */
    public function getAuthorizationToken()
    {
        $accessToken = false;

        $headers = [
            'Content-Type' => 'application/x-www-form-urlencoded',
        ];

        $request = new Client([
            'headers' => $headers,
        ]);

        $result = $request->request('POST', $this->fedexRepository->getShippingModeUrl('oauth/token'), [
            'body' => 'grant_type=client_credentials&client_id='.core()->getConfigData('sales.carriers.fedex.client_id').'&client_secret='.core()->getConfigData('sales.carriers.fedex.client_secret'),
        ]);

        $response = json_decode($result->getBody()->getContents(), true);

        if (isset($response['access_token'])) {
            $accessToken = $response['access_token'];
        }

        return $accessToken;
    }

    /**
     * Get Authorization Token
     *
     * @return string|Exception
     */
    public function getShipmentTrackingAuthorizationToken()
    {
        $request = new Client([
            'headers' => [
                'Content-Type' => 'application/x-www-form-urlencoded',
            ],
        ]);

        try {
            $result = $request->request('POST', $this->fedexRepository->getShippingModeUrl('oauth/token'), [
                'body' => 'grant_type=client_credentials&client_id='.core()->getConfigData('sales.carriers.fedex.track_client_id').'&client_secret='.core()->getConfigData('sales.carriers.fedex.track_client_secret'),
            ]);

            return json_decode($result->getBody()->getContents(), true)['access_token'];
        } catch (\Exception $e) {
            throw $e;
        }
    }

    /**
     * get converted weight
     */
    public function convertWeight($weight): float
    {
        $fedexWeightUnit = strtoupper(core()->getConfigData('sales.carriers.fedex.weight_unit'));

        $coreWeightUnit = strtoupper(core()->getConfigData('general.general.locale_options.weight_unit')) == 'KGS'
            ? 'KG'
            : 'LB';

        if ($coreWeightUnit == 'LB') {
            // Convert weight to kg, if fedex weight unit is KG
            $convertedWeight = $fedexWeightUnit == 'LB' ? $weight : $weight / $this->fedExShippingMethod::ONE_KG_TO_LBS;

        } else {
            // Convert weight to LB, if fedex weight unit is LB (pounds)
            $convertedWeight = $fedexWeightUnit == 'KG' ? $weight : $weight * $this->fedExShippingMethod::ONE_KG_TO_LBS;
        }

        return round($convertedWeight, 1);
    }

    /**
     * Add errors in log file
     */
    public function addErrorsLog(string $errors): bool
    {
        Log::error('shipping', [
            $errors,
        ]);

        return true;
    }

    /**
     * Return recipient address
     */
    public function recipientAddress(array $recipientAddress): array
    {
        $address = [
            'city' => $recipientAddress['city'],
            'postalCode' => $recipientAddress['postcode'],
            'countryCode' => $recipientAddress['country'],
            'residential' => $recipientAddress['country'] == core()->getConfigData('sales.shipping.origin.country'),

            'streetLines' => [
                $recipientAddress['address'],
            ],
        ];

        if (! empty($recipientAddress['state'])) {
            $address['stateOrProvinceCode'] = $recipientAddress['state'];
        }

        return $address;
    }

    /**
     * Return shipper address
     */
    public function shipperAddress(object $inventorySource): array
    {
        $address = [
            'countryCode' => $inventorySource->country,
            'postalCode' => $inventorySource->postcode,
            'residential' => false,
            'city' => $inventorySource->city,

            'streetLines' => [
                $inventorySource->street,
            ],
        ];

        $state = $inventorySource->state;

        if (! empty($state)) {
            $address['stateOrProvinceCode'] = $state;
        }

        return $address;
    }
}
