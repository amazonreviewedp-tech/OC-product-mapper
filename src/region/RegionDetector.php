<?php

declare(strict_types=1);

namespace OCWM\Region;

final class RegionDetector
{
    public function detect(): string
    {
        // Priority chain: Cookie > CE geo > Cloudflare > Browser > Default
        if (!empty($_COOKIE['ocwm_region'])) {
            return strtoupper($_COOKIE['ocwm_region']);
        }

        // CE Geo integration (preserved behavior, requires CE active)
        if (function_exists('contentegg_get_geo') && ($geo = contentegg_get_geo())) {
            $cc = strtoupper((string)($geo['country_code'] ?? ''));
            if ($cc !== '') {
                return $cc;
            }
        }

        // Cloudflare CF-IPCountry header
        $cf = strtoupper($_SERVER['HTTP_CF_IPCOUNTRY'] ?? '');
        if ($cf !== '' && $cf !== 'XX') {
            return $cf;
        }

        // Browser fallback via Accept-Language
        $lang = strtolower($_SERVER['HTTP_ACCEPT_LANGUAGE'] ?? '');
        if ($lang !== '') {
            $cc = substr($lang, -2);
            return strtoupper($cc);
        }

        // Absolute last fallback = US_FIRST (Constraint)
        return 'US';
    }
}
