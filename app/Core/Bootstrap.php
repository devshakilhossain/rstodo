<?php

namespace RS\App\Core;

use RS\App\Database\Migrations;
use RS\App\Api\Routes;
use RS\App\Core\Assets;

class Bootstrap
{
    use Singleton;

    protected static bool $booted = false;

    protected function __construct()
    {
        add_action('after_setup_theme', [$this, 'setup']);
        add_action('init', [$this, 'init']);
    }

    public function setup()
    {
        add_theme_support('title-tag');
        add_theme_support('post-thumbnails');
    }

    public function init()
    {
        if (self::$booted) {
            return;
        }

        self::$booted = true;

        Migrations::run();
        Routes::register();
        Router::register();
        Assets::register();
    }
}
