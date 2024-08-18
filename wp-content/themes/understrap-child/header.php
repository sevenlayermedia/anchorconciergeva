<?php
/**
 * The header for our theme.
 *
 * Displays all of the <head> section and everything up till <div id="content">
 *
 * @package understrap
 */
$container = get_theme_mod( 'understrap_container_type' );
include(locate_template('inc/acf-variables.php'));
?>
<!DOCTYPE html>
<html <?php language_attributes(); ?>>
<head>
	<?php if($applications && in_array('Google Tag Manager', $applications)): // check for google tag manager option ?>
		<!-- Google Tag Manager -->
		<script>(function(w,d,s,l,i){w[l]=w[l]||[];w[l].push({'gtm.start':
		new Date().getTime(),event:'gtm.js'});var f=d.getElementsByTagName(s)[0],
		j=d.createElement(s),dl=l!='dataLayer'?'&l='+l:'';j.async=true;j.src=
		'https://www.googletagmanager.com/gtm.js?id='+i+dl;f.parentNode.insertBefore(j,f);
		})(window,document,'script','dataLayer','<?php echo $application_google_tag_manager; ?>');</script>
		<!-- End Google Tag Manager -->
	<?php elseif($applications && in_array('Google Analytics', $applications)): // check for google tag manager option): ?>
		<!-- Global site tag (gtag.js) - Google Analytics -->
		<script async src="https://www.googletagmanager.com/gtag/js?id=<?php echo $application_google_analytics_id; ?>"></script>
		<script>
		window.dataLayer = window.dataLayer || [];
		function gtag(){dataLayer.push(arguments);}
		gtag('js', new Date());
		gtag('config', '<?php echo $application_google_analytics_id; ?>');
		<?php if ($applications && in_array('Google Ads', $applications)): // check for google ads option ?>
		gtag('config', '<?php echo $application_google_ads_conversion_id; ?>');
		<?php endif; ?>
		</script>
	<?php endif; ?>
	<meta charset="<?php bloginfo( 'charset' ); ?>">
	<meta http-equiv="X-UA-Compatible" content="IE=edge">
	<meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
	<meta name="mobile-web-app-capable" content="yes">
	<meta name="apple-mobile-web-app-capable" content="yes">
	<meta name="apple-mobile-web-app-title" content="<?php bloginfo( 'name' ); ?> - <?php bloginfo( 'description' ); ?>">
	<?php if(!empty ($favicon_background_color)): ?><meta name="msapplication-TileColor" content="<?php echo $favicon_background_color; ?>"><?php endif; ?>
	<meta name="msapplication-config" content="<?php echo get_stylesheet_directory_uri(); ?>/favicons/browserconfig.xml">
	<?php if(!empty ($favicon_theme_color)): ?><meta name="theme-color" content="<?php echo $favicon_theme_color; ?>"><?php endif; ?>
	<link rel="manifest" href="<?php echo get_stylesheet_directory_uri(); ?>/favicons/site.webmanifest">
	<?php if(!empty ($favicon_180x180)): ?><link rel="apple-touch-icon" sizes="180x180" href="<?php echo esc_url($favicon_180x180); ?>"><?php endif; ?>
	<?php if(!empty ($favicon_32x32)): ?><link rel="icon" type="image/png" sizes="32x32" href="<?php echo esc_url($favicon_32x32); ?>"><?php endif; ?>
	<?php if(!empty ($favicon_16x16)): ?><link rel="icon" sizes="16x16" href="<?php echo esc_url($favicon_16x16); ?>"><?php endif; ?>
	<?php if(!empty ($favicon_color)): ?><link rel="mask-icon" href="<?php echo get_stylesheet_directory_uri(); ?>/favicons/safari-pinned-tab.svg" color="<?php echo $favicon_color; ?>"><?php endif; ?>
	<link rel="profile" href="http://gmpg.org/xfn/11">
	<link rel="pingback" href="<?php bloginfo( 'pingback_url' ); ?>">
	<style>@import url('https://fonts.googleapis.com/css2?family=Montserrat:ital,wght@0,100..900;1,100..900&display=swap');</style>
	<?php wp_head(); ?>
	<?php get_template_part( 'loop-templates/template-variables', 'header' ); ?>
	<!-- HTML5 shim and Respond.js for IE8 support of HTML5 elements and media queries -->
	<!-- WARNING: Respond.js doesn't work if you view the page via file:// -->
	<!--[if lt IE 9]>
	    <script src="https://oss.maxcdn.com/html5shiv/3.7.2/html5shiv.min.js"></script>
	    <script src="https://oss.maxcdn.com/respond/1.4.2/respond.min.js"></script>
	<![endif]-->
