<?php

declare(strict_types=1);

namespace OCWM\Ingest;

/**
 * PAAdapter
 *
 * Normalizes Amazon PA-API items into CE/AE-compatible ingest entries.
 *
 * Expected PA item structure (simplified):
 * [
 *     'ASIN' => 'B09XYZ...',
 *     'Offers' => [
 *         'Listings' => [
 *             [
 *                 'Price' => [
 *                     'Amount' => float,
 *                     'Currency' => 'USD'
 *                 ],
 *                 'URL' => 'https://www.amazon.com/...'
 *             ]
 *         ]
 *     ],
 *     'ItemInfo' => [
 *         'Title' => ['DisplayValue' => string],
 *         'ProductInfo' => ['GTIN' => string|null, 'SKU' => string|null]
 *     ]
 * ]
 */
final class PAAdapter
{
    /**
     * Adapt an entire PA-API response array.
     *
     * @param array<int, array> $items
     * @param string $marketplace e.g. "US", "CA", "JP"
     * @return array<int, array>
     */
    public static function adapt(array $items, string $marketplace): array
    {
        $result = [];

        foreach ($items as $item) {
            $adapted = self::adaptOne($item, $marketplace);
            if ($adapted !== null) {
                $result[] = $adapted;
            }
        }

        return $result;
    }

    /**
     * Adapt a single PA-API product
     *
     * @param array<string, mixed> $item
     * @param string $marketplace e.g. "US", "CA", "JP"
     * @return array<string, mixed>|null
     */
    private static function adaptOne(array $item, string $marketplace): ?array
    {
        $asin = $item['ASIN'] ?? null;
        if (!$asin) {
            return null;
        }

        /**
         * Listings may not exist (e.g. no offers, suppressed items).
         * We safely handle this so ingestion doesn't break.
         */
        $listing  = $item['Offers']['Listings'][0] ?? null;
        $price    = $listing['Price']['Amount']   ?? null;
        $currency = $listing['Price']['Currency'] ?? null;
        $url      = $listing['URL']               ?? null;

        $productInfo = $item['ItemInfo']['ProductInfo'] ?? [];
        $gtin = $productInfo['GTIN'] ?? null;
        $sku  = $productInfo['SKU']  ?? null;

        /**
         * We generate two store identifiers:
         *
         * - canonical: amazon:US
         *   → used internally by RetailerRegistry & Offer filtering
         *
         * - display: Amazon US
         *   → used in UI (CE/AE style labels)
         */
        $marketplace = strtoupper($marketplace);
        $storeCanonical = "amazon:{$marketplace}";
        $storeDisplay  = "Amazon {$marketplace}";

        return [
            'store'        => $storeDisplay,
            'store_source' => $storeCanonical, // canonical key for RetailerRegistry
            'price'        => $price,
            'currency'     => $currency,
            'url'          => $url,
            'gtin'         => $gtin,
            'sku'          => $sku,
            'asin'         => $asin,
            'raw'          => $item
        ];
    }
}
