<?php
/**
 * Template Name: Full Width Page
 *
 * Template for displaying a page without sidebar even if a sidebar widget is published.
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
				<?php get_template_part( 'loop-templates/content', 'page' ); ?>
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