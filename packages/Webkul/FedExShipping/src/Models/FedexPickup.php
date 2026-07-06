<?php

namespace Webkul\FedExShipping\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Webkul\FedExShipping\Contracts\FedexPickup as FedexPickupContract;
use Webkul\Sales\Models\ShipmentProxy;

class FedexPickup extends Model implements FedexPickupContract
{
    /**
     * The attributes that are mass assignable.
     *
     * @var array
     */
    protected $fillable = [
        'shipment_id',
        'pickup_confirmation_code',
        'message',
        'additional_details',
        'type',
    ];

    /**
     * Get the shipment items record associated with the shipment.
     */
    public function shipment(): HasOne
    {
        return $this->hasOne(ShipmentProxy::modelClass(), 'id', 'shipment_id');
    }
}
