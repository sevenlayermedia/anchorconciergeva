<?php
/**
 * Partial template for content in page.php
 *
 * @package understrap
 */
include(locate_template('inc/acf-variables.php'));
?>
<div class="modal fade" id="announcement" tabindex="-1" role="dialog">
	<div class="modal-dialog modal-dialog-scrollable modal-dialog-centered container" role="document">
		<div class="modal-content">	
			<button type="button" class="close" data-dismiss="modal" aria-label="Close"><span aria-hidden="true">&times;</span></button>
			<?php
			// the loop
			// check if the flexible content field has rows of data
			if(have_rows('announcement_content')) {
				// loop through the rows of data
				while(have_rows('announcement_content')):the_row();
					include(locate_template('inc/acf-variables.php'));
					// check if the layout has rows of data
					if(get_row_layout() == 'full_width_row'):
						if(!empty($exclude_posts)):
							if(is_singular($exclude_posts) || is_page($exclude_posts)):
								// do nothing
							elseif(is_singular($target_posts) || is_page($target_posts) || empty($target_posts)):
								get_template_part( 'loop-templates/page-modules/full-width', 'row' );
							endif;
						elseif(is_singular($target_posts) || is_page($target_posts) || empty($target_posts)):
							get_template_part( 'loop-templates/page-modules/full-width', 'row' );
						endif;
					// check if the layout has rows of data
					elseif(get_row_layout() == '2_column_row'):
						if(!empty($exclude_posts)):
							if(is_singular($exclude_posts) || is_page($exclude_posts)):
								// do nothing
							elseif(is_singular($target_posts) || is_page($target_posts) || empty($target_posts)):
								get_template_part( 'loop-templates/page-modules/2-column', 'row' );
							endif;
						elseif(is_singular($target_posts) || is_page($target_posts) || empty($target_posts)):
							get_template_part( 'loop-templates/page-modules/2-column', 'row' );
						endif;
					endif;
				endwhile;
			} else {
				// no layouts found
			}
			// end the loop
			wp_reset_query();
			?>
		</div><!-- .modal-content -->
	</div><!-- .modal-dialog -->
</div><!-- .modal -->
<script type="text/javascript">
    $(window).on('load', function() {
        $('#announcement').modal('show');
    });
</script>