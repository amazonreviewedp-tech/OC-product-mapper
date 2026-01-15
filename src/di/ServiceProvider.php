<?php

namespace OCWM\di;

/**
 * ServiceProvider
 * Minimal DI container for OCWM
 */
class ServiceProvider
{
    protected array $services = [];
    protected array $instances = [];

    /**
     * Register a service
     *
     * @param string $id
     * @param callable $factory
     */
    public function register(string $id, callable $factory): void
    {
        $this->services[$id] = $factory;
    }

    /**
     * Check if service exists
     *
     * @param string $id
     * @return bool
     */
    public function has(string $id): bool
    {
        return isset($this->services[$id]) || isset($this->instances[$id]);
    }

    /**
     * Get a service instance (lazy)
     *
     * @param string $id
     * @return mixed|null
     */
    public function get(string $id)
    {
        if (isset($this->instances[$id])) {
            return $this->instances[$id];
        }

        if (!isset($this->services[$id])) {
            return null;
        }

        $factory = $this->services[$id];

        $object = $factory instanceof \Closure
            ? $factory()
            : null;

        $this->instances[$id] = $object;

        return $object;
    }

    /**
     * Force-put an existing object
     *
     * @param string $id
     * @param mixed $object
     */
    public function put(string $id, $object): void
    {
        $this->instances[$id] = $object;
    }
}
