<?php

declare(strict_types=1);

namespace OCWM\Ingest;

use OCWM\Core\Logger;

/**
 * OfferNormalizer
 *
 * ROLE:
 *  - Merge CE-first + PA-fallback
 *  - Produce canonical_ids + offers + merchant_count + price_type
 *  - Inputs are adapter outputs (CEAdapter / AmazonPAAPIAdapter)
 *
 * MODEL-B TTL-SOFT:
 *  - CE is authoritative when present
 *  - PA fills gaps (missing retailers or missing prices)
 */
final class OfferNormalizer
{
    private Logger $logger;

    public function __construct(Logger $logger)
    {
        $this->logger = $logger;
    }

    /**
     * @param array|null $ceRaw payload from CEAdapter->fetch()
     * @param array|null $paRaw payload from AmazonPAAPIAdapter->fetch()
     * @param string     $region
     *
     * @return array shape:
     * [
     *   'canonical_ids' => [...],
     *   'offers'        => [...],
     *   'merchant_count'=> int,
     *   'price_type'    => FIXED|RANGE|NONE
     * ]
     */
    public function normalize(?array $ceRaw, ?array $paRaw, string $region): array
    {
        $offersCE = $ceRaw['offers'] ?? [];
        $offersPA = $paRaw['offers'] ?? [];

        // CE-FIRST merge
        $merged = [];

        foreach ($offersCE as $o) {
            $mapped = $this->mapOffer($o, 'ce', $region);
            if ($mapped) {
                $merged[] = $mapped;
            }
        }

        // PA fallback (only fill if retailer missing or price null)
        foreach ($offersPA as $o) {
            $ret = strtolower($o['retailer'] ?? '');
            $needs = true;

            foreach ($merged as $existing) {
                if ($existing['merchant_id'] === $ret && $existing['price'] !== null) {
                    $needs = false;
                    break;
                }
            }

            if ($needs) {
                $mapped = $this->mapOffer($o, 'pa', $region);
                if ($mapped) {
                    $merged[] = $mapped;
                }
            }
        }

        if (empty($merged)) {
            return [
                'canonical_ids' => [],
                'offers'        => [],
                'merchant_count'=> 0,
                'price_type'    => 'NONE'
            ];
        }

        // canonical merge with CE priority
        $canonical = array_merge(
            $paRaw['canonical_ids'] ?? [],
            $ceRaw['canonical_ids'] ?? []
        );

        // price model
        $prices = array_filter(array_column($merged, 'price'), fn($p) => $p !== null);
        $merchantCount = count($prices);
        $priceType = $this->computePriceType($prices);

        return [
            'canonical_ids' => $canonical,
            'offers'        => $merged,
            'merchant_count'=> $merchantCount,
            'price_type'    => $priceType
        ];
    }

    private function mapOffer(array $o, string $source, string $region): ?array
    {
        if (empty($o['url'])) {
            return null;
        }

        $retailer = strtolower($o['retailer'] ?? '');
        $merchant = $o['merchant'] ?? $retailer;

        $price = $o['price'] ?? null;
        if ($price !== null && !is_numeric($price)) {
            $price = null;
        }

        return [
            'merchant_id'   => $retailer,
            'merchant_name' => $merchant,
            'price'         => $price !== null ? (float)$price : null,
            'currency'      => $o['currency'] ?? 'USD',
            'url'           => $o['url'],
            'region'        => $region,
            'source'        => $source
        ];
    }

    private function computePriceType(array $prices): string
    {
        if (empty($prices)) {
            return 'NONE';
        }

        $min = min($prices);
        $max = max($prices);

        if ($min === $max) {
            return 'FIXED';
        }

        return 'RANGE';
    }
}
