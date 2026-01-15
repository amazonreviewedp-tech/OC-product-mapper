<?php

declare(strict_types=1);

namespace OCWM\WP\Bridge;

/**
 * Region Bridge
 *
 * Determines (region, country) pairs for ingest.
 * Works in strict-region mode based on country → region mapping.
 *
 * Filters exposed:
 *   apply_filters('ocwm_country', $country)
 *   apply_filters('ocwm_region', $region, $country)
 *
 * You can override via:
 *   add_filter('ocwm_country', fn() => 'PH');
 *   add_filter('ocwm_region',  fn($region, $country) => 'ASIA');
 */

/**
 * Country → Region lookup
 */
function ocwm_map_country_to_region(string $country): string
{
    $country = strtoupper($country);

    // NORTH_AMERICA
    if (in_array($country, ['US','CA','MX'], true)) {
        return 'NORTH_AMERICA';
    }

    // EUROPE_UK
    if (in_array($country, ['UK','DE','FR','IT','ES','NL','SE','PL','NO','FI'], true)) {
        return 'EUROPE_UK';
    }

    // ASIA
    if (in_array($country, ['JP','IN','PH','SG','MY','KR','TW','HK','TH','VN','ID'], true)) {
        return 'ASIA';
    }

    // AUSTRALIA_OCEANIA
    if (in_array($country, ['AU','NZ'], true)) {
        return 'AUSTRALIA_OCEANIA';
    }

    // MIDDLE_EAST
    if (in_array($country, ['AE','SA','KW','QA','BH','OM'], true)) {
        return 'MIDDLE_EAST';
    }

    // AFRICA
    if (in_array($country, ['ZA','EG','NG','MA'], true)) {
        return 'AFRICA';
    }

    // fallback
    return 'NORTH_AMERICA';
}

/**
 * Basic country detection.
 * You can upgrade later with GeoIP or CF-Geo headers.
 */
function ocwm_detect_country(): string
{
    // CF-Geo (Cloudflare) support
    if (isset($_SERVER['HTTP_CF_IPCOUNTRY'])) {
        $cc = strtoupper(trim($_SERVER['HTTP_CF_IPCOUNTRY']));
        if ($cc && strlen($cc) === 2) {
            return $cc;
        }
    }

    // Browser Accept-Language
    if (!empty($_SERVER['HTTP_ACCEPT_LANGUAGE'])) {
        $locale = locale_accept_from_http($_SERVER['HTTP_ACCEPT_LANGUAGE']);
        if ($locale) {
            $parts = explode('_', $locale);
            if (isset($parts[1])) {
                $cc = strtoupper(trim($parts[1]));
                if (strlen($cc) === 2) {
                    return $cc;
                }
            }
        }
    }

    // Fallback to US
    return 'US';
}

/**
 * Filters for country
 */
add_filter('ocwm_country', function (string $default = 'US'): string {
    return ocwm_detect_country();
}, 5);

/**
 * Filters for region
 */
add_filter('ocwm_region', function (string $default, string $country): string {
    return ocwm_map_country_to_region($country);
}, 5, 2);
