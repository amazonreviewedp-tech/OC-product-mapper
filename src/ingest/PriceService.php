<?php

declare(strict_types=1);

namespace OCWM\Ingest;

use OCWM\UI\OfferResolver;
use OCWM\Registry\RetailerRegistry;
use OCWM\Registry\MarketMatrix;
use OCWM\Region\RegionResolver;

/**
 * PriceService
 *
 * Facade for ingestion → mapping → storage → resolution.
 *
 * Usage example:
 *
 *   $service = new PriceService($regionCode, $countryCode);
 *   $service->ingestCE($ceResults);
 *   $service->ingestPA($paResult);
 *   $offers = $service->resolveOffers();
 */
final class PriceService
{
    private string $region;
    private string $country;

    private ProviderMapper $mapper;
    private OfferStore     $store;
    private OfferResolver  $resolver;

    public function __construct(string $region, string $country)
    {
        $this->region   = strtoupper($region);
        $this->country  = strtoupper($country);

        $this->mapper   = new ProviderMapper();
        $this->store    = new OfferStore();
        $this->resolver = new OfferResolver($this->store);
    }

    /**
     * Ingest CE (Content Egg) entries
     * CE entries are usually an array of associative arrays.
     */
    public function ingestCE(array $entries): void
    {
        $mapped = $this->mapper->mapCE($entries, $this->region);
        if (!empty($mapped)) {
            $this->store->addCE($mapped, $this->region, $this->country);
        }
    }

    /**
     * Ingest PA/Amazon entries
     * Accepts a single associative array from Amazon PA or similar.
     */
    public function ingestPA(array $entry): void
    {
        $mapped = $this->mapper->mapPA($entry, $this->region);
        if (!empty($mapped)) {
            $this->store->addPA($mapped, $this->region, $this->country);
        }
    }

    /**
     * Resolve final UI-ready offers
     */
    public function resolveOffers(): array
    {
        return $this->resolver->resolve();
    }

    /**
     * Get cheapest offer
     */
    public function cheapest(): ?array
    {
        return $this->resolver->cheapest();
    }

    /**
     * Reset pipeline state
     */
    public function reset(): void
    {
        $this->store->reset();
    }
}
