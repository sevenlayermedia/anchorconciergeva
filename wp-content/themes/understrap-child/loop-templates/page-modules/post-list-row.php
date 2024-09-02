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
$page_title = get_the_title();
// converts page title to lowercase - used to find and display keyphrases
$page_title_lc = strtolower($page_title);
?>
<div class="wrapper wrapper-posts<?php if($wrapper_class): echo ' ' . $wrapper_class; endif; ?>" <?php if($wrapper_background_color || $wrapper_background_image): ?>style="<?php if($wrapper_background_color): echo 'background-color: ' . $wrapper_background_color; endif; ?><?php if($wrapper_background_color && $wrapper_background_image): echo '; '; endif; ?><?php if($wrapper_background_image): echo 'background-image: url(' . $wrapper_background_image['url'] . ')'; endif ?>"<?php endif; ?>>
	<div class="<?php if(($container_fluid) == true): echo 'container-fluid'; else: echo 'container'; endif; ?><?php if($container_class): echo ' ' . $container_class; endif; ?>" <?php if($container_background_color || $container_background_image): ?>style="<?php if($container_background_color): echo 'background-color: ' . $container_background_color; endif; ?><?php if($container_background_color && $container_background_image): echo '; '; endif; ?><?php if($container_background_image): echo 'background-image: url(' . $container_background_image['url'] . ')'; endif ?>"<?php endif; ?>>
		<div class="row<?php if($row_class): echo ' ' . $row_class; endif; ?>" <?php if($row_background_color || $row_background_image): ?>style="<?php if($row_background_color): echo 'background-color: ' . $row_background_color; endif; ?><?php if($row_background_color && $row_background_image): echo '; '; endif; ?><?php if($row_background_image): echo 'background-image: url(' . $row_background_image['url'] . ')'; endif ?>"<?php endif; ?>>
			<div class="col-12">
				<div class="d-flex justify-content-sm-between">
					<h2 class="h4">Elevate Your <?php if(str_contains($page_title_lc, 'kitchen')): echo 'kitchen'; elseif(str_contains($page_title_lc, 'bathroom')): echo 'bathroom'; else: echo 'Space'; endif; ?></h2>
					<div><?php echo '<a class="text-base-color text-decoration-none" href="' . get_post_type_archive_link( 'post' ) . '">' . esc_html__('More Ideas', 'textdomain') . '<i class="pl-2 fa-solid fa-share"></i></a>'; ?></div>
				</div>
				<div class="card-deck">
					<?php 
					$args = array(
						// 'post__not_in'  => $do_not_duplicate,
						'posts_per_page' => $posts_per_page,
						'category__in' => $posts_categories,
						// 'tag__in' => $posts_tags,
						'orderby' => 'date',
						'order' => 'DESC'
					);
					$blog = new WP_Query($args);
					if($blog->have_posts()) {
						while ($blog->have_posts()):
							$blog->the_post();
							echo '<div class="col-12 col-sm-6 col-md-4 px-0 px-sm-3 grid-item">';
							// $do_not_duplicate[] = $post->ID;
							get_template_part( 'loop-templates/page-modules/cards/post-no-excerpt', 'card' );
							echo '</div><!-- .col-posts -->';
						endwhile;
					} else {
						echo 'No posts to show.';
					}
					wp_reset_query();
					?>
				</div><!-- .card-deck -->
			</div><!-- .col -->
			<!-- <div class="col py-4">
				<?php
				// if ( get_option( 'page_for_posts' ) ) {
				// 	echo '<a class="btn" href="' . esc_url(get_permalink(get_option('page_for_posts'))) . '">' . esc_html__('View All', 'textdomain' ) . '</a>';
				//  } else {
				// 	echo '<a class="btn" href="' . esc_url( home_url('/')) . '">' . esc_html__('View All', 'textdomain') . '</a>';
				//  }
				 ?>
			</div> -->
		</div><!-- .row -->
	</div><!-- .container -->
</div><!-- .wrapper-posts -->