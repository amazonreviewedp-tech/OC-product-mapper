<?php

declare(strict_types=1);

namespace OCWM\External\Amazon;

use OCWM\Region\RegionResolver;

/**
 * PAService
 *
 * Orchestrates Amazon PA-API lookups with:
 * - Region → Marketplace routing
 * - TTL caching (PACache)
 * - PAClient HTTP execution
 *
 * Returns raw decoded PA-API items, unnormalized.
 * Normalization is performed by PAAdapter in Ingest layer.
 */
final class PAService
{
    /**
     * Fetch Amazon PA-API items by ASIN and region.
     *
     * @param string      $asin
     * @param string|null $region Optional override (US, CA, JP, etc)
     * @return array<string, mixed>|null {
     *   marketplace: string,
     *   items: array<int, array>
     * }
     */
    public static function fetchByAsin(string $asin, ?string $region = null): ?array
    {
        $region = $region ?? self::detectRegion();
        $marketplace = PARegionRouter::resolveMarketplace($region);

        // 1. Check cache
        $cached = PACache::get($asin, $marketplace);
        if (is_array($cached)) {
            return [
                'marketplace' => $marketplace,
                'items'       => $cached
            ];
        }

        // 2. Request via PAClient
        $response = PAClient::lookupByASIN($asin, $marketplace);
        if (!$response || !is_array($response)) {
            return null;
        }

        // Extract Items
        $items = $response['ItemsResult']['Items'] ?? null;
        if (!is_array($items)) {
            return null;
        }

        // 3. Cache result
        PACache::set($asin, $marketplace, $items);

        return [
            'marketplace' => $marketplace,
            'items'       => $items
        ];
    }

    /**
     * Region auto-detection for PA lookups.
     * Uses same RegionResolver used elsewhere in OCWM.
     */
    private static function detectRegion(): string
    {
        $resolver = new RegionResolver();
        $regionObj = $resolver->resolve();
        return $regionObj->code ?? 'US';
    }
}
