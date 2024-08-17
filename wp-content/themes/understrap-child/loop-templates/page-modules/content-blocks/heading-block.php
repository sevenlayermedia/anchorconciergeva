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
<?php if($heading_group): // heading part ?>
	<div class="block-heading w-100<?php if($heading_text_alignment): echo ' ' . $heading_text_alignment; endif; ?>">
		<?php
		if($heading_tag):
			echo '<' . $heading_tag;
				if($heading_display):
					echo ' class="' . $heading_display . '"';
				endif;
			echo '>';
			echo $heading_text;
			echo '</' . $heading_tag . '>';
		else: 
			echo '<h2>' . $heading_text . '</h2>'; 
		endif;
		?>
	</div><!-- .col-heading -->
<?php endif; ?>