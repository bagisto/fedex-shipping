<?php

namespace Webkul\FedExShipping\Http\Controllers\Admin;

use Illuminate\Http\JsonResponse;
use Webkul\Admin\Http\Controllers\Controller;
use Webkul\FedExShipping\Helpers\FedExShippingHelper;
use Webkul\FedExShipping\Repositories\FedexPickupRepository;
use Webkul\Sales\Repositories\OrderRepository;

class FedExShippingController extends Controller
{
    /**
     * Create a new controller instance.
     *
     * @return void
     */
    public function __construct(
        protected OrderRepository $orderRepository,
        protected FedExShippingHelper $fedExShippingHelper,
        protected FedexPickupRepository $fedexPickupRepository
    ) {}

    public function pickUpOrder(): JsonResponse
    {
        $this->validate(request(), [
            'shipment_id' => 'required|exists:shipments,id',
            'order_id' => 'required|exists:orders,id|exists:shipments,order_id',
            'default_address' => 'required|in:0,1',
            'datetime' => 'required|date_format:Y-m-d H:i:s|after_or_equal:'.date('Y-m-d'),
            'time' => 'required',
            'country' => 'required_if:default_address,0',
            'state' => 'required_if:default_address,0',
            'city' => 'required_if:default_address,0',
            'zip_code' => 'required_if:default_address,0',
            'street_address' => 'required_if:default_address,0',
        ]);

        $response = $this->fedExShippingHelper->pickUpOrder(request()->toArray());

        if ($response === false) {
            return new JsonResponse([
                'message' => trans('fedex::app.admin.sales.shipment.pickup-available-error'),
            ], 404);
        }

        if ($response['error'] ?? false) {
            return new JsonResponse([
                'message' => trans('fedex::app.admin.sales.shipment.pickup-request-error'),
            ], 404);
        }

        $this->fedexPickupRepository->create([
            'shipment_id' => request('shipment_id'),
            'pickup_confirmation_code' => $response['output']['pickupConfirmationCode'],
            'message' => $response['output']['message'] ?? '',
            'additional_details' => json_encode($response),
        ]);

        session()->flash('success', trans('fedex::app.admin.sales.shipment.pickup-request-success'));

        return new JsonResponse([
            'redirect' => route('admin.sales.shipments.index'),
            'status' => 301,
        ]);
    }

    public function cancelPickUpOrder(): JsonResponse
    {

        $this->validate(request(), [
            'shipment_id' => 'required|exists:shipments,id|exists:fedex_pickups,shipment_id',
            'order_id' => 'required|exists:orders,id|exists:shipments,order_id',
        ]);

        $response = $this->fedExShippingHelper->cancelPickUpOrder(request()->toArray());

        if ($response === false) {
            return new JsonResponse([
                'message' => trans('fedex::app.admin.sales.shipment.cancel-pickup-bad-request'),
            ], 400);
        }

        if ($response['error'] ?? false) {
            return new JsonResponse([
                'message' => trans('fedex::app.admin.sales.shipment.cancel-pickup-error'),
            ], 404);
        }

        $this->fedexPickupRepository->create([
            'shipment_id' => request('shipment_id'),
            'pickup_confirmation_code' => $response['output']['pickupConfirmationCode'] ?? '',
            'message' => $response['output']['cancelConfirmationMessage'] ?? '',
            'additional_details' => json_encode($response),
            'type' => 'cancel',
        ]);

        session()->flash('success', trans('fedex::app.admin.sales.shipment.cancel-pickup-success'));

        return new JsonResponse([
            'redirect' => route('admin.sales.shipments.index'),
            'status' => 301,
        ]);
    }
}
