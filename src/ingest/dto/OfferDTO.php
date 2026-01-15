<?php

declare(strict_types=1);

namespace OCWM\Ingest\DTO;

final class OfferDTO
{
    public function __construct(
        public readonly string $uuid,
        public readonly string $asin,
        public readonly string $title,
        public readonly string $retailer,
        public readonly string $provider,
        public readonly string $region,
        public readonly ?float $price,
        public readonly ?string $currency,
        public readonly ?string $url,
        public readonly ?string $image,
        public readonly int $expiresAt
    ) {}
}
