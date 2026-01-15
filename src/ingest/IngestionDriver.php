<?php

declare(strict_types=1);

namespace OCWM\Ingest;

use OCWM\Ingest\AEAdapter;
use OCWM\Ingest\PAAdapter;
use OCWM\External\Amazon\PAService;

/**
 * IngestionDriver
 *
 * Pulls raw CE/AE/PA ingestion data for a product.
 *
 * NOTE:
 * - Does not normalize or region-filter
 * - Leaves normalization to ProviderMapper
 * - Leaves region filtering to RegionOfferFilter
 *
 * Expected normalized ingest shape (post-adapter):
 * [
 *     [
 *         'store'    => string,
 *         'price'    => float|null,
 *         'currency' => string|null,
 *         'url'      => string|null,
 *         'gtin'     => string|null,
 *         'sku'      => string|null,
 *         'asin'     => string|null,
 *         'raw'      => mixed
 *     ],
 *     ...
 * ]
 */
final class IngestionDriver
{
    /**
     * Content Egg ingestion
     * Flattens CE module output into ingest entries.
     */
    public static function fetchCE(int $productId): array
    {
        if (!function_exists('contentegg_get_items')) {
            return [];
        }

        $modules = contentegg_get_items($productId);
        if (empty($modules) || !is_array($modules)) {
            return [];
        }

        $result = [];

        foreach ($modules as $module => $entries) {
            if (!is_array($entries)) {
                continue;
            }

            foreach ($entries as $entry) {
                $result[] = [
                    'store'    => $entry['merchant'] ?? $entry['title'] ?? null,
                    'price'    => $entry['price']    ?? null,
                    'currency' => $entry['currency'] ?? null,
                    'url'      => $entry['url']      ?? null,
                    'gtin'     => $entry['gtin']     ?? null,
                    'sku'      => $entry['sku']      ?? null,
                    'asin'     => $entry['asin']     ?? null,
                    'raw'      => $entry
                ];
            }
        }

        return $result;
    }

    /**
     * Affiliate Egg ingestion
     * Delegated to AEAdapter for normalization.
     */
    public static function fetchAE(int $productId): array
    {
        if (!function_exists('affiliateegg_get_items')) {
            return [];
        }

        $items = affiliateegg_get_items($productId);
        if (empty($items) || !is_array($items)) {
            return [];
        }

        return AEAdapter::adapt($items);
    }

    /**
     * Product Advertising ingestion (PA-API)
     *
     * Extracts ASIN from CE or product meta, routes via PAService,
     * then normalizes to CE/AE ingest shape via PAAdapter.
     */
    public static function fetchPA(int $productId): array
    {
        // 1. Extract ASIN from CE output if possible
        $ce = self::fetchCE($productId);
        $asin = null;

        foreach ($ce as $entry) {
            if (!empty($entry['asin'])) {
                $asin = $entry['asin'];
                break;
            }
        }

        // 2. Fallback: product meta (_amazon_asin)
        if (!$asin) {
            $metaAsin = get_post_meta($productId, '_amazon_asin', true);
            if (is_string($metaAsin) && $metaAsin !== '') {
                $asin = $metaAsin;
            }
        }

        // 3. No ASIN → no PA ingestion
        if (!$asin) {
            return [];
        }

        // 4. Fetch raw PA response via PAService
        $paResponse = PAService::fetchByAsin($asin);
        if (!$paResponse || !is_array($paResponse)) {
            return [];
        }

        $marketplace = strtoupper($paResponse['marketplace'] ?? 'US');
        $items       = $paResponse['items']       ?? null;

        if (!$items || !is_array($items)) {
            return [];
        }

        // 5. Adapt PA items into ingest shape (CE/AE compatible)
        return PAAdapter::adapt($items, $marketplace);
    }

    /**
     * Composite fetcher used by Offer Aggregator / UI
     */
    public static function fetch(int $productId): array
    {
        return array_merge(
            self::fetchCE($productId),
            self::fetchAE($productId),
            self::fetchPA($productId)
        );
    }
}
