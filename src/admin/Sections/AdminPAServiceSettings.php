<?php

declare(strict_types=1);

namespace OCWM\Admin\Sections;

/**
 * AdminPAServiceSettings
 *
 * Amazon PA-API credentials and marketplace routing toggle.
 *
 * Fields:
 * - Access Key
 * - Secret Key
 * - Partner Tag
 * - Region Routing Mode (Auto / Manual Override)
 * - Manual Marketplace (US/CA/JP etc)
 *
 * Values stored in wp_options for bootstrap usage by PAService.
 */
final class AdminPAServiceSettings
{
    private const OPT_ACCESS_KEY = 'ocwm_pa_access_key';
    private const OPT_SECRET_KEY = 'ocwm_pa_secret_key';
    private const OPT_PARTNER_TAG = 'ocwm_pa_partner_tag';
    private const OPT_ROUTE_MODE = 'ocwm_pa_route_mode'; // auto/manual
    private const OPT_MANUAL_MKT = 'ocwm_pa_manual_marketplace';

    public static function render(): void
    {
        if ($_SERVER['REQUEST_METHOD'] === 'POST' && check_admin_referer('ocwm_pa_settings')) {
            self::save();
        }

        $access = get_option(self::OPT_ACCESS_KEY, '');
        $secret = get_option(self::OPT_SECRET_KEY, '');
        $tag = get_option(self::OPT_PARTNER_TAG, '');
        $mode = get_option(self::OPT_ROUTE_MODE, 'auto');
        $manual = get_option(self::OPT_MANUAL_MKT, 'US');
        ?>
        <div class="wrap">
            <h1>OCWM — Amazon PA-API Settings</h1>

            <form method="post">
                <?php wp_nonce_field('ocwm_pa_settings'); ?>

                <table class="form-table" role="presentation">
                    <tr>
                        <th scope="row"><label for="ocwm_pa_access_key">Access Key</label></th>
                        <td>
                            <input type="text"
                                   name="ocwm_pa_access_key"
                                   id="ocwm_pa_access_key"
                                   class="regular-text"
                                   value="<?php echo esc_attr($access); ?>">
                        </td>
                    </tr>

                    <tr>
                        <th scope="row"><label for="ocwm_pa_secret_key">Secret Key</label></th>
                        <td>
                            <input type="password"
                                   name="ocwm_pa_secret_key"
                                   id="ocwm_pa_secret_key"
                                   class="regular-text"
                                   value="<?php echo esc_attr($secret); ?>">
                        </td>
                    </tr>

                    <tr>
                        <th scope="row"><label for="ocwm_pa_partner_tag">Partner Tag</label></th>
                        <td>
                            <input type="text"
                                   name="ocwm_pa_partner_tag"
                                   id="ocwm_pa_partner_tag"
                                   class="regular-text"
                                   value="<?php echo esc_attr($tag); ?>">
                        </td>
                    </tr>

                    <tr>
                        <th scope="row"><label for="ocwm_pa_route_mode">Region Routing Mode</label></th>
                        <td>
                            <select name="ocwm_pa_route_mode" id="ocwm_pa_route_mode">
                                <option value="auto" <?php selected($mode, 'auto'); ?>>Auto Region</option>
                                <option value="manual" <?php selected($mode, 'manual'); ?>>Manual Override</option>
                            </select>
                        </td>
                    </tr>

                    <tr>
                        <th scope="row"><label for="ocwm_pa_manual_marketplace">Manual Marketplace</label></th>
                        <td>
                            <select name="ocwm_pa_manual_marketplace" id="ocwm_pa_manual_marketplace">
                                <?php
                                $markets = ['US','CA','UK','DE','FR','JP','AU','MX','IN','SG'];
                                foreach ($markets as $m) {
                                    printf(
                                        '<option value="%s" %s>%s</option>',
                                        $m,
                                        selected($manual, $m, false),
                                        $m
                                    );
                                }
                                ?>
                            </select>
                            <p class="description">Used only when Mode = Manual.</p>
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
        $access = sanitize_text_field($_POST['ocwm_pa_access_key'] ?? '');
        $secret = sanitize_text_field($_POST['ocwm_pa_secret_key'] ?? '');
        $tag = sanitize_text_field($_POST['ocwm_pa_partner_tag'] ?? '');
        $mode = sanitize_text_field($_POST['ocwm_pa_route_mode'] ?? 'auto');
        $manual = sanitize_text_field($_POST['ocwm_pa_manual_marketplace'] ?? 'US');

        update_option(self::OPT_ACCESS_KEY, $access);
        update_option(self::OPT_SECRET_KEY, $secret);
        update_option(self::OPT_PARTNER_TAG, $tag);
        update_option(self::OPT_ROUTE_MODE, $mode);
        update_option(self::OPT_MANUAL_MKT, $manual);
    }

    public static function getAccessKey(): string
    {
        return (string) get_option(self::OPT_ACCESS_KEY, '');
    }

    public static function getSecretKey(): string
    {
        return (string) get_option(self::OPT_SECRET_KEY, '');
    }

    public static function getPartnerTag(): string
    {
        return (string) get_option(self::OPT_PARTNER_TAG, '');
    }

    public static function routingMode(): string
    {
        return (string) get_option(self::OPT_ROUTE_MODE, 'auto');
    }

    public static function manualMarketplace(): string
    {
        return (string) get_option(self::OPT_MANUAL_MKT, 'US');
    }
}
