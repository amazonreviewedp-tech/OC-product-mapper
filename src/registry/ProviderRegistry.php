<?php

declare(strict_types=1);

namespace OCWM\Registry;

/**
 * ProviderRegistry
 *
 * Classifies ingest providers and networks for CE/AE/PA pipelines.
 *
 * Types:
 * - ce       (ContentEgg module)
 * - ae       (AffiliateEgg scrapers)
 * - pa       (Product Advertising)
 * - network  (Awin, Impact, Webgains, etc)
 *
 * Networks are NOT retailers (important for filtering and UI logic).
 */
final class ProviderRegistry
{
    /**
     * Canonical provider classification table.
     */
    private const PROVIDERS = [
        // ContentEgg core modules
        'Amazon'              => 'ce',
        'eBay'                => 'ce',
        'Walmart'             => 'ce',
        'BestBuy'             => 'ce',
        'Newegg'              => 'ce',
        'Flipkart'            => 'ce',
        'Shopee'              => 'ce',
        'Lazada'              => 'ce',

        // AffiliateEgg
        'AffiliateEgg'        => 'ae',

        // Product Advertising
        'AmazonPA'            => 'pa',

        // Networks (not retailers)
        'Awin'                => 'network',
        'ImpactRadius'        => 'network',
        'Partnerize'          => 'network',
        'CJ Affiliate'        => 'network',
        'Rakuten Affiliate'   => 'network',
        'TradeDoubler'        => 'network',
        'FlexOffers'          => 'network',
        'Sovrn Commerce'      => 'network',
        'Skimlinks'           => 'network',
    ];

    /**
     * Returns provider type: ce | ae | pa | network | null
     */
    public static function type(string $provider): ?string
    {
        $provider = trim($provider);

        return self::PROVIDERS[$provider] ?? null;
    }

    /**
     * Check if provider is a CE module.
     */
    public static function isCE(string $provider): bool
    {
        return self::type($provider) === 'ce';
    }

    /**
     * Check if provider is an AE module.
     */
    public static function isAE(string $provider): bool
    {
        return self::type($provider) === 'ae';
    }

    /**
     * Check if provider is a Product Advertising module.
     */
    public static function isPA(string $provider): bool
    {
        return self::type($provider) === 'pa';
    }

    /**
     * Check if provider is an affiliate network (not a retailer).
     */
    public static function isNetwork(string $provider): bool
    {
        return self::type($provider) === 'network';
    }
}
