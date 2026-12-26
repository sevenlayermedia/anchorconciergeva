<?php
/**
 * Partial template for content in page.php
 *
 * @package understrap
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

include(locate_template('inc/acf-variables.php'));
?>

<?php if($heading_group): ?>
	<div class="block-heading w-100<?php if($heading_text_alignment): echo ' ' . $heading_text_alignment; endif; ?>">

		<?php if($heading_eyebrow): ?>
			<div class="block-heading__eyebrow">
				<?php echo esc_html($heading_eyebrow); ?>
			</div>
		<?php endif; ?>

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

	</div><!-- .block-heading -->
<?php endif; ?>