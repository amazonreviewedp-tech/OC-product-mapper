<?php

declare(strict_types=1);

namespace OCWM\Region;

/**
 * Global Region Matrix
 * Aligned with CE modules + Amazon/AE marketplaces + legacy Region model.
 */
final class RegionSet
{
    /**
     * Normalized regions for ingest, routing, and display.
     *
     * NOTE:
     * - Includes all CE/AE-relevant ecommerce regions you defined.
     * - Extended with additional markets required by the full spec.
     */
    public static function all(): array
    {
        return [
            // North America
            new Region('US', 'United States',  'NA',    true,  true,  true),
            new Region('CA', 'Canada',         'NA',    true,  true,  true),
            new Region('MX', 'Mexico',         'NA',    false, true,  true),

            // LATAM
            new Region('BR', 'Brazil',         'LATAM', false, true,  true),
            new Region('AR', 'Argentina',      'LATAM', false, true,  true),
            new Region('CL', 'Chile',         'LATAM', false, true,  true),
            new Region('CO', 'Colombia',      'LATAM', false, true,  true),
            new Region('PE', 'Peru',          'LATAM', false, true,  true),

            // Europe (core + your extended Nordics)
            new Region('UK', 'United Kingdom', 'EU',    true,  true,  true),
            new Region('DE', 'Germany',        'EU',    true,  true,  true),
            new Region('FR', 'France',         'EU',    true,  true,  true),
            new Region('IT', 'Italy',          'EU',    true,  true,  true),
            new Region('ES', 'Spain',          'EU',    true,  true,  true),
            new Region('NL', 'Netherlands',    'EU',    false, true,  true),
            new Region('SE', 'Sweden',         'EU',    false, true,  true),
            new Region('PL', 'Poland',         'EU',    false, true,  true),
            new Region('NO', 'Norway',         'EU',    false, true,  true),
            new Region('FI', 'Finland',        'EU',    false, true,  true),

            // APAC (your full CE/AE set)
            new Region('JP', 'Japan',          'APAC',  true,  true,  true),
            new Region('AU', 'Australia',      'APAC',  true,  true,  true),
            new Region('NZ', 'New Zealand',    'APAC',  false, true,  true),
            new Region('SG', 'Singapore',      'APAC',  false, true,  true),
            new Region('HK', 'Hong Kong',      'APAC',  false, true,  true),
            new Region('KR', 'South Korea',    'APAC',  false, true,  true),
            new Region('TW', 'Taiwan',         'APAC',  false, true,  true),
            new Region('IN', 'India',          'APAC',  true,  true,  true),
            new Region('PH', 'Philippines',    'APAC',  false, true,  true),
            new Region('TH', 'Thailand',       'APAC',  false, true,  true),
            new Region('MY', 'Malaysia',       'APAC',  false, true,  true),
            new Region('VN', 'Vietnam',        'APAC',  false, true,  true),
            new Region('ID', 'Indonesia',      'APAC',  false, true,  true),

            // MENA (explicit; falls back to US in FallbackPolicy)
            new Region('AE', 'UAE',            'MENA',  false, true,  true),
            new Region('SA', 'Saudi Arabia',   'MENA',  false, true,  true),
            new Region('KW', 'Kuwait',         'MENA',  false, true,  true),
            new Region('QA', 'Qatar',          'MENA',  false, true,  true),
            new Region('BH', 'Bahrain',        'MENA',  false, true,  true),
            new Region('OM', 'Oman',           'MENA',  false, true,  true),

            // Africa (added per full spec)
            new Region('ZA', 'South Africa',   'AF',    false, true,  true),
            new Region('NG', 'Nigeria',        'AF',    false, true,  true),
            new Region('EG', 'Egypt',          'AF',    false, true,  true),
            new Region('MA', 'Morocco',        'AF',    false, true,  true),

            // Additional markets (per full spec, CE/AE capable)
            new Region('TR', 'Turkey',         'CIS',   false, true,  true),
            new Region('IL', 'Israel',         'CIS',   false, true,  true),
            new Region('RU', 'Russia',         'CIS',   false, true,  true),
            new Region('UA', 'Ukraine',        'CIS',   false, true,  true),
            new Region('CH', 'Switzerland',    'CIS',   false, true,  true),
        ];
    }
}
