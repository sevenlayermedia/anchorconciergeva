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
?>
<div class="parallax<?php if($wrapper_background_image || $hero_image): echo ' bg-cover'; endif; if($wrapper_class): echo ' ' . $wrapper_class; endif; ?>" <?php if($wrapper_background_color || $wrapper_background_image || $hero_image): ?>style="<?php if($wrapper_background_color): echo 'background-color: ' . $wrapper_background_color; endif; ?><?php if($wrapper_background_color && $wrapper_background_image): echo '; '; endif; ?><?php if($hero_image): echo 'background-image: url(' . $hero_image . ')'; elseif($wrapper_background_image): echo 'background-image: url(' . $wrapper_background_image['url'] . ')'; endif; ?>"<?php endif; ?>>
	<section id="hero" class="wrapper<?php if($wrapper_class): echo ' ' . $wrapper_class; endif; ?>">
		<?php if($hero_video): ?>
			<video autoplay loop muted playsinline class="bg-video" <?php if($hero_image): echo 'poster="' . $hero_image . '"'; endif; ?>>
				<source src="<?php echo $hero_video['url']; ?>" title="<?php echo $hero_video['title']; ?>" type="video/mp4">
			</video>
		<?php endif; ?>
		<div class="<?php if(($container_fluid) == true): echo 'container-fluid'; else: echo 'container'; endif; ?><?php if($container_class): echo ' ' . $container_class; endif; ?>" <?php if($container_background_color || $container_background_image): ?>style="<?php if($container_background_color): echo 'background-color: ' . $container_background_color; endif; ?><?php if($container_background_color && $container_background_image): echo '; '; endif; ?><?php if($container_background_image): echo 'background-image: url(' . $container_background_image['url'] . ')'; endif; ?>"<?php endif; ?>>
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
						if(have_rows('hero_content')) {
							while(have_rows('hero_content')) : the_row();
								if( get_row_layout() == 'heading' ):
									get_template_part( 'loop-templates/page-modules/content-blocks/heading', 'block' );
								elseif(get_row_layout() == 'text_area'):
									get_template_part( 'loop-templates/page-modules/content-blocks/text-area', 'block' );
								elseif( get_row_layout() == 'button' ):
									get_template_part( 'loop-templates/page-modules/content-blocks/button', 'block' );
								endif;
							endwhile;
						} else {
							get_template_part( 'global-templates/page-title', 'check' );
						}
						?>
						<?php
						if($col_1_background_image) {
							echo '</div><!-- .z-index-1 -->';
						}
						?>
					<?php if($col_1_link): echo '</a>'; endif; ?>
				</div><!-- .col -->
			</div><!-- .row -->
		</div><!-- .container -->
	</section>
</div><!-- .parallax & wrapper settings -->