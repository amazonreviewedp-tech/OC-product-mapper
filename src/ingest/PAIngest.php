<?php

declare(strict_types=1);

namespace OCWM\Ingest;

use OCWM\Core\Settings;
use OCWM\DB\LogsDAO;
use OCWM\Region\RegionResolver;
use Exception;

final class PAIngest
{
    private LogsDAO $logs;
    private RegionResolver $resolver;

    public function __construct(LogsDAO $logs)
    {
        $this->logs = $logs;
        $this->resolver = new RegionResolver();
    }

    public function isEnabled(): bool
    {
        return (bool) Settings::get('pa_enabled', false);
    }

    public function getCredentials(): array
    {
        return [
            'key'    => Settings::get('pa_access_key', ''),
            'secret' => Settings::get('pa_secret_key', ''),
            'tag'    => Settings::get('pa_partner_tag', ''),
            'market' => Settings::get('pa_marketplace', ''),
        ];
    }

    public function fetch(string $asin, string $region): array
    {
        if (!$this->isEnabled()) {
            return [];
        }

        $creds = $this->getCredentials();
        if (!$creds['key'] || !$creds['secret'] || !$creds['tag']) {
            $this->logs->insert('PA', 'Missing credentials', 'WARN');
            return [];
        }

        $market = $creds['market'] ?: $this->resolver->mapPARegion($region);
        if (!$market) {
            $this->logs->insert('PA', 'Unsupported marketplace for region: ' . $region, 'WARN');
            return [];
        }

        try {
            $response = $this->request($asin, $creds, $market);
            return $this->normalize($response);
        } catch (Exception $e) {
            $this->logs->insert('PA', $e->getMessage(), 'ERROR');
            return [];
        }
    }

    private function request(string $asin, array $creds, string $market): array
    {
        // placeholder for PA-API request builder
        return [];
    }

    private function normalize(array $data): array
    {
        return [
            'canonical_ids' => [
                'asin' => $data['asin'] ?? null,
                'gtin' => $data['gtin'] ?? null,
                'mpn'  => $data['mpn'] ?? null,
            ],
            'offers' => isset($data['offers']) && is_array($data['offers']) ? $data['offers'] : [],
            'metadata' => [
                'title' => $data['title'] ?? null,
                'image' => $data['image'] ?? null,
                'url'   => $data['url'] ?? null,
            ],
        ];
    }
}
