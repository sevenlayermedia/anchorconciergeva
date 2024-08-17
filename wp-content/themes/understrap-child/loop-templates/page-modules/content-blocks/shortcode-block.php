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
<div class="block-shortcode">
	<?php if($shortcode): // shortcode part ?>
		<?php echo do_shortcode($shortcode); ?>
	<?php endif; ?>
</div><!-- .col-shortcode -->