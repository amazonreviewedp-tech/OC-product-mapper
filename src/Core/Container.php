<?php

declare(strict_types=1);

namespace OCWM\Core;

use OCWM\Ingest\IngestManager;
use OCWM\Ingest\CEAdapter;
use OCWM\Ingest\AmazonPAAPIAdapter;
use OCWM\Ingest\OfferNormalizer;
use OCWM\Ingest\TTLService;
use OCWM\Region\RegionResolverAdapter;
use OCWM\DB\ProductsDAO;
use OCWM\DB\OffersDAO;
use OCWM\DB\TTLDAO;

final class Container
{
    private array $registry = [];
    private array $instances = [];

    public function set(string $id, callable $factory): void
    {
        $this->registry[$id] = $factory;
    }

    public function get(string $id)
    {
        if (!isset($this->instances[$id])) {
            $this->instances[$id] = ($this->registry[$id])($this);
        }
        return $this->instances[$id];
    }

    public static function boot(): self
    {
        $c = new self();

        /* ========= CORE ========= */
        $c->set('logger', fn() => new Logger());

        /* ========= DB LAYER ========= */
        $c->set('products_dao', fn() => new ProductsDAO());
        $c->set('offers_dao', fn() => new OffersDAO());
        $c->set('ttl_dao', fn() => new TTLDAO());

        /* ========= REGION ========= */
        $c->set('region_adapter', fn() => new RegionResolverAdapter());

        /* ========= ADAPTERS ========= */
        $c->set('ce_adapter', fn($c) => new CEAdapter(
            $c->get('logger'),
            $c->get('region_adapter')
        ));

        $c->set('pa_adapter', fn($c) => new AmazonPAAPIAdapter(
            $c->get('logger'),
            $c->get('region_adapter')
        ));

        /* ========= NORMALIZER ========= */
        $c->set('normalizer', fn($c) => new OfferNormalizer(
            $c->get('logger')
        ));

        /* ========= TTL SERVICE ========= */
        $c->set('ttl_service', fn($c) => new TTLService(
            $c->get('ttl_dao'),
            $c->get('products_dao'),
            $c->get('logger')
        ));

        /* ========= INGEST MANAGER ========= */
        $c->set('ingest_manager', fn($c) => new IngestManager(
            $c->get('ce_adapter'),
            $c->get('pa_adapter'),
            $c->get('normalizer'),
            $c->get('ttl_service'),
            $c->get('products_dao'),
            $c->get('offers_dao'),
            $c->get('logger')
        ));

        return $c;
    }
}
