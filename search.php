<?php get_header(); ?>

<div class="container">
    <h2>Search results for: <?php echo esc_html(get_search_query()); ?></h2>

    <?php if (have_posts()) : ?>
        <?php while (have_posts()) : the_post(); ?>
            <div class="card">
                <a href="<?php the_permalink(); ?>">
                    <?php the_title(); ?>
                </a>
            </div>
        <?php endwhile; ?>
    <?php else : ?>
        <p>No results found.</p>
    <?php endif; ?>
</div>

<?php get_footer(); ?>