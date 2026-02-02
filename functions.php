<?php
defined('ABSPATH') || exit;

require_once __DIR__ . '/app/Core/Autoloader.php';

RS\App\Core\Autoloader::register();
RS\App\Core\Bootstrap::instance();

// add_action('init', function () {
//     \RS\App\Core\Router::rewrites();
//     flush_rewrite_rules();
// });
