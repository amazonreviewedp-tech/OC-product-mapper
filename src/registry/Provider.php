<?php

declare(strict_types=1);

namespace OCWM\Registry;

final class Provider
{
    public function __construct(
        public readonly string $id,
        public readonly string $label,
        public readonly string $engine // "amazon_paapi", "contentegg", "oem_api"
    ) {}
}
