<?php

declare(strict_types=1);

namespace OCWM\Region;

/**
 * FallbackPolicy
 * MENA → US fallback (spec + ZIP)
 */
final class FallbackPolicy
{
    private const MENA = ['AE','SA','KW','QA','BH','OM'];

    public function resolve(string $region): string
    {
        $r = strtoupper(trim($region));

        if (in_array($r, self::MENA, true)) {
            return 'US';
        }

        return $r ?: 'US';
    }
}
