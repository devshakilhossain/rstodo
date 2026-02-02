<?php

namespace RS\App\Modules\Users;

use WP_REST_Request;

class UsersController
{
    /**
     * User Listing
     */
    public static function list(WP_REST_Request $request)
    {
        global $wpdb;

        $table_todos = $wpdb->prefix . 'rs_todos';

        $users = $wpdb->get_results("
        SELECT 
            u.ID,
            u.user_login,
            COUNT(t.user_id) AS todo_count
        FROM {$wpdb->users} AS u
        LEFT JOIN {$table_todos} AS t 
            ON u.ID = t.user_id
        GROUP BY u.ID, u.user_login
        ORDER BY u.user_login ASC
    ");

        return $users;
    }
}
