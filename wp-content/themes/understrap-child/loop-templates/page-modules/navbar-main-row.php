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
<div class="wrapper wrapper-main-navbar<?php if($wrapper_class): echo ' ' . $wrapper_class; endif; ?>" id="wrapper-main-navbar" <?php if($wrapper_background_color || $wrapper_background_image): ?>style="<?php if($wrapper_background_color): echo 'background-color: ' . $wrapper_background_color; endif; ?><?php if($wrapper_background_color && $wrapper_background_image): echo '; '; endif; ?><?php if($wrapper_background_image): echo 'background-image: url(' . $wrapper_background_image['url'] . ')'; endif ?>"<?php endif; ?> itemscope itemtype="http://schema.org/WebSite">
	<a class="skip-link screen-reader-text sr-only" href="#content"><?php esc_html_e( 'Skip to content', 'understrap' ); ?></a>
	<nav class="navbar navbar-expand-lg">
		<div class="position-relative <?php if(($container_fluid) == true): echo 'container-fluid'; else: echo 'container'; endif; ?><?php if($container_class): echo ' ' . $container_class; endif; ?>" <?php if($container_background_color || $container_background_image): ?>style="<?php if($container_background_color): echo 'background-color: ' . $container_background_color; endif; ?><?php if($container_background_color && $container_background_image): echo '; '; endif; ?><?php if($container_background_image): echo 'background-image: url(' . $container_background_image['url'] . ')'; endif ?>"<?php endif; ?>>
			<!-- Your site title as branding -->
			<?php wp_nav_menu(
				array(
					'theme_location'  => 'utility-navbar',
					'container_class' => 'utility-navbar d-none d-lg-inline',
					'container_id'    => 'utility-navbarNavDropdown',
					'menu_class'      => 'navbar-nav justify-content-end',
					'fallback_cb'     => '',
					'menu_id'         => 'utility-menu',
					'walker'          => new understrap_WP_Bootstrap_Navwalker(),
				)
			); ?>
			<a class="navbar-brand align-self-start align-self-lg-center" href="<?php echo esc_url(home_url('/')); ?>" title="<?php echo esc_attr( get_bloginfo( 'name', 'display' ) ); ?>" rel="home">
				<?php
				if((strpos($wrapper_class, 'bg-base-color') !== false) && $site_alternate_logo) {
					echo '<img src="' . $site_alternate_logo .'" alt="' . esc_attr( get_bloginfo( 'name', 'display' ) ) . '" class="logo" data-no-retina>';
				} elseif($site_primary_logo) {
					echo '<img src="' . $site_primary_logo .'" alt="' . esc_attr( get_bloginfo( 'name', 'display' ) ) . '" class="logo" data-no-retina>';
				} else {
					echo bloginfo( 'name' );
				}
				?>
			</a>
			<button class="navbar-toggler navbar-toggler-right d-lg-none" type="button" data-toggle="collapse" data-target="#navbarNavDropdown" aria-controls="navbarNavDropdown" aria-expanded="false" aria-label="Toggle navigation">
				<span class="navbar-toggler-icon"><i class="fa fa-bars" aria-hidden="true"></i></span>
			</button>
			<!-- The WordPress Menu goes here -->
			<?php wp_nav_menu(
				array(
					'theme_location'  => 'main-navbar',
					'container_class' => 'main-navbar collapse navbar-collapse',
					'container_id'    => 'navbarNavDropdown',
					'menu_class'      => 'navbar-nav justify-content-end',
					'fallback_cb'     => '',
					'menu_id'         => 'main-menu',
					'walker'          => new understrap_WP_Bootstrap_Navwalker(),
				)
			); ?>
			<?php
			// the loop
			// check if the flexible content field has rows of data
			if(have_rows('main_navbar_content')) {
				// loop through the rows of data
				while(have_rows('main_navbar_content')):the_row();
					if( get_row_layout() == 'button' ):
						get_template_part( 'loop-templates/page-modules/content-blocks/button', 'block' );
					elseif( get_row_layout() == 'search' ):
						get_template_part( 'loop-templates/page-modules/content-blocks/search', 'block' );
					endif;
				endwhile;
			// end the loop
			}
			wp_reset_query();
			?>
		</div><!-- .container -->
	</nav><!-- .site-navigation -->
</div><!-- .wrapper -->
<div class="wrapper wrapper-search-bar py-3 position-absolute bg-base-color d-none" style="z-index: 2">
	<div class="container">
		<div class="row justify-content-center">
			<div class="col-lg-6">
				<?php get_template_part( 'searchform' ); ?>
			</div><!-- .col -->
		</div><!-- .row -->
	</div><!-- .container -->
</div><!-- .wrapper -->
<script language="javascript" type="text/javascript" src="<?php echo get_stylesheet_directory_uri() . '/js/jquery.min.js'; ?>"></script>
<script>
jQuery(document).ready(function() {
	$('.nav-item').on('click',function() {
    	if($(this).hasClass('search-form')) {
			$('.search-form').toggleClass('active');
			$('.wrapper-search-bar').toggleClass('d-none d-block');
        return;
    	}
    	$('.search-form').removeClass('active');
		$('.wrapper-search-bar').removeClass('d-block').addClass('d-none');
	});
});
</script>