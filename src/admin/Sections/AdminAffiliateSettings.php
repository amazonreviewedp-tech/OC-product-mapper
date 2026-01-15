<?php

declare(strict_types=1);

namespace OCWM\Admin\Sections;

/**
 * AdminAffiliateSettings
 *
 * Defines Affiliate Network + Deep Linking + Tracking settings.
 *
 * Fields:
 * - Enable Deep Links
 * - Deep Link Prefix
 * - Awin Advertiser ID
 * - Impact Partner ID
 *
 * Values stored in wp_options for bootstrap usage.
 */
final class AdminAffiliateSettings
{
    private const OPT_DEEP_LINK_ENABLE = 'ocwm_aff_deeplink_enable';
    private const OPT_DEEP_LINK_PREFIX = 'ocwm_aff_deeplink_prefix';
    private const OPT_AWIN_ADV_ID      = 'ocwm_aff_awin_adv_id';
    private const OPT_IMPACT_PID       = 'ocwm_aff_impact_pid';

    public static function render(): void
    {
        if ($_SERVER['REQUEST_METHOD'] === 'POST' && check_admin_referer('ocwm_affiliate_settings')) {
            self::save();
        }

        $deepEnable = get_option(self::OPT_DEEP_LINK_ENABLE, '0');
        $deepPrefix = get_option(self::OPT_DEEP_LINK_PREFIX, '');
        $awinAdvId  = get_option(self::OPT_AWIN_ADV_ID, '');
        $impactPid  = get_option(self::OPT_IMPACT_PID, '');
        ?>
        <div class="wrap">
            <h1>OCWM — Affiliate Network Settings</h1>

            <form method="post">
                <?php wp_nonce_field('ocwm_affiliate_settings'); ?>

                <table class="form-table" role="presentation">
                    <tr>
                        <th scope="row"><label for="ocwm_aff_deeplink_enable">Enable Deep Linking</label></th>
                        <td>
                            <select name="ocwm_aff_deeplink_enable" id="ocwm_aff_deeplink_enable">
                                <option value="0" <?php selected($deepEnable, '0'); ?>>No</option>
                                <option value="1" <?php selected($deepEnable, '1'); ?>>Yes</option>
                            </select>
                        </td>
                    </tr>

                    <tr>
                        <th scope="row"><label for="ocwm_aff_deeplink_prefix">Deep Link Prefix</label></th>
                        <td>
                            <input type="text"
                                   name="ocwm_aff_deeplink_prefix"
                                   id="ocwm_aff_deeplink_prefix"
                                   value="<?php echo esc_attr($deepPrefix); ?>"
                                   class="regular-text"
                                   placeholder="https://track.awin.com/..../?p=">
                        </td>
                    </tr>

                    <tr>
                        <th scope="row"><label for="ocwm_aff_awin_adv_id">Awin Advertiser ID</label></th>
                        <td>
                            <input type="text"
                                   name="ocwm_aff_awin_adv_id"
                                   id="ocwm_aff_awin_adv_id"
                                   value="<?php echo esc_attr($awinAdvId); ?>"
                                   class="regular-text">
                        </td>
                    </tr>

                    <tr>
                        <th scope="row"><label for="ocwm_aff_impact_pid">Impact Partner ID</label></th>
                        <td>
                            <input type="text"
                                   name="ocwm_aff_impact_pid"
                                   id="ocwm_aff_impact_pid"
                                   value="<?php echo esc_attr($impactPid); ?>"
                                   class="regular-text">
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
        $deepEnable = isset($_POST['ocwm_aff_deeplink_enable'])
            ? sanitize_text_field($_POST['ocwm_aff_deeplink_enable'])
            : '0';

        $deepPrefix = isset($_POST['ocwm_aff_deeplink_prefix'])
            ? sanitize_text_field($_POST['ocwm_aff_deeplink_prefix'])
            : '';

        $awinAdvId = isset($_POST['ocwm_aff_awin_adv_id'])
            ? sanitize_text_field($_POST['ocwm_aff_awin_adv_id'])
            : '';

        $impactPid = isset($_POST['ocwm_aff_impact_pid'])
            ? sanitize_text_field($_POST['ocwm_aff_impact_pid'])
            : '';

        update_option(self::OPT_DEEP_LINK_ENABLE, $deepEnable);
        update_option(self::OPT_DEEP_LINK_PREFIX, $deepPrefix);
        update_option(self::OPT_AWIN_ADV_ID, $awinAdvId);
        update_option(self::OPT_IMPACT_PID, $impactPid);
    }

    /**
     * Accessors for bootstrap/service layer
     */
    public static function isDeepLinkEnabled(): bool
    {
        return get_option(self::OPT_DEEP_LINK_ENABLE, '0') === '1';
    }

    public static function getDeepLinkPrefix(): string
    {
        return (string) get_option(self::OPT_DEEP_LINK_PREFIX, '');
    }

    public static function getAwinAdvertiserId(): string
    {
        return (string) get_option(self::OPT_AWIN_ADV_ID, '');
    }

    public static function getImpactPartnerId(): string
    {
        return (string) get_option(self::OPT_IMPACT_PID, '');
    }
}
