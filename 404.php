<?php get_header(); ?>

<div class="container">
    <div class="card">
        <h2>Page not found</h2>
        <p>The page you are looking for doesn’t exist.</p>

        <?php if (is_user_logged_in()): ?>
            <a href="/dashboard">Go to your dashboard</a>
        <?php else: ?>
            <a href="/login">← Go Login</a>
        <?php endif; ?>
    </div>
</div>

<?php get_footer(); ?>