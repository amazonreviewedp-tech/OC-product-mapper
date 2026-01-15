<?php

declare(strict_types=1);

namespace OCWM\Registry;

use OCWM\Registry\RetailerSlugifier;
use OCWM\Registry\ProviderCapabilities;

/**
 * ProviderIndex
 *
 * Consumes the static ProviderRegistry array (from your ZIP)
 * and builds indexed lookup tables for efficient ingestion.
 *
 * Lookup tables generated:
 *  - byCountry: country => [ retailer_slug => entries[] ]
 *  - byRegion: region => [ retailer_slug => entries[] ]
 *  - bySlug: retailer_slug => entries[] (country-level info preserved)
 *  - networks: list of network providers (not retailers)
 *
 * Each entry includes:
 *  [
 *    'provider'         => 'content_egg'|'affiliate_egg'|'network'|'amazon_paapi'|...
 *    'store'            => raw store name ("BestBuy US")
 *    'retailer_slug'    => canonical slug ("bestbuy")
 *    'country'          => ISO-2 ("US")
 *    'region'           => region key ("NORTH_AMERICA")
 *    'type'             => 'ce'|'ae'|'network'|'oem_api'|'paapi'
 *    'capabilities'     => capability array from ProviderCapabilities
 *  ]
 *
 * NOTE:
 *  This does not apply region filtering or routing. It only
 *  indexes static provider metadata. OfferRouter will use
 *  these tables to enforce STRICT REGION.
 */
final class ProviderIndex
{
    private array $byCountry = [];
    private array $byRegion = [];
    private array $bySlug = [];
    private array $networks = [];

    private RetailerSlugifier $slugifier;
    private ProviderCapabilities $capabilities;

    public function __construct()
    {
        $this->slugifier = new RetailerSlugifier();
        $this->capabilities = new ProviderCapabilities();

        $this->buildIndex();
    }

    /**
     * Build index structures from ProviderRegistry config.
     */
    private function buildIndex(): void
    {
        $registry = $this->loadRegistry();

        foreach ($registry as $region => $countries) {
            foreach ($countries as $country => $rows) {
                foreach ($rows as $row) {
                    $entry = $this->buildEntry($row, $country, $region);

                    // Networks tracked separately
                    if ($entry['type'] === 'network') {
                        $this->networks[] = $entry;
                        continue;
                    }

                    // Index by country
                    $this->byCountry[$country][$entry['retailer_slug']][] = $entry;

                    // Index by region
                    $this->byRegion[$region][$entry['retailer_slug']][] = $entry;

                    // Index by slug
                    $this->bySlug[$entry['retailer_slug']][] = $entry;
                }
            }
        }
    }

    /**
     * Convert raw ProviderRegistry row into a normalized entry.
     */
    private function buildEntry(array $row, string $country, string $region): array
    {
        $store = $row['store'] ?? '';
        $providerEngine = $this->normalizeEngine($row['provider'] ?? '');
        $type = $row['type'] ?? 'unknown';

        $entry = [
            'provider'      => $providerEngine,
            'store'         => $store,
            'retailer_slug' => $this->slugifier->slugify($store),
            'country'       => strtoupper($country),
            'region'        => strtoupper($region),
            'type'          => $type,
            'capabilities'  => $this->capabilities->get($providerEngine),
        ];

        return $entry;
    }

    /**
     * Normalize provider engine names to canonical known engines.
     */
    private function normalizeEngine(string $engine): string
    {
        $engine = strtolower($engine);

        // Common aliases
        $aliases = [
            'content_egg'   => 'contentegg',
            'affiliate_egg' => 'affiliateegg',
            'amazonpaapi'   => 'amazon_paapi',
            'paapi'         => 'amazon_paapi',
        ];

        return $aliases[$engine] ?? $engine;
    }

    /**
     * Load raw ProviderRegistry (from your ZIP's config).
     *
     * @return array
     */
    private function loadRegistry(): array
    {
        $path = __DIR__ . '/ProviderRegistry.php';

        if (!file_exists($path)) {
            throw new \RuntimeException("ProviderRegistry.php not found at $path");
        }

        /** @var array $registry */
        $registry = require $path;

        return $registry;
    }

    // ========= Public API ==========

    /**
     * Get all entries keyed by retailer_slug for a given country.
     */
    public function getByCountry(string $country): array
    {
        $country = strtoupper($country);
        return $this->byCountry[$country] ?? [];
    }

    /**
     * Get all entries keyed by retailer_slug for a given region.
     */
    public function getByRegion(string $region): array
    {
        $region = strtoupper($region);
        return $this->byRegion[$region] ?? [];
    }

    /**
     * Get all entries for a retailer_slug across all regions.
     */
    public function getBySlug(string $retailerSlug): array
    {
        return $this->bySlug[$retailerSlug] ?? [];
    }

    /**
     * List network providers (transport, not retailers).
     */
    public function getNetworks(): array
    {
        return $this->networks;
    }
}
