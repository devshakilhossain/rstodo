<?php

namespace RS\App\Core;

class Router
{
    public static function register()
    {
        // pretty URL: /profile/username
        add_action('init', [self::class, 'rewrites']);
        add_filter('query_vars', [self::class, 'queryVars']);

        // template resolver (for all pages)
        add_filter('template_include', [self::class, 'resolve'], 99);
    }

    /**
     * Rewrite rule for /profile/username
     */
    public static function rewrites()
    {
        add_rewrite_rule(
            '^profile/([^/]+)/?$',
            'index.php?pagename=profile&profile_user=$matches[1]',
            'top'
        );
    }

    /**
     * Allow custom query var
     */
    public static function queryVars($vars)
    {
        $vars[] = 'profile_user';
        return $vars;
    }

    /**
     * Resolve templates by page slug
     */
    public static function resolve($template)
    {
        if (!is_page()) {
            return $template;
        }

        global $post;

        if (!$post) {
            return $template;
        }

        $map = [
            'login'     => 'auth/login.php',
            'register'  => 'auth/register.php',
            'dashboard' => 'dashboard/index.php',
            'feeds'     => 'feed/index.php',
            'profile'   => 'profile/single.php',
            'users'     => 'users/list.php',
        ];

        $slug = $post->post_name;

        if (!isset($map[$slug])) {
            return $template;
        }

        $file = get_template_directory() . '/templates/' . $map[$slug];

        if (file_exists($file)) {
            return $file;
        }

        return $template;
    }
}
