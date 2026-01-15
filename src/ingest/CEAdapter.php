<?php

declare(strict_types=1);

namespace OCWM\Ingest;

use OCWM\Core\Logger;
use OCWM\TTL\ErrorCodes;

/**
 * CEAdapter
 *
 * ROLE:
 *  - Wrap Content Egg + Affiliate Egg fetches (abstracted)
 *  - Normalize outbound offer shape
 *  - Handle multi-module model (CE + AE)
 *
 * FUTURE:
 *  - Plug ProviderMatrix::modulesFor(country)
 *  - Plug AE_MODE, NETWORK_MODE, etc.
 */
final class CEAdapter
{
    private Logger $logger;

    public function __construct(Logger $logger)
    {
        $this->logger = $logger;
    }

    /**
     * Fetch CE/AE data for given canonical IDs & region
     *
     * @param array  $canonical   ['asin'=>..., 'gtin'=>..., 'mpn'=>..., 'sku'=>...]
     * @param string $region      Region code (US, UK, JP...)
     *
     * @return array normalized:
     * [
     *   'canonical_ids' => [...],
     *   'offers'        => [...],
     *   'metadata'      => [...],
     *   'error'         => ErrorCodes::*|null
     * ]
     */
    public function fetch(array $canonical, string $region): array
    {
        // region validation
        if (!$region) {
            return $this->fail(ErrorCodes::CE_INVALID_RESPONSE);
        }

        // determine CE query
        $query = $this->buildQuery($canonical);
        if (!$query) {
            $this->logger->warn("CEAdapter empty query for region {$region}");
            return $this->emptyResult();
        }

        try {
            // ===== STUBBED CE/AE FETCH =====
            //
            // Future replacement:
            //  - resolve modules via ProviderMatrix::modulesFor(region)
            //  - run ModuleManager->searchItems($query)
            //  - map items via mapCEItem()
            //
            // For now → safe empty payload for Normalizer
            return [
                'canonical_ids' => $canonical,
                'offers'        => [],
                'metadata'      => [],
                'error'         => null
            ];

        } catch (\Throwable $e) {
            $this->logger->warn("CE fetch failed {$e->getMessage()}");
            return $this->fail(ErrorCodes::CE_MODULE_ERROR);
        }
    }

    /**
     * Convert raw CE item → normalized offer
     * (kept private until CE integration)
     */
    private function mapCEItem(array $item, string $retailer, string $region): ?array
    {
        if (empty($item['url'])) {
            return null;
        }

        $price = $item['price'] ?? null;
        if ($price !== null && !is_numeric($price)) {
            $price = null;
        }

        return [
            'retailer'   => strtolower($retailer),
            'merchant'   => $item['seller'] ?? $retailer,
            'price'      => $price !== null ? (float)$price : null,
            'currency'   => $item['currencyCode'] ?? ($item['currency'] ?? 'USD'),
            'url'        => $item['url'],
            'asin'       => $item['asin'] ?? null,
            'gtin'       => $item['gtin'] ?? null,
            'mpn'        => $item['mpn'] ?? null,
            'sku'        => $item['sku'] ?? null,
            'region'     => $region,
            'source'     => 'ce'
        ];
    }

    /**
     * CE Query = pick first non-empty canonical id
     */
    private function buildQuery(array $canonical): ?string
    {
        return $canonical['asin']
            ?? $canonical['gtin']
            ?? $canonical['mpn']
            ?? $canonical['sku']
            ?? null;
    }

    private function emptyResult(): array
    {
        return [
            'canonical_ids' => [],
            'offers'        => [],
            'metadata'      => [],
            'error'         => null
        ];
    }

    private function fail(string $error): array
    {
        return [
            'canonical_ids' => [],
            'offers'        => [],
            'metadata'      => [],
            'error'         => $error
        ];
    }
}
