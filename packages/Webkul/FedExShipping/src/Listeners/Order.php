<?php

namespace Webkul\FedExShipping\Listeners;

use Illuminate\Support\Str;
use Webkul\Admin\Listeners\Base;
use Webkul\FedExShipping\Carriers\FedEx as FedExShippingMethod;
use Webkul\Sales\Repositories\ShipmentRepository;

class Order extends Base
{
    /**
     * Create new repository instances.
     *
     * @return void
     */
    public function __construct(
        protected ShipmentRepository $shipmentRepository,
        protected FedExShippingMethod $fedExShippingMethod
    ) {}

    /**
     * Create shipments automatically.
     *
     * @return void
     */
    public function afterCreated(object $order)
    {
        /**
         * Return if order shipping method is not fedex
         */
        if (Str::before($order->shipping_method, '_') != $this->fedExShippingMethod->getMethod()) {
            return;
        }

        $itemsBySource = [];

        foreach ($order->items as $orderItem) {
            $inventorySourceId = $orderItem->additional['inventory_source_id'] ?? null;

            if (! $inventorySourceId || ! $orderItem->qty_ordered) {
                continue;
            }

            $itemsBySource[$inventorySourceId]['source'] = $inventorySourceId;
            $itemsBySource[$inventorySourceId]['items'][$orderItem->id][$inventorySourceId] = $orderItem->qty_ordered;
        }

        foreach ($itemsBySource as $sourceData) {
            $shipmentData = [
                'order_id' => $order->id,
                'shipment' => [
                    'carrier_title' => '',
                    'track_number' => '',
                    'source' => $sourceData['source'],
                    'items' => $sourceData['items'],
                ],
            ];

            try {
                $this->shipmentRepository->create($shipmentData);
            } catch (\Exception $e) {
                \Log::error('Error creating auto shipment for FedEx: '.$e->getMessage());
            }
        }
    }
}
