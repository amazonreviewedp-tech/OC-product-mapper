<?php

declare(strict_types=1);

namespace OCWM\Region;

use OCWM\Core\Settings;

/**
 * RegionResolver (MODEL B)
 *
 * Priority:
 * 1. Explicit override param
 * 2. URL param (?region=XX)
 * 3. Stored setting `default_region`
 * 4. Fallback: US
 *
 * Validation uses RegionSet::all() authoritative matrix.
 */
final class RegionResolver
{
    public function resolve(?string $override = null): Region
    {
        if ($override && $this->isValid($override)) {
            return $this->getRegion($override);
        }

        if (!empty($_GET['region']) && $this->isValid($_GET['region'])) {
            return $this->getRegion($_GET['region']);
        }

        $default = (string) Settings::get('default_region', 'US');
        if ($this->isValid($default)) {
            return $this->getRegion($default);
        }

        return $this->getRegion('US');
    }

    public function isValid(string $code): bool
    {
        $code = strtoupper($code);
        foreach (RegionSet::all() as $region) {
            if ($region->code === $code) {
                return true;
            }
        }
        return false;
    }

    public function getRegion(string $code): Region
    {
        $code = strtoupper($code);

        foreach (RegionSet::all() as $region) {
            if ($region->code === $code) {
                return $region;
            }
        }

        // fallback → US always present in RegionSet
        foreach (RegionSet::all() as $region) {
            if ($region->code === 'US') {
                return $region;
            }
        }

        // guard if RegionSet is modified incorrectly in future
        return new Region('US', 'United States', 'NA', true, true, true);
    }

    /**
     * Resolve region by country code (used by WP hooks).
     */
    public function resolveRegionByCountry(string $country): ?string
    {
        $country = strtoupper($country);
        foreach (RegionSet::all() as $region) {
            if ($region->code === $country) {
                return $region->macro;
            }
        }
        return null;
    }
}
