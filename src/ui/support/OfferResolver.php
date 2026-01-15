<?php

declare(strict_types=1);

namespace OCWM\UI\Support;

use OCWM\Ingest\OfferStore;

final class OfferResolver
{
    public function __construct(
        private readonly OfferStore $store
    ) {}

    /**
     * Returns lowest valid offer by price for PDP display.
     */
    public function lowest(string $asin, string $region): ?array
    {
        $offers = $this->store->fetchValid($asin, $region);
        if (empty($offers)) {
            return null;
        }
        // fetchValid already SORTS BY price ASC
        return $offers[0];
    }

    /**
     * For archive grid, we only need minimal tease data.
     */
    public function tease(string $asin, string $region): ?array
    {
        $lowest = $this->lowest($asin, $region);
        if (!$lowest) {
            return null;
        }
        return [
            'price' => (float) $lowest['price'],
            'currency' => $lowest['currency'],
            'retailer' => $lowest['retailer'],
            'url' => $lowest['url'],
            'image' => $lowest['image'],
        ];
    }

    /**
     * Retrieve all offers for PDP tables.
     */
    public function all(string $asin, string $region): array
    {
        return $this->store->fetchValid($asin, $region);
    }
}
