<?php

declare(strict_types=1);

namespace OCWM\Admin\Sections;

/**
 * AdminPASettings
 *
 * Amazon PA-API credentials + behavior toggles.
 * Fields:
 * - Access Key
 * - Secret Key
 * - Partner Tag
 * - Enable/Disable PA ingestion
 *
 * Writes to wp_options via update_option()
 * Keys:
 *  - ocwm_pa_enable
 *  - ocwm_pa_access_key
 *  - ocwm_pa_secret_key
 *  - ocwm_pa_partner_tag
 */
final class AdminPASettings
{
    private const OPT_ENABLE      = 'ocwm_pa_enable';
    private const OPT_ACCESS_KEY  = 'ocwm_pa_access_key';
    private const OPT_SECRET_KEY  = 'ocwm_pa_secret_key';
    private const OPT_PARTNER_TAG = 'ocwm_pa_partner_tag';

    public static function render(): void
    {
        if ($_SERVER['REQUEST_METHOD'] === 'POST' && check_admin_referer('ocwm_pa_settings')) {
            self::save();
        }

        $enable     = get_option(self::OPT_ENABLE, '0');
        $accessKey  = get_option(self::OPT_ACCESS_KEY, '');
        $secretKey  = get_option(self::OPT_SECRET_KEY, '');
        $partnerTag = get_option(self::OPT_PARTNER_TAG, '');
        ?>
        <div class="wrap">
            <h1>OCWM — Amazon PA-API Settings</h1>

            <form method="post">
                <?php wp_nonce_field('ocwm_pa_settings'); ?>

                <table class="form-table" role="presentation">
                    <tr>
                        <th scope="row"><label for="ocwm_pa_enable">Enable PA-API</label></th>
                        <td>
                            <select name="ocwm_pa_enable" id="ocwm_pa_enable">
                                <option value="0" <?php selected($enable, '0'); ?>>Disabled</option>
                                <option value="1" <?php selected($enable, '1'); ?>>Enabled</option>
                            </select>
                        </td>
                    </tr>

                    <tr>
                        <th scope="row"><label for="ocwm_pa_access_key">Access Key</label></th>
                        <td><input type="text" name="ocwm_pa_access_key" id="ocwm_pa_access_key" value="<?php echo esc_attr($accessKey); ?>" class="regular-text"></td>
                    </tr>

                    <tr>
                        <th scope="row"><label for="ocwm_pa_secret_key">Secret Key</label></th>
                        <td><input type="text" name="ocwm_pa_secret_key" id="ocwm_pa_secret_key" value="<?php echo esc_attr($secretKey); ?>" class="regular-text"></td>
                    </tr>

                    <tr>
                        <th scope="row"><label for="ocwm_pa_partner_tag">Partner Tag</label></th>
                        <td><input type="text" name="ocwm_pa_partner_tag" id="ocwm_pa_partner_tag" value="<?php echo esc_attr($partnerTag); ?>" class="regular-text"></td>
                    </tr>
                </table>

                <?php submit_button('Save Settings'); ?>
            </form>
        </div>
        <?php
    }

    private static function save(): void
    {
        $enable     = isset($_POST['ocwm_pa_enable']) ? sanitize_text_field($_POST['ocwm_pa_enable']) : '0';
        $accessKey  = isset($_POST['ocwm_pa_access_key']) ? sanitize_text_field($_POST['ocwm_pa_access_key']) : '';
        $secretKey  = isset($_POST['ocwm_pa_secret_key']) ? sanitize_text_field($_POST['ocwm_pa_secret_key']) : '';
        $partnerTag = isset($_POST['ocwm_pa_partner_tag']) ? sanitize_text_field($_POST['ocwm_pa_partner_tag']) : '';

        update_option(self::OPT_ENABLE, $enable);
        update_option(self::OPT_ACCESS_KEY, $accessKey);
        update_option(self::OPT_SECRET_KEY, $secretKey);
        update_option(self::OPT_PARTNER_TAG, $partnerTag);
    }

    /**
     * Convenience getters for bootstrap usage
     */
    public static function isEnabled(): bool
    {
        return get_option(self::OPT_ENABLE, '0') === '1';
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
}
