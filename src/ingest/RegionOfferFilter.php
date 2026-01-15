<?php

declare(strict_types=1);

namespace OCWM\Ingest;

use OCWM\Registry\MarketMatrix;

/**
 * RegionOfferFilter
 *
 * Purpose:
 * Filter mapped offers (CE/AE/PA) by region or country.
 *
 * Usage Pattern:
 * 1) ProviderMapper → canonical offers
 * 2) RegionOfferFilter::filter($offers, $iso2)
 * 3) Result → region-pure offer list
 *
 * Supports both:
 * - strict country filtering (PH, US, etc)
 * - loose region filtering (if you later add macro mapping)
 */
final class RegionOfferFilter
{
    /**
     * @param array<int, array> $offers  mapped offers after ProviderMapper
     * @param string            $country ISO2 country code (US, PH, CA, etc)
     *
     * @return array<int, array> filtered offers
     */
    public static function filter(array $offers, string $country): array
    {
        $country = strtoupper($country);
        $filtered = [];

        foreach ($offers as $offer) {
            // canonical retailer must exist
            $canonical = $offer['canonical'] ?? null;
            if (!$canonical) {
                continue;
            }

            // if retailer does not support this country → skip
            if (!MarketMatrix::supportsCountry($canonical, $country)) {
                continue;
            }

            $filtered[] = $offer;
        }

        return $filtered;
    }
}
