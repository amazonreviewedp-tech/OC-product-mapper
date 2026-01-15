<?php

namespace OCWM\shortcode;

use OCWM\core\Container;

/**
 * ShortcodeManager
 * Registers:
 * [ocwm_pdp id=""]
 * [ocwm_archive id=""]
 * [ocwm_buttons id=""]
 */
class ShortcodeManager
{
    protected Container $c;

    public function __construct(Container $c)
    {
        $this->c = $c;
    }

    public function register_all(): void
    {
        add_shortcode('ocwm_pdp', [$this, 'pdp']);
        add_shortcode('ocwm_archive', [$this, 'archive']);
        add_shortcode('ocwm_buttons', [$this, 'buttons']);
    }

    public function pdp($atts = []): string
    {
        $a = shortcode_atts([
            'id'        => 0,
            'region'    => '',
            'badges'    => 'true',
            'ce_coexist'=> 'true',
            'disclosure'=> 'true',
            'currency'  => '',
        ], $atts);

        $id = intval($a['id']) ?: get_the_ID();
        $opts = [
            'region'     => $a['region'] ?: null,
            'badges'     => $a['badges'] === 'true',
            'ce_coexist' => $a['ce_coexist'] === 'true',
            'disclosure' => $a['disclosure'] === 'true',
            'currency'   => $a['currency'] ?: null,
        ];

        if (!$this->c->has('renderer.pdp')) {
            return '<div>Renderer unavailable</div>';
        }

        return $this->c->get('renderer.pdp')->render($id, $opts);
    }

    public function archive($atts = []): string
    {
        $a = shortcode_atts([
            'id'        => 0,
            'region'    => '',
            'badges'    => 'true',
            'cta_mode'  => 'auto',
            'currency'  => ''
        ], $atts);

        $id = intval($a['id']) ?: get_the_ID();
        $opts = [
            'region'   => $a['region'] ?: null,
            'badges'   => $a['badges'] === 'true',
            'cta_mode' => $a['cta_mode'] ?: 'auto',
            'currency' => $a['currency'] ?: null
        ];

        if (!$this->c->has('renderer.archive')) {
            return '<div>Renderer unavailable</div>';
        }

        return $this->c->get('renderer.archive')->render($id, $opts);
    }

    public function buttons($atts = []): string
    {
        $a = shortcode_atts([
            'id'        => 0,
            'region'    => '',
            'cta_mode'  => 'auto',
            'currency'  => ''
        ], $atts);

        $id = intval($a['id']) ?: get_the_ID();
        $opts = [
            'region'   => $a['region'] ?: null,
            'cta_mode' => $a['cta_mode'] ?: 'auto',
            'currency' => $a['currency'] ?: null
        ];

        if (!$this->c->has('renderer.pdp')) {
            return '<div>Renderer unavailable</div>';
        }

        return $this->c->get('renderer.pdp')->render_buttons_only($id, $opts);
    }
}
