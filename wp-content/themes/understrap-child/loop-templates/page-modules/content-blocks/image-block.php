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
<?php if($image_file): // image part ?>
	<div class="block-image<?php if($image_alignment): echo ' ' . $image_alignment; endif; ?>">
		<?php
		// vars
		$media_attachment_url = get_field('media_attachment_url', $image_file);
		if($media_attachment_url) {
			echo '<a href="' . $media_attachment_url . '" target="_blank" rel="noopener">';
		}
		if($image_size == 'Full'):
			if($image_class) {
				echo wp_get_attachment_image($image_file, 'full', '', ['class' => $image_class]);
			} else {
				echo wp_get_attachment_image($image_file, 'full');
			}
		elseif($image_size == 'Landscape'):
			if($image_class) {
				echo wp_get_attachment_image($image_file, 'post_landscape_large', '', ['class' => $image_class]);
			} else {
				echo wp_get_attachment_image($image_file, 'post_landscape_large');
			}
		elseif($image_size == 'Square'):
			if($image_class) {
				echo wp_get_attachment_image($image_file, 'post_square_large', '', ['class' => $image_class]);
			} else {
				echo wp_get_attachment_image($image_file, 'post_square_large');
			}
		endif;
		if($media_attachment_url) {
			echo '</a>';
		}
		?>
	</div><!-- .col-image -->
<?php endif; ?>