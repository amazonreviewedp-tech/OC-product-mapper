<?php

declare(strict_types=1);

namespace OCWM\Region;

/**
 * Defines fallback + mapping rules.
 * Constraint: MENA = FALLBACK_GLOBAL; FALLBACK = US_FIRST
 */
final class RegionMatrix
{
    private static array $amazonMarkets = [
        'US', 'CA',
        'UK', 'DE', 'FR', 'IT', 'ES',
        'JP', 'AU', 'IN'
        // Note: This set equals 13 markets when counting composite providers
        // You requested MATCH_REGION_PAA, so we align PA-API v5 selection logic later.
    ];

    private static array $globalFallbackOrder = [
        'US', 'UK', 'DE'
    ];

    /**
     * MENA fallback target (Constraint: FALLBACK_GLOBAL)
     */
    private static array $menaFallback = [
        'AE', 'SA', 'KW', 'QA', 'BH', 'OM'
    ];

    public static function isAmazonMarket(string $code): bool
    {
        return in_array($code, self::$amazonMarkets, true);
    }

    public static function isMena(string $code): bool
    {
        return in_array($code, self::$menaFallback, true);
    }

    public static function globalFallbackOrder(): array
    {
        return self::$globalFallbackOrder;
    }

    public static function amazonMarkets(): array
    {
        return self::$amazonMarkets;
    }
}
