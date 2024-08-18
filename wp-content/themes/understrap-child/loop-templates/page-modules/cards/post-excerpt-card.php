<?php
/**
 * @package understrap
 */
// include(locate_template('inc/wp-variables.php'));
include(locate_template('inc/acf-variables.php'));
include(locate_template('inc/wp-variables.php'));
?>
<?php
echo '<a href="' . esc_html(get_permalink()) . '" class="card h-100 mx-0 text-decoration-none">';
echo '<div class="card-top-img overflow-hidden">';
if(has_post_thumbnail()) {
    echo the_post_thumbnail('post_square_medium', array('class'  => 'object-fit-cover h-100'));
} else {
    echo wp_get_attachment_image($post_default_image, 'post_square_medium', '', ['class' => 'bg object-fit-cover h-100']);
}
echo '</div>';
echo '<div class="card-body border-bottom border-left border-right">';
echo '<span class="meta-date">' . $post_date . '</span>';
echo '<h3 class="mb-2">' . get_the_title() . '</h3>';
echo '<p>' . wp_trim_words(get_the_excerpt(), 30, '...') . '</p>';
echo '</div>';
echo '</a>';
?>
