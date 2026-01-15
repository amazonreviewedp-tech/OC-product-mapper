<?php

declare(strict_types=1);

namespace OCWM\Widget;

use OCWM\UI\Renderer\PDPRenderer;
use OCWM\UI\Renderer\ArchiveRenderer;

final class WidgetManager
{
    public function __construct(
        private readonly ArchiveRenderer $archive,
        private readonly PDPRenderer $pdp
    ) {}

    public function register(): void
    {
        // Elementor registers widgets via hooks
        add_action('elementor/widgets/register', function($widgets) {
            $widgets->register(new PDPWidget($this->pdp));
            $widgets->register(new ArchiveWidget($this->archive));
        });
    }
}
