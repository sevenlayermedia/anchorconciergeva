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
<div class="col-cta">
	<?php get_template_part( 'loop-templates/page-modules/cards/cta', 'card' ); ?>
</div><!-- .col-cta -->