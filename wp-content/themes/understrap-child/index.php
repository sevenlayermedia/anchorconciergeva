<?php
/**
 * The main template file.
 *
 * This is the most generic template file in a WordPress theme
 * and one of the two required files for a theme (the other being style.css).
 * It is used to display a page when nothing more specific matches a query.
 * E.g., it puts together the home page when no home.php file exists.
 * Learn more: http://codex.wordpress.org/Template_Hierarchy
 *
 * @package understrap
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit; // Exit if accessed directly.
}
get_header();
include(locate_template('inc/acf-variables.php'));
?>
<main class="site-main" id="main" role="main">
	<div id="wrapper-posts" class="wrapper light-gray-bg">
		<div class="container" id="content" tabindex="-1">
			<div class="pb-3">
				<h2>Inspiring Kitchen &amp; Bathroom Remodeling Ideas for Your Dream Home</h2>
				<p>When it comes to transforming your home, the kitchen and bathroom are two of the most impactful spaces to remodel. Whether you're dreaming of a sleek, modern kitchen or a spa-like bathroom retreat, the possibilities are endless. We'll explore a variety of kitchen and bathroom remodeling ideas that blend functionality with style, helping you create spaces that reflect your personal taste and enhance your daily living. From layout inspirations to the latest design trends, get ready to discover ideas that will turn your vision into reality.</p>
			</div>
			<?php
			$categories = get_terms(
				array(
					'taxonomy' => 'category',
					'hide_empty' => true,
				)
			);
			if($categories) {
				echo '<div class="filter-case-study py-3">';
				echo '<select class="filters-select"><option value="*">View All</option>';
				foreach ($categories as $category ) :
					echo '<option value=".' . $category->slug . '">' . $category->name . '</option>'; // ID of the category as an option value
				endforeach;
				echo '</select>';
				echo '<span class="chevron-down"></span>';
				echo '</div><!-- .filter -->';
			}
			?>
			<div class="row card-deck">
				<?php 
				if (have_posts()): 
					while (have_posts()): the_post();
					// vars
					$terms = wp_get_post_terms( $post->ID, 'category' );
					echo '<div class="col-12 col-md-4 my-2 grid-item';
					if($terms) {
						foreach($terms as $term) {
							echo ' ' . $term->slug;
						}
					} else {
						// do nothing
					}
					echo '">';
					get_template_part( 'loop-templates/page-modules/cards/post-excerpt', 'card' );
					echo '</div><!-- .col -->';
					endwhile; 
				endif; 
				?>
				<?php wp_reset_postdata(); ?>
			</div><!-- .row -->
		</div><!-- .container -->
	</div><!-- .wrapper-posts -->
	<script src="<?php echo get_stylesheet_directory_uri() . '/js/isotope.pkgd.min.js'; ?>"></script>
	<script src="<?php echo get_stylesheet_directory_uri() . '/js/layout-modes/fit-rows.js'; ?>"></script>
	<script>
	jQuery(document).ready(function ($) {
		var isotopeFilter="<?php echo get_stylesheet_directory_uri() . '/js/isotope.pkgd.min.js'; ?>";
		// init Isotope
		var $grid = $('.card-deck').isotope({
		itemSelector: '.grid-item',
		layoutMode: 'fitRows',
		fitRows: {
			equalheight: true
		}
		});
		// filter functions
		// var filterFns = {
		// // show if number is greater than 50
		// numberGreaterThan50: function() {
		// 	var number = $(this).find('.number').text();
		// 	return parseInt( number, 10 ) > 50;
		// },
		// // show if name ends with -ium
		// ium: function() {
		// 	var name = $(this).find('.name').text();
		// 	return name.match( /ium$/ );
		// }
		// };
		// bind filter on select change
		$('.filters-select').on( 'change', function() {
		// get filter value from option value
		var filterValue = this.value;
		// use filterFn if matches value
		// filterValue = filterFns;
		$grid.isotope({ filter: filterValue });
		});
	});
	</script>
</main><!-- #main -->
<?php get_footer(); ?>
