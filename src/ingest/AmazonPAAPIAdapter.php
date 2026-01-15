<?php

declare(strict_types=1);

namespace OCWM\Ingest;

use OCWM\TTL\ErrorCodes;
use OCWM\Core\Logger;

/**
 * AmazonPAAPIAdapter
 *
 * ROLE:
 *  - Wrapper for future PA-API v5 calls
 *  - Converts PA errors → ErrorCodes
 *  - Normalizes outbound result for Normalizer
 *
 * FUTURE:
 *  - Swap stubs with actual SDK client
 *  - Add batching (10 asins/request)
 *  - Add marketplace switching (Region → marketplace)
 */
final class AmazonPAAPIAdapter
{
    private Logger $logger;

    public function __construct(Logger $logger)
    {
        $this->logger = $logger;
    }

    /**
     * Fetch PA data for a canonical ASIN list
     *
     * @param array  $asinList   e.g. ['B09X1234']
     * @param string $region     e.g. 'US'
     *
     * @return array normalized:
     * [
     *   'canonical_ids' => [...],
     *   'offers'        => [...],
     *   'metadata'      => [...],
     *   'error'         => ErrorCodes::*|null
     * ]
     */
    public function fetch(array $asinList, string $region): array
    {
        if (!$asinList) {
            return $this->fail(ErrorCodes::PA_MISSING_PARAM);
        }

        try {
            // === STUBBED CALL ===
            // In final implementation this will:
            //  1) compute marketplace via MarketMatrix::resolvePaMarketplace()
            //  2) call PAAPI v5 (Items.GetItems)
            //  3) transform inbound JSON into normalized map
            //
            // For now return empty CE-safe payload.
            return [
                'canonical_ids' => $asinList,
                'offers'        => [],      // Normalizer will handle fallback
                'metadata'      => [],
                'error'         => null
            ];

        } catch (\Throwable $e) {
            $mapped = $this->mapException($e);
            $this->logger->warn("PA fetch failed: {$mapped} ({$e->getMessage()})");
            return $this->fail($mapped);
        }
    }

    /**
     * Convert Throwable → ErrorCodes
     */
    private function mapException(\Throwable $e): string
    {
        $class = basename(str_replace('\\', '/', $e::class));

        return match ($class) {
            'ThrottlingException'      => ErrorCodes::PA_THROTTLED,
            'TooManyRequestsException' => ErrorCodes::PA_TOO_MANY_REQUESTS,
            'InvalidParameterValue'    => ErrorCodes::PA_INVALID_PARAM,
            'MissingParameter'         => ErrorCodes::PA_MISSING_PARAM,
            'InvalidPartnerTag'        => ErrorCodes::PA_INVALID_PARTNER_TAG,
            'Unauthorized'             => ErrorCodes::PA_UNAUTHORIZED,
            'NotEligible'              => ErrorCodes::PA_NOT_ELIGIBLE,
            'MarketplaceNotSupported'  => ErrorCodes::PA_MARKETPLACE_UNSUP,
            'ItemNotFound'             => ErrorCodes::PA_ITEM_NOT_FOUND,
            'ServerError'              => ErrorCodes::PA_SERVER_ERROR,
            default                    => ErrorCodes::PA_UNKNOWN
        };
    }

    /**
     * Standardized fail payload for Normalizer & TTLService
     */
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
