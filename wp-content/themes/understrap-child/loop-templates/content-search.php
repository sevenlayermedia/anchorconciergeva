<?php
/**
 * Search results partial template.
 *
 * @package understrap
 */
if ( ! defined( 'ABSPATH' ) ) {
	exit; // Exit if accessed directly.
}
include(locate_template('inc/acf-variables.php'));
include(locate_template('inc/wp-variables.php'));
// vars
$product_image = get_field('product_image');
$product_image_size = 'full'; // (thumbnail, medium, large, full or custom size)
$product_tagline = get_field('product_tagline');
?>
<div class="card">
	<div class="row p-3">
		<div class="col-4 py-0">
			<div class="card-img">
				<?php echo wp_get_attachment_image( $product_image, $product_image_size ); ?>
			</div><!-- .card-img -->
		</div>
		<div class="col-8 py-0 d-flex" style="flex-direction: column">
			<div class="card-body p-0">
				<h3 class="card-title mb-0"><?php the_title(); ?></h3>
				<div class="card-text">
					<p><?php echo $product_tagline; ?></p>
				</div><!-- .card-text -->
			</div><!-- .card-body -->
			<div class="card-footer">
				<a href="<?php echo get_permalink(); ?>" title="<?php the_title_attribute(); ?>">View Product</a>
			</div><!-- .card-text -->
		</div><!-- .col -->
	</div><!-- .row -->
</div><!-- .card -->
