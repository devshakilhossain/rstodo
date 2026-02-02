<?php

namespace RS\App\Database;

class Migrations
{
    protected static string $version_option = 'rs_app_db_version';
    protected static string $version = '1.0.0';

    public static function run()
    {
        $installed = get_option(self::$version_option);

        if ($installed === self::$version) {
            return;
        }

        static::create_todos_table();
        static::create_likes_table();

        update_option(self::$version_option, self::$version);
    }

    protected static function create_todos_table()
    {
        global $wpdb;

        $table = $wpdb->prefix . 'rs_todos';
        $charset = $wpdb->get_charset_collate();

        $sql = "CREATE TABLE {$table} (
            id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
            user_id BIGINT UNSIGNED NOT NULL,
            title VARCHAR(255) NOT NULL,
            description TEXT NULL,
            status VARCHAR(20) DEFAULT 'todo',
            visibility VARCHAR(20) DEFAULT 'private',
            created_at DATETIME DEFAULT CURRENT_TIMESTAMP,
            updated_at DATETIME DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
            KEY user_id (user_id),
            KEY visibility (visibility)
        ) {$charset};";

        require_once ABSPATH . 'wp-admin/includes/upgrade.php';
        dbDelta($sql);
    }

    protected static function create_likes_table()
    {
        global $wpdb;

        $table = $wpdb->prefix . 'rs_todo_likes';
        $charset = $wpdb->get_charset_collate();

        $sql = "CREATE TABLE {$table} (
            id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
            todo_id BIGINT UNSIGNED NOT NULL,
            user_id BIGINT UNSIGNED NOT NULL,
            created_at DATETIME DEFAULT CURRENT_TIMESTAMP,
            UNIQUE KEY todo_user (todo_id, user_id),
            KEY todo_id (todo_id, user_id)
        ) {$charset};";

        require_once ABSPATH . 'wp-admin/includes/upgrade.php';
        dbDelta($sql);
    }
}
