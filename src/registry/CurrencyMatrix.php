<?php

declare(strict_types=1);

namespace OCWM\Registry;

/**
 * CurrencyMatrix
 * Centralized currency resolver for REGION + RETAILER routing
 *
 * Notes:
 * - Honors CURRENCY_MODE:SINGLE from build rules
 * - REGION drives CURRENCY by default
 * - Retailer-level overrides take precedence when present
 *
 * Used by:
 * - CE/AE ingest → price normalization
 * - PA-API ingest → currency mapping
 * - ArchiveRenderer / PDPRenderer → display formatting
 * - Region selectors → currency display
 */
final class CurrencyMatrix
{
    /**
     * REGION → CURRENCY
     * Defines default legal tender for each region ISO code
     */
    public static function regionCurrency(): array
    {
        return [
            // NA
            'US' => 'USD',
            'CA' => 'CAD',
            'MX' => 'MXN',

            // LATAM
            'BR' => 'BRL',
            'AR' => 'ARS',
            'CL' => 'CLP',
            'CO' => 'COP',
            'PE' => 'PEN',

            // EU
            'UK' => 'GBP',
            'DE' => 'EUR',
            'FR' => 'EUR',
            'IT' => 'EUR',
            'ES' => 'EUR',
            'NL' => 'EUR',
            'SE' => 'SEK',
            'PL' => 'PLN',
            'NO' => 'NOK',
            'FI' => 'EUR',

            // APAC
            'JP' => 'JPY',
            'AU' => 'AUD',
            'NZ' => 'NZD',
            'SG' => 'SGD',
            'HK' => 'HKD',
            'KR' => 'KRW',
            'TW' => 'TWD',
            'IN' => 'INR',
            'PH' => 'PHP',
            'TH' => 'THB',
            'MY' => 'MYR',
            'VN' => 'VND',
            'ID' => 'IDR',

            // MENA
            'AE' => 'AED',
            'SA' => 'SAR',
            'KW' => 'KWD',
            'QA' => 'QAR',
            'BH' => 'BHD',
            'OM' => 'OMR',
            'EG' => 'EGP',

            // AFRICA (Primary CE/AE region)
            'ZA' => 'ZAR',
        ];
    }

    /**
     * Resolve currency for region code
     * Falls back to USD if unknown
     */
    public static function forRegion(string $region): string
    {
        $region = strtoupper($region);
        $map = self::regionCurrency();
        return $map[$region] ?? 'USD';
    }

    /**
     * Resolve currency for retailer
     * RetailerSet is authoritative when mapping single-region retailers
     */
    public static function forRetailer(string $retailer, array $retailerMeta): string
    {
        // Retailer metadata contains single currency by build rule
        if (!empty($retailerMeta['currency'])) {
            return $retailerMeta['currency'];
        }

        // Fallback by region array when retailer lists multiple legal regions
        if (!empty($retailerMeta['regions'][0])) {
            return self::forRegion($retailerMeta['regions'][0]);
        }

        // Final fallback
        return 'USD';
    }
}
