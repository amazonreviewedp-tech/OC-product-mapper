<?php

declare(strict_types=1);

namespace OCWM\Ingest;

use OCWM\Registry\RetailerRegistry;
use OCWM\Registry\MarketMatrix;

/**
 * ProviderMapper
 *
 * Maps raw ingest payloads (CE/AE/PA) to canonical retailers
 * using merged registry + market matrix logic.
 *
 * Output Format:
 * [
 *   [
 *     'canonical' => 'bestbuy',
 *     'store'     => 'BestBuy US',
 *     'country'   => 'US',
 *     'price'     => 299.99,
 *     'currency'  => 'USD',
 *     'url'       => 'https://...',
 *     'gtin'      => '...',
 *     'sku'       => '...',
 *     'asin'      => '...',
 *     'raw'       => [...] (full original payload)
 *   ],
 *   ...
 * ]
 */
final class ProviderMapper
{
    public function mapCE(array $entries, string $region): array
    {
        $normalized = [];

        foreach ($entries as $entry) {
            $store = $entry['store'] ?? null;
            if (!$store) {
                continue;
            }

            // Canonical retailer slug
            $canonical = RetailerRegistry::normalizeStore($store, $region);
            if (!$canonical) {
                continue;
            }

            // Country resolution
            $country = MarketMatrix::countryFromStore($store)
                ?? MarketMatrix::countryFromSlug($canonical, $region)
                ?? null;

            $normalized[] = [
                'canonical' => $canonical,
                'store'     => $store,
                'country'   => $country,
                'price'     => $entry['price']     ?? null,
                'currency'  => $entry['currency']  ?? null,
                'url'       => $entry['url']       ?? null,
                'gtin'      => $entry['gtin']      ?? null,
                'sku'       => $entry['sku']       ?? null,
                'asin'      => $entry['asin']      ?? null,
                'raw'       => $entry
            ];
        }

        return $normalized;
    }

    public function mapPA(array $entry, string $region): array
    {
        $domain = $entry['domain'] ?? null;
        if (!$domain) {
            return [];
        }

        $canonical = RetailerRegistry::normalizeDomain($domain, $region);
        if (!$canonical) {
            return [];
        }

        $country = MarketMatrix::countryFromDomain($domain)
            ?? MarketMatrix::countryFromSlug($canonical, $region)
            ?? null;

        return [
            [
                'canonical' => $canonical,
                'store'     => $domain,
                'country'   => $country,
                'price'     => $entry['price']     ?? null,
                'currency'  => $entry['currency']  ?? null,
                'url'       => $entry['url']       ?? null,
                'gtin'      => $entry['gtin']      ?? null,
                'sku'       => $entry['sku']       ?? null,
                'asin'      => $entry['asin']      ?? null,
                'raw'       => $entry
            ]
        ];
    }
}
