<?php

namespace RS\App\Modules\Todo;

use RS\App\Core\Singleton;

class TodoRepository
{
    use Singleton;

    protected $db;
    protected string $table;

    protected function __construct()
    {
        global $wpdb;
        $this->db    = $wpdb;
        $this->table = $wpdb->prefix . 'rs_todos';
    }

    public function all_by_user(int $user_id): array
    {
        return $this->db->get_results(
            $this->db->prepare(
                "SELECT * FROM {$this->table} WHERE user_id = %d ORDER BY created_at DESC",
                $user_id
            ),
            ARRAY_A
        );
    }

    public function create(array $data): int
    {
        $this->db->insert($this->table, [
            'user_id'    => $data['user_id'],
            'title'      => $data['title'],
            'description' => $data['description'] ?? null,
            'status'     => $data['status'] ?? 'todo',
            'visibility' => $data['visibility'] ?? 'private',
        ]);

        return (int) $this->db->insert_id;
    }

    public function update(int $id, int $user_id, array $data): bool
    {
        return (bool) $this->db->update(
            $this->table,
            $data,
            ['id' => $id, 'user_id' => $user_id]
        );
    }

    public function delete(int $id, int $user_id): bool
    {
        return (bool) $this->db->delete(
            $this->table,
            ['id' => $id, 'user_id' => $user_id]
        );
    }
}
