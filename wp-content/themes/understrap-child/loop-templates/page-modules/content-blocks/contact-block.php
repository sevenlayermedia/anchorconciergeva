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
<div class="contact-block p-3 bg-light-gray">
	<?php if($text_area): // textarea part ?>
		<?php echo $text_area ?>
	<?php endif; ?>
	<div class="col-button mt-3 mt-md-0">
		<?php
		if($button_modal): ?>
			<button type="button" class="btn" data-toggle="modal" data-target="#<?php echo $button_modal_target; ?>" rel="noopener"><?php echo esc_html($button_link['title']); ?></button>
		<?php 
		else: ?>
			<a class="btn" href="<?php echo esc_url($button_link['url']); ?>" <?php if($button_link['target']): echo 'target="' . esc_attr($button_link['target']) . '"'; endif; ?> role="button" rel="noopener"><?php echo esc_html($button_link['title']); ?></a>
		<?php 
		endif; ?>
	</div><!-- .col-button -->
</div><!-- contact-block -->