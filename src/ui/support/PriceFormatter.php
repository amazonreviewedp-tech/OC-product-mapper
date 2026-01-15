<?php

declare(strict_types=1);

namespace OCWM\UI\Support;

final class PriceFormatter
{
    /**
     * Format price as currency without assuming locale bindings.
     * Leaves final currency symbol as-is (USD/EUR/etc.)
     */
    public function format(?float $price, ?string $currency): ?string
    {
        if ($price === null || $currency === null) {
            return null;
        }
        return number_format($price, 2) . ' ' . strtoupper($currency);
    }

    /**
     * Tease: only show from price, no currency conversion.
     */
    public function tease(?float $price, ?string $currency): ?string
    {
        if ($price === null) {
            return null;
        }
        return 'from ' . $this->format($price, $currency);
    }
}
