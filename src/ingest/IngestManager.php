<?php

declare(strict_types=1);

namespace OCWM\ingest;

use OCWM\db\ProductsDAO;
use OCWM\db\OffersDAO;
use OCWM\core\Logger;
use OCWM\ingest\Normalizer;
use OCWM\ingest\CEIngest;
use OCWM\ingest\PAIngest;
use OCWM\ingest\TTLManager;
use OCWM\registry\ProviderRegistry;
use OCWM\region\RegionResolver;
use OCWM\core\ErrorCodes;

final class IngestManager
{
    private CEIngest $ce;
    private PAIngest $pa;
    private Normalizer $normalizer;
    private TTLManager $ttl;
    private ProductsDAO $products;
    private OffersDAO $offers;
    private Logger $logger;
    private RegionResolver $resolver;

    public function __construct(
        CEIngest $ce,
        PAIngest $pa,
        Normalizer $normalizer,
        TTLManager $ttl,
        ProductsDAO $products,
        OffersDAO $offers,
        Logger $logger
    ) {
        $this->ce         = $ce;
        $this->pa         = $pa;
        $this->normalizer = $normalizer;
        $this->ttl        = $ttl;
        $this->products   = $products;
        $this->offers     = $offers;
        $this->logger     = $logger;
        $this->resolver   = new RegionResolver();
    }

    public function ingest(int $productId, string $region): bool
    {
        try {
            if (!$this->ttl->isExpired($productId)) {
                return true;
            }

            $region = $this->resolver->resolve($region);

            $product = $this->products->getByWcId($productId);
            if (!$product) {
                $this->logger->warn("No product row for wc_product {$productId}");
                $this->ttl->markFailure($productId, ErrorCodes::NO_PRODUCT_ROW);
                return false;
            }

            $canonical = $product['canonical_ids'] ?? null;
            if (!$canonical) {
                $this->logger->warn("No canonical IDs for product {$productId}");
                $this->ttl->markFailure($productId, ErrorCodes::NORMALIZER_NO_MATCH);
                return false;
            }

            $ceRaw = $this->ce->fetch($canonical, $region);

            $paRaw = null;
            if ($this->requiresPaFallback($ceRaw)) {
                $paRaw = $this->pa->fetch($canonical, $region);
            }

            $normalized = $this->normalizer->mergeAndNormalize($productId, $ceRaw, $paRaw, $region);

            if (empty($normalized['offers'])) {
                $this->logger->warn("No offers normalized for product {$productId}");
                $this->ttl->markFailure($productId, ErrorCodes::CE_NO_DATA);
                return false;
            }

            $this->offers->replaceProductOffers(
                $productId,
                $normalized['offers']
            );

            if (!empty($normalized['canonical_ids'])) {
                $this->products->updateCanonicalIds($productId, $normalized['canonical_ids']);
            }

            $this->ttl->markSuccess($productId);
            return true;

        } catch (\Throwable $e) {
            $this->logger->error("Ingest Exception for product {$productId}: {$e->getMessage()}");
            $this->ttl->markFailure($productId, ErrorCodes::PA_UNKNOWN);
            return false;
        }
    }

    private function requiresPaFallback(?array $ceRaw): bool
    {
        if (!$ceRaw || empty($ceRaw['offers'])) {
            return true;
        }

        foreach ($ceRaw['offers'] as $offer) {
            if (!isset($offer['price']) || $offer['price'] === null) {
                return true;
            }
        }

        return false;
    }
}
