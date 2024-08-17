<?php
/**
 * Partial template for content in footer.php
 *
 * @package understrap
 */
if ( ! defined( 'ABSPATH' ) ) {
	exit; // Exit if accessed directly.
}
include(locate_template('inc/acf-variables.php'));
?>
<?php
// the loop
// check if the flexible content field has rows of data
if(have_rows('pre_footer_content', 'option')) {
	// loop through the rows of data
	while(have_rows('pre_footer_content', 'option')):the_row();
		include(locate_template('inc/acf-variables.php'));
		// check if the layout has rows of data
		if(get_row_layout() == 'full_width_row'):
			if(is_single($pre_footer_target_pages) || is_page($pre_footer_target_pages) || empty($pre_footer_target_pages)):
				get_template_part( 'loop-templates/page-modules/full-width', 'row' );
			endif;
		// check if the layout has rows of data
		elseif(get_row_layout() == '2_column_row'):
			if(is_single($pre_footer_target_pages) || is_page($pre_footer_target_pages) || empty($pre_footer_target_pages)):
				get_template_part( 'loop-templates/page-modules/2-column', 'row' );
			endif;
		// check if the layout has rows of data
		elseif(get_row_layout() == '3_column_row'):
			if(is_single($pre_footer_target_pages) || is_page($pre_footer_target_pages) || empty($pre_footer_target_pages)):
				get_template_part( 'loop-templates/page-modules/3-column', 'row' );
			endif;
		// check if the layout has rows of data
		elseif(get_row_layout() == '4_column_row'):
			if(is_single($pre_footer_target_pages) || is_page($pre_footer_target_pages) || empty($pre_footer_target_pages)):
				get_template_part( 'loop-templates/page-modules/4-column', 'row' );
			endif;
		// check if the layout has rows of data
		elseif(get_row_layout() == 'call_to_action'):
			if(is_single($pre_footer_target_pages) || is_page($pre_footer_target_pages) || empty($pre_footer_target_pages)):
				get_template_part( 'loop-templates/page-modules/cta', 'row' );
			endif;
		// check if the layout has rows of data
		elseif(get_row_layout() == 'announcement'):
			if(is_single($pre_footer_target_pages) || is_page($pre_footer_target_pages) || empty($pre_footer_target_pages)):
				get_template_part( 'loop-templates/page-modules/cta', 'row' );
			endif;
		// check if the layout has rows of data
		elseif(get_row_layout() == 'reviews'):
			if(is_single($pre_footer_target_pages) || is_page($pre_footer_target_pages) || empty($pre_footer_target_pages)):
				get_template_part( 'loop-templates/page-modules/reviews', 'row' );
			endif;
		endif;
	endwhile;
} else {
	// no layouts found
}
// end the loop
wp_reset_query();
?>