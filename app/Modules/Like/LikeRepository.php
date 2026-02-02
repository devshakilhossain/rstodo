<?php

namespace RS\App\Modules\Like;

use RS\App\Core\Singleton;

class LikeRepository
{
    use Singleton;

    protected $db;
    protected string $table;

    protected function __construct()
    {
        global $wpdb;
        $this->db    = $wpdb;
        $this->table = $wpdb->prefix . 'rs_todo_likes';
    }

    /**
     * Toggle like/unlike atomically
     * Returns ['liked' => bool, 'likes' => int]
     */
    public function toggle(int $todo_id, int $user_id): array
    {
        if ($todo_id <= 0 || $user_id <= 0) {
            return ['liked' => false, 'likes' => 0];
        }

        // check existence (scoped to user)
        $exists = (int) $this->db->get_var(
            $this->db->prepare(
                "SELECT id FROM {$this->table}
                 WHERE todo_id = %d AND user_id = %d
                 LIMIT 1",
                $todo_id,
                $user_id
            )
        );

        if ($exists) {
            // unlike ONLY this user's like
            $this->db->delete(
                $this->table,
                [
                    'todo_id' => $todo_id,
                    'user_id' => $user_id,
                ],
                ['%d', '%d']
            );
            $liked = false;
        } else {
            // like (safe even with concurrent users)
            $this->db->query(
                $this->db->prepare(
                    "INSERT IGNORE INTO {$this->table} (todo_id, user_id, created_at)
                     VALUES (%d, %d, %s)",
                    $todo_id,
                    $user_id,
                    current_time('mysql')
                )
            );
            $liked = true;
        }

        // count ALL likes (multi-user safe)
        $likes = (int) $this->db->get_var(
            $this->db->prepare(
                "SELECT COUNT(*) FROM {$this->table} WHERE todo_id = %d",
                $todo_id
            )
        );

        return [
            'liked' => $liked,
            'likes' => $likes,
        ];
    }

    /**
     * Check if current user liked
     */
    public function has_like(int $todo_id, int $user_id): bool
    {
        if ($todo_id <= 0 || $user_id <= 0) {
            return false;
        }

        return (bool) $this->db->get_var(
            $this->db->prepare(
                "SELECT 1 FROM {$this->table}
                 WHERE todo_id = %d AND user_id = %d
                 LIMIT 1",
                $todo_id,
                $user_id
            )
        );
    }

    /**
     * Count total likes
     */
    public function count(int $todo_id): int
    {
        return (int) $this->db->get_var(
            $this->db->prepare(
                "SELECT COUNT(*) FROM {$this->table} WHERE todo_id = %d",
                $todo_id
            )
        );
    }
}
