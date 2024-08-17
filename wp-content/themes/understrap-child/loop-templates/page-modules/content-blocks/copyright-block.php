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
<div class="block-copyright">
    Copyright &copy; <?php echo date("Y"); ?> <?php if($copyright_customize): echo $copyright_text_area; else: echo get_bloginfo( 'name' ) . '. All rights reserved.'; endif; ?>
    <span class="d-md-block">Handcrafterd in Virginia by <a href="https://www.sevenlayermedia.com" target="_blank" rel="noopener">Seven Layer Media</a></span>
</div><!-- .col-copyright -->