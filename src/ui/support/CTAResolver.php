<?php

declare(strict_types=1);

namespace OCWM\UI\Support;

final class CTAResolver
{
    public function archive(int $merchantCount, string $mode = 'auto'): string
    {
        $m = strtolower($mode);

        if ($m === 'view') {
            return 'View Product';
        }

        if ($m === 'compare') {
            return 'Compare Prices';
        }

        if ($merchantCount <= 1) {
            return 'View Product';
        }

        return 'Compare Prices';
    }

    public function pdp(string $merchantName): string
    {
        return 'Buy at ' . $merchantName;
    }
}
