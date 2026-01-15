<?php

declare(strict_types=1);

namespace OCWM\Diag\UI;

use OCWM\Diagnostics\Telemetry;
use OCWM\Diagnostics\PAResponseValidator;
use OCWM\Settings\AdminSettings;

/**
 * AdminDiagnosticsPage
 *
 * Minimal WP-admin diagnostics surface:
 *  - Shows current diagnostics status
 *  - Endpoint config for Telemetry
 *  - Test hooks for PA validator
 *
 * Read-only except endpoint field.
 */
final class AdminDiagnosticsPage
{
    private const OPTION_ENDPOINT = 'ocwm_telemetry_endpoint';

    public static function registerMenu(): void
    {
        add_submenu_page(
            'options-general.php',
            'OCWM Diagnostics',
            'OCWM Diagnostics',
            'manage_options',
            'ocwm-diagnostics',
            [self::class, 'render']
        );
    }

    public static function render(): void
    {
        if ($_SERVER['REQUEST_METHOD'] === 'POST' && check_admin_referer('ocwm_diag')) {
            self::save();
        }

        $endpoint = get_option(self::OPTION_ENDPOINT, '');
        $diag     = AdminSettings::diagnosticsEnabled();
        $debug    = AdminSettings::debugLogging();
        ?>
        <div class="wrap">
            <h1>OCWM Diagnostics</h1>

            <table class="form-table" role="presentation">
                <tr>
                    <th>Diagnostics Enabled</th>
                    <td><?php echo $diag ? 'Yes' : 'No'; ?></td>
                </tr>
                <tr>
                    <th>Debug Logging</th>
                    <td><?php echo $debug ? 'Yes' : 'No'; ?></td>
                </tr>
            </table>

            <form method="post" style="margin-top:20px;">
                <?php wp_nonce_field('ocwm_diag'); ?>
                <h2>Telemetry Endpoint</h2>
                <p>
                    <input type="url"
                           name="ocwm_telemetry_endpoint"
                           value="<?php echo esc_attr($endpoint); ?>"
                           style="width:500px;">
                </p>
                <?php submit_button('Save Endpoint'); ?>
            </form>

            <hr>

            <h2>PA Response Validator (Manual Test)</h2>
            <p>This validates a pasted decoded PA-API response array.</p>
            <form method="post">
                <?php wp_nonce_field('ocwm_diag'); ?>
                <textarea name="pa_test" rows="6" style="width:700px;"><?php
                    if (!empty($_POST['pa_test'])) echo esc_textarea($_POST['pa_test']);
                ?></textarea>
                <p><em>Note: Paste decoded JSON array (php array export not required).</em></p>
                <?php submit_button('Validate PA JSON'); ?>
            </form>

            <?php if (!empty($_POST['pa_test'])): ?>
                <?php
                $json = json_decode(stripslashes($_POST['pa_test']), true);
                $verdict = PAResponseValidator::validate($json);
                ?>
                <h3>Validation Result</h3>
                <pre><?php echo esc_html(print_r($verdict, true)); ?></pre>
            <?php endif; ?>

        </div>
        <?php
    }

    private static function save(): void
    {
        $endpoint = $_POST['ocwm_telemetry_endpoint'] ?? '';
        update_option(self::OPTION_ENDPOINT, esc_url_raw($endpoint));
    }
}
