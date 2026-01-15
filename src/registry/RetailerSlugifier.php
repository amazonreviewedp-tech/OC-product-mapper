<?php

declare(strict_types=1);

namespace OCWM\Registry;

/**
 * RetailerSlugifier
 *
 * Converts arbitrary ContentEgg / AffiliateEgg store names
 * into canonical retailer slugs for internal normalization.
 *
 * Rules:
 *  - lowercase
 *  - remove trailing ISO country codes (US, CA, UK, PH, etc.)
 *  - collapse whitespace and non-alnum to hyphens
 *  - collapse multiple hyphens
 *  - trim hyphens
 *
 * NOTE:
 *  This does NOT handle region routing or network-to-retailer resolution.
 *  It produces canonical retailer_slug only. Region/country are handled
 *  upstream via the registry + ingest layers.
 */
final class RetailerSlugifier
{
    /**
     * ISO-2 country suffixes that should be stripped when present at end of store names.
     */
    private const COUNTRY_SUFFIXES = [
        'US','CA','MX','UK','DE','FR','IT','ES','JP',
        'KR','SG','MY','PH','AU','NZ','AE','SA','KW',
        'QA','BH','OM','ZA','EG','MA','NG'
    ];

    /**
     * Convert raw store name into canonical retailer slug.
     *
     * @example "BestBuy US"      => "bestbuy"
     * @example "B&H Photo"       => "bh-photo"
     * @example "Harvey Norman NZ"=> "harvey-norman"
     * @example "Shopee PH"       => "shopee"
     *
     * @param string $storeName
     * @return string canonical retailer slug
     */
    public function slugify(string $storeName): string
    {
        $name = trim($storeName);

        // Normalize whitespace
        $name = preg_replace('/\s+/', ' ', $name);

        // Attempt removal of country suffix
        $name = $this->removeCountrySuffix($name);

        // Lowercase for canonical form
        $name = strtolower($name);

        // Replace non-alnum with hyphens
        $name = preg_replace('/[^a-z0-9]+/', '-', $name);

        // Collapse multiple hyphens
        $name = preg_replace('/-+/', '-', $name);

        // Trim hyphens
        $name = trim($name, '-');

        return $name;
    }

    /**
     * Remove trailing country suffix like "US", "CA", "PH", etc.
     * Only removes if suffix is separated by space.
     */
    private function removeCountrySuffix(string $name): string
    {
        $parts = explode(' ', $name);
        if (count($parts) > 1) {
            $last = strtoupper(end($parts));
            if (in_array($last, self::COUNTRY_SUFFIXES, true)) {
                array_pop($parts);
                return implode(' ', $parts);
            }
        }
        return $name;
    }
}
