<?php
/**
 * Plugin Name: OC Worldwide Product Mapping
 * Description: Global affiliate product mapping with CE + PA-API ingest, region routing, PDP/Archive rendering.
 * Version: 1.0.1
 * Author: OptionCutter
 * Requires PHP: 8.2
 */

if (!defined('ABSPATH')) {
    exit;
}

/**
 * Composer Autoloader Check
 */
$composer_autoload = __DIR__ . '/vendor/autoload.php';
if (!file_exists($composer_autoload)) {
    add_action('admin_notices', function () {
        echo '<div class="notice notice-error"><p><strong>OCWM Error:</strong> Missing Composer autoload file. Run <code>composer install --no-dev --optimize-autoloader</code>.</p></div>';
    });
    return;
}
require_once $composer_autoload;

/**
 * Activation Hook
 */
register_activation_hook(__FILE__, function () {

    // DB Installer
    $installer = new OCWM\db\DBInstaller(
        new OCWM\core\Logger()
    );
    $installer->install();

    // === DEFAULT SETTINGS ON FIRST INSTALL ===
    // PA API disabled by default
    if (!get_option('ocwm_pa_disabled')) {
        update_option('ocwm_pa_disabled', '1', false);
    }

    // CE ingest primary
    if (!get_option('ocwm_ce_primary')) {
        update_option('ocwm_ce_primary', '1', false);
    }

    // Review coexist conditional
    // 1 = enabled but only if PA has review payload
    if (!get_option('ocwm_review_coexist')) {
        update_option('ocwm_review_coexist', '1', false);
    }

    // Logger event
    if (class_exists('\OCWM\core\Logger')) {
        $logger = new \OCWM\core\Logger();
        $logger->info('plugin', 'Activation completed: defaults applied');
    }
});

/**
 * Deactivation Hook
 * Does not drop data, preserves settings for reactivation
 */
register_deactivation_hook(__FILE__, function () {
    if (class_exists('\OCWM\core\Logger')) {
        $logger = new \OCWM\core\Logger();
        $logger->info('plugin', 'Deactivation event');
    }
});

/**
 * Runtime Bootstrap
 */
add_action('plugins_loaded', function () {

    // Ensure Woo + Composer loaded
    if (!class_exists('OCWM\core\Bootstrap')) {
        return;
    }

    // Load main bootstrap
    $bootstrap = new OCWM\core\Bootstrap();
    $bootstrap->init();

    // Region registry boot
    if (class_exists('OCWM\region\RegionSet')) {
        OCWM\region\RegionSet::boot();
    }

    // Retailer registry boot (if exists)
    if (class_exists('OCWM\retailer\RetailerSet')) {
        OCWM\retailer\RetailerSet::boot();
    }
});

/**
 * WooCommerce Integration (Archive + PDP)
 */
add_action('wp_loaded', function () {
    if (!function_exists('WC')) {
        return; // Woo not active, shortcodes still work
    }

    // Archive + PDP UI renderer wiring handled in Bootstrap
});
