<?php

declare(strict_types=1);

namespace OCWM\Offer;

/**
 * OfferSorter
 *
 * Sort strategies for final display ordering inside UI layer.
 *
 * Supported strategies:
 * - cheapest (default)
 * - preferred retailer (via priority list)
 * - country-first (match user region first)
 */
final class OfferSorter
{
    /**
     * Sort by cheapest price ascending (null prices last).
     */
    public static function byCheapest(OfferCollection $offers): OfferCollection
    {
        return $offers->sort(function (Offer $a, Offer $b) {
            $pa = $a->price();
            $pb = $b->price();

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
    }

    /**
     * Sort by retailer priority list (user-controlled).
     *
     * @param string[] $priority Example: ['bestbuy', 'amazon', 'walmart']
     */
    public static function byPriority(OfferCollection $offers, array $priority): OfferCollection
    {
        $index = [];
        $i = 0;

        foreach ($priority as $slug) {
            $index[strtolower($slug)] = $i++;
        }

        return $offers->sort(function (Offer $a, Offer $b) use ($index) {
            $ca = strtolower($a->canonical());
            $cb = strtolower($b->canonical());

            $ia = $index[$ca] ?? PHP_INT_MAX;
            $ib = $index[$cb] ?? PHP_INT_MAX;

            if ($ia === $ib) {
                return 0;
            }
            return $ia <=> $ib;
        });
    }

    /**
     * Sort by matching country first (region affinity).
     */
    public static function byCountryAffinity(OfferCollection $offers, string $userCountry): OfferCollection
    {
        $userCountry = strtoupper($userCountry);

        return $offers->sort(function (Offer $a, Offer $b) use ($userCountry) {
            $aMatch = ($a->country() === $userCountry) ? 0 : 1;
            $bMatch = ($b->country() === $userCountry) ? 0 : 1;

            if ($aMatch === $bMatch) {
                return 0;
            }
            return $aMatch <=> $bMatch;
        });
    }
}
