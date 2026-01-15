<?php

declare(strict_types=1);

namespace OCWM\Registry;

/**
 * ProviderCapabilities
 *
 * Defines capability metadata per provider engine type.
 *
 * Examples of engines:
 *  - contentegg        (CE modules)
 *  - affiliateegg      (AE modules)
 *  - amazon_paapi      (OEM Amazon API)
 *  - network           (Awin, Impact, etc.)
 *  - oem_api           (vendor-direct APIs)
 *
 * Capabilities cover:
 *  - supports_price       (bool) CE/AE usually true
 *  - supports_stock       (bool) CE sometimes, AE less so
 *  - supports_ids         (bool) GTIN/MPN/Brand extraction
 *  - supports_redirect    (bool) safe redirect link generation
 *  - supports_deep_link   (bool) network deep linking
 *  - ttl_seconds          (int) refresh TTL
 *
 * NOTE:
 *  This file does NOT list individual retailers. It describes
 *  provider-engine classes. ProviderIndex will join capabilities
 *  with registry data to form complete metadata.
 */
final class ProviderCapabilities
{
    /**
     * Canonical engine classes recognized by system.
     * Extend as needed.
     */
    private const ENGINES = [
        'contentegg',
        'affiliateegg',
        'amazon_paapi',
        'network',
        'oem_api',
    ];

    /**
     * Capability matrix keyed by engine name.
     * Values chosen based on real-world data quality.
     *
     * @var array<string,array{
     *     supports_price:bool,
     *     supports_stock:bool,
     *     supports_ids:bool,
     *     supports_redirect:bool,
     *     supports_deep_link:bool,
     *     ttl_seconds:int
     * }>
     */
    private array $matrix = [
        'contentegg' => [
            'supports_price'     => true,
            'supports_stock'     => true,
            'supports_ids'       => true,   // CE extracts GTIN where available
            'supports_redirect'  => true,
            'supports_deep_link' => false,
            'ttl_seconds'        => 3600,   // 1h typical refresh
        ],
        'affiliateegg' => [
            'supports_price'     => true,
            'supports_stock'     => false,  // generally no stock data
            'supports_ids'       => false,  // AE rarely extracts GTIN
            'supports_redirect'  => true,
            'supports_deep_link' => false,
            'ttl_seconds'        => 7200,   // 2h refresh
        ],
        'amazon_paapi' => [
            'supports_price'     => true,
            'supports_stock'     => true,
            'supports_ids'       => true,   // ASIN, GTIN, Brand
            'supports_redirect'  => true,
            'supports_deep_link' => false,
            'ttl_seconds'        => 1800,   // 30m refresh
        ],
        'network' => [
            'supports_price'     => true,
            'supports_stock'     => false,
            'supports_ids'       => false,
            'supports_redirect'  => true,
            'supports_deep_link' => true,   // deep-linking for affiliates
            'ttl_seconds'        => 10800,  // 3h refresh
        ],
        'oem_api' => [
            'supports_price'     => true,
            'supports_stock'     => true,
            'supports_ids'       => true,
            'supports_redirect'  => true,
            'supports_deep_link' => false,
            'ttl_seconds'        => 1200,   // 20m refresh
        ],
    ];

    /**
     * Returns full capability set for an engine if known.
     */
    public function get(string $engine): array
    {
        $engine = strtolower($engine);
        if (isset($this->matrix[$engine])) {
            return $this->matrix[$engine];
        }

        // Default safeguard: treat unknown engines as minimal.
        return [
            'supports_price'     => false,
            'supports_stock'     => false,
            'supports_ids'       => false,
            'supports_redirect'  => false,
            'supports_deep_link' => false,
            'ttl_seconds'        => 3600,
        ];
    }

    /**
     * True if engine exists.
     */
    public function known(string $engine): bool
    {
        return isset($this->matrix[strtolower($engine)]);
    }

    /**
     * Return list of all supported engines.
     *
     * @return string[]
     */
    public function engines(): array
    {
        return array_keys($this->matrix);
    }
}
