<?php

declare(strict_types=1);

namespace OCWM\Elementor;

use Elementor\Widget_Base;
use Elementor\Controls_Manager;
use OCWM\UI\Renderer\PDPRenderer;

final class ButtonsWidget extends Widget_Base
{
    public function get_name(): string
    {
        return 'ocwm_buttons';
    }

    public function get_title(): string
    {
        return 'OCWM Buttons';
    }

    public function get_icon(): string
    {
        return 'eicon-cart';
    }

    public function get_categories(): array
    {
        return ['ocwm'];
    }

    protected function _register_controls(): void
    {
        $this->start_controls_section(
            'section_content',
            ['label' => 'Content']
        );

        $this->add_control(
            'product_id',
            [
                'label' => 'Product ID',
                'type'  => Controls_Manager::NUMBER,
                'default' => 0
            ]
        );

        $this->add_control(
            'region',
            [
                'label' => 'Region Override',
                'type'  => Controls_Manager::TEXT,
                'default' => ''
            ]
        );

        $this->end_controls_section();
    }

    protected function render(): void
    {
        $settings  = $this->get_settings_for_display();
        $productId = (int) ($settings['product_id'] ?? 0);
        $region    = (string) ($settings['region'] ?? '');

        if (!$productId) {
            echo '<div class="ocwm-buttons">Invalid Product ID</div>';
            return;
        }

        $renderer = ocwm()->get(PDPRenderer::class);

        echo $renderer->render_buttons_only($productId, [
            'region' => $region
        ]);
    }
}
