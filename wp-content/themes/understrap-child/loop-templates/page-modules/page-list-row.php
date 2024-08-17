<?php
/**
 * Partial template for content in page.php
 *
 * @package understrap
 */
if ( ! defined( 'ABSPATH' ) ) {
	exit; // Exit if accessed directly.
}
include(locate_template('inc/acf-variables.php'));
?>
<div class="wrapper wrapper-posts<?php if($wrapper_class): echo ' ' . $wrapper_class; endif; ?>" <?php if($wrapper_background_color || $wrapper_background_image): ?>style="<?php if($wrapper_background_color): echo 'background-color: ' . $wrapper_background_color; endif; ?><?php if($wrapper_background_color && $wrapper_background_image): echo '; '; endif; ?><?php if($wrapper_background_image): echo 'background-image: url(' . $wrapper_background_image['url'] . ')'; endif ?>"<?php endif; ?>>
	<div class="<?php if(($container_fluid) == true): echo 'container-fluid'; else: echo 'container'; endif; ?><?php if($container_class): echo ' ' . $container_class; endif; ?>" <?php if($container_background_color || $container_background_image): ?>style="<?php if($container_background_color): echo 'background-color: ' . $container_background_color; endif; ?><?php if($container_background_color && $container_background_image): echo '; '; endif; ?><?php if($container_background_image): echo 'background-image: url(' . $container_background_image['url'] . ')'; endif ?>"<?php endif; ?>>
		<div class="row<?php if($row_class): echo ' ' . $row_class; endif; ?>" <?php if($row_background_color || $row_background_image): ?>style="<?php if($row_background_color): echo 'background-color: ' . $row_background_color; endif; ?><?php if($row_background_color && $row_background_image): echo '; '; endif; ?><?php if($row_background_image): echo 'background-image: url(' . $row_background_image['url'] . ')'; endif ?>"<?php endif; ?>>
			<?php
			if($page_list) {
				foreach($page_list as $post) {
					// vars
					$page_settings = get_field('page_settings');
					$page_external_redirect = $page_settings['page_external_redirect'];
					$post_list_settings = get_sub_field('post_list_settings');
					$post_list_column_count = $post_list_settings['post_list_column_count'];
					echo '<div class="col-sm-6 ';
					if ($post_list_column_count == 2) {
						// do nothing
					} elseif ($post_list_column_count == 3) {
						echo 'col-lg-4 ';
					} elseif ($post_list_column_count == 4) {
						echo 'col-lg-3 ';
					}
					echo 'mb-md-5">';
					if($page_external_redirect) {
						echo '<a href="' . $page_external_redirect . '" class="card mx-0" target="_blank" rel="noopener">';
					} else {
						echo '<a href="' . esc_html(get_permalink()) . '" class="card mx-0">';
					}
					echo '<div class="card-img mb-3 overflow-hidden">';
					if(has_post_thumbnail()) {
						echo the_post_thumbnail('full', array('class'  => 'object-fit-cover h-100'));
					} else {
						echo wp_get_attachment_image($post_default_image, 'post_square_medium', '', ['class' => 'bg object-fit-cover h-100']);
					}
					echo '</div><!-- .card-img -->';
					echo '<h3 class="mb-2">' . get_the_title() . '</h3>';
					if($page_settings['page_excerpt']) {
						echo '<p>' . $page_settings['page_excerpt'] . '</p>';
					}
					echo '</a><!-- .card -->';
					echo '</div><!-- .col -->';
				}
				// reset the global post object so that the rest of the page works correctly.
				wp_reset_postdata();
			}
			?>
		</div><!-- .row -->
	</div><!-- .container -->
</div><!-- .wrapper-posts -->