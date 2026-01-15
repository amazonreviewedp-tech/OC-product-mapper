<?php

declare(strict_types=1);

namespace OCWM\Region;

/**
 * RegionFallback
 * Applies fallback policy for ingest and marketplace resolution.
 *
 * Rules (spec-aligned):
 * - If region unsupported → US
 * - If region is MENA (AE, SA, QA, KW, BH, OM) → US
 * - Else return region unchanged
 */
final class RegionFallback
{
    private const MENA = ['AE', 'SA', 'QA', 'KW', 'BH', 'OM'];

    public function apply(Region $region): Region
    {
        $code = $region->code;

        if ($this->isMena($code)) {
            return $this->us();
        }

        if (!$this->exists($code)) {
            return $this->us();
        }

        return $region;
    }

    private function isMena(string $code): bool
    {
        return in_array(strtoupper($code), self::MENA, true);
    }

    private function exists(string $code): bool
    {
        foreach (RegionSet::all() as $r) {
            if ($r->code === strtoupper($code)) {
                return true;
            }
        }
        return false;
    }

    private function us(): Region
    {
        foreach (RegionSet::all() as $r) {
            if ($r->code === 'US') {
                return $r;
            }
        }
        return new Region('US', 'United States', 'NA', true, true, true);
    }
}
