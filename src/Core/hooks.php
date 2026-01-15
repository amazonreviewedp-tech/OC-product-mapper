<?php

declare(strict_types=1);

namespace OCWM\Core;

final class Hooks
{
    private bool $booted = false;
    private array $actions = [];
    private array $filters = [];

    public function addAction(string $hook, callable $callback, int $priority = 10, int $args = 1): void
    {
        $this->actions[] = [$hook, $callback, $priority, $args];
    }

    public function addFilter(string $hook, callable $callback, int $priority = 10, int $args = 1): void
    {
        $this->filters[] = [$hook, $callback, $priority, $args];
    }

    public function register(): void
    {
        if ($this->booted) {
            return;
        }
        $this->booted = true;

        foreach ($this->actions as [$hook, $callback, $priority, $args]) {
            add_action($hook, $callback, $priority, $args);
        }

        foreach ($this->filters as [$hook, $callback, $priority, $args]) {
            add_filter($hook, $callback, $priority, $args);
        }
    }
}
