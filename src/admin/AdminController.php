<?php

declare(strict_types=1);

namespace OCWM\Admin;

use OCWM\Core\Init;
use OCWM\Region\RegionManager;
use OCWM\Registry\RetailerRegistry;
use OCWM\Registry\ProviderRegistry;
use OCWM\Ingest\OfferStore;

final class AdminController
{
    private const OPT_RETAILER_TOGGLES = 'ocwm_retailer_toggles';

    public function __construct(
        private readonly Init $init,
        private readonly RegionManager $regionManager,
        private readonly RetailerRegistry $retailers,
        private readonly ProviderRegistry $providers,
        private readonly OfferStore $store
    ) {}

    public function registerMenu(): void
    {
        add_menu_page(
            'OCWM',
            'OCWM',
            'manage_options',
            'ocwm',
            [$this, 'renderDashboard'],
            'dashicons-admin-site',
            65
        );

        add_submenu_page(
            'ocwm',
            'Retailers',
            'Retailers',
            'manage_options',
            'ocwm-retailers',
            [$this, 'renderRetailers']
        );

        add_submenu_page(
            'ocwm',
            'Diagnostics',
            'Diagnostics',
            'manage_options',
            'ocwm-diagnostics',
            [$this, 'renderDiagnostics']
        );
    }

    public function registerSettings(): void
    {
        register_setting('ocwm_settings', self::OPT_RETAILER_TOGGLES);
    }

    /* ==============================
       PAGE: Dashboard (stats)
       ============================== */
    public function renderDashboard(): void
    {
        $regions = $this->regionManager->all();
        $providers = $this->providers->all();

        $validCount = $this->countValidOffers();
        $expiredCount = $this->countExpiredOffers();

        echo '<div class="wrap"><h1>OCWM Dashboard</h1>';
        echo '<p><strong>Valid Offers:</strong> ' . (int)$validCount . '</p>';
        echo '<p><strong>Expired Offers:</strong> ' . (int)$expiredCount . '</p>';

        echo '<h2>Regions</h2><ul>';
        foreach ($regions as $r) {
            echo '<li>' . esc_html($r->code . ' — ' . $r->name) . '</li>';
        }
        echo '</ul>';

        echo '<h2>Providers</h2><ul>';
        foreach ($providers as $p) {
            echo '<li>' . esc_html($p->label . ' (' . $p->id . ') — ' . $p->engine) . '</li>';
        }
        echo '</ul>';

        echo '</div>';
    }

    private function countValidOffers(): int
    {
        global $wpdb;
        $now = time();
        $table = $wpdb->prefix . 'ocwm_offers';
        return (int)$wpdb->get_var("SELECT COUNT(*) FROM {$table} WHERE expires_at > {$now}");
    }

    private function countExpiredOffers(): int
    {
        global $wpdb;
        $now = time();
        $table = $wpdb->prefix . 'ocwm_offers';
        return (int)$wpdb->get_var("SELECT COUNT(*) FROM {$table} WHERE expires_at <= {$now}");
    }

    /* ==============================
       PAGE: Retailers (toggles)
       ============================== */
    public function renderRetailers(): void
    {
        $retailers = $this->retailers->all();

        $saved = get_option(self::OPT_RETAILER_TOGGLES, []);
        if (!is_array($saved)) {
            $saved = [];
        }

        echo '<div class="wrap"><h1>OCWM Retailers</h1>';
        echo '<form method="post" action="options.php">';
        settings_fields('ocwm_settings');

        echo '<table class="widefat"><thead><tr>';
        echo '<th>Retailer</th><th>Enabled</th><th>Regions</th><th>Type</th>';
        echo '</tr></thead><tbody>';

        foreach ($retailers as $r) {
            $checked = isset($saved[$r->id]) && $saved[$r->id] === '1' ? 'checked' : '';
            echo '<tr>';
            echo '<td>' . esc_html($r->label . ' (' . $r->id . ')') . '</td>';
            echo '<td><input type="checkbox" name="' . self::OPT_RETAILER_TOGGLES . '[' . esc_attr($r->id) . ']" value="1" ' . $checked . '></td>';
            echo '<td>' . esc_html(implode(', ', $r->regions)) . '</td>';
            echo '<td>' . esc_html($r->type) . '</td>';
            echo '</tr>';
        }

        echo '</tbody></table>';
        submit_button('Save Changes');
        echo '</form></div>';
    }

    /* ==============================
       PAGE: Diagnostics
       ============================== */
    public function renderDiagnostics(): void
    {
        $services = [
            'RegionManager'  => $this->regionManager,
            'RetailerRegistry' => $this->retailers,
            'ProviderRegistry' => $this->providers,
            'OfferStore' => $this->store,
        ];

        echo '<div class="wrap"><h1>OCWM Diagnostics</h1>';
        echo '<table class="widefat"><thead><tr>';
        echo '<th>Service</th><th>Status</th><th>Details</th>';
        echo '</tr></thead><tbody>';

        foreach ($services as $name => $svc) {
            echo '<tr>';
            echo '<td>' . esc_html($name) . '</td>';
            echo '<td><span style="color:green;">OK</span></td>';
            echo '<td>' . esc_html(get_class($svc)) . '</td>';
            echo '</tr>';
        }

        echo '</tbody></table>';

        $this->renderRegionDiagnostics();
        $this->renderOfferDiagnostics();

        echo '</div>';
    }

    private function renderRegionDiagnostics(): void
    {
        $regions = $this->regionManager->all();
        echo '<h2>Region Diagnostics</h2><table class="widefat"><thead><tr>';
        echo '<th>Code</th><th>Name</th><th>Amazon</th>';
        echo '</tr></thead><tbody>';

        foreach ($regions as $r) {
            $amazon = $this->regionManager->supportsAmazon($r->code) ? 'yes' : 'no';
            echo '<tr>';
            echo '<td>' . esc_html($r->code) . '</td>';
            echo '<td>' . esc_html($r->name) . '</td>';
            echo '<td>' . esc_html($amazon) . '</td>';
            echo '</tr>';
        }

        echo '</tbody></table>';
    }

    private function renderOfferDiagnostics(): void
    {
        global $wpdb;
        $table = $wpdb->prefix . 'ocwm_offers';
        $rows = $wpdb->get_results("SELECT provider, COUNT(*) as cnt FROM {$table} GROUP BY provider", ARRAY_A);

        echo '<h2>Offer Diagnostics</h2><table class="widefat"><thead><tr>';
        echo '<th>Provider</th><th>Count</th>';
        echo '</tr></thead><tbody>';

        if ($rows) {
            foreach ($rows as $row) {
                echo '<tr><td>' . esc_html($row['provider']) . '</td><td>' . (int)$row['cnt'] . '</td></tr>';
            }
        } else {
            echo '<tr><td colspan="2">No offers recorded.</td></tr>';
        }

        echo '</tbody></table>';
    }
}
