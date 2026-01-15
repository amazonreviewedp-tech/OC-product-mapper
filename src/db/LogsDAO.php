<?php

declare(strict_types=1);

namespace OCWM\DB;

use wpdb;

final class LogsDAO
{
    private wpdb $db;
    private string $table;

    public function __construct(wpdb $db)
    {
        $this->db = $db;
        $this->table = $this->db->prefix . 'ocwm_logs';
    }

    public function insert(string $context, string $message, string $severity = 'INFO'): void
    {
        $this->db->insert(
            $this->table,
            [
                'context'   => $context,
                'message'   => $message,
                'severity'  => $severity,
                'created_at'=> current_time('mysql')
            ],
            ['%s', '%s', '%s', '%s']
        );
    }

    public function get(int $limit = 100): array
    {
        $sql = $this->db->prepare(
            "SELECT * FROM {$this->table} ORDER BY id DESC LIMIT %d",
            $limit
        );
        return $this->db->get_results($sql, ARRAY_A) ?: [];
    }
}
