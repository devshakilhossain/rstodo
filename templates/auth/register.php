<?php

/**
 * Template Name: Register
 */
defined('ABSPATH') || exit;

get_header();

if (is_user_logged_in()) {
    wp_redirect('/dashboard');
    exit;
}
?>

<div class="container" id="rs-register">

    <div class="card">
        <h3>Register</h3>

        <input
            id="register-username"
            placeholder="Username">

        <input
            id="register-email"
            placeholder="Email">

        <input
            id="register-password"
            type="password"
            placeholder="Password">

        <button id="register-btn">Register</button>

        <p class="todo-meta">
            Already have an account?
            <a href="/login">Login</a>
        </p>

        <p id="register-error" class="todo-meta" style="color:red;"></p>
    </div>

</div>

<?php get_footer(); ?>