<?php

namespace RS\App\Modules\Like;

use RS\App\Modules\Helpers\Sanitizer;
use RS\App\Modules\Auth\AuthController;
use WP_REST_Request;

class LikeController
{
    /**
     * POST /todos/{id}/like
     */
    public static function toggle(WP_REST_Request $request)
    {
        $todo_id = Sanitizer::int($request->get_param('id'));
        $user_id = AuthController::me()['user']['id'] ?? 0;

        if ($todo_id <= 0) {
            return [
                'success' => false,
                'message' => 'Invalid todo ID',
            ];
        }

        if ($user_id <= 0) {
            return [
                'success' => false,
                'message' => 'User not logged in',
            ];
        }

        // Repository use (not define)
        $repo  = LikeRepository::instance();
        $liked = $repo->toggle($todo_id, $user_id);

        return [
            'success' => true,
            'liked'   => $liked,
            'likes'   => $repo->count($todo_id),
        ];
    }
}
