<?php

/**
 * Template Name: Profile
 */
defined('ABSPATH') || exit;

use RS\App\Modules\Helpers\Sanitizer;

get_header();

/**
 * Supported URLs:
 * /profile/username
 * /profile?user=1 (fallback)
 */

// Read from rewrite
$username = get_query_var('profile_user');

// Fallback query param
$user_id = isset($_GET['user']) ? Sanitizer::int($_GET['user']) : 0;

// Resolve user
if ($username) {
    $user = get_user_by('login', $username);
} elseif ($user_id) {
    $user = get_user_by('id', $user_id);
} else {
    $user = null;
}

// User not found
if (!$user) {
    echo '<div class="container"><p>User not found.</p></div>';
    get_footer();
    return;
}

$is_logged_in = is_user_logged_in();
?>

<div
    class="container"
    id="rs-profile"
    data-user-id="<?php echo esc_attr($user->ID); ?>">

    <div class="nav">
        <strong><?php echo esc_html(ucfirst($user->display_name)); ?></strong>

        <div>
            <a href="/feeds">Feeds</a>

            <?php if ($is_logged_in): ?>
                <a href="/dashboard">Dashboard</a>
                <a href="/users">Users</a>
            <?php else: ?>
                <a href="/login">Login</a>
            <?php endif; ?>
        </div>
    </div>

    <div class="card">
        <h3>Profile Info</h3>

        <p class="todo-meta">
            Username: <?php echo esc_html($user->user_login); ?>
        </p>

        <p class="todo-meta">
            User ID: <?php echo esc_html($user->ID); ?>
        </p>
    </div>

    <div class="card">
        <h3>Public Todos</h3>
        <ul id="profile-todo-list"></ul>
    </div>

</div>

<?php get_footer(); ?>