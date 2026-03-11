<?php
/**
 * Default page template
 */
get_header();
?>

<?php if ( have_posts() ) : while ( have_posts() ) : the_post(); ?>
    <?php barn_dog_page_hero( get_the_title() ); ?>
    <div class="container section-pad">
        <div style="max-width:800px;margin:0 auto;">
            <?php wc_print_notices(); ?>
            <?php the_content(); ?>
        </div>
    </div>
<?php endwhile; endif; ?>

<?php get_footer(); ?>
