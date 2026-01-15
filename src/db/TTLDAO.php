<?php

namespace OCWM\db;

use wpdb;

/**
 * TTLDAO
 * Manages wp_ocwm_ttl for ingest scheduling + retries
 */
class TTLDAO
{
    protected wpdb $db;
    protected string $table;

    public function __construct()
    {
        global $wpdb;
        $this->db   = $wpdb;
        $this->table = "{$wpdb->prefix}ocwm_ttl";
    }

    /**
     * Insert or update TTL record
     */
    public function upsert(int $product_id, string $next, ?string $error_code = null): void
    {
        $existing = $this->get_by_product($product_id);

        $data = [
            'product_id'     => $product_id,
            'last_ingest_at' => current_time('mysql'),
            'next_ingest_at' => $next,
            'error_code'     => $error_code,
            'updated_at'     => current_time('mysql')
        ];

        if ($existing) {
            $data['attempts'] = ($existing->attempts ?? 0) + ($error_code ? 1 : 0);
            $this->db->update($this->table, $data, ['id' => $existing->id]);
            return;
        }

        $data['attempts']   = $error_code ? 1 : 0;
        $data['created_at'] = current_time('mysql');
        $this->db->insert($this->table, $data);
    }

    /**
     * Get TTL row by product
     */
    public function get_by_product(int $product_id)
    {
        $sql = $this->db->prepare("
            SELECT * FROM {$this->table}
            WHERE product_id = %d LIMIT 1",
            $product_id
        );
        return $this->db->get_row($sql);
    }

    /**
     * Fetch expired TTL windows
     */
    public function get_expired(int $limit = 200): array
    {
        $now = current_time('mysql');
        $sql = $this->db->prepare("
            SELECT * FROM {$this->table}
            WHERE next_ingest_at <= %s
            ORDER BY next_ingest_at ASC
            LIMIT %d",
            $now, $limit
        );
        return $this->db->get_results($sql) ?: [];
    }

    /**
     * Cleanup old rows (rarely needed)
     */
    public function purge_old(string $date): void
    {
        $sql = $this->db->prepare("
            DELETE FROM {$this->table}
            WHERE last_ingest_at < %s",
            $date
        );
        $this->db->query($sql);
    }
}
