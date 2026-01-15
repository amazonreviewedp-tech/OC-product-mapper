<?php

namespace OCWM\db;

use wpdb;

/**
 * OffersDAO
 * Manages wp_ocwm_offers records
 */
class OffersDAO
{
    protected wpdb $db;
    protected string $table;

    public function __construct()
    {
        global $wpdb;
        $this->db = $wpdb;
        $this->table = "{$wpdb->prefix}ocwm_offers";
    }

    /**
     * Insert normalized offer
     */
    public function insert(array $offer): int
    {
        $data = [
            'product_id'   => $offer['product_id'],
            'merchant_id'  => $offer['merchant_id'],
            'merchant_name'=> $offer['merchant_name'] ?? null,
            'price'        => $offer['price'],
            'currency'     => $offer['currency'],
            'url'          => $offer['url'],
            'region'       => $offer['region'],
            'price_type'   => $offer['price_type'],
            'created_at'   => current_time('mysql'),
            'updated_at'   => current_time('mysql'),
            'ttl_expires'  => $offer['ttl_expires']
        ];

        $this->db->insert($this->table, $data);
        return (int) $this->db->insert_id;
    }

    /**
     * Remove expired offers by TTL
     */
    public function purge_expired(): void
    {
        $now = current_time('mysql');
        $sql = $this->db->prepare("
            DELETE FROM {$this->table}
            WHERE ttl_expires < %s",
            $now
        );
        $this->db->query($sql);
    }

    /**
     * Remove all offers for a product (used before rewriting)
     */
    public function delete_by_product(int $product_id): void
    {
        $sql = $this->db->prepare("
            DELETE FROM {$this->table}
            WHERE product_id = %d",
            $product_id
        );
        $this->db->query($sql);
    }

    /**
     * Fetch offers for PDP/Archive rendering
     */
    public function get_by_product(int $product_id, string $region = null): array
    {
        if ($region) {
            $sql = $this->db->prepare("
                SELECT * FROM {$this->table}
                WHERE product_id = %d AND region = %s
                ORDER BY price ASC",
                $product_id, $region
            );
        } else {
            $sql = $this->db->prepare("
                SELECT * FROM {$this->table}
                WHERE product_id = %d
                ORDER BY price ASC",
                $product_id
            );
        }
        return $this->db->get_results($sql) ?: [];
    }

    /**
     * Fetch offers for diagnostics / debugging
     */
    public function all_by_product(int $product_id): array
    {
        $sql = $this->db->prepare("
            SELECT * FROM {$this->table}
            WHERE product_id = %d
            ORDER BY created_at DESC",
            $product_id
        );
        return $this->db->get_results($sql) ?: [];
    }
}
