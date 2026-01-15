<?php

declare(strict_types=1);

namespace OCWM\Ingest;

/**
 * OfferSelector
 *
 * Responsibilities:
 * - Receive region-clean offers (post RegionOfferFilter)
 * - Select a primary offer using deterministic rules
 * - Keep remaining offers as alternates
 *
 * Default Strategy:
 *   1. Lowest price wins (if numeric)
 *   2. If no price, first stable in list wins (deterministic)
 *
 * This can be extended with retailer preference later (e.g. PH = Shopee > Lazada).
 */
final class OfferSelector
{
    /**
     * Given region-filtered offers, return structured offer block:
     *
     * [
     *     'primary'   => array|null,
     *     'alternate' => array<int, array>
     * ]
     *
     * @param array<int, array> $offers
     */
    public static function select(array $offers): array
    {
        if (empty($offers)) {
            return [
                'primary'   => null,
                'alternate' => []
            ];
        }

        // Strategy: sort by price if available
        $sorted = self::sortByPrice($offers);

        $primary = $sorted[0];
        $alternate = array_slice($sorted, 1);

        return [
            'primary'   => $primary,
            'alternate' => $alternate
        ];
    }

    /**
     * Sort offers by numeric price if available.
     * Falls back to stable order if price missing or non-numeric.
     *
     * @param array<int, array> $offers
     * @return array<int, array>
     */
    private static function sortByPrice(array $offers): array
    {
        // check if price sorting is possible
        $numericPrices = array_filter($offers, function ($o) {
            return isset($o['price']) && is_numeric($o['price']);
        });

        if (count($numericPrices) === 0) {
            // no numeric prices → return as-is, preserves ingest order
            return $offers;
        }

        usort($offers, function ($a, $b) {
            $pa = isset($a['price']) && is_numeric($a['price']) ? (float)$a['price'] : INF;
            $pb = isset($b['price']) && is_numeric($b['price']) ? (float)$b['price'] : INF;
            return $pa <=> $pb;
        });

        return $offers;
    }
}
