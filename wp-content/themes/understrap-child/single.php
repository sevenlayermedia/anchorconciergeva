<?php
/**
 * The template for displaying all single posts.
 *
 * @package understrap
 */
if ( ! defined( 'ABSPATH' ) ) {
	exit; // Exit if accessed directly.
}
get_header();
include(locate_template('inc/acf-variables.php'));
?>
<main class="site-main" id="main" role="main">
	<div id="wrapper-post" class="wrapper">
		<div class="container" id="content" tabindex="-1">
			<div class="row">
				<?php
				if ( function_exists('yoast_breadcrumb') ) {
				yoast_breadcrumb( '<div class="col-12 mb-4"><p id="breadcrumbs">','</p></div>' );
				}
				?>
				<div class="col-12 col-lg-9">
					<?php while ( have_posts() ) : the_post(); ?>
						<?php get_template_part( 'loop-templates/content', 'single' ); ?>
					<?php endwhile; // end of the loop. ?>
				</div><!-- .col -->
				<div class="col-12 col-lg-3">
					<div class="sidebar sticky-top">
						<div class="d-none d-md-block">
							<span class="h5 d-block">Share This Idea</span>
							<ul class="list-social justify-content-start">
								<li class="list-item"><a href="https://www.facebook.com/sharer/sharer.php?u=<?php the_permalink( $post->ID ); ?>" class="icon-facebook text-decoration-none" target="_blank"><i class="fa-brands fa-facebook"></i></a></li>
								<li class="list-item"><a href="https://twitter.com/intent/tweet?url=<?php the_permalink( $post->ID ); ?>" class="icon-x-twitter text-decoration-none" target="_blank"><i class="fa-brands fa-x-twitter"></i></a></li>
								<li class="list-item"><a href="http://pinterest.com/pin/create/button/?url=<?php the_permalink( $post->ID ); ?>" class="icon-pinterest text-decoration-none" target="_blank"><i class="fa-brands fa-pinterest"></i></a></li>
								<li class="list-item"><a href="mailto:?subject=<?php echo get_bloginfo( 'name' ); ?>: <?php the_title(); ?>&body=Thought you might enjoy reading this: <?php the_permalink( $post->ID ); ?>" class="text-decoration-none"><i class="fa-regular fa-envelope" aria-hidden="true"></i></a></li>
							</ul><!-- .list-social -->
						</div>
						<?php
						$post_id = get_the_ID();
						$category_ids = array();
						$related_args = array(
							'post_type' => 'post',
							'posts_per_page'  => '3',
							'post_status' => 'publish',
							'post__not_in'    => array($post_id),
							'category__in'   => $category_ids,
							'orderby' => 'rand',
							// 'tax_query' => array(
							// 	array(
							// 		'taxonomy' => 'category',
							// 		//'fields' => 'slug',
							// 		//'terms' => $term_list
							// 	)
							// )
						);
						$related = new WP_Query( $related_args );
						if( $related->have_posts() ) :
						?>
						<div class="h5 mt-4">Elevate Your Space</div>
							<div class="row related-posts">
								<?php
								while( $related->have_posts() ): $related->the_post();
									echo '<div class="col-12 col-md-4 col-lg-12">';
									echo '<a href="' . esc_html(get_permalink()) . '" class="card mx-0 text-decoration-none">';
									if(has_post_thumbnail()) {
										echo '<div class="card-img position-relative overflow-hidden mb-3">';
										echo the_post_thumbnail('post_landscape_medium', array('class'  => 'card-img-top object-fit-cover h-100'));
										echo '<div class="card-img-overlay d-flex align-items-center">';
										echo '<div class="h4 card-title my-3 text-left">' . get_the_title() . '</div>';
										echo '</div>';
										echo '</div><!-- .card-img -->';
									} else {
										echo '<div class="h4 card-title my-3 text-left">' . get_the_title() . '</div>';
									}
									echo '</a>';
									echo '</div><!-- .col -->';
								endwhile;
							endif;
							wp_reset_postdata();
							?>
						</div><!-- .row -->
					</div><!-- .sidebar -->
				</div><!-- .col -->
			</div><!-- .row -->
		</div><!-- .container -->
	</div><!-- .wrapper -->
</main><!-- #main -->
<?php get_footer(); ?>