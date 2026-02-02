<?php

namespace RS\App\Modules\Todo;

use RS\App\Modules\Helpers\Sanitizer;
use RS\App\Modules\Auth\AuthController;
use WP_REST_Request;

class TodoController
{
    public static function index()
    {
        $repo = TodoRepository::instance();
        return $repo->all_by_user(AuthController::me()['user']['id'] ?? false);
    }

    public static function store(WP_REST_Request $req)
    {
        $repo = TodoRepository::instance();

        $id = $repo->create([
            'user_id'     => AuthController::me()['user']['id'] ?? false,
            'title'       => Sanitizer::text($req->get_param('title')),
            'description' => Sanitizer::textarea($req->get_param('description')),
            'visibility'  => Sanitizer::text($req->get_param('visibility')) === 'public' ? 'public' : 'private',
        ]);

        return ['success' => true, 'id' => $id];
    }

    public static function update(WP_REST_Request $req)
    {
        $repo = TodoRepository::instance();

        $ok = $repo->update(
            Sanitizer::int($req->get_param('id')),
            AuthController::me()['user']['id'] ?? false,
            [
                'title'  => Sanitizer::text($req->get_param('title')),
                'status' => Sanitizer::text($req->get_param('status')),
            ]
        );

        return ['success' => $ok];
    }

    public static function destroy(WP_REST_Request $req)
    {
        $repo = TodoRepository::instance();

        return [
            'success' => $repo->delete(
                Sanitizer::int($req->get_param('id')),
                AuthController::me()['user']['id'] ?? false
            )
        ];
    }
}
