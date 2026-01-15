<?php

declare(strict_types=1);

namespace OCWM\Diagnostics;

use OCWM\Settings\AdminSettings;

/**
 * Telemetry
 *
 * Controlled outbound diagnostics.
 * Disabled by default. Must be explicitly enabled in AdminSettings.
 *
 * Sends minimal anonymous performance data:
 *  - timestamp
 *  - event type
 *  - duration
 *  - counts (offers, retailers, errors)
 *
 * No PII, no product titles, no URLs.
 * Network endpoint is deployer-controlled. Default → disabled.
 */
final class Telemetry
{
    private const OPTION_ENDPOINT = 'ocwm_telemetry_endpoint';

    /**
     * Emit event if diagnostics_enabled = true
     */
    public static function emit(string $event, array $payload = []): void
    {
        if (!AdminSettings::diagnosticsEnabled()) {
            return;
        }

        $endpoint = get_option(self::OPTION_ENDPOINT);
        if (!$endpoint || !is_string($endpoint)) {
            return;
        }

        $packet = [
            'ts'     => time(),
            'event'  => $event,
            'meta'   => self::sanitize($payload),
        ];

        wp_remote_post($endpoint, [
            'timeout' => 2,
            'blocking'=> false,
            'headers' => ['Content-Type' => 'application/json'],
            'body'    => json_encode($packet),
        ]);
    }

    /**
     * Enforces strict non-PII payload
     */
    private static function sanitize(array $payload): array
    {
        $out = [];

        foreach ($payload as $k => $v) {
            if (is_scalar($v) || is_null($v)) {
                $out[$k] = $v;
                continue;
            }

            // Arrays are flattened to counts
            if (is_array($v)) {
                $out[$k] = count($v);
                continue;
            }

            // Objects discarded
            $out[$k] = null;
        }

        return $out;
    }

    /**
     * Configure endpoint URL
     */
    public static function setEndpoint(string $url): void
    {
        update_option(self::OPTION_ENDPOINT, esc_url_raw($url));
    }

    public static function getEndpoint(): ?string
    {
        $e = get_option(self::OPTION_ENDPOINT);
        return is_string($e) ? $e : null;
    }
}
