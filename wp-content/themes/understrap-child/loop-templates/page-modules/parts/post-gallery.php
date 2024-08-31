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
	});

	var sync1 = $(".owl-carousel");
	var sync2 = $(".owl-thumbs");

	var thumbnailItemClass = '.owl-item';
	
	var slides = sync1.owlCarousel({
		video:true,
		startPosition: 12,
		items:1,
		loop:true,
		margin:10,
		autoplay:true,
		autoplayTimeout:6000,
		autoplayHoverPause:false,
		nav: false,
		dots: true
	}).on('changed.owl.carousel', syncPosition);

	function syncPosition(el) {
		$owl_slider = $(this).data('owl.carousel');
		var loop = $owl_slider.options.loop;

		if(loop) {
			var count = el.item.count-1;
			var current = Math.round(el.item.index - (el.item.count/2) - .5);
			if(current < 0) {
				current = count;
			}
			if(current > count) {
				current = 0;
			}
		} else {
			var current = el.item.index;
		}

		var owl_thumbnail = sync2.data('owl.carousel');
		var itemClass = "." + owl_thumbnail.options.itemClass;

		var thumbnailCurrentItem = sync2
		.find(itemClass)
		.removeClass("synced")
		.eq(current);

		thumbnailCurrentItem.addClass('synced');

		if (!thumbnailCurrentItem.hasClass('active')) {
			var duration = 300;
			sync2.trigger('to.owl.carousel',[current, duration, true]);
		}   
	}

	var thumbs = sync2.owlCarousel({
		startPosition: 12,
		items:4,
		loop:false,
		margin:10,
		autoplay:false,
		nav: false,
		dots: false,
		onInitialized: function (e) {
			var thumbnailCurrentItem =  $(e.target).find(thumbnailItemClass).eq(this._current);
			thumbnailCurrentItem.addClass('synced');
		},
	})
	.on('click', thumbnailItemClass, function(e) {
		e.preventDefault();
		var duration = 300;
		var itemIndex =  $(e.target).parents(thumbnailItemClass).index();
		sync1.trigger('to.owl.carousel',[itemIndex, duration, true]);
	}).on("changed.owl.carousel", function (el) {
		var number = el.item.index;
		$owl_slider = sync1.data('owl.carousel');
		$owl_slider.to(number, 100, true);
	});
})
</script>