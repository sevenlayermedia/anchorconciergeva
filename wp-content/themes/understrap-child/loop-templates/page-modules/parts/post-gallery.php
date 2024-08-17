<?php
/**
 * Partial template for content in single-product.php
 *
 * @package understrap
 */
if ( ! defined( 'ABSPATH' ) ) {
	exit; // Exit if accessed directly.
}
// vars
if (is_singular('case-study')) {
	$gallery = get_field('case_study_gallery');
} elseif (is_singular('product')) {
	$gallery = get_field('product_gallery');
}
?>
<!-- required jquery included in header.php -->
<script src="<?php echo get_stylesheet_directory_uri() . '/js/jquery.min.js'; ?>"></script>
<script src="<?php echo get_stylesheet_directory_uri() . '/js/owl.carousel.js'; ?>"></script>
<script src="<?php echo get_stylesheet_directory_uri() . '/js/owl.carousel2.thumbs.js'; ?>"></script>
<div class="carousel owl-carousel owl-carousel-gallery owl-theme" data-slider-id="1">
	<?php
	foreach( $gallery as $image): // image gallery 
		// $alt = get_post_meta($image, '_wp_attachment_image_alt', true);
	?>
		<?php echo wp_get_attachment_image($image, 'medium'); ?>
	<?php endforeach; ?>
</div><!-- .carousel -->
<?php
$count = 0;
$images = count($gallery);
if($images > 1):
?>
	<div class="owl-thumbs row d-flex py-4 px-2 justify-content-start" data-slider-id="1">
		<?php foreach( $gallery as $image): // image gallery ?>
			<button class="col-2 h-100 py-1 owl-thumb-item"><?php echo wp_get_attachment_image($image, 'thumb'); ?></button>
		<?php endforeach; ?>
	</div><!-- .owl-thumbs -->
<?php endif; ?>
<script>
$(document).ready(function() {
	$('.owl-carousel-gallery').owlCarousel({
		loop: true,
		margin: 10,
		responsiveClass: true,
		lazyLoad: true,
		responsive: {
			0: {
				items: 1,
				nav: false,
				dots: false,
				loop: true,
				autoplay: false,
				// autoplaytimeout: 5000,  
			},
			// 768: {
			// 	items: 1,
			// 	nav: false,
			// 	loop: true,
			// 	// margin: 10
			// },
			// 992: {
			// 	items: 1,
			// 	nav: true,
			// 	loop: true,
			// 	margin: 10
			// },
			// 1200: {
			// 	items: 1,
			// 	nav: true,
			// 	loop: true,
			// 	margin: 10
			// }
		},
		thumbs: true,
		thumbsPrerendered: true,
	})
})
</script>