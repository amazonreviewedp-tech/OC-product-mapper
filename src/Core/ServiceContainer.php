<?php

declare(strict_types=1);

namespace OCWM\Core;

use wpdb;

final class ServiceContainer
{
    private static ?self $instance = null;
    private array $services = [];

    private function __construct()
    {
        // === DB + LOGGING ===
        $this->register('db', function () {
            global $wpdb;
            return $wpdb instanceof wpdb ? $wpdb : null;
        });

        $this->register('logs', function () {
            return new \OCWM\DB\LogsDAO($this->get('db'));
        });

        $this->register('products_dao', function () {
            return new \OCWM\DB\ProductsDAO($this->get('db'));
        });

        $this->register('offers_dao', function () {
            return new \OCWM\DB\OffersDAO($this->get('db'));
        });

        $this->register('ttl_dao', function () {
            return new \OCWM\DB\TTLDAO($this->get('db'));
        });

        // === INGEST LAYER ===
        $this->register('pa_ingest', function () {
            return new \OCWM\Ingest\PAIngest(
                $this->get('logs')
            );
        });

        $this->register('ce_ingest', function () {
            return new \OCWM\Ingest\CEIngest(
                $this->get('logs')
            );
        });

        $this->register('normalizer', function () {
            return new \OCWM\Ingest\Normalizer(
                $this->get('products_dao'),
                $this->get('offers_dao'),
                $this->get('logs')
            );
        });

        $this->register('ingest_manager', function () {
            return new \OCWM\Ingest\IngestManager(
                $this->get('ce_ingest'),
                $this->get('pa_ingest'),
                $this->get('normalizer'),
                $this->get('ttl_manager'),
                $this->get('logs')
            );
        });

        $this->register('ttl_manager', function () {
            return new \OCWM\Ingest\TTLManager(
                $this->get('ttl_dao'),
                $this->get('logs')
            );
        });

        // === REGION + RETAILER ===
        $this->register('region_resolver', function () {
            return new \OCWM\Region\RegionResolver();
        });

        $this->register('retailer_registry', function () {
            return new \OCWM\Retailer\RetailerRegistry();
        });

        // === UI SUPPORT ===
        $this->register('badge_engine', function () {
            return new \OCWM\UI\Support\BadgeEngine();
        });

        $this->register('cta_resolver', function () {
            return new \OCWM\UI\Support\CTAResolver();
        });

        $this->register('disclosure', function () {
            return new \OCWM\UI\Support\Disclosure();
        });

        // === RENDERERS ===
        $this->register('archive_renderer', function () {
            return new \OCWM\UI\Renderer\ArchiveRenderer(
                $this->get('badge_engine'),
                $this->get('cta_resolver'),
                $this->get('disclosure'),
                $this->get('region_resolver'),
                $this->get('retailer_registry')
            );
        });

        $this->register('pdp_renderer', function () {
            return new \OCWM\UI\Renderer\PDPRenderer(
                $this->get('badge_engine'),
                $this->get('cta_resolver'),
                $this->get('disclosure'),
                $this->get('region_resolver'),
                $this->get('retailer_registry')
            );
        });

        // === DB MIGRATION SERVICE ===
        $this->register('db_migrator', function () {
            return new \OCWM\DB\DBMigrator(
                $this->get('db'),
                $this->get('logs')
            );
        });
    }

    public static function instance(): self
    {
        if (!self::$instance) {
            self::$instance = new self();
        }
        return self::$instance;
    }

    public function register(string $id, callable $factory): void
    {
        $this->services[$id] = $factory;
    }

    public function get(string $id)
    {
        if (!isset($this->services[$id])) {
            return null;
        }
        $service = $this->services[$id];
        if (is_callable($service)) {
            $this->services[$id] = $service = $service();
        }
        return $service;
    }
}
