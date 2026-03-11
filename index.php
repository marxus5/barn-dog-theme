<?php get_header(); ?>
<div class="container section-pad">
    <?php if ( have_posts() ) : while ( have_posts() ) : the_post(); ?>
        <h2><?php the_title(); ?></h2>
        <?php the_content(); ?>
    <?php endwhile; else: ?>
        <p><?php esc_html_e( 'No content found.', 'barn-dog' ); ?></p>
    <?php endif; ?>
</div>
<?php get_footer(); ?>
