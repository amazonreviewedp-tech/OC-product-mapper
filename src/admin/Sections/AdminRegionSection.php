<?php

declare(strict_types=1);

namespace OCWM\Admin\Sections;

use OCWM\Settings\RegionSettings;

/**
 * AdminRegionSection
 *
 * Handles admin UI for:
 *  - default_region
 *  - detect_ip (future)
 *  - currency_mode
 *
 * Bare-metal form (no JS, no CSS). Uses POST + nonce.
 */
final class AdminRegionSection
{
    public static function render(): void
    {
        // Handle form submit
        if (!empty($_POST['ocwm_region_submit']) && check_admin_referer('ocwm_region_save')) {
            $defaultRegion = strtoupper(sanitize_text_field($_POST['default_region'] ?? 'US'));
            $detectIp      = !empty($_POST['detect_ip']);
            $currencyMode  = sanitize_text_field($_POST['currency_mode'] ?? 'region');

            RegionSettings::update([
                'default_region' => $defaultRegion,
                'detect_ip'      => $detectIp,
                'currency_mode'  => $currencyMode,
            ]);

            echo '<div class="updated"><p>Region settings saved.</p></div>';
        }

        $cfg = RegionSettings::all();
        $defaultRegion = strtoupper($cfg['default_region']);
        $detectIp      = (bool) $cfg['detect_ip'];
        $currencyMode  = $cfg['currency_mode'];
        ?>

        <div class="wrap">
            <h1>OCWM — Region Settings</h1>

            <form method="post">
                <?php wp_nonce_field('ocwm_region_save'); ?>

                <table class="form-table" role="presentation">
                    <tr>
                        <th scope="row"><label for="default_region">Default Region</label></th>
                        <td>
                            <input type="text"
                                   id="default_region"
                                   name="default_region"
                                   value="<?php echo esc_attr($defaultRegion); ?>"
                                   class="regular-text" />
                            <p class="description">ISO2 country code (e.g., US, CA, PH, UK)</p>
                        </td>
                    </tr>

                    <tr>
                        <th scope="row"><label for="detect_ip">Detect via IP</label></th>
                        <td>
                            <input type="checkbox"
                                   id="detect_ip"
                                   name="detect_ip"
                                   <?php checked($detectIp); ?> />
                            <p class="description">Enable future Geo-IP region detection</p>
                        </td>
                    </tr>

                    <tr>
                        <th scope="row"><label for="currency_mode">Currency Mode</label></th>
                        <td>
                            <select name="currency_mode" id="currency_mode">
                                <option value="region" <?php selected($currencyMode, 'region'); ?>>Region</option>
                                <option value="convert" <?php selected($currencyMode, 'convert'); ?>>Convert</option>
                                <option value="mixed" <?php selected($currencyMode, 'mixed'); ?>>Mixed</option>
                            </select>
                            <p class="description">Convert = future converter hook</p>
                        </td>
                    </tr>
                </table>

                <p class="submit">
                    <button type="submit" name="ocwm_region_submit" class="button-primary">Save Settings</button>
                </p>
            </form>
        </div>

        <?php
    }
}
