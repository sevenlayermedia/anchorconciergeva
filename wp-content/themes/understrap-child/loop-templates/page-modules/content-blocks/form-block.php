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
<div class="block-form">
	<?php if($form_type == 'Gravity Form'): // shortcode part ?>
		<?php echo do_shortcode('[gravityform id="' . $form_gravity_form . '" title="false" description="false" ajax="true"]'); ?>
	<?php endif; ?>
</div><!-- .col-shortcode -->