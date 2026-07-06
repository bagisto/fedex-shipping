<?php

namespace Webkul\FedExShipping\Listeners;

use Webkul\Attribute\Repositories\AttributeRepository;
use Webkul\FedExShipping\Helpers\FedExShippingHelper;

class Configuration
{
    /**
     * Create new repository instances.
     */
    public function __construct(
        protected AttributeRepository $attributeRepository,
        protected FedExShippingHelper $fedExShippingHelper
    ) {}

    /**
     * Change attribute requirements on active / inactive Fedex Shipping Method.
     *
     * @return \Exception
     */
    public function afterUpdate()
    {
        try {
            $this->attributeRepository->whereIn('code', [
                'length',
                'width',
                'height',
            ])->update([
                'is_required' => request('sales.carriers.fedex.active') ?? 0,
            ]);
        } catch (\Exception $e) {
            $this->fedExShippingHelper->addErrorsLog($e->getMessage());
        }
    }
}
