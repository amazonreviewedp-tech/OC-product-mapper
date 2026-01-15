<?php

declare(strict_types=1);

namespace OCWM\Ingest;

use OCWM\Registry\RetailerRegistry;
use OCWM\Registry\MarketMatrix;

/**
 * OfferStore
 *
 * Responsibilities:
 *  - Merge mapped CE/PA offers
 *  - Strict-region filter (by country)
 *  - Dedup by canonical retailer
 *  - Select lowest-price per retailer
 *  - Output normalized offer DTOs for Resolver/UI
 */
final class OfferStore
{
    private array $offers = [];

    /**
     * Add mapped offers from CE (array of mapped entries)
     */
    public function addCE(array $entries, string $region, string $country): void
    {
        foreach ($entries as $entry) {
            $this->push($entry, $region, $country);
        }
    }

    /**
     * Add mapped offers from PA (array of mapped entries)
     */
    public function addPA(array $entries, string $region, string $country): void
    {
        foreach ($entries as $entry) {
            $this->push($entry, $region, $country);
        }
    }

    /**
     * Internal merge logic
     */
    private function push(array $entry, string $region, string $country): void
    {
        $canonical = $entry['canonical'] ?? null;
        if (!$canonical) {
            return;
        }

        // Region/country strict filter
        $offerCountry = $entry['country']
            ?? RetailerRegistry::getCountry($canonical, $region)
            ?? null;

        if ($offerCountry !== $country) {
            return;
        }

        $price = $entry['price'] ?? null;

        // Dedup by retailer → pick lowest price
        if (isset($this->offers[$canonical])) {
            $existing = $this->offers[$canonical];
            $existingPrice = $existing['price'] ?? null;

            if ($existingPrice === null || ($price !== null && $price < $existingPrice)) {
                $this->offers[$canonical] = $entry;
            }
        } else {
            $this->offers[$canonical] = $entry;
        }
    }

    /**
     * Return sorted offers (ascending price first)
     */
    public function getSorted(): array
    {
        $result = array_values($this->offers);

        usort($result, function ($a, $b) {
            $pa = $a['price'] ?? null;
            $pb = $b['price'] ?? null;

            if ($pa === null && $pb === null) {
                return 0;
            }
            if ($pa === null) {
                return 1;
            }
            if ($pb === null) {
                return -1;
            }
            return $pa <=> $pb;
        });

        return $result;
    }

    /**
     * Reset storage
     */
    public function reset(): void
    {
        $this->offers = [];
    }
}
