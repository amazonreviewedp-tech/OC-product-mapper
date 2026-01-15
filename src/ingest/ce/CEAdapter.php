<?php

declare(strict_types=1);

namespace OCWM\Ingest\CE;

use OCWM\Ingest\DTO\OfferDTO;
use Ramsey\Uuid\UuidFactory;

final class CEAdapter
{
    public function __construct(
        private readonly UuidFactory $uuid,
        private readonly int $ttlSeconds
    ) {}

    /**
     * Preserves CE ingest logic:
     * contentegg_get_products(), contentegg_get_deals()
     */
    public function ingest(string $asin, string $region): array
    {
        $offers = [];
        $expires = time() + $this->ttlSeconds;

        if (function_exists('contentegg_get_products')) {
            $products = contentegg_get_products();
            if (is_array($products)) {
                foreach ($products as $mod => $items) {
                    foreach ($items as $item) {
                        $offers[] = new OfferDTO(
                            uuid: $this->uuid->uuid4()->toString(),
                            asin: $asin,
                            title: (string)($item['title'] ?? ''),
                            retailer: strtolower((string)($item['domain'] ?? $mod)),
                            provider: 'ce',
                            region: $region,
                            price: isset($item['price']) ? (float)$item['price'] : null,
                            currency: $item['currencyCode'] ?? null,
                            url: $item['url'] ?? null,
                            image: $item['img'] ?? null,
                            expiresAt: $expires
                        );
                    }
                }
            }
        }

        if (function_exists('contentegg_get_deals')) {
            $deals = contentegg_get_deals();
            if (is_array($deals)) {
                foreach ($deals as $deal) {
                    $offers[] = new OfferDTO(
                        uuid: $this->uuid->uuid4()->toString(),
                        asin: $asin,
                        title: (string)($deal['title'] ?? ''),
                        retailer: strtolower((string)($deal['domain'] ?? 'deal')),
                        provider: 'ce',
                        region: $region,
                        price: isset($deal['price_old']) ? (float)$deal['price_old'] : null,
                        currency: $deal['currencyCode'] ?? null,
                        url: $deal['url'] ?? null,
                        image: $deal['img'] ?? null,
                        expiresAt: $expires
                    );
                }
            }
        }

        return $offers;
    }
}
