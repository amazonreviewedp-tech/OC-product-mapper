<?php

declare(strict_types=1);

namespace OCWM\Admin\Sections;

use OCWM\Settings\CurrencySettings;

/**
 * AdminCurrencySection
 *
 * Controls:
 *  - currency_display (symbol/code)
 *  - currency_converter (enable future conversion)
 *  - rounding_mode (none, round, floor)
 *
 * Minimal HTML. No JS. No CSS.
 */
final class AdminCurrencySection
{
    public static function render(): void
    {
        if (!empty($_POST['ocwm_currency_submit']) && check_admin_referer('ocwm_currency_save')) {
            $display   = sanitize_text_field($_POST['currency_display'] ?? 'symbol');
            $convert   = !empty($_POST['currency_convert']);
            $rounding  = sanitize_text_field($_POST['rounding_mode'] ?? 'none');

            CurrencySettings::update([
                'currency_display' => $display,
                'currency_convert' => $convert,
                'rounding_mode'    => $rounding,
            ]);

            echo '<div class="updated"><p>Currency settings saved.</p></div>';
        }

        $cfg = CurrencySettings::all();
        $display  = $cfg['currency_display'];
        $convert  = (bool) $cfg['currency_convert'];
        $rounding = $cfg['rounding_mode'];
        ?>

        <div class="wrap">
            <h1>OCWM — Currency Settings</h1>

            <form method="post">
                <?php wp_nonce_field('ocwm_currency_save'); ?>

                <table class="form-table" role="presentation">
                    <tr>
                        <th scope="row"><label for="currency_display">Display Mode</label></th>
                        <td>
                            <select id="currency_display" name="currency_display">
                                <option value="symbol" <?php selected($display, 'symbol'); ?>>Symbol ($, €, ₱)</option>
                                <option value="code"   <?php selected($display, 'code'); ?>>Code (USD, EUR, PHP)</option>
                            </select>
                            <p class="description">Symbol recommended for US/EU/PH UX.</p>
                        </td>
                    </tr>

                    <tr>
                        <th scope="row"><label for="currency_convert">Enable Conversion</label></th>
                        <td>
                            <input type="checkbox"
                                   id="currency_convert"
                                   name="currency_convert"
                                   <?php checked($convert); ?> />
                            <p class="description">Future FX integration (OpenExchangeRates)</p>
                        </td>
                    </tr>

                    <tr>
                        <th scope="row"><label for="rounding_mode">Rounding</label></th>
                        <td>
                            <select id="rounding_mode" name="rounding_mode">
                                <option value="none"  <?php selected($rounding, 'none'); ?>>None</option>
                                <option value="round" <?php selected($rounding, 'round'); ?>>Round</option>
                                <option value="floor" <?php selected($rounding, 'floor'); ?>>Floor</option>
                            </select>
                            <p class="description">Useful when converting across markets.</p>
                        </td>
                    </tr>
                </table>

                <p class="submit">
                    <button type="submit" name="ocwm_currency_submit" class="button-primary">Save Settings</button>
                </p>
            </form>
        </div>

        <?php
    }
}
