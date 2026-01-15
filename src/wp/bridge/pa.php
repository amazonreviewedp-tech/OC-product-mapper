<?php

declare(strict_types=1);

namespace OCWM\WP\Bridge;

/**
 * PA Bridge (Amazon Product Advertising API)
 *
 * Supplies single-domain price offers via:
 *   apply_filters('ocwm_pa_entry', [], $productId, $region, $country)
 *
 * IMPORTANT:
 * - Assumes a PA client exists and exposes `pa_get_product($asin)`
 * - Tolerates missing PA integration gracefully
 */
add_filter('ocwm_pa_entry', function (array $default, $productId, string $region, string $country): array {

    // If no PA client available → no data
    if (!function_exists('pa_get_product')) {
        return $default;
    }

    // Determine ASIN or metadata for lookup
    $asin = apply_filters('ocwm_get_asin', null, $productId, $region, $country);
    if (!$asin) {
        return $default;
    }

    $product = pa_get_product($asin);
    if (!is_array($product) || empty($product)) {
        return $default;
    }

    // Domain extraction for mapping (e.g. amazon.com, amazon.co.uk)
    $domain = parse_url($product['DetailPageURL'] ?? '', PHP_URL_HOST);

    return [
        'domain'   => $domain,
        'price'    => $product['price']    ?? null,
        'currency' => $product['currency'] ?? null,
        'url'      => $product['DetailPageURL'] ?? null,
        'gtin'     => $product['gtin']     ?? null,
        'sku'      => $product['sku']      ?? null,
        'asin'     => $asin,
        'raw'      => $product,
    ];
}, 10, 3);
