<?php

declare(strict_types=1);

namespace OCWM\Registry;

final class Retailer
{
    public function __construct(
        public readonly string $id,
        public readonly string $label,
        public readonly array $regions,
        public readonly string $type // "direct", "marketplace", "oem"
    ) {}
}
