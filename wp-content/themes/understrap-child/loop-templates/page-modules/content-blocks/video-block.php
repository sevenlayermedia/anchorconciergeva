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
<?php if($video_url): // video part ?>
	<div class="block-video">
		<?php echo $video_url; ?>
	</div><!-- .col-video -->
<?php endif; ?>