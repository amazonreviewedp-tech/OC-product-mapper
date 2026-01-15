<?php

namespace OCWM\db;

use OCWM\core\Logger;
use wpdb;

/**
 * ProductsDAO
 * Manages wp_ocwm_products records
 */
class ProductsDAO
{
    protected wpdb $db;
    protected string $table;

    public function __construct()
    {
        global $wpdb;
        $this->db = $wpdb;
        $this->table = "{$wpdb->prefix}ocwm_products";
    }

    public function upsert(int $wc_product_id, array $canonical_ids, string $ingest_status = 'OK'): int
    {
        $existing = $this->find_by_wc_id($wc_product_id);

        $data = [
            'wc_product_id'   => $wc_product_id,
            'canonical_ids'   => json_encode($canonical_ids),
            'ingest_status'   => $ingest_status,
            'last_ingest_at'  => current_time('mysql'),
            'updated_at'      => current_time('mysql')
        ];

        if ($existing) {
            $this->db->update($this->table, $data, ['id' => $existing->id]);
            return (int) $existing->id;
        }

        $data['created_at'] = current_time('mysql');
        $this->db->insert($this->table, $data);
        return (int) $this->db->insert_id;
    }

    public function find_by_wc_id(int $wc_product_id)
    {
        $sql = $this->db->prepare("SELECT * FROM {$this->table} WHERE wc_product_id = %d LIMIT 1", $wc_product_id);
        return $this->db->get_row($sql);
    }

    public function update_ingest_status(int $product_id, string $status): void
    {
        $this->db->update(
            $this->table,
            ['ingest_status' => $status, 'updated_at' => current_time('mysql')],
            ['id' => $product_id]
        );
    }

    public function get_for_ttl_scan(int $limit = 500): array
    {
        $sql = $this->db->prepare(
            "SELECT * FROM {$this->table} ORDER BY last_ingest_at ASC LIMIT %d",
            $limit
        );
        return $this->db->get_results($sql) ?: [];
    }
}
