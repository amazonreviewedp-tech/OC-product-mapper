<?php

declare(strict_types=1);

namespace OCWM\Offer;

/**
 * OfferDeduplicator
 *
 * Removes duplicate offers for the same canonical retailer + country.
 *
 * Example:
 *   Amazon US (asin A) + Amazon US (asin B) → choose lowest price or first non-null
 *
 * Deduping logic:
 * 1) Group by canonical slug + country (null country groups separately)
 * 2) Select best per group by:
 *    - cheapest non-null price
 *    - otherwise first offer encountered
 */
final class OfferDeduplicator
{
    public static function dedupe(OfferCollection $offers): OfferCollection
    {
        $groups = [];

        foreach ($offers as $offer) {
            $key = strtolower($offer->canonical()) . '|' . (string) $offer->country();
            $groups[$key] ??= [];
            $groups[$key][] = $offer;
        }

        $deduped = [];

        foreach ($groups as $group) {
            /** @var Offer[] $group */
            $best = null;

            foreach ($group as $offer) {
                if ($best === null) {
                    $best = $offer;
                    continue;
                }

                $bestPrice = $best->price();
                $offerPrice = $offer->price();

                // If current best has no price & new offer has price → take offer
                if ($bestPrice === null && $offerPrice !== null) {
                    $best = $offer;
                    continue;
                }

                // If both have prices → choose cheapest
                if ($bestPrice !== null && $offerPrice !== null) {
                    if ($offerPrice < $bestPrice) {
                        $best = $offer;
                    }
                    continue;
                }

                // If neither has price → keep first
            }

            if ($best !== null) {
                $deduped[] = $best;
            }
        }

        return new OfferCollection($deduped);
    }
}
