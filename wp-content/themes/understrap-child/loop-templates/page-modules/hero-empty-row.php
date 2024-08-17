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
<section id="hero" class="wrapper pb-0">
	<div class="container">
		<div class="row">
			<div class="col-12">
				<header class="py-3">
					<?php get_template_part( 'global-templates/page-title', 'check' ); ?>
				</header>
			</div><!-- .col -->
		</div><!-- .row -->
	</div><!-- .container -->
</section>