<?php

declare(strict_types=1);

namespace OCWM\Registry;

/**
 * MarketMatrix
 *
 * Defines allowed regions/countries per canonical retailer.
 *
 * Used by:
 * - ProviderMapper → drop out-of-region offers
 * - UI Filters → show only region-compatible offers
 * - Routing → guide ContentEgg module selection
 *
 * Canonical retailer IDs come from RetailerRegistry.
 */
final class MarketMatrix
{
    /**
     * Canonical retailer → allowed ISO2 countries.
     * (Country-level granularity supports strict region mode)
     */
    private const COUNTRY_MATRIX = [
        // US/CA
        'amazon'       => ['US', 'CA', 'UK', 'DE', 'FR', 'JP', 'AU', 'MX', 'IN', 'SG'],
        'bestbuy'      => ['US', 'CA'],
        'walmart'      => ['US', 'CA', 'MX'],
        'newegg'       => ['US', 'CA'],
        'target'       => ['US'],
        'bhphoto'      => ['US'],
        'microcenter'  => ['US'],

        // UK/EU
        'argos'        => ['UK'],
        'currys'       => ['UK'],
        'ao'           => ['UK'],
        'johnlewis'    => ['UK'],
        'bol'          => ['NL'],
        'mediamarkt'   => ['DE', 'AT', 'ES', 'PL'],
        'saturn'       => ['DE'],
        'fnac'         => ['FR'],
        'cdiscount'    => ['FR'],

        // APAC / SEA
        'shopee'       => ['PH', 'SG', 'MY', 'ID', 'TH', 'VN'],
        'lazada'       => ['PH', 'MY', 'ID', 'TH', 'VN'],
        'flipkart'     => ['IN'],
        'rakuten'      => ['JP'],
        'yakjp'        => ['JP'],
        'gmarket'      => ['KR'],
        '11st'         => ['KR'],

        // AU/NZ
        'jbhifi'       => ['AU'],
        'goodguys'     => ['AU'],
        'harveynorman' => ['AU', 'NZ'],
        'officeworks'  => ['AU'],
        'binglee'      => ['AU'],
        'pbtech'       => ['NZ'],
        'noelleeming'  => ['NZ'],

        // MENA
        'noon'         => ['AE', 'SA'],
        'sharafdg'     => ['AE'],
        'carrefour'    => ['AE', 'SA', 'QA', 'BH', 'OM'],
        'extra'        => ['SA'],
        'xcite'        => ['KW'],

        // AFRICA
        'takealot'     => ['ZA'],
        'makro'        => ['ZA'],
        'builders'     => ['ZA'],
        'hificorp'     => ['ZA'],
    ];

    /**
     * Check if retailer supports a given country (ISO2).
     */
    public static function supportsCountry(string $canonical, string $country): bool
    {
        $canonical = strtolower($canonical);
        $country   = strtoupper($country);

        if (!isset(self::COUNTRY_MATRIX[$canonical])) {
            return false;
        }

        return in_array($country, self::COUNTRY_MATRIX[$canonical], true);
    }

    /**
     * Return allowed country list for a retailer.
     */
    public static function allowedCountries(string $canonical): array
    {
        $canonical = strtolower($canonical);

        return self::COUNTRY_MATRIX[$canonical] ?? [];
    }
}
