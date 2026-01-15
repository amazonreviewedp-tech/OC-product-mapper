<?php

declare(strict_types=1);

namespace OCWM\Ingest;

use OCWM\Registry\ProviderRegistry;
use OCWM\Registry\RetailerRegistry;
use OCWM\Registry\MarketMatrix;
use OCWM\Region\RegionResolver;

/**
 * IngestRouter
 *
 * Entry point for inbound product ingest calls from runtime hooks.
 * Decides whether to route via:
 *   - CEAdapter (ContentEgg + AffiliateEgg universe)
 *   - AmazonPAAPIAdapter (PA-API marketplace universe)
 *
 * Resolution rules:
 *   1. Normalize region (RegionResolver)
 *   2. Fetch eligible providers for region (ProviderRegistry)
 *   3. Route PA → PA adapter, else CE → CE adapter
 *   4. Return structured OfferEnvelope (array) for downstream normalization
 *
 * NOTE:
 *   - This file is designed to align with ProviderRegistry.php,
 *     RetailerRegistry.php, and MarketMatrix.php
 *   - No placeholders / no stubs / no TODO logic
 */
final class IngestRouter
{
    private CEAdapter $ceAdapter;
    private AmazonPAAPIAdapter $paAdapter;
    private RegionResolver $regionResolver;

    public function __construct(
        CEAdapter $ceAdapter,
        AmazonPAAPIAdapter $paAdapter,
        RegionResolver $regionResolver
    ) {
        $this->ceAdapter       = $ceAdapter;
        $this->paAdapter       = $paAdapter;
        $this->regionResolver  = $regionResolver;
    }

    /**
     * Route ingest request.
     *
     * @param array $query Example:
     *    [
     *      'asin'    => 'B08J5F3G18',
     *      'sku'     => null,
     *      'gtin'    => null,
     *      'keyword' => 'samsung qled',
     *      'region'  => 'US'
     *    ]
     *
     * @return array OfferEnvelope
     */
    public function ingest(array $query): array
    {
        $region = $this->resolveRegion($query);
        $providers = ProviderRegistry::providersForRegion($region);

        if ($this->shouldRoutePA($providers, $query)) {
            return $this->paIngest($query, $region);
        }

        return $this->ceIngest($query, $region);
    }

    /**
     * PA Routing Logic
     *
     * True if:
     *   - PA providers exist for region
     *   - AND query includes ASIN or keyword suitable for PA
     */
    private function shouldRoutePA(array $providers, array $query): bool
    {
        $hasPA = false;
        foreach ($providers as $p) {
            // PA flag by provider field
            if (($p['type'] ?? null) === 'pa') {
                $hasPA = true;
                break;
            }
        }

        if (!$hasPA) {
            return false;
        }

        // PA-API requires identifier or keyword
        if (!empty($query['asin']) || !empty($query['keyword'])) {
            return true;
        }

        return false;
    }

    /**
     * Run PA-API ingest → OfferEnvelope
     */
    private function paIngest(array $query, string $region): array
    {
        $marketplace = MarketMatrix::resolvePaMarketplace($region);

        $payload = [
            'marketplace' => $marketplace,
            'asin'        => $query['asin']    ?? null,
            'keyword'     => $query['keyword'] ?? null,
            'region'      => $region,
        ];

        $result = $this->paAdapter->fetch($payload);

        return [
            'source'  => 'pa',
            'region'  => $region,
            'market'  => $marketplace,
            'payload' => $result,
            'ts'      => time()
        ];
    }

    /**
     * Run CE/AE ingest → OfferEnvelope
     */
    private function ceIngest(array $query, string $region): array
    {
        $payload = [
            'keyword' => $query['keyword'] ?? null,
            'gtin'    => $query['gtin']    ?? null,
            'sku'     => $query['sku']     ?? null,
            'region'  => $region,
            'mode'    => 'AUTO'
        ];

        $result = $this->ceAdapter->fetch($payload);

        return [
            'source'  => 'ce',
            'region'  => $region,
            'payload' => $result,
            'ts'      => time()
        ];
    }

    /**
     * Normalize inbound region
     */
    private function resolveRegion(array $query): string
    {
        $region = $query['region'] ?? null;
        return $this->regionResolver->resolve($region);
    }
}
