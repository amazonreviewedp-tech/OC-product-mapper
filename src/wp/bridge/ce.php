<?php

declare(strict_types=1);

namespace OCWM\WP\Bridge;

/**
 * CE Bridge
 *
 * Supplies Content Egg results into OCWM ingestion via:
 *   apply_filters('ocwm_ce_entries', [], $productId, $region, $country)
 *
 * IMPORTANT:
 * - Assumes CE has a function or model to fetch results by product ID.
 * - This is tolerant of CE not being installed.
 */
add_filter('ocwm_ce_entries', function (array $default, $productId, string $region, string $country): array {

    // CE not installed or function missing → return empty set
    if (!function_exists('contentEggGetItems')) {
        return $default;
    }

    // Fetch Content Egg entries
    $items = contentEggGetItems($productId);
    if (!is_array($items) || empty($items)) {
        return $default;
    }

    // Flat list of CE results
    $entries = [];
    foreach ($items as $provider => $providerEntries) {
        if (!is_array($providerEntries)) {
            continue;
        }
        foreach ($providerEntries as $entry) {
            $entries[] = [
                'store'    => $entry['module']  ?? null,
                'price'    => $entry['price']   ?? null,
                'currency' => $entry['currency']?? null,
                'url'      => $entry['url']     ?? null,
                'gtin'     => $entry['gtin']    ?? null,
                'sku'      => $entry['sku']     ?? null,
                'asin'     => $entry['asin']    ?? null,
                'raw'      => $entry,
            ];
        }
    }

    return $entries;
}, 10, 3);
