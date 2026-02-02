<?php

namespace RS\App\Core;

class Autoloader
{
    public static function register()
    {
        spl_autoload_register([self::class, 'load']);
    }

    protected static function load($class)
    {
        if (strpos($class, 'RS\\App\\') !== 0) {
            return;
        }

        $path = str_replace(
            ['RS\\App\\', '\\'],
            ['', DIRECTORY_SEPARATOR],
            $class
        );

        $file = get_template_directory() . '/app/' . $path . '.php';

        if (file_exists($file)) {
            require_once $file;
        }
    }
}
