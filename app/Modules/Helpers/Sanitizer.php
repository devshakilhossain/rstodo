<?php

namespace RS\App\Modules\Helpers;

class Sanitizer
{
    public static function text($value): string
    {
        return sanitize_text_field((string) $value);
    }

    public static function textarea($value): string
    {
        return sanitize_textarea_field((string) $value);
    }

    public static function email($value): string
    {
        return sanitize_email((string) $value);
    }

    public static function int($value): int
    {
        return (int) $value;
    }

    public static function bool($value): bool
    {
        return (bool) $value;
    }

    public static function array(array $data): array
    {
        $sanitized = [];

        foreach ($data as $key => $value) {
            $key = sanitize_key($key);

            if (is_array($value)) {
                $sanitized[$key] = self::array($value);
            } elseif (is_string($value)) {
                $sanitized[$key] = self::text($value);
            } else {
                $sanitized[$key] = $value;
            }
        }

        return $sanitized;
    }
}
