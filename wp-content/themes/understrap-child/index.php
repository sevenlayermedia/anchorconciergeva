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
			<div class="row">
				<div class="col-12 pb-3">
					<h2>Inspiring Kitchen &amp; Bathroom Remodeling Ideas for Your Dream Home</h2>
					<p>When it comes to transforming your home, the kitchen and bathroom are two of the most impactful spaces to remodel. Whether you're dreaming of a sleek, modern kitchen or a spa-like bathroom retreat, the possibilities are endless. We'll explore a variety of kitchen and bathroom remodeling ideas that blend functionality with style, helping you create spaces that reflect your personal taste and enhance your daily living. From layout inspirations to the latest design trends, get ready to discover ideas that will turn your vision into reality.</p>
				</div><!-- .col -->
				<?php if (have_posts()): while (have_posts()): the_post(); ?>
					<div class="col-12 col-md-4 my-2 grid-item">
						<?php get_template_part( 'loop-templates/page-modules/cards/post-excerpt', 'card' ); ?>
					</div><!-- .col -->
				<?php endwhile; endif; ?>
				<?php wp_reset_postdata(); ?>
				<!-- The pagination component -->
				<div class="col-12 text-center">
					<?php understrap_pagination(); ?>
				</div>
			</div><!-- .row -->
		</div><!-- .container -->
	</div><!-- .wrapper -->
</main><!-- #main -->
<?php get_footer(); ?>
