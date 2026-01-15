<?php

declare(strict_types=1);

namespace OCWM\Core;

final class Init
{
    public function __construct(
        private readonly string $pluginFile,
        private readonly string $pluginDir,
        private readonly string $pluginUrl
    ) {}

    public function getPluginFile(): string
    {
        return $this->pluginFile;
    }

    public function getPluginDir(): string
    {
        return $this->pluginDir;
    }

    public function getPluginUrl(): string
    {
        return $this->pluginUrl;
    }
}
