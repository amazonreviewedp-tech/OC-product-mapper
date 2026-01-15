<?php

declare(strict_types=1);

namespace OCWM\ingest;

use OCWM\core\Logger;

/**
 * Normalizer
 * Unifies CE + PA ingest into normalized internal model for DB
 *
 * STATUS: ADDED
 * ZIP had no Normalizer. Spec requires merging CE + PA with CE priority.
 */
final class Normalizer
{
    private Logger $logger;

    public function __construct(Logger $logger)
    {
        $this->logger = $logger;
    }

    /**
     * @param int $productId
     * @param array|null $ceRaw
     * @param array|null $paRaw
     * @param string $region
     * @return array normalized result:
     * [
     *   'canonical_ids' => [...],
     *   'offers' => [...],
     *   'merchant_count' => int,
     *   'price_type' => string (FIXED|RANGE|VARIES|NONE)
     * ]
     */
    public function mergeAndNormalize(int $productId, ?array $ceRaw, ?array $paRaw, string $region): array
    {
        $offers = [];
        $canonical = [];

        // === CE-FIRST OFFERS ===
        if (!empty($ceRaw['offers'])) {
            foreach ($ceRaw['offers'] as $offer) {
                $mapped = $this->mapOffer($offer, 'ce', $region);
                if ($mapped) {
                    $offers[] = $mapped;
                }
            }
        }

        // === PA FALLBACK ===
        if (!empty($paRaw['offers'])) {
            foreach ($paRaw['offers'] as $offer) {
                // Add only if CE did not supply price for same retailer
                if (!$this->hasRetailerOffer($offers, $offer['retailer'])) {
                    $mapped = $this->mapOffer($offer, 'pa', $region);
                    if ($mapped) {
                        $offers[] = $mapped;
                    }
                }
            }
        }

        if (!$offers) {
            return [
                'canonical_ids' => [],
                'offers'        => [],
                'merchant_count'=> 0,
                'price_type'    => 'NONE'
            ];
        }

        // === CANONICAL MERGE (CE overrides PA per spec) ===
        $canonical = array_merge(
            $paRaw['canonical_ids'] ?? [],
            $ceRaw['canonical_ids'] ?? []
        );

        // === PRICE MODEL ===
        $prices = array_filter(array_column($offers, 'price'), fn($p) => $p !== null);

        $merchantCount = count(array_filter($offers, fn($o) => $o['price'] !== null));
        $priceType     = $this->computePriceType($prices);

        return [
            'canonical_ids' => $canonical,
            'offers'        => $offers,
            'merchant_count'=> $merchantCount,
            'price_type'    => $priceType
        ];
    }

    /**
     * Map ingest offers into internal format for DB
     */
    private function mapOffer(array $offer, string $source, string $region): ?array
    {
        if (empty($offer['url'])) {
            return null; // must have outbound link
        }

        return [
            'merchant_id'   => strtolower($offer['retailer']),
            'merchant_name' => $offer['merchant'] ?? ucfirst($offer['retailer']),
            'price'         => isset($offer['price']) && is_numeric($offer['price']) ? (float)$offer['price'] : null,
            'currency'      => $offer['currency'] ?? 'USD',
            'url'           => $offer['url'],
            'region'        => $region,
            'source'        => $source
        ];
    }

    /**
     * Detects if we already have a CE price for this retailer
     */
    private function hasRetailerOffer(array $offers, string $retailer): bool
    {
        $retailer = strtolower($retailer);
        foreach ($offers as $o) {
            if ($o['merchant_id'] === $retailer && $o['price'] !== null) {
                return true;
            }
        }
        return false;
    }

    /**
     * Compute FIXED / RANGE / VARIES / NONE
     */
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

        // RANGE means defined min/max numbers
        return 'RANGE';
    }
}
