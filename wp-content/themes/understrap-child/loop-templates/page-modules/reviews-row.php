<?php
/**
 * Partial template for content in page.php
 *
 * @package understrap
 */
include(locate_template('inc/acf-variables.php'));

// google review vars
$business_type  = 'Quality Remodeling'; // Example: FinancialService (http://schema.org)
$business_name  = 'Quality Remodeling Virginia';
$street_address = '253 Wylderose Dr.';
$locality       = 'Midlothian'; // Example: Docklands (http://schema.org/addressLocality)
$region         = 'Virginia';
$post_code      = '23113';
// $logo_path      = 'logo.png';
if($review_date_show == true) {
	$showReviewDate = 'true';
} else {
	$showReviewDate = 'false';
}
?>
<div class="wrapper wrapper-reviews<?php if($wrapper_class): echo ' ' . $wrapper_class; endif; ?>" <?php if($wrapper_background_color || $wrapper_background_image): ?>style="<?php if($wrapper_background_color): echo 'background-color: ' . $wrapper_background_color; endif; ?><?php if($wrapper_background_color && $wrapper_background_image): echo '; '; endif; ?><?php if($wrapper_background_image): echo 'background-image: url(' . $wrapper_background_image['url'] . ')'; endif ?>"<?php endif; ?>>
	<div class="<?php if(($container_fluid) == true): echo 'container-fluid'; else: echo 'container'; endif; ?><?php if($container_class): echo ' ' . $container_class; endif; ?>" <?php if($container_background_color || $container_background_image): ?>style="<?php if($container_background_color): echo 'background-color: ' . $container_background_color; endif; ?><?php if($container_background_color && $container_background_image): echo '; '; endif; ?><?php if($container_background_image): echo 'background-image: url(' . $container_background_image['url'] . ')'; endif ?>"<?php endif; ?>>
		<div class="row<?php if($row_class): echo ' ' . $row_class; endif; ?>" <?php if($row_background_color || $row_background_image): ?>style="<?php if($row_background_color): echo 'background-color: ' . $row_background_color; endif; ?><?php if($row_background_color && $row_background_image): echo '; '; endif; ?><?php if($row_background_image): echo 'background-image: url(' . $row_background_image['url'] . ')'; endif ?>"<?php endif; ?>>
			<script src="<?php echo get_stylesheet_directory_uri() . '/js/jquery.min.js'; ?>"></script>
			<script src="<?php echo get_stylesheet_directory_uri() . '/js/owl.carousel.js'; ?>"></script>
			<script src="https://maps.googleapis.com/maps/api/js?v=3.exp&key=<?php echo $application_google_maps_api_key; ?>&libraries=places"></script>
			<script src="<?php echo get_stylesheet_directory_uri() . '/js/google-places.js?v=' . filemtime(get_stylesheet_directory() . '/js/google-places.js'); ?>"></script>
			<meta itemscope itemtype="http://schema.org/<?php echo $business_type; ?>" />
			<meta itemprop="name" content="<?php echo $business_name; ?>" />
			<!-- <meta itemprop="image" content="" /> -->
			<meta itemprop="address" itemscope itemtype="http://schema.org/PostalAddress"/>
			<meta itemprop="streetAddress" content="<?php echo $street_address; ?>"/>
			<meta itemprop="addressLocality" content="<?php echo $locality; ?>"/>
			<meta itemprop="addressRegion" content="<?php echo $region; ?>"/>
			<meta itemprop="postalCode" content="<?php echo $post_code; ?>"/>
			<div class="col-12 d-block d-sm-flex pb-3">
				<div class="pb-4 pb-sm-0">
					<h3><?php echo get_bloginfo( 'name' ); ?> Reviews</h3>
					<div id="schema" class="schema"></div>
					<div><a href="https://www.google.com/maps/place/?q=place_id:<?php echo $application_google_places_id; ?>" target="_blank" rel="noopener">Read our reviews</a></div>
				</div>
				<div class="block-button ml-auto"><a href="https://search.google.com/local/writereview?placeid=<?php echo $application_google_places_id; ?>" class="btn" target="_blank" rel="noopener">Write a Review</a></div>
			</div>
			<div id="google-reviews" class="col-md px-0"></div>
			<script>
				$(document).ready(function() {
					// google reviews
					// $('#google-reviews').googlePlaces({});
					var $localized_placeID = '<?php echo $application_google_places_id; ?>';
					var $localized_minStar = '<?php echo $review_minimum_rating; ?>';
					var $localized_showReviewDate = <?php echo $showReviewDate; ?>;
					if ($("#google-reviews").length == 0) {
						return
					}
					//Find a placeID via https://developers.google.com/places/place-id
					$("#google-reviews").googlePlaces({
						placeId: $localized_placeID,
						// add more settings here
						min_rating: $localized_minStar,
						showReviewDate: $localized_showReviewDate,
					});
					// owl carousel
					setTimeout(function(){
						$('.owl-carousel-testimonials-list').owlCarousel({
							loop: true,
							// margin: 60,
							responsiveClass: true,
							lazyLoad: true,
							responsive: {
								0: {
									items: 1,
									center: true,
									nav: true,
									dots: false,
									loop: false,
									autoplay: false
									// margin: 10
								},
								768: {
									items: 2,
									center: false,
									nav: true,
									dots: false,
									loop: false,
									autoplay: false
									// margin: 10
								},
								992: {
									items: 3,
									center: false,
									nav: true,
									dots: false,
									loop: false,
									autoplay: false
									// margin: 10
								},
								1200: {
									items: 3,
									center: false,
									nav: true,
									dots: false,
									loop: false,
									autoplay: false
									// margin: 10
								}
							}
						})
					}, 1000);
				});
			</script>
		</div><!-- .row -->
	</div><!-- .container -->
</div><!-- .wrapper-posts -->