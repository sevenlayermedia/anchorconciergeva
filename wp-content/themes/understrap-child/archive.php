<?php
/**
 * The main template file.
 *
 * This is the most generic template file in a WordPress theme
 * and one of the two required files for a theme (the other being style.css).
 * It is used to display a page when nothing more specific matches a query.
 * E.g., it puts together the home page when no home.php file exists.
 * Learn more: http://codex.wordpress.org/Template_Hierarchy
 *
 * @package understrap
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit; // Exit if accessed directly.
}
get_header();
include(locate_template('inc/acf-variables.php'));
?>
<main id="main" class="site-main" role="main">
	<div class="wrapper wrapper-archive py-0">
		<div class="<?php if($site_layout == 'Full-Width'): echo 'container-fluid px-0'; else: echo 'container'; endif; ?>" id="content">	
			<div class="content-area" id="primary">
				<div class="row">
					<?php if (have_posts()): while (have_posts()): the_post(); ?>
						<div class="col-12 my-2 grid-item">
							<?php get_template_part( 'loop-templates/page-modules/cards/post-excerpt', 'card' ); ?>
						</div><!-- .col -->
					<?php endwhile; endif; ?>
					<?php wp_reset_postdata(); ?>
				</div><!-- .row -->
				<!-- The pagination component -->
				<div class="text-center">
					<?php understrap_pagination(); ?>
				</div>
			</div><!-- #primary -->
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
