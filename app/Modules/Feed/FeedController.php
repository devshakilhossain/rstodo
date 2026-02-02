<?php

namespace RS\App\Modules\Feed;

use RS\App\Modules\Like\LikeRepository;
use RS\App\Modules\Auth\AuthController;
use RS\App\Modules\Helpers\Sanitizer;
use WP_REST_Request;

class FeedController
{
    public static function index(WP_REST_Request $request)
    {
        global $wpdb;

        $filter_user_id  = Sanitizer::int($request->get_param('user_id'));
        $current_user_id = AuthController::me()['user']['id'] ?? 0;

        $where = "WHERE t.visibility = 'public'";

        if ($filter_user_id) {
            $where .= $wpdb->prepare(" AND t.user_id = %d", $filter_user_id);
        }

        $sql = "
            SELECT
                t.id,
                t.title,
                t.user_id,
                u.display_name AS user
            FROM {$wpdb->prefix}rs_todos t
            JOIN {$wpdb->users} u ON u.ID = t.user_id
            {$where}
            ORDER BY t.created_at DESC
        ";

        $todos = $wpdb->get_results($sql);

        $likeRepo = LikeRepository::instance();

        foreach ($todos as &$todo) {
            $todo_id = (int) $todo->id;

            $todo->likes = $likeRepo->count($todo_id);
            $todo->liked = $current_user_id
                ? $likeRepo->has_like($todo_id, $current_user_id)
                : false;
        }

        return $todos;
    }
}
