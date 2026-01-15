<?php

declare(strict_types=1);

namespace OCWM\Ingest;

use OCWM\Registry\ProviderIndex;
use OCWM\Region\RegionResolver;
use OCWM\Region\RegionFallback;

/**
 * OfferRouter
 *
 * Enforces STRICT REGION visibility rules.
 * Filters resolved offers so that only offers from the
 * user's active country are shown.
 *
 * Behavior:
 *  - Determine active region via RegionResolver + RegionFallback
 *  - Resolve active country (ISO-2)
 *  - Filter offer list by offer.country === active_country
 *  - If zero remain, return zero and set message flag
 *
 * NOTE:
 *  This class does not fetch offers. It only filters and annotates.
 *  Fetching is performed by the ingest managers/adapters upstream.
 */
final class OfferRouter
{
    private ProviderIndex $providerIndex;
    private RegionResolver $regionResolver;
    private RegionFallback $regionFallback;

    /**
     * ZERO-OFFER behavior constants
     */
    private const ZERO_NONE      = 0; // zero means zero (no message)
    private const ZERO_MESSAGE   = 1; // zero triggers message flag

    private int $zeroBehavior = self::ZERO_MESSAGE;

    public function __construct()
    {
        $this->providerIndex  = new ProviderIndex();
        $this->regionResolver = new RegionResolver();
        $this->regionFallback = new RegionFallback();
    }

    /**
     * Accepts a list of canonical offer DTOs and filters them
     * according to STRICT REGION rules.
     *
     * Each offer must contain at minimum:
     *  - retailer_slug
     *  - country
     *
     * @param array $offers
     * @return array{offers:array, zero_message:bool}
     */
    public function filter(array $offers): array
    {
        // Resolve user region
        $region = $this->regionResolver->resolve();
        $region = $this->regionFallback->apply($region);

        $activeCountry = strtoupper($region->code);

        // STRICT REGION = only keep offers matching country
        $filtered = array_filter($offers, function ($offer) use ($activeCountry) {
            $offerCountry = strtoupper($offer['country'] ?? '');
            return $offerCountry === $activeCountry;
        });

        $filtered = array_values($filtered);

        // ZERO-OFFER policy
        if (empty($filtered)) {
            return [
                'offers' => [],
                'zero_message' => ($this->zeroBehavior === self::ZERO_MESSAGE)
            ];
        }

        return [
            'offers' => $filtered,
            'zero_message' => false
        ];
    }

    /**
     * Allows external override of ZERO-OFFER behavior.
     */
    public function setZeroBehavior(int $behavior): void
    {
        $this->zeroBehavior = $behavior;
    }
}
