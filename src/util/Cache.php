<?php

declare(strict_types=1);

namespace OCWM\Util;

final class Cache
{
    /**
     * Set transient cache
     */
    public function set(string $key, mixed $value, int $ttl): bool
    {
        return set_transient($this->normalize($key), $value, $ttl);
    }

    /**
     * Get transient cache
     */
    public function get(string $key): mixed
    {
        return get_transient($this->normalize($key));
    }

    /**
     * Delete transient cache
     */
    public function delete(string $key): bool
    {
        return delete_transient($this->normalize($key));
    }

    private function normalize(string $key): string
    {
        return 'ocwm_' . md5($key);
    }
}
