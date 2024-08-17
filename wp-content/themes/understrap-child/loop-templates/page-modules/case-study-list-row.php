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
<div class="wrapper wrapper-case-studies<?php if($wrapper_class): echo ' ' . $wrapper_class; endif; ?>" <?php if($wrapper_background_color || $wrapper_background_image): ?>style="<?php if($wrapper_background_color): echo 'background-color: ' . $wrapper_background_color; endif; ?><?php if($wrapper_background_color && $wrapper_background_image): echo '; '; endif; ?><?php if($wrapper_background_image): echo 'background-image: url(' . $wrapper_background_image['url'] . ')'; endif ?>"<?php endif; ?>>
	<div class="<?php if(($container_fluid) == true): echo 'container-fluid'; else: echo 'container'; endif; ?><?php if($container_class): echo ' ' . $container_class; endif; ?>" <?php if($container_background_color || $container_background_image): ?>style="<?php if($container_background_color): echo 'background-color: ' . $container_background_color; endif; ?><?php if($container_background_color && $container_background_image): echo '; '; endif; ?><?php if($container_background_image): echo 'background-image: url(' . $container_background_image['url'] . ')'; endif ?>"<?php endif; ?>>
		<div class="row<?php if($row_class): echo ' ' . $row_class; endif; ?>" <?php if($row_background_color || $row_background_image): ?>style="<?php if($row_background_color): echo 'background-color: ' . $row_background_color; endif; ?><?php if($row_background_color && $row_background_image): echo '; '; endif; ?><?php if($row_background_image): echo 'background-image: url(' . $row_background_image['url'] . ')'; endif ?>"<?php endif; ?>>
			<div class="col-12">
				<div class="card-deck">
					<?php 
					$args = array(
						'post_type' => 'case-study',
						// 'post__not_in'  => $do_not_duplicate,
						// 'posts_per_page' => $posts_per_page,
						// 'category__in' => $posts_categories,
						// 'tag__in' => $posts_tags,
						'orderby' => 'date',
						'order' => 'DESC'
					);
					$case_study_list = new WP_Query($args);
					if($case_study_list->have_posts()) {
						while ($case_study_list->have_posts()):
							$case_study_list->the_post();
							echo '<div class="col-12 col-md-6 col-lg-4 px-0 grid-item mb-4 py-0">';
							get_template_part( 'loop-templates/page-modules/cards/case-study-excerpt', 'card' );
							echo '</div><!-- .col-posts -->';
						endwhile;
					} else {
						echo 'No case studies to show.';
					}
					wp_reset_query();
					?>
				</div><!-- .card-deck -->
			</div><!-- .col -->
		</div><!-- .row -->
	</div><!-- .container -->
</div><!-- .wrapper-posts -->