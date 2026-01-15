<?php

declare(strict_types=1);

namespace OCWM\Widget;

use OCWM\UI\Renderer\ArchiveRenderer;
use Elementor\Widget_Base;
use Elementor\Controls_Manager;

final class ArchiveWidget extends Widget_Base
{
    public function __construct(
        private readonly ArchiveRenderer $archive
    ) {
        parent::__construct([]);
    }

    public function get_name(): string
    {
        return 'ocwm_archive_widget';
    }

    public function get_title(): string
    {
        return 'OCWM Archive Card';
    }

    public function get_icon(): string
    {
        return 'eicon-products';
    }

    public function get_categories(): array
    {
        return ['woocommerce-elements'];
    }

    protected function register_controls(): void
    {
        $this->start_controls_section('content', [
            'label' => 'Content'
        ]);

        $this->add_control('product_id', [
            'label' => 'Product ID',
            'type' => Controls_Manager::NUMBER,
            'default' => 0
        ]);

        $this->end_controls_section();
    }

    protected function render(): void
    {
        $id = (int)$this->get_settings_for_display('product_id');
        if ($id <= 0) {
            echo '<!-- OCWM Archive Widget: invalid product_id -->';
            return;
        }
        echo $this->archive->render($id);
    }
}
