<?php

namespace RS\App\Core;

class Assets
{
    public static function register()
    {
        add_action('wp_enqueue_scripts', [self::class, 'enqueue']);
    }

    public static function enqueue()
    {
        wp_enqueue_style(
            'rs-app',
            get_template_directory_uri() . '/assets/css/app.css',
            [],
            '1.0'
        );

        wp_enqueue_script(
            'rs-app',
            get_template_directory_uri() . '/assets/js/app.js',
            [],
            '1.0',
            true
        );

        wp_localize_script('rs-app', 'RS_APP', [
            'api'   => esc_url_raw(rest_url('rs-app/v1')),
            'nonce' => wp_create_nonce('wp_rest'),
        ]);
    }
}
