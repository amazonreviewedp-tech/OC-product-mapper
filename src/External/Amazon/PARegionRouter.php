<?php

declare(strict_types=1);

namespace OCWM\External\Amazon;

/**
 * PARegionRouter
 *
 * Resolves Amazon PA-API endpoint + AWS region + marketplace code
 * based on ISO country code.
 *
 * Supports major Amazon marketplaces. Defaults to US if unmatched.
 *
 * NOTE:
 * - $country = ISO2 code from RegionResolver / GEO-IP (US, CA, GB, JP, etc)
 */
final class PARegionRouter
{
    private const MAP = [
        'US' => [
            'host'        => 'webservices.amazon.com',
            'region'      => 'us-east-1',
            'marketplace' => 'US'
        ],
        'CA' => [
            'host'        => 'webservices.amazon.ca',
            'region'      => 'ca-east-1',
            'marketplace' => 'CA'
        ],
        'GB' => [
            'host'        => 'webservices.amazon.co.uk',
            'region'      => 'eu-west-1',
            'marketplace' => 'UK'
        ],
        'UK' => [
            'host'        => 'webservices.amazon.co.uk',
            'region'      => 'eu-west-1',
            'marketplace' => 'UK'
        ],
        'DE' => [
            'host'        => 'webservices.amazon.de',
            'region'      => 'eu-central-1',
            'marketplace' => 'DE'
        ],
        'FR' => [
            'host'        => 'webservices.amazon.fr',
            'region'      => 'eu-west-1',
            'marketplace' => 'FR'
        ],
        'IT' => [
            'host'        => 'webservices.amazon.it',
            'region'      => 'eu-west-1',
            'marketplace' => 'IT'
        ],
        'ES' => [
            'host'        => 'webservices.amazon.es',
            'region'      => 'eu-west-1',
            'marketplace' => 'ES'
        ],
        'JP' => [
            'host'        => 'webservices.amazon.co.jp',
            'region'      => 'us-west-2',
            'marketplace' => 'JP'
        ],
        'AU' => [
            'host'        => 'webservices.amazon.com.au',
            'region'      => 'us-west-2',
            'marketplace' => 'AU'
        ],
        'BR' => [
            'host'        => 'webservices.amazon.com.br',
            'region'      => 'sa-east-1',
            'marketplace' => 'BR'
        ],
        'MX' => [
            'host'        => 'webservices.amazon.com.mx',
            'region'      => 'us-west-2',
            'marketplace' => 'MX'
        ]
    ];

    /**
     * Resolve PA host + AWS region for a given ISO country code.
     *
     * @return array{host:string,region:string,marketplace:string}
     */
    public static function resolve(string $country): array
    {
        $country = strtoupper($country);

        if (isset(self::MAP[$country])) {
            return self::MAP[$country];
        }

        // Default fallback → US
        return self::MAP['US'];
    }

    /**
     * Resolve marketplace code used by PAService + PAAdapter.
     *
     * @return string e.g. "US", "CA", "JP"
     */
    public static function resolveMarketplace(string $country): string
    {
        $country = strtoupper($country);

        if (isset(self::MAP[$country]['marketplace'])) {
            return self::MAP[$country]['marketplace'];
        }

        // Default fallback → US
        return 'US';
    }
}
