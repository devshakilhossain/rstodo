<?php

namespace RS\App\Api;

use WP_Error;

class Middleware
{
    /**
     * Logged-in user required
     */
    public static function auth()
    {
        if (! is_user_logged_in()) {
            return new WP_Error(
                'unauthorized',
                'Login required',
                ['status' => 401]
            );
        }

        return true;
    }

    /**
     * REST nonce validation (POST / PUT / DELETE)
     */
    public static function nonce()
    {
        $nonce = $_SERVER['HTTP_X_WP_NONCE'] ?? '';

        if (! wp_verify_nonce($nonce, 'wp_rest')) {
            return new WP_Error(
                'invalid_nonce',
                'Invalid nonce',
                ['status' => 403]
            );
        }

        return true;
    }
}
