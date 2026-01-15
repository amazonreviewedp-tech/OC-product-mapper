<?php

declare(strict_types=1);

namespace OCWM\Admin\Sections;

/**
 * AdminPAClientSettings
 *
 * Controls lower-level PA-API client execution behavior:
 * - Retry count
 * - Retry delay
 * - HTTP timeout
 * - Diagnostics
 *
 * These settings are consumed by PAClient at bootstrap.
 */
final class AdminPAClientSettings
{
    private const OPT_RETRIES   = 'ocwm_pa_retries';
    private const OPT_DELAY_MS  = 'ocwm_pa_retry_delay';
    private const OPT_TIMEOUT   = 'ocwm_pa_http_timeout';
    private const OPT_DIAG      = 'ocwm_pa_diagnostics';

    public static function render(): void
    {
        if ($_SERVER['REQUEST_METHOD'] === 'POST' && check_admin_referer('ocwm_pa_client_settings')) {
            self::save();
        }

        $retries  = (int) get_option(self::OPT_RETRIES, 2);
        $delay    = (int) get_option(self::OPT_DELAY_MS, 300);
        $timeout  = (int) get_option(self::OPT_TIMEOUT, 10);
        $diag     = (bool) get_option(self::OPT_DIAG, false);
        ?>
        <div class="wrap">
            <h1>OCWM — Amazon PA-API Client Settings</h1>

            <form method="post">
                <?php wp_nonce_field('ocwm_pa_client_settings'); ?>

                <table class="form-table" role="presentation">

                    <tr>
                        <th scope="row"><label for="ocwm_pa_retries">Max Retries</label></th>
                        <td>
                            <input type="number"
                                   name="ocwm_pa_retries"
                                   id="ocwm_pa_retries"
                                   min="0"
                                   class="small-text"
                                   value="<?php echo esc_attr($retries); ?>">
                            <p class="description">Number of retry attempts on HTTP 429 (throttling).</p>
                        </td>
                    </tr>

                    <tr>
                        <th scope="row"><label for="ocwm_pa_retry_delay">Retry Delay (ms)</label></th>
                        <td>
                            <input type="number"
                                   name="ocwm_pa_retry_delay"
                                   id="ocwm_pa_retry_delay"
                                   min="50"
                                   step="50"
                                   class="small-text"
                                   value="<?php echo esc_attr($delay); ?>">
                            <p class="description">Delay in milliseconds between retry attempts.</p>
                        </td>
                    </tr>

                    <tr>
                        <th scope="row"><label for="ocwm_pa_http_timeout">HTTP Timeout (seconds)</label></th>
                        <td>
                            <input type="number"
                                   name="ocwm_pa_http_timeout"
                                   id="ocwm_pa_http_timeout"
                                   min="1"
                                   max="60"
                                   class="small-text"
                                   value="<?php echo esc_attr($timeout); ?>">
                            <p class="description">cURL timeout per PA-API request.</p>
                        </td>
                    </tr>

                    <tr>
                        <th scope="row">Diagnostics Mode</th>
                        <td>
                            <label>
                                <input type="checkbox"
                                       name="ocwm_pa_diagnostics"
                                       value="1"
                                       <?php checked($diag, true); ?>>
                                Enable PA-API diagnostics/telemetry
                            </label>
                        </td>
                    </tr>
                </table>

                <?php submit_button('Save Settings'); ?>
            </form>
        </div>
        <?php
    }

    private static function save(): void
    {
        $retries = (int) ($_POST['ocwm_pa_retries'] ?? 2);
        $delay   = (int) ($_POST['ocwm_pa_retry_delay'] ?? 300);
        $timeout = (int) ($_POST['ocwm_pa_http_timeout'] ?? 10);
        $diag    = isset($_POST['ocwm_pa_diagnostics']) ? 1 : 0;

        update_option(self::OPT_RETRIES, $retries);
        update_option(self::OPT_DELAY_MS, $delay);
        update_option(self::OPT_TIMEOUT, $timeout);
        update_option(self::OPT_DIAG, $diag);
    }

    public static function retries(): int
    {
        return (int) get_option(self::OPT_RETRIES, 2);
    }

    public static function retryDelayMs(): int
    {
        return (int) get_option(self::OPT_DELAY_MS, 300);
    }

    public static function timeout(): int
    {
        return (int) get_option(self::OPT_TIMEOUT, 10);
    }

    public static function diagnostics(): bool
    {
        return (bool) get_option(self::OPT_DIAG, false);
    }
}