</head>
<body <?php body_class(); ?> style="<?php if(!empty($site_background_color)): echo 'background-color: ' . $site_background_color; endif;?>">
	<?php if($applications && in_array('Google Tag Manager', $applications)): // check for google tag manager option ?>
		<!-- Google Tag Manager (noscript) -->
		<noscript><iframe src="https://www.googletagmanager.com/ns.html?id=<?php echo $application_google_tag_manager; ?>"
		height="0" width="0" style="display:none;visibility:hidden"></iframe></noscript>
		<!-- End Google Tag Manager (noscript) -->
	<?php endif; ?>
	<div class="site" id="page">
	<?php
	// hero loop
	// check if the flexible content field has rows of data
	if(have_rows('header_content', 'option')):
		// loop through the rows of data
		echo '<div class="sticky-top">';
		while(have_rows('header_content', 'option')):the_row();
			// vars
			$header_target_pages = get_sub_field('header_target_pages', 'option');
			$notification_bar_schedule = get_sub_field('notification_bar_schedule');
			// $notification_bar_start_date = $notification_bar_schedule['start_date'];
			// $notification_bar_end_date = $notification_bar_schedule['end_date'];
			// var_dump($today);
			// check if the layout has rows of data
			if((get_row_layout() == 'notification_bar' )) {
				if(is_single($header_target_pages) || is_page($header_target_pages) || empty($header_target_pages)) {
					if(((empty($notification_bar_schedule['start_date'])) || ($notification_bar_schedule['start_date'] <= $today)) && ((empty($notification_bar_schedule['end_date'])) || ($notification_bar_schedule['end_date'] >= $today))) {
						get_template_part( 'loop-templates/page-modules/notification', 'row' );
					}
				}
			} elseif( get_row_layout() == 'main_navbar' ) {
				get_template_part( 'loop-templates/page-modules/navbar-main', 'row' );
			}
		endwhile;
		echo '</div><!-- .sticky-top -->';
	endif;
	// hero loop
	if(have_rows('page_header_content')) {
		// loop through the rows of data
		while(have_rows('page_header_content')):the_row();
			// check if the layout has rows of data
			if( get_row_layout() == 'hero' ) {
				get_template_part( 'loop-templates/page-modules/hero', 'row' );
			}
		endwhile;
	} elseif(is_home()) {
		// get_template_part('loop-templates/page-modules/hero-empty', 'row');
		// loop through the rows of data
		while(have_rows('header_content', 'option')):the_row();
			if(get_row_layout() == 'hero') {
				get_template_part('loop-templates/page-modules/hero', 'row');
			}
		endwhile;
	} elseif(is_search()) {
		// get_template_part( 'loop-templates/page-modules/hero-empty', 'row');
		// loop through the rows of data
		while(have_rows('header_content', 'option')):the_row();
			if(get_row_layout() == 'hero') {
				get_template_part('loop-templates/page-modules/hero', 'row');
			}
		endwhile;
	} elseif(have_rows('header_content', 'option')) {
		// loop through the rows of data
		while(have_rows('header_content', 'option')):the_row();
			if(get_row_layout() == 'hero') {
				get_template_part('loop-templates/page-modules/hero', 'row');
			}
		endwhile;
	}
	?>
