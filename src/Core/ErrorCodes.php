<?php

declare(strict_types=1);

namespace OCWM\core;

/**
 * ErrorCodes
 * Unified ingest error constants for CE + PA-API + TTL
 *
 * Purpose:
 *  - Consistent logging
 *  - TTL retry rules
 *  - Diagnostics panel reporting
 *  - Avoid magic strings in ingest pipeline
 *
 * STATUS: ADDED (ZIP did not contain equivalent file)
 */
final class ErrorCodes
{
    // ===== PA-API ERROR TYPES (Spec Part 09) =====
    public const PA_THROTTLED            = 'PA_THROTTLED';
    public const PA_TOO_MANY_REQUESTS    = 'PA_TOO_MANY_REQUESTS';
    public const PA_INVALID_PARAM        = 'PA_INVALID_PARAM';
    public const PA_MISSING_PARAM        = 'PA_MISSING_PARAM';
    public const PA_INVALID_PARTNER_TAG  = 'PA_INVALID_PARTNER_TAG';
    public const PA_UNAUTHORIZED         = 'PA_UNAUTHORIZED';
    public const PA_NOT_ELIGIBLE         = 'PA_NOT_ELIGIBLE';
    public const PA_MARKETPLACE_UNSUP    = 'PA_MARKETPLACE_UNSUPPORTED';
    public const PA_ITEM_NOT_FOUND       = 'PA_ITEM_NOT_FOUND';
    public const PA_SERVER_ERROR         = 'PA_SERVER_ERROR';
    public const PA_UNKNOWN              = 'PA_UNKNOWN';

    // ===== CE ERROR TYPES (CE ingest failures) =====
    public const CE_MODULE_ERROR         = 'CE_MODULE_ERROR';
    public const CE_NO_DATA              = 'CE_NO_DATA';
    public const CE_INVALID_RESPONSE     = 'CE_INVALID_RESPONSE';
    public const CE_TIMEOUT              = 'CE_TIMEOUT';
    public const CE_MERCHANT_MISSING     = 'CE_MERCHANT_MISSING';

    // ===== NORMALIZATION FAILURES =====
    public const NORMALIZER_NO_MATCH     = 'NORMALIZER_NO_MATCH';
    public const NORMALIZER_BAD_DATA     = 'NORMALIZER_BAD_DATA';

    // ===== TTL / RETRY STATES =====
    public const TTL_RETRY_SHORT         = 'TTL_RETRY_SHORT';   // retry sooner (2h)
    public const TTL_RETRY_NORMAL        = 'TTL_RETRY_NORMAL';  // retry normal (24h)
    public const TTL_HARD_FAIL           = 'TTL_HARD_FAIL';     // do not retry

    // ===== INTERNAL / DB FAILURES =====
    public const DB_WRITE_FAIL           = 'DB_WRITE_FAIL';
    public const DB_READ_FAIL            = 'DB_READ_FAIL';

    // ===== REGION / PROVIDER FAILURES =====
    public const REGION_UNSUPPORTED      = 'REGION_UNSUPPORTED';
    public const PROVIDER_UNAVAILABLE    = 'PROVIDER_UNAVAILABLE';

    /**
     * Map PA-API exception class → ErrorCodes
     */
    public static function mapPaException(string $exceptionClass): string
    {
        return match ($exceptionClass) {
            'ThrottlingException'         => self::PA_THROTTLED,
            'TooManyRequestsException'    => self::PA_TOO_MANY_REQUESTS,
            'InvalidParameterValue'       => self::PA_INVALID_PARAM',
            'MissingParameter'            => self::PA_MISSING_PARAM',
            'InvalidPartnerTag'           => self::PA_INVALID_PARTNER_TAG',
            'Unauthorized'                => self::PA_UNAUTHORIZED',
            'NotEligible'                 => self::PA_NOT_ELIGIBLE',
            'MarketplaceNotSupported'     => self::PA_MARKETPLACE_UNSUP',
            'ItemNotFound'                => self::PA_ITEM_NOT_FOUND',
            'ServerError'                 => self::PA_SERVER_ERROR',
            default                       => self::PA_UNKNOWN
        };
    }
}
