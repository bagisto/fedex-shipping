<?php

namespace Webkul\FedExShipping\Listeners;

use Illuminate\Support\Str;
use Webkul\Admin\Listeners\Base;
use Webkul\FedExShipping\Carriers\FedEx as FedExShippingMethod;
use Webkul\FedExShipping\Helpers\FedExShippingHelper;
use Webkul\Sales\Repositories\OrderItemRepository;
use Webkul\Sales\Repositories\OrderRepository;
use Webkul\Sales\Repositories\ShipmentRepository;

class Shipment extends Base
{
    /**
     * Shipment response.
     *
     * @var array
     */
    protected static $shipmentResponse = [];

    /**
     * Create new repository instances.
     *
     * @return void
     */
    public function __construct(
        protected OrderItemRepository $orderItemRepository,
        protected ShipmentRepository $shipmentRepository,
        protected FedExShippingHelper $fedExShippingHelper,
        protected FedExShippingMethod $fedExShippingMethod
    ) {}

    public function beforeCreated($orderIdOrData, $shipmentData = null)
    {
        if (is_array($orderIdOrData) && isset($orderIdOrData['shipment'])) {
            $formData = $orderIdOrData;
        } else {
            $formData = [
                'order_id' => $orderIdOrData,
                'shipment' => $shipmentData,
            ];
        }

        if (empty($formData['shipment']['items'])) {
            return;
        }

        /**
         * Return if order shipment is not fedex shipment
         */
        $orderItem = $this->orderItemRepository->find(array_keys($formData['shipment']['items'])[0]);
        if (Str::before($orderItem?->order?->shipping_method, '_') != $this->fedExShippingMethod->getMethod()) {
            return;
        }

        $formData['shipment']['order_id'] = $formData['order_id'];

        self::$shipmentResponse = [];

        try {
            $response = $this->fedExShippingHelper->createShipmentRequest($formData['shipment']);

            $transactionShipment = $response['output']['transactionShipments'][0];

            self::$shipmentResponse = [
                'trackNumber' => $transactionShipment['masterTrackingNumber'] ?? data_get($transactionShipment, 'pieceResponses.0.trackingNumber'),
                'serviceCategory' => $transactionShipment['serviceCategory'],
                'label' => collect($transactionShipment['pieceResponses'] ?? [])
                    ->map(fn ($piece) => [
                        'url' => data_get($piece, 'packageDocuments.0.url'),
                        'encodedLabel' => data_get($piece, 'packageDocuments.0.encodedLabel'),
                        'contentType' => data_get($piece, 'packageDocuments.0.contentType'),
                    ])->filter(fn ($item) => ! empty($item['url']) || ! empty($item['encodedLabel']))->toArray(),
                'carrierCode' => $transactionShipment['completedShipmentDetail']['carrierCode'],
            ];
        } catch (\Exception $e) {
            $this->fedExShippingHelper->addErrorsLog($e->getMessage());

            throw $e;
        }
    }

    /**
     * Update shipment track number.
     *
     * @return \Exception|void
     */
    public function afterCreated(object $shipment)
    {
        /**
         * Return if order shipment is not fedex shipment
         */
        if (Str::before(app(OrderRepository::class)->find($shipment['order_id'])?->shipping_method, '_')
            != $this->fedExShippingMethod->getMethod()
        ) {
            return;
        }

        try {
            $this->shipmentRepository->where('id', $shipment->id)->update([
                'track_number' => self::$shipmentResponse['trackNumber'] ?? null,
                'carrier_code' => self::$shipmentResponse['carrierCode'] ?? null,
                'carrier_title' => self::$shipmentResponse['serviceCategory'] ?? null,
                'fedex_shipment_labels' => isset(self::$shipmentResponse['label']) ? json_encode(self::$shipmentResponse['label']) : null,
            ]);
        } catch (\Exception $e) {
            $this->fedExShippingHelper->addErrorsLog($e->getMessage());

            throw $e;
        }
    }
}
