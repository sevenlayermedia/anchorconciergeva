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
<div class="block-gallery">
	<?php if(($gallery_layout) == 'Grid'): ?>
		<div class="grid">
			<ul class="list-group row justify-content-center justify-content-md-between" <?php if($gallery_modal == 'true'): echo 'data-toggle="modal"'; endif; ?> <?php if(($gallery_modal == 'true') && ($gallery_id)): echo 'data-target="#' . $gallery_id . '"'; endif; ?>>
				<?php
				$counter = 0;
				foreach($gallery as $image): // image gallery 
					$alt = get_post_meta($image, '_wp_attachment_image_alt', true);
					$media_attachment_url = get_field('media_attachment_url', $image, true);
					$attr['data-target'] = '#' . $gallery_id . '-carousel';
					$attr['data-slide-to'] = $counter++;
				?>
					<li class="list-group-item p-3 col-6 col-md-<?php if($gallery_column_count == '2') { echo '6'; } elseif($gallery_column_count == '3') { echo '4'; } elseif($gallery_column_count == '4') { echo '3'; } elseif($gallery_column_count == '5' || $gallery_column_count == '5') { echo '2'; } ?> justify-content-center align-self-center">
						<?php
						if($media_attachment_url) {
							echo '<a href="' . $media_attachment_url . '" target="_blank" rel="noopener">';
							echo wp_get_attachment_image($image, 'full');
						} elseif($gallery_modal) {
							echo wp_get_attachment_image($image, 'full', false, $attr);
						} else {
							echo wp_get_attachment_image($image, 'full');
						}
						if($media_attachment_url) {
							echo '</a>';
						}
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
		<script src="<?php echo get_stylesheet_directory_uri() . '/js/owl.carousel2.thumbs.js'; ?>"></script>
		<div class="carousel owl-carousel<?php if($gallery_id): echo ' owl-carousel-' . $gallery_id; endif; ?> owl-theme" data-slider-id="<?php if($gallery_id): echo $gallery_id; else: echo '1'; endif; ?>">
			<?php
			foreach($gallery as $image): // image gallery 
				$alt = get_post_meta($image, '_wp_attachment_image_alt', true);
				echo wp_get_attachment_image($image, 'post_landscape_large');
			endforeach; 
			?>
		</div><!-- .slider -->
	<?php endif; ?>
	<?php
	$count = 0;
	$images = count($gallery);
	if(($gallery_layout == 'Carousel') && $images > 1):
	?>
	<div class="container pt-4">
		<div class="owl-thumbs row px-md-7 d-flex justify-content-start" data-slider-id="<?php if($gallery_id): echo $gallery_id; else: echo '1'; endif; ?>">
			<?php foreach( $gallery as $image): // image gallery ?>
				<button class="col-3 col-md-4 col-lg h-100 py-1 owl-thumb-item"><?php echo wp_get_attachment_image($image, 'post_landscape_small'); ?></button>
			<?php endforeach; ?>
		</div><!-- .owl-thumbs -->
	</div><!-- .container -->
	<?php endif; ?>
</div><!-- .block-gallery -->
<div class="modal fade" id="<?php echo $gallery_id; ?>" tabindex="-1" role="dialog" aria-labelledby="<?php echo $gallery_id; ?>" aria-hidden="true">
	<div class="modal-dialog modal-dialog-centered" role="document">
		<div class="modal-content">
			<div class="modal-header">
				<button type="button" class="close" data-dismiss="modal" aria-label="Close">
				<span aria-hidden="true"><i class="fa-solid fa-xmark"></i></span>
				</button>
			</div><!-- .modal-header -->
			<div class="modal-body p-0">
				<div id="<?php echo $gallery_id; ?>-carousel" class="carousel slide" data-ride="carousel">
					<div class="carousel-inner">
						<?php
						// var
						$counter = 0;
						foreach($gallery as $image): // image gallery
							$counter++;
							echo '<div class="carousel-item ' . $counter;
								if($counter == 1) {
									echo ' active';
								}
							echo '">';
							echo wp_get_attachment_image($image, 'full');
							echo '</div><!-- .carousel-item -->';
						endforeach;
						?>
						<?php if($counter > 1): ?>
							<a class="carousel-control-prev" href="#<?php echo $gallery_id; ?>-carousel" role="button" data-slide="prev">
								<i class="fa-solid fa-chevron-left"></i>
								<span class="sr-only">Previous</span>
							</a>
							<a class="carousel-control-next" href="#<?php echo $gallery_id; ?>-carousel" role="button" data-slide="next">
								<i class="fa-solid fa-chevron-right"></i>
								<span class="sr-only">Next</span>
							</a>
						<?php endif; ?>
					</div><!-- .carousel -->
				</div><!-- .carousel-iiner -->
			</div><!-- .modal-body -->
			<div class="modal-footer">
				<button type="button" class="btn btn-secondary" data-dismiss="modal">Close</button>
			</div><!-- .modal-footer -->
		</div><!-- .modal-content -->
	</div><!-- .modal-dialog -->
</div><!-- .modal -->
<?php if(($gallery_layout) == 'Carousel'): ?>
<script>
$(document).ready(function() {
	var owl = $('.owl-carousel[data-slider-id="<?php if($gallery_id): echo $gallery_id; else: echo '1'; endif; ?>"]'); // Replace with the correct slider ID
		
	owl.owlCarousel({
		center: true,
		loop: false,
		margin: 15,
		responsiveClass: true,
		lazyLoad: true,
		responsive: {
			0: {
				items: 1,
				nav: true,
				dots: false,
				loop: true,
				autoplay: false,
			},
			768: {
				items: 3,
				nav: true,
				dots: false,
				loop: true,
				autoplay: false,
			},
			992: {
				items: 3,
				nav: true,
				dots: false,
				loop: true,
				autoplay: false,
			},
			1200: {
				items: 3,
				nav: true,
				dots: false,
				loop: true,
				autoplay: false,
			}
		},
		thumbs: true,
		thumbsPrerendered: true,
		thumbContainerClass: 'owl-thumbs',
		thumbItemClass: 'owl-thumb-item'
	});
	// Sync logic
    owl.on('changed.owl.carousel', function(event) {
        var currentIndex = event.item.index;
        $('.owl-thumb-item').removeClass('active');
        $('.owl-thumb-item').eq(currentIndex).addClass('active');
    });

    $('.owl-thumb-item').on('click', function() {
        var index = $(this).index();
        // Center the selected image
        owl.trigger('to.owl.carousel', [index, 300, true]);

        // Add active state to clicked thumb
        $('.owl-thumb-item').removeClass('active');
        $(this).addClass('active');
    });
})
</script>
<?php endif; ?>