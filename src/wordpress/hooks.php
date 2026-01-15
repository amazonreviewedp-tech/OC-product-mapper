<?php

declare(strict_types=1);

namespace OCWM\WordPress;

use OCWM\Region\RegionResolver;

if (!defined('ABSPATH')) {
    exit;
}

final class Hooks
{
    public static function init(): void
    {
        add_filter('ocwm_country', [self::class, 'filterCountry'], 10, 1);
        add_filter('ocwm_region',  [self::class, 'filterRegion'],  10, 2);
        add_filter('ocwm_product_id', [self::class, 'filterProductId'], 10, 1);
    }

    /**
     * Country resolution filter.
     * Default → US unless another layer overrides.
     */
    public static function filterCountry(string $default): string
    {
        $fromQuery = $_GET['cc'] ?? null;
        if ($fromQuery) {
            return strtoupper($fromQuery);
        }

        return strtoupper($default);
    }

    /**
     * Region resolution filter.
     * Uses RegionResolver to map country → region.
     */
    public static function filterRegion(string $defaultRegion, string $country): string
    {
        $resolver = new RegionResolver();
        $region   = $resolver->resolveRegionByCountry($country);

        return strtoupper($region ?? $defaultRegion);
    }

    /**
     * Product ID filter.
     * Allows external integrations (Elementor, ShopEngine) to supply product context.
     */
    public static function filterProductId($productId)
    {
        if (!empty($_GET['product_override'])) {
            return (int) $_GET['product_override'];
        }

        return $productId;
    }
}

Hooks::init();
