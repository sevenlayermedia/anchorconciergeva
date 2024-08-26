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
<div class="block-pricing-cards py-4">
	<div class="filter-container d-flex pb-4">
		<h3 class="h4">Remodel Pricing Guide:</h3>
		<div class="h4 filters ml-md-4">Large Kitchen Medium Kitchen Small Kitchen</div>
	</div>
	<?php
	// Check rows exists.
	if( have_rows('pricing_cards')) {
		// Loop through rows.
		echo '<div class="row card-deck">';
		while( have_rows('pricing_cards') ) : the_row();
			// Load sub field values.
			$card_image = get_sub_field('card_image');
			$card_title = get_sub_field('card_title');
        	$card_description = get_sub_field('card_description');
			$card_price = get_sub_field('card_price');
			echo '<div class="card col-12 col-md-4">';
			echo wp_get_attachment_image( $card_image, 'post_landscape_small', false, array('class' => 'card-img-top'));
			echo '<div class="card-body">';
			echo '<div class="card-title">'.$card_title.'</div>';
			echo $card_description;
			echo '</div><!-- .card-body -->';
			echo '<div class="card-footer">';
			echo '<div><span class="h3">$' . $card_price . '</span> <br><span class="text-small">Est. Price Range</span></div>';
			echo '<a href="#" class="btn" rel="noopener">Book Appointment</a>';
			echo '</div><!-- .card-footer -->';
			echo '</div><!-- .card -->';
		endwhile;
		echo '</div><!-- .card-deck .row -->';
	} else {
		// do nothing
	}
	?>
</div><!-- .block -->