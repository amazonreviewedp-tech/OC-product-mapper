<?php

declare(strict_types=1);

namespace OCWM\Registry;

/**
 * RetailerRegistry
 *
 * Responsibilities:
 * - Normalize raw ContentEgg/AffiliateEgg store names
 * - Normalize PA domain inputs
 * - Normalize canonical adapter inputs (e.g. amazon:US)
 * - Return canonical retailer IDs (region-agnostic)
 *
 * Notes:
 * - Canonical IDs are region-stable e.g. "bestbuy", "amazon", "shopee"
 * - Region variation is handled in MarketMatrix, RegionOfferFilter, OfferSelector
 * - Ad networks (Awin/Impact/etc.) are not retailers → return null
 */
final class RetailerRegistry
{
    /**
     * Raw CE/AE store → canonical retailer
     * Region modifiers handled at upper layers.
     */
    private const STORE_MAP = [
        // US/CA
        'Amazon US'        => 'amazon',
        'Amazon CA'        => 'amazon',
        'BestBuy US'       => 'bestbuy',
        'BestBuy CA'       => 'bestbuy',
        'eBay US'          => 'ebay',
        'eBay CA'          => 'ebay',
        'Walmart US'       => 'walmart',
        'Walmart CA'       => 'walmart',
        'Newegg US'        => 'newegg',
        'Newegg CA'        => 'newegg',
        'Target'           => 'target',
        'B&H Photo'        => 'bhphoto',
        'MicroCenter'      => 'microcenter',

        // UK/EU
        'Amazon UK'        => 'amazon',
        'Amazon DE'        => 'amazon',
        'Amazon FR'        => 'amazon',
        'eBay UK'          => 'ebay',
        'eBay DE'          => 'ebay',
        'Argos'            => 'argos',
        'Currys'           => 'currys',
        'AO'               => 'ao',
        'John Lewis'       => 'johnlewis',
        'MediaMarkt'       => 'mediamarkt',
        'Saturn'           => 'saturn',
        'FNAC'             => 'fnac',
        'Cdiscount'        => 'cdiscount',
        'Bol.com'          => 'bol',

        // APAC / SEA
        'Amazon JP'        => 'amazon',
        'Amazon SG'        => 'amazon',
        'Amazon IN'        => 'amazon',
        'Shopee PH'        => 'shopee',
        'Shopee SG'        => 'shopee',
        'Shopee MY'        => 'shopee',
        'Lazada PH'        => 'lazada',
        'Lazada MY'        => 'lazada',
        'Flipkart'         => 'flipkart',
        'Rakuten Japan'    => 'rakuten',
        'Yahoo Shopping JP'=> 'yakjp',
        'Gmarket'          => 'gmarket',
        '11st'             => '11st',

        // AU/NZ
        'Amazon AU'        => 'amazon',
        'JB Hi-Fi'         => 'jbhifi',
        'The Good Guys'    => 'goodguys',
        'Harvey Norman'    => 'harveynorman',
        'Harvey Norman NZ' => 'harveynorman',
        'Officeworks'      => 'officeworks',
        'Bing Lee'         => 'binglee',
        'PB Tech'          => 'pbtech',
        'Noel Leeming'     => 'noelleeming',

        // MENA
        'Amazon AE'        => 'amazon',
        'Amazon SA'        => 'amazon',
        'Noon'             => 'noon',
        'Noon KSA'         => 'noon',
        'Sharaf DG'        => 'sharafdg',
        'Carrefour UAE'    => 'carrefour',
        'Extra Stores KSA' => 'extra',
        'Xcite Kuwait'     => 'xcite',

        // AFRICA
        'Takealot'         => 'takealot',
        'Makro ZA'         => 'makro',
        'Builders ZA'      => 'builders',
        'HiFi Corp ZA'     => 'hificorp',

        // LATAM
        'Amazon MX'        => 'amazon',
        'Walmart MX'       => 'walmart',
    ];

    /**
     * Domain → canonical retailer
     */
    private const DOMAIN_MAP = [
        'amazon.com'       => 'amazon',
        'amazon.ca'        => 'amazon',
        'amazon.co.uk'     => 'amazon',
        'amazon.de'        => 'amazon',
        'amazon.fr'        => 'amazon',
        'amazon.co.jp'     => 'amazon',
        'bestbuy.com'      => 'bestbuy',
        'bestbuy.ca'       => 'bestbuy',
        'walmart.com'      => 'walmart',
        'walmart.ca'       => 'walmart',
        'newegg.com'       => 'newegg',
        'ebay.com'         => 'ebay',
        'ebay.co.uk'       => 'ebay',
    ];

    /**
     * Normalize CE/AE "store" → canonical
     */
    public static function normalizeStore(string $store, string $region): ?string
    {
        $store = trim($store);

        if (isset(self::STORE_MAP[$store])) {
            return self::STORE_MAP[$store];
        }

        return null;
    }

    /**
     * Normalize domain → canonical (PA & direct domain inputs)
     */
    public static function normalizeDomain(string $domain, string $region): ?string
    {
        $domain = strtolower(trim($domain));

        if (isset(self::DOMAIN_MAP[$domain])) {
            return self::DOMAIN_MAP[$domain];
        }

        return null;
    }

    /**
     * Normalize canonical adapter input (e.g. amazon:US → amazon)
     *
     * Used for:
     * - PAAdapter `store_source`
     * - Region-normalized ingestion keys
     */
    public static function normalizeCanonical(string $canonical, string $region): ?string
    {
        $canonical = strtolower(trim($canonical));

        // example patterns:
        // amazon:us, amazon:ca, amazon:uk
        if (str_contains($canonical, ':')) {
            [$id, $suffix] = explode(':', $canonical, 2);

            // id "amazon" → return region-agnostic "amazon"
            if ($id !== '') {
                return $id;
            }
        }

        // fallback: if already region-agnostic (ex: "amazon")
        return $canonical !== '' ? $canonical : null;
    }

    /**
     * Master entrypoint for all registry resolution.
     *
     * Supports 3 sources:
     * 1. CE/AE store names
     * 2. Domain lookup
     * 3. PA canonical (amazon:US)
     */
    public static function resolve(string $source, string $region): ?string
    {
        // 1. Domain-based
        if (str_contains($source, '.')) {
            $domain = self::normalizeDomain($source, $region);
            if ($domain !== null) {
                return $domain;
            }
        }

        // 2. Canonical PA-style (amazon:US)
        if (str_contains($source, ':')) {
            $canon = self::normalizeCanonical($source, $region);
            if ($canon !== null) {
                return $canon;
            }
        }

        // 3. CE/AE-style store names
        $store = self::normalizeStore($source, $region);
        if ($store !== null) {
            return $store;
        }

        return null;
    }
}
