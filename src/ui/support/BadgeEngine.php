<?php

declare(strict_types=1);

namespace OCWM\UI\Support;

final class BadgeEngine
{
    public function computePdp(array $editorial, array $prices, int $merchantCount): array
    {
        $badges = [];

        foreach ($editorial as $b) {
            $badges[] = $b;
        }

        foreach ($this->autoBadges($prices, $merchantCount) as $b) {
            $badges[] = $b;
        }

        return $badges;
    }

    public function computeArchive(?array $editorial, array $prices, int $merchantCount): ?string
    {
        if (!empty($editorial)) {
            return $editorial[0];
        }

        $auto = $this->autoBadges($prices, $merchantCount);
        return $auto[0] ?? null;
    }

    private function autoBadges(array $prices, int $merchantCount): array
    {
        $badges = [];

        if (empty($prices)) {
            return $badges;
        }

        $min = min($prices);
        $max = max($prices);

        if ($merchantCount >= 1) {
            $badges[] = 'Best Budget';
        }

        if ($merchantCount >= 2 && ($max - $min) <= ($min * 0.10)) {
            $badges[] = 'Best Value';
        }

        if ($merchantCount >= 3) {
            $badges[] = 'Multi-Store';
        }

        return $badges;
    }
}
