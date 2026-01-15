<?php

namespace OCWM\core;

if (!defined('ABSPATH')) {
    exit;
}

use OCWM\Core\Container;
use OCWM\Region\RegionResolverAdapter;

class Bootstrap
{
    /** @var array */
    private $modules = [];

    /** @var Container */
    private $container;

    public function __construct()
    {
        // ZIP-2 modules preserved
        $this->modules = [
            'ocwm-init',
            'ocwm-shortcodes',
            'ocwm-admin',
            'ocwm-render',
            'ocwm-woocommerce'
        ];

        // ZIP-4 adds ingest module
        if (!in_array('ocwm-ingest', $this->modules, true)) {
            $this->modules[] = 'ocwm-ingest';
        }

        // === DI CONTAINER BOOT ===
        // Does not replace ZIP bootstrap, only attaches ingest services
        $this->container = Container::boot();
    }

    public function init()
    {
        $this->loadModules();
        $this->hooks();

        // ZIP-4 adds diagnostics boot
        if (method_exists($this, 'diagnostics')) {
            $this->diagnostics();
        }
    }

    private function loadModules()
    {
        foreach ($this->modules as $module) {
            $moduleFile = OCWM_PLUGIN_DIR . 'src/core/modules/' . $module . '.php';
            if (file_exists($moduleFile)) {
                require_once $moduleFile;
            }
        }
    }

    private function hooks()
    {
        // ZIP-2 preserved hooks
        add_action('init', [$this, 'registerShortcodes']);
        add_action('admin_init', [$this, 'adminInit']);
        add_action('wp_enqueue_scripts', [$this, 'enqueueScripts']);
        add_action('plugins_loaded', [$this, 'onPluginsLoaded']);

        // ZIP-4 runtime ingest hook
        add_action('wp', [$this, 'runtimeIngest']);
    }

    public function registerShortcodes()
    {
        if (class_exists('\OCWM\shortcode\ShortcodeManager')) {
            \OCWM\shortcode\ShortcodeManager::register();
        }
    }

    public function adminInit()
    {
        if (class_exists('\OCWM\admin\AdminController')) {
            $controller = new \OCWM\admin\AdminController();
            $controller->boot();
        }
    }

    public function enqueueScripts()
    {
        wp_register_style('ocwm-style', OCWM_PLUGIN_URL . 'assets/css/ocwm.css', [], '1.0.1');
        wp_enqueue_style('ocwm-style');

        wp_register_script('ocwm-script', OCWM_PLUGIN_URL . 'assets/js/ocwm.js', ['jquery'], '1.0.1', true);
        wp_enqueue_script('ocwm-script');
    }

    public function onPluginsLoaded()
    {
        if (function_exists('WC')) {
            $this->woocommerceHooks();
        }
    }

    private function woocommerceHooks()
    {
        // ZIP-2 preserved
        add_filter('woocommerce_product_get_price', [$this, 'filterPrice'], 10, 2);
        add_action('woocommerce_single_product_summary', [$this, 'renderProductAvailability'], 15);
        add_filter('woocommerce_get_availability', [$this, 'filterAvailability'], 10, 2);

        // ZIP-4 adds archive CTA
        add_action('woocommerce_after_shop_loop_item', [$this, 'renderArchiveCTA'], 15);
    }

    public function filterPrice($price, $product)
    {
        return $price;
    }

    public function renderProductAvailability()
    {
        echo '<div class="ocwm-availability">Availability data (ZIP4)</div>';
    }

    public function filterAvailability($availability, $product)
    {
        $availability['availability'] = __('Check availability at merchants', 'ocwm');
        return $availability;
    }

    public function renderArchiveCTA()
    {
        echo '<div class="ocwm-archive-cta">View Offers</div>';
    }

    private function diagnostics()
    {
        if (class_exists('\OCWM\admin\Diagnostics')) {
            \OCWM\admin\Diagnostics::boot();
        }
    }

    public function runtimeIngest()
    {
        // MODEL B TTL-SOFT runtime entry
        if (!function_exists('WC') || !is_product()) {
            return;
        }

        global $post;
        if (!$post || !$post->ID) {
            return;
        }

        $wcId = (int)$post->ID;

        /** @var \OCWM\Ingest\IngestManager $ingest */
        $ingest = $this->container->get('ingest_manager');

        /** @var RegionResolverAdapter $resolver */
        $resolver = $this->container->get('region_adapter');

        $region = $resolver->resolve(); // CE/PA region model

        // TTL-soft means ingest will skip if fresh without breaking PDP rendering
        $ingest->ingest($wcId, $region);
    }
}
