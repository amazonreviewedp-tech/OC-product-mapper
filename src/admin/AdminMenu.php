<?php

declare(strict_types=1);

namespace OCWM\Admin;

/**
 * AdminMenu
 *
 * Registers top-level OCWM admin menu and routes
 * to section renderers for:
 *  - Region
 *  - Retailers
 *  - Offers
 *  - Amazon PA
 *  - Diagnostics
 *
 * Uses a single slug "ocwm" with subpages.
 */
final class AdminMenu
{
    private const SLUG = 'ocwm';

    public static function register(): void
    {
        add_action('admin_menu', function () {
            // Top-level menu
            add_menu_page(
                'OCWM',
                'OCWM',
                'manage_options',
                self::SLUG,
                [self::class, 'renderRegion'],
                'dashicons-admin-site'
            );

            add_submenu_page(self::SLUG, 'Region',      'Region',      'manage_options', self::SLUG,                   [self::class, 'renderRegion']);
            add_submenu_page(self::SLUG, 'Retailers',   'Retailers',   'manage_options', self::SLUG . '_retailers',    [self::class, 'renderRetailers']);
            add_submenu_page(self::SLUG, 'Offers',      'Offers',      'manage_options', self::SLUG . '_offers',       [self::class, 'renderOffers']);
            add_submenu_page(self::SLUG, 'Amazon PA',   'Amazon PA',   'manage_options', self::SLUG . '_pa',           [self::class, 'renderPA']);
            add_submenu_page(self::SLUG, 'Diagnostics', 'Diagnostics', 'manage_options', self::SLUG . '_diagnostics',  [self::class, 'renderDiagnostics']);
        });
    }

    /**
     * Renderers dispatch to section classes
     */
    public static function renderRegion(): void
    {
        AdminRegionSection::render();
    }

    public static function renderRetailers(): void
    {
        AdminRetailersSection::render();
    }

    public static function renderOffers(): void
    {
        AdminOffersSection::render();
    }

    public static function renderPA(): void
    {
        AdminPASection::render();
    }

    public static function renderDiagnostics(): void
    {
        AdminDiagnosticsSection::render();
    }
}
