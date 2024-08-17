<?php
/**
 * Template Name: Right Sidebar Page
 *
 * This template can be used to override the default template and sidebar setup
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
					<?php get_template_part( 'loop-templates/content', 'page' ); ?>
				<?php endwhile; // end of the loop. ?>
			</div><!-- #primary -->
			<!-- Do the right sidebar check -->
			<?php get_template_part( 'global-templates/right-sidebar-check' ); ?>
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