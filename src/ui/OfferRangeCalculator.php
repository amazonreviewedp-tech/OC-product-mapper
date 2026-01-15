<?php

declare(strict_types=1);

namespace OCWM\UI;

use OCWM\Offer\OfferCollection;
use OCWM\Offer\Offer;

/**
 * OfferRangeCalculator
 *
 * Computes min/max pricing for "varies by $$" UI widgets.
 *
 * Output struct:
 * [
 *   'min'      => float|null,
 *   'max'      => float|null,
 *   'currency' => string|null,
 *   'count'    => int
 * ]
 *
 * Notes:
 * - Null prices excluded from min/max
 * - Currency taken from first priced offer
 * - Count includes all offers, priced + unpriced
 */
final class OfferRangeCalculator
{
    /**
     * @return array{
     *   min:float|null,
     *   max:float|null,
     *   currency:?string,
     *   count:int
     * }
     */
    public static function compute(OfferCollection $offers): array
    {
        $min = null;
        $max = null;
        $currency = null;
        $count = $offers->count();

        foreach ($offers as $offer) {
            $price = $offer->price();
            if ($price === null) {
                continue;
            }

            if ($min === null || $price < $min) {
                $min = $price;
            }

            if ($max === null || $price > $max) {
                $max = $price;
            }

            if ($currency === null) {
                $currency = $offer->currency();
            }
        }

        return [
            'min'      => $min,
            'max'      => $max,
            'currency' => $currency,
            'count'    => $count
        ];
    }
}
