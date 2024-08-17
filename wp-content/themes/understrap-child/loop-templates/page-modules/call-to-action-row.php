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
<div class="wrapper wrapper-cta py-3<?php if($wrapper_class): echo ' ' . $wrapper_class; endif; if($wrapper_background_image): echo ' bg-cover'; endif; ?>" <?php if($wrapper_background_color || $wrapper_background_image): ?>style="<?php if($wrapper_background_color): echo 'background-color: ' . $wrapper_background_color; endif; ?><?php if($wrapper_background_color && $wrapper_background_image): echo '; '; endif; ?><?php if($wrapper_background_image): echo 'background-image: url(' . $wrapper_background_image['url'] . ')'; endif ?>"<?php endif; ?>>
	<div class="<?php if(($container_fluid) == true): echo 'container-fluid'; else: echo 'container'; endif; ?><?php if($container_class): echo ' ' . $container_class; endif; if($container_background_image): echo ' bg-cover'; endif; ?>" <?php if($container_background_color || $container_background_image): ?>style="<?php if($container_background_color): echo 'background-color: ' . $container_background_color; endif; ?><?php if($container_background_color && $container_background_image): echo '; '; endif; ?><?php if($container_background_image): echo 'background-image: url(' . $container_background_image['url'] . ')'; endif ?>"<?php endif; ?>>
		<div class="row<?php if($row_class): echo ' ' . $row_class; endif; if($row_background_image): echo ' bg-cover'; endif; ?>" <?php if($row_background_color || $row_background_image): ?>style="<?php if($row_background_color): echo 'background-color: ' . $row_background_color; endif; ?><?php if($row_background_color && $row_background_image): echo '; '; endif; ?><?php if($row_background_image): echo 'background-image: url(' . $row_background_image['url'] . ')'; endif ?>"<?php endif; ?>>
			<div class="col-12 col-md-9 col-lg-10 mb-3 mb-md-0 align-self-center text-md-left text-center">
			<?php
			if($cta_heading_tag) {
				echo '<' . $cta_heading_tag;
					if($cta_heading_display):
						echo ' class="mb-0 ' . $cta_heading_display;
						if($cta_heading_text_alignment): 
							echo ' ' . $cta_heading_text_alignment; 
						endif;
						echo '"';
					endif;
				echo '>';
				echo $cta_heading_text;
				echo '</' . $cta_heading_tag . '>';
			} else { 
				echo '<h2 class="h1 mb-0">' . $cta_heading_text . '</h2>'; 
			}
			?>
			</div><!-- .col -->
			<div class="col align-self-center text-md-right text-center">
				<a class="btn" href="<?php echo esc_url($cta_button_link['url']); ?>" <?php if($cta_button_link['target']): echo 'target="' . esc_attr($cta_button_link['target']) . '"'; endif; ?> role="button" rel="noopener"><?php echo esc_html($cta_button_link['title']); ?></a>
			</div><!-- .col -->
		</div><!-- .row -->
	</div><!-- .container -->
</div><!-- .wrapper -->