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
$page_title = get_the_title();
if (str_contains($page_title, 'Kitchen')) {
    $remodel_location = 'Kitchen';
} elseif (str_contains($page_title, 'Bathroom')) {
	$remodel_location = 'Bathroom';
}
?>
<div class="block-pricing-cards py-4">
	<div class="filter-container d-flex pb-4">
		<h3 class="h4">Remodel Pricing Guide:</h3>
		<div class="ml-md-4 filter-pricing-cards">
			<button class="h4 button is-checked" data-filter=".large-project">Large <?php echo $remodel_location; ?></button>
			<button class="h4 button" data-filter=".medium-project">Medium <?php echo $remodel_location; ?></button>
			<button class="h4 button" data-filter=".small-project">Small <?php echo $remodel_location; ?></button>
		</div><!-- .filter -->
	</div>
	<?php
	// Check rows exists.
	if( have_rows('pricing_cards')) {
		// Loop through rows.
		echo '<div class="row grid">';
		while( have_rows('pricing_cards') ) : the_row();
			// Load sub field values.
			$card_project_size = get_sub_field('card_project_size');
			$card_level = get_sub_field('card_level');
			$card_image = get_sub_field('card_image');
			$card_title = get_sub_field('card_title');
        	$card_description = get_sub_field('card_description');
			$card_price = get_sub_field('card_price');
			echo '<div class="col-12 col-md-4 grid-item ' . $card_project_size['value'] . '">';
			echo '<div class="card h-100">';
			echo wp_get_attachment_image( $card_image, 'post_landscape_small', false, array('class' => 'card-img-top'));
			echo '<div class="card-body">';
			echo '<div class="card-title">'.$card_level.'</div>';
			echo $card_description;
			echo '</div><!-- .card-body -->';
			echo '<div class="card-footer">';
			echo '<div><span class="h3">$' . $card_price . '</span> <br><span class="text-small">Est. Price Range</span></div>';
			echo '<a href="#" class="btn" rel="noopener">Book Appointment</a>';
			echo '</div><!-- .card-footer -->';
			echo '</div><!-- .card -->';
			echo '</div><!-- .col -->';
		endwhile;
		echo '</div><!-- .row .grid -->';
	} else {
		// do nothing
	}
	?>
</div><!-- .block -->
<script src="<?php echo get_stylesheet_directory_uri() . '/js/isotope.pkgd.min.js'; ?>"></script>
<script src="<?php echo get_stylesheet_directory_uri() . '/js/layout-modes/fit-rows.js'; ?>"></script>
<script>
jQuery(document).ready(function ($) {
	var isotopeFilter="<?php echo get_stylesheet_directory_uri() . '/js/isotope.pkgd.min.js'; ?>";
	// init Isotope
	var $grid = $('.grid').isotope({
	itemSelector: '.grid-item',
	layoutMode: 'fitRows',
	filter: '.large-project',
	fitRows: {
		equalheight: true
	}
	});
	// bind filter on select change
	$('.filter-pricing-cards').on( 'click', 'button', function() {
		// get filter value from option value
		var filterValue = $(this).attr('data-filter');
		$grid.isotope({ filter: filterValue });
	});
	// change is-checked class on buttons
	$('.filter-pricing-cards').each( function( i, buttonGroup ) {
  		var $buttonGroup = $( buttonGroup );
  		$buttonGroup.on( 'click', 'button', function( event ) {
    		$buttonGroup.find('.is-checked').removeClass('is-checked');
    		var $button = $( event.currentTarget );
    		$button.addClass('is-checked');
  		});
	});
});
</script>