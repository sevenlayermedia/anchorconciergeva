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
<?php if(have_rows('social_media_platforms', 'option')): ?>
	<div class="block-social-media d-inline-block">
		<ul class="list-social py-3">
			<?php while(have_rows('social_media_platforms', 'option')):the_row(); include(locate_template('inc/acf-variables.php')); ?>
				<li class="list-item"><a href="<?php echo $social_media_url; ?>" class="icon-<?php echo esc_attr($social_media_platform_value); ?>" title="<?php echo esc_attr($social_media_platform_value); ?>" target="_blank"><i class="fa-brands fa-<?php echo esc_attr($social_media_platform_value); ?><?php if($social_media_platform_value == 'facebook'): echo ''; elseif($social_media_platform_value == 'linkedin'): echo '-in'; elseif($social_media_platform_value == 'youtube'): echo ''; endif; ?>"></i></a></li>
			<?php endwhile; ?>
		</ul><!-- .social -->
	</div><!-- .col-social-media -->
<?php endif; ?>