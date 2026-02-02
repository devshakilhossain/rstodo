<?php

/**
 * Template Name: Dashboard
 */
defined('ABSPATH') || exit;

get_header();

if (!is_user_logged_in()) {
    wp_redirect('/login');
    exit;
}

$user = wp_get_current_user();
?>

<div class="container" id="rs-dashboard">

    <div class="nav">
        <strong>Dashboard — <?php echo esc_html($user->display_name); ?></strong>
        <div>
            <a href="/feeds">Feeds</a>
            <a href="/users">Users</a>
            <a href="/dashboard">Dashboard</a>
            <button class="secondary" id="rs-logout-btn">Logout</button>
        </div>
    </div>
    <div class="card">
        <h3>Add Todo</h3>

        <input id="todo-title" placeholder="What do you want to do?">

        <select id="todo-visibility">
            <option value="private">Private</option>
            <option value="public">Public</option>
        </select>

        <button id="add-todo-btn">Add Todo</button>
    </div>

    <div class="card">
        <h3>My Todos</h3>
        <ul id="todo-list"></ul>
    </div>

</div>

<?php get_footer(); ?>