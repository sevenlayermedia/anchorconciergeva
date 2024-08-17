<?php
/**
 * The template for displaying search results pages.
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
	<div class="wrapper wrapper-search pt-0 pb-5">
		<div class="container" id="content" tabindex="-1">
			<div class="row">
				<?php 
				if ( have_posts() ) {
					echo '<div class="col-12 mb-4">';
						global $wp_query;
						if($wp_query->found_posts < 2) {
							$result = "result";
						} else {
							$result = "results";
						}
					echo '<p class="pb-0">' . $wp_query->found_posts . ' ' . $result . ' for <span class="text-capitalize text-secondary-color">"' . get_search_query() . '"</p>';
					wp_reset_query();
					echo '<hr>';
					echo '</div><!-- .col -->';
					while ( have_posts() ) : the_post();
						echo '<div class="col-12 col-md-6 mb-md-4">';
						get_template_part( 'loop-templates/content', 'search' );
						echo '</div><!-- .col -->';
					endwhile;
					// wp_reset_postdata();
					echo '<div class="col-12">';
					// The pagination component
					understrap_pagination();
					echo '</div><!-- .col -->';
				} else {
					echo '<div class="col-12">';
					get_template_part( 'loop-templates/content', 'none' );
					echo '</div><!-- .col -->';
				}
				?>
			</div><!-- .row -->
		</div><!-- .container -->
	</div><!-- .wrapper -->
	<?php
	// check for pre-footer
	// check if the flexible content field has rows of data
	if(have_rows('pre_footer_content', 'option')):
		get_template_part( 'loop-templates/content-pre', 'footer' );
	// end the loop
	endif;
	wp_reset_query();
	?>
</main><!-- #main -->
<?php get_footer(); ?>
