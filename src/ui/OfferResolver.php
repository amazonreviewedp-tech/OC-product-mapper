<?php

declare(strict_types=1);

namespace OCWM\UI;

use OCWM\Ingest\OfferStore;

/**
 * OfferResolver
 *
 * Responsibilities:
 *  - Consume OfferStore sorted output
 *  - Build UI-safe DTOs for display layers (Elementor/ShopEngine/etc)
 *  - Preserve canonical retailer, price, currency, url
 *  - Attach basic tracking metadata if needed in the future
 */
final class OfferResolver
{
    private OfferStore $store;

    public function __construct(OfferStore $store)
    {
        $this->store = $store;
    }

    /**
     * Returns normalized DTOs for UI:
     * [
     *   [
     *     'retailer' => 'bestbuy',
     *     'price'    => 199.99,
     *     'currency' => 'USD',
     *     'url'      => 'https://...',
     *     'country'  => 'US'
     *   ],
     *   ...
     * ]
     */
    public function resolve(): array
    {
        $resolved = [];

        foreach ($this->store->getSorted() as $entry) {
            $resolved[] = [
                'retailer' => $entry['canonical'] ?? null,
                'price'    => $entry['price']     ?? null,
                'currency' => $entry['currency']  ?? null,
                'url'      => $entry['url']       ?? null,
                'country'  => $entry['country']   ?? null,
                // Raw data preserved for potential tracking logic
                'raw'      => $entry['raw']       ?? null,
            ];
        }

        return $resolved;
    }

    /**
     * Convenience method for "cheapest offer".
     */
    public function cheapest(): ?array
    {
        $sorted = $this->resolve();
        return $sorted[0] ?? null;
    }
}
