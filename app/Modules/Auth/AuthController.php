<?php

namespace RS\App\Modules\Auth;

use WP_REST_Request;
use WP_Error;
use RS\App\Modules\Helpers\Sanitizer;
use RS\App\Modules\Helpers\Validator;

class AuthController
{
    /**
     * POST /auth/login
     */
    public static function login(WP_REST_Request $request)
    {
        $creds = [
            'user_login'    => Sanitizer::text($request->get_param('username')),
            'user_password' => $request->get_param('password'),
            'remember'      => true,
        ];

        if (! Validator::required($creds['user_login']) || ! Validator::required($creds['user_password'])) {
            return new WP_Error('missing_fields', 'Username and password required', ['status' => 400]);
        }

        $user = wp_signon($creds, is_ssl());

        if (is_wp_error($user)) {
            return new WP_Error('login_failed', $user->get_error_message(), ['status' => 401]);
        }

        return [
            'success' => true,
            'user' => self::format_user($user),
        ];
    }

    /**
     * POST /auth/register
     */
    public static function register(WP_REST_Request $request)
    {
        $username = Sanitizer::text($request->get_param('username'));
        $email    = Sanitizer::email($request->get_param('email'));
        $password = $request->get_param('password');

        if (!Validator::email($email)) {
            return new WP_Error('invalid_email', 'Invalid email address', ['status' => 400]);
        }

        if (!$username || !$email || !$password) {
            return new WP_Error('missing_fields', 'All fields required', ['status' => 400]);
        }

        if (username_exists($username) || email_exists($email)) {
            return new WP_Error('user_exists', 'User already exists', ['status' => 409]);
        }

        $user_id = wp_create_user($username, $password, $email);

        if (is_wp_error($user_id)) {
            return new WP_Error('register_failed', $user_id->get_error_message(), ['status' => 400]);
        }

        // Auto login after register
        wp_set_current_user($user_id);
        wp_set_auth_cookie($user_id, true);

        return [
            'success' => true,
            'user' => self::format_user(get_user_by('id', $user_id)),
        ];
    }

    /**
     * GET /auth/me
     */
    public static function me()
    {
        $user = wp_get_current_user();

        return [
            'logged_in' => true,
            'user' => self::format_user($user),
        ];
    }

    /**
     * POST /auth/logout
     */
    public static function logout()
    {
        wp_logout();

        return [
            'success' => true,
            'message' => 'Logged out',
        ];
    }

    /**
     * Format user for frontend
     */
    protected static function format_user($user)
    {
        return [
            'id'       => $user->ID,
            'username' => $user->user_login,
            'email'    => $user->user_email,
            'name'     => $user->display_name,
        ];
    }
}
