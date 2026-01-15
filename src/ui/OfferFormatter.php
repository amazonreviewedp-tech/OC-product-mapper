<?php

declare(strict_types=1);

namespace OCWM\UI;

use OCWM\Offer\Offer;

/**
 * OfferFormatter
 *
 * Stateless formatting helpers for display:
 * - currency formatting
 * - price range formatting
 * - count labels
 *
 * No HTML here — pure strings. Template layer decides markup.
 */
final class OfferFormatter
{
    /**
     * Format single price.
     * Example: 199.99 → "$199.99"
     *
     * @param Offer $offer
     * @return string|null
     */
    public static function formatPrice(Offer $offer): ?string
    {
        $price = $offer->price();
        $currency = $offer->currency();

        if ($price === null) {
            return null;
        }

        return self::formatCurrency($price, $currency);
    }

    /**
     * Format price range: "$199 – $349"
     *
     * @param float|null $min
     * @param float|null $max
     * @param string|null $currency
     * @return string|null
     */
    public static function formatRange(?float $min, ?float $max, ?string $currency): ?string
    {
        if ($min === null && $max === null) {
            return null;
        }

        // Single value
        if ($min !== null && $max !== null && $min === $max) {
            return self::formatCurrency($min, $currency);
        }

        $minStr = $min !== null ? self::formatCurrency($min, $currency) : null;
        $maxStr = $max !== null ? self::formatCurrency($max, $currency) : null;

        if ($minStr && $maxStr) {
            return "{$minStr} – {$maxStr}";
        }

        return $minStr ?? $maxStr;
    }

    /**
     * Format labels like "7 offers" or "1 offer".
     */
    public static function formatCount(int $count): string
    {
        return $count === 1 ? '1 offer' : "{$count} offers";
    }

    /**
     * Lower-level currency formatting.
     */
    private static function formatCurrency(float $value, ?string $currency): string
    {
        // Minimal safe formatting — avoids intl dependency
        $formatted = number_format($value, 2, '.', ',');

        if ($currency) {
            return "{$currency} {$formatted}";
        }

        return $formatted;
    }
}
