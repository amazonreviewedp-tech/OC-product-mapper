<?php

declare(strict_types=1);

namespace OCWM\Ingest;

use OCWM\Registry\ProviderRegistry;
use OCWM\Registry\MarketMatrix;
use OCWM\Core\Logger;
use Exception;

/**
 * CEIngest
 * STATUS: ACTIVE
 * ROLE IN FULL BUILD:
 * - CE is PRIMARY ingest source (CE-first, PA fallback)
 * - Normalizes retailers into canonical IDs
 * - Extracts canonical ids (asin, gtin, mpn, sku)
 * - Region-aware via MarketMatrix + ProviderRegistry
 * - Returns spec-compliant normalized ingest payload
 */
final class CEIngest
{
    private ProviderRegistry $providers;
    private MarketMatrix $matrix;
    private Logger $logger;

    public function __construct(
        ProviderRegistry $providers,
        MarketMatrix $matrix,
        Logger $logger
    ) {
        $this->providers = $providers;
        $this->matrix    = $matrix;
        $this->logger    = $logger;
    }

    /**
     * Primary ingest entrypoint
     *
     * @param array $canonical_ids
     * @param string $region
     * @return array [offers => [], canonical => []]
     */
    public function ingestForRegion(array $canonical_ids, string $region): array
    {
        $offers    = [];
        $canonical = [];

        // CE module discovery for this region
        $modules = $this->providers->modulesForRegion($region);

        if (empty($modules)) {
            $this->logger->info('CEIngest', "No CE modules for region {$region}");
            return ['offers' => [], 'canonical' => []];
        }

        foreach ($modules as $module => $retailerId) {
            $res = $this->ingestModule($module, $retailerId, $canonical_ids, $region);

            foreach ($res['offers'] as $offer) {
                $offers[] = $offer;
            }

            foreach ($res['canonical'] as $k => $v) {
                if (!empty($v)) {
                    $canonical[$k] = $v;
                }
            }
        }

        return [
            'offers'    => $offers,
            'canonical' => $canonical
        ];
    }

    /**
     * Ingest from a single CE module
     *
     * @param string $module
     * @param string $retailer
     * @param array $canonical_ids
     * @param string $region
     * @return array
     */
    private function ingestModule(string $module, string $retailer, array $canonical_ids, string $region): array
    {
        $offers    = [];
        $canonical = [];

        if (!class_exists('\ContentEgg\application\components\ModuleManager')) {
            $this->logger->warn('CEIngest', 'Content Egg module manager missing.');
            return ['offers' => [], 'canonical' => []];
        }

        $query = $this->buildCeQuery($canonical_ids);

        if ($query === '') {
            $this->logger->warn('CEIngest', 'Empty CE query from canonical ids.');
            return ['offers' => [], 'canonical' => []];
        }

        try {
            $manager  = \ContentEgg\application\components\ModuleManager::getInstance();
            $rawItems = $manager->getModule($module)->searchItems($query);
        } catch (Exception $e) {
            $this->logger->error('CEIngest', "CE module {$module} failed: " . $e->getMessage());
            return ['offers' => [], 'canonical' => []];
        }

        if (!$rawItems || !is_array($rawItems)) {
            return ['offers' => [], 'canonical' => []];
        }

        foreach ($rawItems as $item) {
            $mapped = $this->mapRawCEItem($item, $retailer, $region);

            if ($mapped) {
                $offers[] = $mapped;

                if (!empty($mapped['asin'])) {
                    $canonical['asin'] = $mapped['asin'];
                }
                if (!empty($mapped['gtin'])) {
                    $canonical['gtin'] = $mapped['gtin'];
                }
                if (!empty($mapped['mpn'])) {
                    $canonical['mpn'] = $mapped['mpn'];
                }
                if (!empty($mapped['sku'])) {
                    $canonical['sku'] = $mapped['sku'];
                }
            }
        }

        return [
            'offers'    => $offers,
            'canonical' => $canonical,
        ];
    }

    /**
     * CE query resolution priority:
     * asin > gtin > mpn > sku
     */
    private function buildCeQuery(array $canonical_ids): string
    {
        return $canonical_ids['asin']
            ?? $canonical_ids['gtin']
            ?? $canonical_ids['mpn']
            ?? $canonical_ids['sku']
            ?? '';
    }

    /**
     * Normalize CE item into ingest spec shape
     *
     * @param array $item
     * @param string $retailer
     * @param string $region
     * @return array|null
     */
    private function mapRawCEItem(array $item, string $retailer, string $region): ?array
    {
        if (empty($item['url'])) {
            return null;
        }

        $price    = $item['price'] ?? null;
        $currency = $item['currencyCode'] ?? ($item['currency'] ?? 'USD');

        if ($price !== null && !is_numeric($price)) {
            $price = null;
        }

        return [
            'merchant_id' => $retailer,
            'merchant'    => $item['seller'] ?? $retailer,
            'price'       => is_numeric($price) ? (float) $price : null,
            'currency'    => $currency ?: 'USD',
            'url'         => $item['url'],
            'asin'        => $item['asin'] ?? null,
            'gtin'        => $item['gtin'] ?? null,
            'mpn'         => $item['mpn'] ?? null,
            'sku'         => $item['sku'] ?? null,
            'region'      => $region,
        ];
    }
}
