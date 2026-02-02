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

<div class="container" id="rs-users">

    <div class="nav">
        <strong>Todo Publishers</strong>
        <div>
            <a href="/feeds">Feeds</a>
            <a href="/dashboard">Dashboard</a>
        </div>
    </div>

    <div class="card">
        <ul id="users-list"></ul>
    </div>

</div>

<?php get_footer(); ?>