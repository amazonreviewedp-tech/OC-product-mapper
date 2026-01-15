<?php

declare(strict_types=1);

namespace OCWM\ui\support;

/**
 * PriceModel
 *
 * STATUS: ADDED
 * Provides unified price formatting for PDP + Archive renderers.
 */
final class PriceModel
{
    /**
     * Compute Archive teaser display
     *
     * @param array $prices numeric floats (filtered upstream)
     * @param int $merchantCount
     * @param string|null $currencyOverride
     * @return string
     */
    public function archiveTeaser(array $prices, int $merchantCount, ?string $currencyOverride = null): string
    {
        if (empty($prices)) {
            return 'See Details';
        }

        $min = min($prices);
        $max = max($prices);

        // single merchant
        if ($merchantCount <= 1) {
            return $this->fmt($min, $currencyOverride);
        }

        // range
        if ($min !== $max) {
            return sprintf(
                '%s–%s',
                $this->fmt($min, $currencyOverride),
                $this->fmt($max, $currencyOverride)
            );
        }

        // multi-merchant same price
        return 'From ' . $this->fmt($min, $currencyOverride);
    }

    /**
     * PDP price block header formatting
     *
     * @param array $prices
     * @param string|null $currencyOverride
     * @return string
     */
    public function pdpDisplay(array $prices, ?string $currencyOverride = null): string
    {
        if (empty($prices)) {
            return 'See Details';
        }

        $min = min($prices);
        $max = max($prices);

        if ($min === $max) {
            return $this->fmt($min, $currencyOverride);
        }

        return sprintf(
            '%s – %s',
            $this->fmt($min, $currencyOverride),
            $this->fmt($max, $currencyOverride)
        );
    }

    /**
     * Currency formatter
     *
     * @param float $value
     * @param string|null $currencyOverride
     * @return string
     */
    private function fmt(float $value, ?string $currencyOverride): string
    {
        $currency = $currencyOverride ?: 'USD'; // fallback if no currency defined

        // Simple formatting; caller may enhance with intl or custom hooks
        return match (strtoupper($currency)) {
            'USD' => '$' . number_format($value, 2),
            'EUR' => '€' . number_format($value, 2),
            'GBP' => '£' . number_format($value, 2),
            'JPY' => '¥' . number_format($value, 0),
            'AUD' => 'A$' . number_format($value, 2),
            'CAD' => 'C$' . number_format($value, 2),
            default => number_format($value, 2) . ' ' . strtoupper($currency)
        };
    }
}
