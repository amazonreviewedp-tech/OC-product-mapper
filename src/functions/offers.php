<?php

declare(strict_types=1);

use OCWM\Ingest\PriceService;

/**
 * Return all resolved offers for a product
 *
 * @param int|string $productId  Woocommerce/CE product ID
 * @param string     $region     Region code (ex: "ASIA")
 * @param string     $country    Country code (ex: "PH")
 *
 * @return array
 */
function ocwm_get_offers($productId, string $region, string $country): array
{
    // Product ID retained for future CE lookups (not used directly yet)
    $service = new PriceService($region, $country);

    // Pull CE/PA data — caller must supply payloads
    $ceEntries = apply_filters('ocwm_ce_entries', [], $productId, $region, $country);
    $paEntry   = apply_filters('ocwm_pa_entry', [], $productId, $region, $country);

    if (!empty($ceEntries)) {
        $service->ingestCE($ceEntries);
    }

    if (!empty($paEntry)) {
        $service->ingestPA($paEntry);
    }

    return $service->resolveOffers();
}

/**
 * Return cheapest resolved offer for a product
 *
 * @param int|string $productId
 * @param string     $region
 * @param string     $country
 *
 * @return array|null
 */
function ocwm_get_cheapest($productId, string $region, string $country): ?array
{
    $service = new PriceService($region, $country);

    $ceEntries = apply_filters('ocwm_ce_entries', [], $productId, $region, $country);
    $paEntry   = apply_filters('ocwm_pa_entry', [], $productId, $region, $country);

    if (!empty($ceEntries)) {
        $service->ingestCE($ceEntries);
    }

    if (!empty($paEntry)) {
        $service->ingestPA($paEntry);
    }

    return $service->cheapest();
}
