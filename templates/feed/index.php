<?php

/**
 * Template Name: Feed
 */
defined('ABSPATH') || exit;

get_header();

if (!is_user_logged_in()) {
    wp_redirect('/login');
    exit;
}

$is_logged_in = is_user_logged_in();
?>

<div class="container" id="rs-feed">

    <div class="nav">
        <strong>Public Feed</strong>

        <div>
            <?php if ($is_logged_in): ?>
                <a href="/dashboard">Dashboard</a>
                <a href="/users">Users</a>
            <?php else: ?>
                <a href="/login">Login</a>
                <a href="/register">Register</a>
            <?php endif; ?>
        </div>
    </div>

    <div class="card">
        <h3>Latest Public Todos</h3>
        <ul id="feed-list"></ul>
    </div>

</div>

<?php get_footer(); ?>