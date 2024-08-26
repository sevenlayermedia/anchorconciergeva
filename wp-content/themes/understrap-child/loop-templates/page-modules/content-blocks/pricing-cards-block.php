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
	<div class="row card-deck">
		<div class="card col-12 col-md-4">
			<img class="card-img-top" src="..." alt="Card image cap">
			<div class="card-body">
				<div class="card-title">Basic Level</div>
				<p>Install new Level 1 cabinetry using the existing layout. Level 1 granite countertops. Level 1 Hardware. Basic undermount sink. Appliances remain in existing locations. Existing flooring to remain. This level may or may not include some items.</p>
			</div><!-- .card-body -->
			<div class="card-footer">
				<div><span class="h3">$28k+</span> <br><span class="text-small">Est. Price Range</span></div>
				<a href="#" class="btn" rel="noopener">Book Appointment</a>
			</div><!-- .card-footer -->
		</div><!-- .card .col -->
		<div class="card col-12 col-md-4">
			<img class="card-img-top" src="..." alt="Card image cap">
			<div class="card-body">
				<div class="card-title">Mid Level</div>
				<p>Install Level 2 cabinetry with minor modifications. Level 2 granite/quartz countertops. Level 2 Hardware. Under mount or Farmhouse sink. Level 2 sink faucet. Appliances may be moved. Level 2 Flooring. Ceramic tile backsplash.</p>
			</div><!-- .card-body -->
			<div class="card-footer">
			<div><span class="h3">$43k+</span> <br><span class="text-small">Est. Price Range</span></div>
			<a href="#" class="btn" rel="noopener">Book Appointment</a>
			</div><!-- .card-footer -->
		</div><!-- .card .col -->
		<div class="card col-12 col-md-4">
			<img class="card-img-top" src="..." alt="Card image cap">
			<div class="card-body">
				<div class="card-title">Upper Level</div>
				<p>Install Level 3 cabinetry with modifications and expand layout. Level 3 granite/quartz countertops. Level 3 Hardware. Under mount or Farmhouse sink. Level 3 sink faucet. Appliances may be moved. Level 2 Flooring. Ceramic tile backsplash.</p>
			</div><!-- .card-body -->
			<div class="card-footer">
				<div><span class="h3">$62k+</span> <br><span class="text-small">Est. Price Range</span></div>
				<a href="#" class="btn" rel="noopener">Book Appointment</a>
			</div><!-- .card-footer -->
		</div><!-- .card .col -->
	</div><!-- .row -->
</div><!-- .block -->