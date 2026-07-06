<?php

namespace Webkul\FedExShipping\Repositories;

class FedExRepository
{
    /**
     * Optimize rate replies resources.
     */
    public function optimizeRateRepliesResources(array $rateReplies, object $cartProduct, array $cartProductServices)
    {
        foreach ($rateReplies as $rate) {
            if (
                empty($rate['serviceType'])
                || ! in_array($rate['serviceType'], $this->allConfigurationServices())
            ) {
                continue;
            }

            $cartProductServices[(string) $rate['serviceType']][] = [
                'totalBaseCharges' => $rate['ratedShipmentDetails'][0]['totalBaseCharge'],
                'totalNetCharges' => $rate['ratedShipmentDetails'][0]['totalNetCharge'],
                'itemQuantity' => $cartProduct->quantity,
            ];
        }

        return $cartProductServices;
    }

    /**
     * Get url according fedex shipping mode
     */
    public function getShippingModeUrl(string $permalink): string
    {
        if (! empty(core()->getConfigData('sales.carriers.fedex.sandbox_mode'))) {
            return 'https://apis-sandbox.fedex.com/'.$permalink;
        }

        return 'https://apis.fedex.com/'.$permalink;
    }

    /**
     * Get all services.
     */
    public function allConfigurationServices(): array
    {
        $services = core()->getConfigData('sales.carriers.fedex.services');
        $additionalServices = core()->getConfigData('sales.carriers.fedex.additional_services');

        $parsedServices = $services ? explode(',', $services) : [];
        $parsedAdditional = $additionalServices ? explode(',', $additionalServices) : [];

        return array_values(array_unique(array_filter(
            array_merge($parsedServices, $parsedAdditional),
            fn ($s) => trim($s) !== ''
        )));
    }

    /**
     * Get cart item's attributes.
     */
    public function getCartItemAttributes(object $cartItem): array
    {
        return $cartItem->product->attribute_values->mapWithKeys(function ($productAttributeValue) {
            return [
                $productAttributeValue->attribute->code => $productAttributeValue->text_value,
            ];
        })
            ->toArray();
    }
}
