<?php

declare(strict_types=1);

namespace OCWM\Region;

final class RegionManager
{
    private array $regions;

    public function __construct()
    {
        $this->regions = [];
        foreach (RegionSet::all() as $region) {
            $this->regions[$region->code] = $region;
        }
    }

    public function exists(string $code): bool
    {
        return isset($this->regions[$code]);
    }

    public function get(string $code): ?Region
    {
        return $this->regions[$code] ?? null;
    }

    public function all(): array
    {
        return array_values($this->regions);
    }

    /**
     * Applies fallback rules based on your constraints:
     * MENA → FALLBACK_GLOBAL → US_FIRST
     */
    public function resolve(string $code): string
    {
        $code = strtoupper($code);

        if ($this->exists($code)) {
            return $code;
        }

        // MENA fallback to global fallback order
        if (RegionMatrix::isMena($code)) {
            foreach (RegionMatrix::globalFallbackOrder() as $fb) {
                if ($this->exists($fb)) {
                    return $fb;
                }
            }
        }

        // Generic global fallback
        foreach (RegionMatrix::globalFallbackOrder() as $fb) {
            if ($this->exists($fb)) {
                return $fb;
            }
        }

        // Hard fallback (Constraint: US_FIRST)
        return 'US';
    }

    /**
     * Returns true if region supports Amazon PA-API
     */
    public function supportsAmazon(string $code): bool
    {
        $code = strtoupper($code);
        return RegionMatrix::isAmazonMarket($code);
    }

    /**
     * Determines the resolved Amazon PA-API region
     * Using MATCH_REGION_PAA + FALLBACK rules
     */
    public function resolveAmazonMarket(string $code): string
    {
        $code = strtoupper($code);

        if ($this->supportsAmazon($code)) {
            return $code;
        }

        // If region unsupported, use global fallback order
        foreach (RegionMatrix::globalFallbackOrder() as $fb) {
            if ($this->supportsAmazon($fb)) {
                return $fb;
            }
        }

        // Last fallback (US_FIRST)
        return 'US';
    }
}
