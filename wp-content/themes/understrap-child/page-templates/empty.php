<?php
/**
 * Template Name: Empty Page Layout
 *
 * Template for displaying a page just with the header and footer area and a "naked" content area in between.
 * Good for landingpages and other types of pages where you want to add a lot of custom markup.
 *
 * @package understrap
 */

// Exit if accessed directly.
defined( 'ABSPATH' ) || exit;

get_header();
include(locate_template('inc/acf-variables.php'));
?>
<main id="main" class="site-main">
	<div class="wrapper wrapper-page py-0">
		<div class="<?php if($site_layout == 'Full-Width'): echo 'container-fluid px-0'; else: echo 'container'; endif; ?>" id="content">	
			<div class="content-area" id="primary">
				<?php while ( have_posts() ) : the_post(); ?>
					<?php get_template_part( 'loop-templates/content', 'empty' ); ?>
				<?php endwhile; // end of the loop. ?>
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
