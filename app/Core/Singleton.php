<?php

namespace RS\App\Core;

trait Singleton
{
    protected static $instance;

    public static function instance()
    {
        if (! static::$instance) {
            static::$instance = new static();
        }

        return static::$instance;
    }

    protected function __construct() {}
    protected function __clone() {}
}
