<?php

declare(strict_types=1);

namespace OCWM\Admin\Sections;

use OCWM\Settings\NetworkSettings;

/**
 * AdminNetworksSection
 *
 * Controls affiliate network toggles (Awin, Impact, CJ, etc)
 * for filtering vs ingest behavior.
 *
 * Focus:
 *  - enable_network_filters (Y/N)
 *  - enabled_networks[] (multi)
 *
 * NOTE: Networks are not retailers. They do not produce prices.
 */
final class AdminNetworksSection
{
    public static function render(): void
    {
        if (!empty($_POST['ocwm_networks_submit']) && check_admin_referer('ocwm_networks_save')) {
            $enabledFilters = !empty($_POST['enable_network_filters']);
            $enabledNetworks = array_map('sanitize_text_field', $_POST['enabled_networks'] ?? []);

            NetworkSettings::update([
                'enable_filters'  => $enabledFilters,
                'enabled_networks'=> $enabledNetworks,
            ]);

            echo '<div class="updated"><p>Network settings saved.</p></div>';
        }

        $cfg = NetworkSettings::all();
        $useFilters = (bool)$cfg['enable_filters'];
        $enabled = (array)$cfg['enabled_networks'];

        $knownNetworks = [
            'awin'    => 'Awin',
            'impact'  => 'Impact',
            'cj'      => 'CJ Affiliate',
            'rakuten' => 'Rakuten Affiliate',
            'td'      => 'TradeDoubler',
            'flex'    => 'FlexOffers',
            'skim'    => 'Skimlinks',
            'sovrn'   => 'Sovrn Commerce'
        ];
        ?>

        <div class="wrap">
            <h1>OCWM — Network Filters</h1>

            <form method="post">
                <?php wp_nonce_field('ocwm_networks_save'); ?>

                <table class="form-table" role="presentation">

                    <tr>
                        <th scope="row"><label for="enable_network_filters">Enable Network Filtering</label></th>
                        <td>
                            <input type="checkbox"
                                   id="enable_network_filters"
                                   name="enable_network_filters"
                                   <?php checked($useFilters); ?> />
                            <p class="description">
                                When enabled, offers will only pass if network is allowed.
                                Best used for pruning noise in global ingest.
                            </p>
                        </td>
                    </tr>

                    <tr>
                        <th scope="row">Networks Allowed</th>
                        <td>
                            <fieldset>
                                <?php foreach ($knownNetworks as $key => $label): ?>
                                    <label>
                                        <input type="checkbox"
                                               name="enabled_networks[]"
                                               value="<?php echo esc_attr($key); ?>"
                                               <?php checked(in_array($key, $enabled, true)); ?> />
                                        <?php echo esc_html($label); ?>
                                    </label>
                                    <br>
                                <?php endforeach; ?>
                            </fieldset>
                            <p class="description">
                                Networks do not show pricing. This is only a filter layer.
                            </p>
                        </td>
                    </tr>

                </table>

                <p class="submit">
                    <button type="submit" name="ocwm_networks_submit" class="button-primary">Save Settings</button>
                </p>
            </form>
        </div>

        <?php
    }
}
