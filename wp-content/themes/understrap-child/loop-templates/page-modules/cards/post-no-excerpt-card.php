<?php
/**
 * @package understrap
 */
// include(locate_template('inc/wp-variables.php'));
include(locate_template('inc/acf-variables.php'));
?>
<a href="<?php echo esc_html(get_permalink()); ?>" title="<?php the_title_attribute(); ?>" rel="noopener">
<?php
    if(has_post_thumbnail()) {
        echo '<div class="card-img position-relative overflow-hidden mb-3">';
        echo the_post_thumbnail('full', array('class'  => 'card-img-top object-fit-cover h-100'));
        echo '<div class="card-img-overlay d-flex align-items-center">';
        echo '<div class="h4 card-title my-3 text-left">' . get_the_title() . '</div>';
        echo '</div>';
        echo '</div><!-- .card-img -->';
    } else {
        echo '<div class="h4 card-title my-3 text-left">' . get_the_title() . '</div>';
    }
?>
</a>
<?php wp_reset_postdata(); ?>
