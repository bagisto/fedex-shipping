<?php

namespace Webkul\FedExShipping\Repositories;

use Webkul\Core\Eloquent\Repository;

class FedexPickupRepository extends Repository
{
    /**
     * Specify Model class name
     *
     * @return string
     */
    public function model()
    {
        return 'Webkul\FedExShipping\Contracts\FedexPickup';
    }

    public function latestPickUpRequestAfterCancelByShipmentId($shipment_id)
    {
        $pickup = app($this->model())->where('shipment_id', $shipment_id)->orderBy('id', 'desc')->first();

        if ((bool) $pickup
            && $pickup->type == 'request'
        ) {
            return $pickup;
        }
    }
}
