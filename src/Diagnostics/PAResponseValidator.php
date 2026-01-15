<?php

declare(strict_types=1);

namespace OCWM\Diagnostics;

/**
 * PAResponseValidator
 *
 * Validates decoded Amazon PA-API responses upstream of normalization.
 * Helps detect malformed or throttled responses before ingest.
 *
 * Safe behavior:
 *  - Never throws
 *  - Returns structured verdict array
 *
 * Structure:
 * [
 *   'ok'      => bool,
 *   'reason'  => string|null,
 *   'items'   => int|null,
 *   'status'  => string|null
 * ]
 */
final class PAResponseValidator
{
    /**
     * Validate decoded PA-API response
     *
     * @param array<string,mixed>|null $response
     * @return array{ok:bool,reason:?string,items:?int,status:?string}
     */
    public static function validate(?array $response): array
    {
        if (!$response || !is_array($response)) {
            return [
                'ok'     => false,
                'reason' => 'empty_response',
                'items'  => null,
                'status' => null
            ];
        }

        // Check errors
        if (!empty($response['Errors']) && is_array($response['Errors'])) {
            $first = $response['Errors'][0] ?? [];
            return [
                'ok'     => false,
                'reason' => $first['Code'] ?? 'api_error',
                'items'  => null,
                'status' => $first['Message'] ?? null
            ];
        }

        // Extract Items
        $items = $response['ItemsResult']['Items'] ?? null;
        if (!is_array($items)) {
            return [
                'ok'     => false,
                'reason' => 'items_missing',
                'items'  => null,
                'status' => null
            ];
        }

        return [
            'ok'     => true,
            'reason' => null,
            'items'  => count($items),
            'status' => 'ok'
        ];
    }
}
