<?php

namespace RS\App\Modules\Helpers;

class Validator
{
    public static function required($value): bool
    {
        return ! empty($value);
    }

    public static function email($value): bool
    {
        return is_email($value);
    }

    public static function min($value, int $length): bool
    {
        return strlen((string) $value) >= $length;
    }
}
