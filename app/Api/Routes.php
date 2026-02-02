<?php

namespace RS\App\Api;

use RS\App\Modules\Auth\AuthController;
use RS\App\Modules\Todo\TodoController;
use RS\App\Modules\Like\LikeController;
use RS\App\Modules\Profile\ProfileController;
use RS\App\Modules\Feed\FeedController;
use RS\App\Modules\Users\UsersController;
use RS\App\Api\Middleware;

class Routes
{
    /**
     * Entry point from Bootstrap
     */
    public static function register()
    {
        add_action('rest_api_init', [self::class, 'routes']);
    }

    /**
     * All REST routes registered here
     */
    public static function routes()
    {
        $namespace = 'rs-app/v1';

        /**
         * =========================
         * AUTH
         * =========================
         */

        register_rest_route($namespace, '/auth/login', [
            'methods'  => 'POST',
            'callback' => [AuthController::class, 'login'],
        ]);

        register_rest_route($namespace, '/auth/register', [
            'methods'  => 'POST',
            'callback' => [AuthController::class, 'register'],
        ]);

        register_rest_route($namespace, '/auth/me', [
            'methods'  => 'GET',
            'callback' => [AuthController::class, 'me'],
            'permission_callback' => [Middleware::class, 'auth'],
        ]);

        register_rest_route($namespace, '/auth/logout', [
            'methods'  => 'POST',
            'callback' => [AuthController::class, 'logout'],
            'permission_callback' => [Middleware::class, 'auth'],
        ]);

        /**
         * =========================
         * TODOS
         * =========================
         */

        register_rest_route($namespace, '/todos', [
            [
                'methods'  => 'GET',
                'callback' => [TodoController::class, 'index'],
                'permission_callback' => [Middleware::class, 'auth'],
            ],
            [
                'methods'  => 'POST',
                'callback' => [TodoController::class, 'store'],
                'permission_callback' => [Middleware::class, 'auth'],
            ],
        ]);

        register_rest_route($namespace, '/todos/(?P<id>\d+)', [
            [
                'methods'  => 'PUT',
                'callback' => [TodoController::class, 'update'],
                'permission_callback' => [Middleware::class, 'auth'],
            ],
            [
                'methods'  => 'DELETE',
                'callback' => [TodoController::class, 'destroy'],
                'permission_callback' => [Middleware::class, 'auth'],
            ],
        ]);

        /**
         * =========================
         * LIKE
         * =========================
         */

        register_rest_route($namespace, '/todos/(?P<id>\d+)/like', [
            'methods'  => 'POST',
            'callback' => [LikeController::class, 'toggle'],
            'permission_callback' => [Middleware::class, 'auth'],
        ]);

        /**
         * =========================
         * PROFILE
         * =========================
         */

        register_rest_route($namespace, '/profile/(?P<user>\d+)', [
            'methods'  => 'GET',
            'callback' => [ProfileController::class, 'show'],
        ]);

        register_rest_route($namespace, '/feed', [
            'methods'  => 'GET',
            'callback' => [FeedController::class, 'index'],
            'permission_callback' => [Middleware::class, 'auth'],
        ]);

        register_rest_route($namespace, '/users', [
            'methods'  => 'GET',
            'callback' => [UsersController::class, 'list'],
            'permission_callback' => [Middleware::class, 'auth'],
        ]);
    }
}
