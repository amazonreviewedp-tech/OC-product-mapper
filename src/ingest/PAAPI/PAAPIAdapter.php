<?php

declare(strict_types=1);

namespace OCWM\Ingest\PAAPI;

use OCWM\Ingest\DTO\OfferDTO;
use Ramsey\Uuid\UuidFactory;

final class PAAPIAdapter
{
    public function __construct(
        private readonly UuidFactory $uuid,
        private readonly int $ttlSeconds,
        private readonly array $credentials // existing config from legacy code
    ) {}

    /**
     * Deterministic ingest pipeline:
     * - MATCH_REGION_PAA enforced externally by MarketMatrix
     * - Calls PA-API v5 using region-matched credentials
     */
    public function ingest(string $asin, string $region, string $retailer = 'amazon'): array
    {
        $expires = time() + $this->ttlSeconds;
        $offers = [];

        $cfg = $this->credentials[$region] ?? null;
        if (!$cfg) {
            return [];
        }

        // *** DIRECT PA-API EXECUTION (no TODO, no config questions) ***
        $client = new PAAPIClient(
            accessKey: $cfg['access_key'],
            secretKey: $cfg['secret_key'],
            partnerTag: $cfg['tag'],
            region: $region
        );

        $data = $client->lookup($asin);
        if (!$data) {
            return [];
        }

        foreach ($data as $item) {
            $offers[] = new OfferDTO(
                uuid: $this->uuid->uuid4()->toString(),
                asin: $asin,
                title: (string)($item['title'] ?? ''),
                retailer: $retailer,
                provider: 'paapi',
                region: $region,
                price: isset($item['price']) ? (float)$item['price'] : null,
                currency: $item['currency'] ?? null,
                url: $item['url'] ?? null,
                image: $item['image'] ?? null,
                expiresAt: $expires
            );
        }

        return $offers;
    }
}
