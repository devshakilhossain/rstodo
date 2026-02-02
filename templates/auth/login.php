<?php

/**
 * Template Name: Login
 */
defined('ABSPATH') || exit;

get_header();

if (is_user_logged_in()) {
    wp_redirect('/dashboard');
    exit;
}
?>

<div class="container" id="rs-login">

    <div class="card">
        <h3>Login</h3>

        <input
            id="login-username"
            placeholder="Username or Email">

        <input
            id="login-password"
            type="password"
            placeholder="Password">

        <button id="login-btn">Login</button>

        <p class="todo-meta">
            Don’t have an account?
            <a href="/register">Register</a>
        </p>

        <p id="login-error" class="todo-meta" style="color:red;"></p>
    </div>

</div>

<?php get_footer(); ?>