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
<div id="wrapper" class="wrapper wrapper-gallery<?php if($wrapper_class): echo ' ' . $wrapper_class; endif; ?>" <?php if($wrapper_background_color): ?>style="<?php if($wrapper_background_color): echo 'background-color: ' . $wrapper_background_color; endif; ?>"<?php endif; ?>>
	<div class="<?php if(($container_fluid) == true): echo 'container-fluid'; else: echo 'container'; endif; ?><?php if($container_class): echo ' ' . $container_class; endif; ?>" <?php if($container_background_color || $container_background_image): ?>style="<?php if($container_background_color): echo 'background-color: ' . $container_background_color; endif; ?><?php if($container_background_color && $container_background_image): echo '; '; endif; ?><?php if($container_background_image): echo 'background-image: url(' . $container_background_image['url'] . ')'; endif ?>"<?php endif; ?>>
		<?php get_template_part( 'loop-templates/page-modules/content-blocks/heading', 'block' ); ?>
		<?php if(($gallery_layout) == 'Grid'): ?>
			<div class="grid">
				<ul class="list-group row justify-content-center<?php if($row_class): echo ' ' . $row_class; endif; ?>" <?php if($row_background_color || $row_background_image): ?>style="<?php if($row_background_color): echo 'background-color: ' . $row_background_color; endif; ?><?php if($row_background_color && $row_background_image): echo '; '; endif; ?><?php if($row_background_image): echo 'background-image: url(' . $row_background_image['url'] . ')'; endif ?>"<?php endif; ?>>
					<?php
					foreach($gallery as $image): // image gallery 
						$alt = get_post_meta($image, '_wp_attachment_image_alt', true);
						$media_attachment_url = get_field('media_attachment_url', $image, true);
					?>

						<li class="list-group-item col-2 justify-content-center align-self-center">
							<?php
							if($media_attachment_url) {
								echo '<a href="' . $media_attachment_url . '" target="_blank" rel="noopener">';
							}
								echo wp_get_attachment_image($image, 'full');
							if($media_attachment_url) {
								echo '</a>';
							}
							?>
							<?php
							// if(!empty($alt)) {
							// 	echo '<div class="overlay d-flex justify-content-center align-items-center text-center">';
							// 	echo '<h2>' . $alt . '</h2>';
							// 	echo '</div>';
							// } else {
							// 	echo '';
							// }
							?>
						</li>
					<?php
					endforeach;
					?>
				</ul>
			</div><!-- .grid -->
		<?php elseif(($gallery_layout) == 'Masonry'): ?>
			<div class="masonry">
				<?php
				foreach($gallery as $image): // image gallery 
					$alt = get_post_meta($image, '_wp_attachment_image_alt', true);
				?>
					<div class="container px-0">
						<?php echo wp_get_attachment_image($image, 'full'); ?>
						<?php
						// if(!empty($alt)) {
						// 	echo '<div class="overlay d-flex justify-content-center align-items-center text-center">';
						// 	echo '<h2>' . $alt . '</h2>';
						// 	echo '</div>';
						// } else {
						// 	echo '';
						// }
						?>
					</div><!-- .container -->
				<?php endforeach; ?>
			</div><!-- .masonry -->
		<?php elseif(($gallery_layout) == 'Carousel'): ?>
			<script src="<?php echo get_stylesheet_directory_uri() . '/js/jquery.min.js'; ?>"></script>
			<script src="<?php echo get_stylesheet_directory_uri() . '/js/owl.carousel.js'; ?>"></script>
			<div class="carousel owl-carousel<?php if($gallery_id): echo ' owl-carousel-' . $gallery_id; endif; ?> owl-theme">
				<?php
				foreach($gallery as $image): // image gallery 
					$alt = get_post_meta($image, '_wp_attachment_image_alt', true);
				?>
					<?php echo wp_get_attachment_image($image, 'full'); ?>
					<?php
					// if(!empty($alt)) {
					// 	echo '<div class="overlay d-flex justify-content-center align-items-center text-center">';
					// 	echo '<h2>' . $alt . '</h2>';
					// 	echo '</div>';
					// } else {
					// 	echo '';
					// }
					?>
				<?php endforeach; ?>
			</div><!-- .slider -->
			<script>
			$(document).ready(function() {
				$('.owl-carousel<?php if($gallery_id): echo '-' . $gallery_id; endif; ?>').owlCarousel({
					loop: true,
					margin: 60,
					responsiveClass: true,
					lazyLoad: true,
					responsive: {
						0: {
							items: 3,
							// center: true,
							nav: true,
							dots: false,
							loop: false,
							autoplay: false
							// margin: 10
						},
						768: {
							items: 3,
							// center: true,
							nav: true,
							dots: false,
							loop: false,
							autoplay: false
							// margin: 10
						},
						992: {
							items: 4,
							// center: true,
							nav: true,
							dots: false,
							loop: false,
							autoplay: false
							// margin: 10
						},
						1200: {
							items: 4,
							// center: true,
							nav: true,
							dots: false,
							loop: false,
							autoplay: false
							// margin: 10
						}
					}
				});

				var sync1 = $('.owl-carousel<?php if($gallery_id): echo '-' . $gallery_id; endif; ?>');
				var sync2 = $('.owl-thumbs<?php if($gallery_id): echo '-' . $gallery_id; endif; ?>');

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
		<?php endif; ?>
	</div><!-- .container -->
</div><!-- .wrapper -->