<?php
/**
 * Partial template for content in page.php
 *
 * @package understrap
 */
include(locate_template('inc/acf-variables.php'));
?>
<div class="wrapper wrapper-content<?php if($wrapper_class): echo ' ' . $wrapper_class; endif; if($wrapper_background_image): echo ' bg-cover'; endif;?>" <?php if($wrapper_background_color || $wrapper_background_image): ?>style="<?php if($wrapper_background_color): echo 'background-color: ' . $wrapper_background_color; endif; ?><?php if($wrapper_background_color && $wrapper_background_image): echo '; '; endif; ?><?php if($wrapper_background_image): echo 'background-image: url(' . $wrapper_background_image['url'] . ')'; endif ?>"<?php endif; ?>>
	<div class="<?php if(($container_fluid) == true): echo 'container-fluid'; else: echo 'container'; endif; ?><?php if($container_class): echo ' ' . $container_class; endif; ?>" <?php if($container_background_color || $container_background_image): ?>style="<?php if($container_background_color): echo 'background-color: ' . $container_background_color; endif; ?><?php if($container_background_color && $container_background_image): echo '; '; endif; ?><?php if($container_background_image): echo 'background-image: url(' . $container_background_image['url'] . ')'; endif ?>"<?php endif; ?>>
		<div class="row<?php if($row_class): echo ' ' . $row_class; endif; ?>" <?php if($row_background_color || $row_background_image): ?>style="<?php if($row_background_color): echo 'background-color: ' . $row_background_color; endif; ?><?php if($row_background_color && $row_background_image): echo '; '; endif; ?><?php if($row_background_image): echo 'background-image: url(' . $row_background_image['url'] . ')'; endif ?>"<?php endif; ?>>
			<div <?php if($col_1_anchor_link): echo 'id="' . $col_1_anchor_link . '" '; endif; ?>class="col-md<?php if($col_1_class): echo ' ' . $col_1_class; endif; ?>" <?php if($col_1_background_color): ?>style="<?php if($col_1_background_color): echo 'background-color: ' . $col_1_background_color; endif; ?>"<?php endif; ?>>
				<?php if($col_1_link): ?><a href="<?php echo $col_1_link['url'] ?>" class="col-btn <?php if (strpos($col_1_class, 'justify-content-center') !== false): echo 'w-100 h-100 d-table'; endif; ?>" role="button"><?php endif; ?>
					<?php
					if($col_1_background_image) {
						echo '<img src="' . $col_1_background_image['url'] . '" class="bg object-fit-cover" alt="' . $col_1_background_image['alt'] . '">';
						echo '<div class="z-index-1">';
					}
					?>
					<?php
					// the loop
					// check if the flexible content field has rows of data
					if(have_rows('col_1_content_column_content')) {
						// loop through the rows of data
						while(have_rows('col_1_content_column_content')):the_row();
							if( get_row_layout() == 'heading' ):
								get_template_part( 'loop-templates/page-modules/content-blocks/heading', 'block' );
							elseif( get_row_layout() == 'text_area' ):
								get_template_part( 'loop-templates/page-modules/content-blocks/text-area', 'block' );
							elseif( get_row_layout() == 'list' ):
								get_template_part( 'loop-templates/page-modules/content-blocks/list', 'block' );
							elseif( get_row_layout() == 'form' ):
								get_template_part( 'loop-templates/page-modules/content-blocks/form', 'block' );
							// elseif( get_row_layout() == 'accordion' ):
							// 	get_template_part( 'loop-templates/page-modules/content-blocks/accordion', 'block' );
							elseif( get_row_layout() == 'shortcode' ):
								get_template_part( 'loop-templates/page-modules/content-blocks/shortcode', 'block' );
							elseif( get_row_layout() == 'image' ):
								get_template_part( 'loop-templates/page-modules/content-blocks/image', 'block' );
							elseif( get_row_layout() == 'gallery' ):
								get_template_part( 'loop-templates/page-modules/content-blocks/gallery', 'block' );
							elseif( get_row_layout() == 'video' ):
								get_template_part( 'loop-templates/page-modules/content-blocks/video', 'block' );
							elseif( get_row_layout() == 'button' ):
								get_template_part( 'loop-templates/page-modules/content-blocks/button', 'block' );
							elseif( get_row_layout() == 'spacing' ):
								get_template_part( 'loop-templates/page-modules/content-blocks/spacing', 'block' );
							elseif( get_row_layout() == 'horizontal_rule' ):
								get_template_part( 'loop-templates/page-modules/content-blocks/horizontal-rule', 'block' );
							// elseif( get_row_layout() == 'offices' ):
							// 	get_template_part( 'loop-templates/page-modules/content-blocks/offices', 'block' );
							// elseif( get_row_layout() == 'quotes' ):
							// 	get_template_part( 'loop-templates/page-modules/content-blocks/quote', 'block' );
							// elseif( get_row_layout() == 'cta' ):
							// 	get_template_part( 'loop-templates/page-modules/content-blocks/cta', 'block' );
							elseif( get_row_layout() == 'location' ):
								get_template_part( 'loop-templates/page-modules/content-blocks/location', 'block' );
							elseif( get_row_layout() == 'social_media' ):
								get_template_part( 'loop-templates/page-modules/content-blocks/social-media', 'block' );
							elseif( get_row_layout() == 'copyright' ):
								get_template_part( 'loop-templates/page-modules/content-blocks/copyright', 'block' );
							endif;
						endwhile;
					} else {
						// no layouts found
					// end the loop
					}
					?>
					<?php
					if($col_1_background_image) {
						echo '</div><!-- .z-index-1 -->';
					}
					?>
				<?php if($col_1_link): echo '</a>'; endif; ?>
			</div><!-- .col -->
			<div <?php if($col_2_anchor_link): echo 'id="' . $col_2_anchor_link . '" '; endif; ?>class="col-md<?php if($col_2_class): echo ' ' . $col_2_class; endif; ?>" <?php if($col_2_background_color): ?>style="<?php if($col_2_background_color): echo 'background-color: ' . $col_2_background_color; endif; ?>"<?php endif; ?>>
				<?php if($col_2_link): ?><a href="<?php echo $col_2_link['url'] ?>" class="col-btn <?php if (strpos($col_2_class, 'justify-content-center') !== false): echo 'w-100 h-100 d-table'; endif; ?>" role="button"><?php endif; ?>
					<?php
					if($col_2_background_image) {
						echo '<img src="' . $col_2_background_image['url'] . '" class="bg object-fit-cover" alt="' . $col_2_background_image['alt'] . '">';
						echo '<div class="z-index-1">';
					}
					?>
					<?php
					// the loop
					// check if the flexible content field has rows of data
					if(have_rows('col_2_content_column_content')) {
						// loop through the rows of data
						while(have_rows('col_2_content_column_content')):the_row();
							if( get_row_layout() == 'heading' ):
								get_template_part( 'loop-templates/page-modules/content-blocks/heading', 'block' );
							elseif( get_row_layout() == 'text_area' ):
								get_template_part( 'loop-templates/page-modules/content-blocks/text-area', 'block' );
							elseif( get_row_layout() == 'list' ):
								get_template_part( 'loop-templates/page-modules/content-blocks/list', 'block' );
							elseif( get_row_layout() == 'form' ):
								get_template_part( 'loop-templates/page-modules/content-blocks/form', 'block' );
							// elseif( get_row_layout() == 'accordion' ):
							// 	get_template_part( 'loop-templates/page-modules/content-blocks/accordion', 'block' );
							elseif( get_row_layout() == 'shortcode' ):
								get_template_part( 'loop-templates/page-modules/content-blocks/shortcode', 'block' );
							elseif( get_row_layout() == 'image' ):
								get_template_part( 'loop-templates/page-modules/content-blocks/image', 'block' );
							elseif( get_row_layout() == 'gallery' ):
								get_template_part( 'loop-templates/page-modules/content-blocks/gallery', 'block' );
							elseif( get_row_layout() == 'video' ):
								get_template_part( 'loop-templates/page-modules/content-blocks/video', 'block' );
							elseif( get_row_layout() == 'button' ):
								get_template_part( 'loop-templates/page-modules/content-blocks/button', 'block' );
							elseif( get_row_layout() == 'spacing' ):
								get_template_part( 'loop-templates/page-modules/content-blocks/spacing', 'block' );
							elseif( get_row_layout() == 'horizontal_rule' ):
								get_template_part( 'loop-templates/page-modules/content-blocks/horizontal-rule', 'block' );
							// elseif( get_row_layout() == 'offices' ):
							// 	get_template_part( 'loop-templates/page-modules/content-blocks/offices', 'block' );
							// elseif( get_row_layout() == 'quotes' ):
							// 	get_template_part( 'loop-templates/page-modules/content-blocks/quote', 'block' );
							// elseif( get_row_layout() == 'cta' ):
							// 	get_template_part( 'loop-templates/page-modules/content-blocks/cta', 'block' );
							elseif( get_row_layout() == 'location' ):
								get_template_part( 'loop-templates/page-modules/content-blocks/location', 'block' );
							elseif( get_row_layout() == 'social_media' ):
								get_template_part( 'loop-templates/page-modules/content-blocks/social-media', 'block' );
							elseif( get_row_layout() == 'copyright' ):
								get_template_part( 'loop-templates/page-modules/content-blocks/copyright', 'block' );
							endif;
						endwhile;
					} else {
						// no layouts found
					// end the loop
					}
					?>
					<?php
					if($col_2_background_image) {
						echo '</div><!-- .z-index-1 -->';
					}
					?>
				<?php if($col_2_link): echo '</a>'; endif; ?>
			</div><!-- .col -->
			<div <?php if($col_3_anchor_link): echo 'id="' . $col_3_anchor_link . '" '; endif; ?>class="col-md<?php if($col_3_class): echo ' ' . $col_3_class; endif; ?>" <?php if($col_3_background_color): ?>style="<?php if($col_3_background_color): echo 'background-color: ' . $col_3_background_color; endif; ?>"<?php endif; ?>>
				<?php if($col_3_link): ?><a href="<?php echo $col_3_link['url'] ?>" class="col-btn <?php if (strpos($col_3_class, 'justify-content-center') !== false): echo 'w-100 h-100 d-table'; endif; ?>" role="button"><?php endif; ?>
					<?php
					if($col_3_background_image) {
						echo '<img src="' . $col_3_background_image['url'] . '" class="bg object-fit-cover" alt="' . $col_3_background_image['alt'] . '">';
						echo '<div class="z-index-1">';
					}
					?>
					<?php
					// the loop
					// check if the flexible content field has rows of data
					if(have_rows('col_3_content_column_content')) {
						// loop through the rows of data
						while(have_rows('col_3_content_column_content')):the_row();
							if( get_row_layout() == 'heading' ):
								get_template_part( 'loop-templates/page-modules/content-blocks/heading', 'block' );
							elseif( get_row_layout() == 'text_area' ):
								get_template_part( 'loop-templates/page-modules/content-blocks/text-area', 'block' );
							elseif( get_row_layout() == 'list' ):
								get_template_part( 'loop-templates/page-modules/content-blocks/list', 'block' );
							elseif( get_row_layout() == 'form' ):
								get_template_part( 'loop-templates/page-modules/content-blocks/form', 'block' );
							// elseif( get_row_layout() == 'accordion' ):
							// 	get_template_part( 'loop-templates/page-modules/content-blocks/accordion', 'block' );
							elseif( get_row_layout() == 'shortcode' ):
								get_template_part( 'loop-templates/page-modules/content-blocks/shortcode', 'block' );
							elseif( get_row_layout() == 'image' ):
								get_template_part( 'loop-templates/page-modules/content-blocks/image', 'block' );
							elseif( get_row_layout() == 'gallery' ):
								get_template_part( 'loop-templates/page-modules/content-blocks/gallery', 'block' );
							elseif( get_row_layout() == 'video' ):
								get_template_part( 'loop-templates/page-modules/content-blocks/video', 'block' );
							elseif( get_row_layout() == 'button' ):
								get_template_part( 'loop-templates/page-modules/content-blocks/button', 'block' );
							elseif( get_row_layout() == 'spacing' ):
								get_template_part( 'loop-templates/page-modules/content-blocks/spacing', 'block' );
							elseif( get_row_layout() == 'horizontal_rule' ):
								get_template_part( 'loop-templates/page-modules/content-blocks/horizontal-rule', 'block' );
							// elseif( get_row_layout() == 'offices' ):
							// 	get_template_part( 'loop-templates/page-modules/content-blocks/offices', 'block' );
							// elseif( get_row_layout() == 'quotes' ):
							// 	get_template_part( 'loop-templates/page-modules/content-blocks/quote', 'block' );
							// elseif( get_row_layout() == 'cta' ):
							// 	get_template_part( 'loop-templates/page-modules/content-blocks/cta', 'block' );
							elseif( get_row_layout() == 'location' ):
								get_template_part( 'loop-templates/page-modules/content-blocks/location', 'block' );
							elseif( get_row_layout() == 'social_media' ):
								get_template_part( 'loop-templates/page-modules/content-blocks/social-media', 'block' );
							elseif( get_row_layout() == 'copyright' ):
								get_template_part( 'loop-templates/page-modules/content-blocks/copyright', 'block' );
							endif;
						endwhile;
					} else {
						// no layouts found
					// end the loop
					}
					?>
					<?php
					if($col_3_background_image) {
						echo '</div><!-- .z-index-1 -->';
					}
					?>
				<?php if($col_3_link): echo '</a>'; endif; ?>
			</div><!-- .col -->
			<div <?php if($col_4_anchor_link): echo 'id="' . $col_4_anchor_link . '" '; endif; ?>class="col-md<?php if($col_4_class): echo ' ' . $col_4_class; endif; ?>" <?php if($col_4_background_color): ?>style="<?php if($col_4_background_color): echo 'background-color: ' . $col_4_background_color; endif; ?>"<?php endif; ?>>
				<?php if($col_4_link): ?><a href="<?php echo $col_4_link['url'] ?>" class="col-btn <?php if (strpos($col_4_class, 'justify-content-center') !== false): echo 'w-100 h-100 d-table'; endif; ?>" role="button"><?php endif; ?>
					<?php
					if($col_4_background_image) {
						echo '<img src="' . $col_4_background_image['url'] . '" class="bg object-fit-cover" alt="' . $col_4_background_image['alt'] . '">';
						echo '<div class="z-index-1">';
					}
					?>
					<?php
					// the loop
					// check if the flexible content field has rows of data
					if(have_rows('col_4_content_column_content')) {
						// loop through the rows of data
						while(have_rows('col_4_content_column_content')):the_row();
							if( get_row_layout() == 'heading' ):
								get_template_part( 'loop-templates/page-modules/content-blocks/heading', 'block' );
							elseif( get_row_layout() == 'text_area' ):
								get_template_part( 'loop-templates/page-modules/content-blocks/text-area', 'block' );
							elseif( get_row_layout() == 'list' ):
								get_template_part( 'loop-templates/page-modules/content-blocks/list', 'block' );
							elseif( get_row_layout() == 'form' ):
								get_template_part( 'loop-templates/page-modules/content-blocks/form', 'block' );
							// elseif( get_row_layout() == 'accordion' ):
							// 	get_template_part( 'loop-templates/page-modules/content-blocks/accordion', 'block' );
							elseif( get_row_layout() == 'shortcode' ):
								get_template_part( 'loop-templates/page-modules/content-blocks/shortcode', 'block' );
							elseif( get_row_layout() == 'image' ):
								get_template_part( 'loop-templates/page-modules/content-blocks/image', 'block' );
							elseif( get_row_layout() == 'gallery' ):
								get_template_part( 'loop-templates/page-modules/content-blocks/gallery', 'block' );
							elseif( get_row_layout() == 'video' ):
								get_template_part( 'loop-templates/page-modules/content-blocks/video', 'block' );
							elseif( get_row_layout() == 'button' ):
								get_template_part( 'loop-templates/page-modules/content-blocks/button', 'block' );
							elseif( get_row_layout() == 'spacing' ):
								get_template_part( 'loop-templates/page-modules/content-blocks/spacing', 'block' );
							elseif( get_row_layout() == 'horizontal_rule' ):
								get_template_part( 'loop-templates/page-modules/content-blocks/horizontal-rule', 'block' );
							// elseif( get_row_layout() == 'offices' ):
							// 	get_template_part( 'loop-templates/page-modules/content-blocks/offices', 'block' );
							// elseif( get_row_layout() == 'quotes' ):
							// 	get_template_part( 'loop-templates/page-modules/content-blocks/quote', 'block' );
							// elseif( get_row_layout() == 'cta' ):
							// 	get_template_part( 'loop-templates/page-modules/content-blocks/cta', 'block' );
							elseif( get_row_layout() == 'location' ):
								get_template_part( 'loop-templates/page-modules/content-blocks/location', 'block' );
							elseif( get_row_layout() == 'social_media' ):
								get_template_part( 'loop-templates/page-modules/content-blocks/social-media', 'block' );
							elseif( get_row_layout() == 'copyright' ):
								get_template_part( 'loop-templates/page-modules/content-blocks/copyright', 'block' );
							endif;
						endwhile;
					} else {
						// no layouts found
					// end the loop
					}
					?>
					<?php
					if($col_4_background_image) {
						echo '</div><!-- .z-index-1 -->';
					}
					?>
				<?php if($col_4_link): echo '</a>'; endif; ?>
			</div><!-- .col -->
		</div><!-- .row -->
	</div><!-- .container -->
</div><!-- .wrapper -->