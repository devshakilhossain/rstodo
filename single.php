<?php get_header(); ?>

<div class="container">
    <?php while (have_posts()) : the_post(); ?>
        <div class="card">
            <h2><?php the_title(); ?></h2>
            <?php the_content(); ?>
        </div>
    <?php endwhile; ?>
</div>

<?php get_footer(); ?>