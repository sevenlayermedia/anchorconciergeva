<?php
/**
 * Partial template for content in page.php
 *
 * @package understrap
 */
include(locate_template('inc/acf-variables.php'));
?>
<div class="wrapper wrapper-newsletter-sign-up<?php if($wrapper_class): echo ' ' . $wrapper_class; endif; if (($wrapper_background_image && strpos($wrapper_class, 'bg-contain') == false)): echo ' bg-cover'; endif; ?>" <?php if($wrapper_background_color || $wrapper_background_image): ?>style="<?php if($wrapper_background_color): echo 'background-color: ' . $wrapper_background_color; endif; ?><?php if($wrapper_background_color && $wrapper_background_image): echo '; '; endif; ?><?php if($wrapper_background_image): echo 'background-image: url(' . $wrapper_background_image['url'] . ')'; endif ?>"<?php endif; ?>>
	<div class="<?php if(($container_fluid) == true): echo 'container-fluid'; else: echo 'container'; endif; ?><?php if($container_class): echo ' ' . $container_class; endif; ?>" <?php if($container_background_color || $container_background_image): ?>style="<?php if($container_background_color): echo 'background-color: ' . $container_background_color; endif; ?><?php if($container_background_color && $container_background_image): echo '; '; endif; ?><?php if($container_background_image): echo 'background-image: url(' . $container_background_image['url'] . ')'; endif ?>"<?php endif; ?>>
		<div class="row<?php if($row_class): echo ' ' . $row_class; endif; ?>" <?php if($row_background_color || $row_background_image): ?>style="<?php if($row_background_color): echo 'background-color: ' . $row_background_color; endif; ?><?php if($row_background_color && $row_background_image): echo '; '; endif; ?><?php if($row_background_image): echo 'background-image: url(' . $row_background_image['url'] . ')'; endif ?>"<?php endif; ?>>
			<div <?php if($col_1_anchor_link): echo 'id="' . $col_1_anchor_link . '" '; endif; ?>class="col-md<?php if($col_1_class): echo ' ' . $col_1_class; endif; ?>" <?php if($col_1_background_color): ?>style="<?php if($col_1_background_color): echo 'background-color: ' . $col_1_background_color; endif; ?>"<?php endif; ?>>
				<?php if($col_1_link): ?><a href="<?php echo $col_1_link['url'] ?>" class="col-btn <?php if (strpos($col_1_class, 'justify-content-center') !== false): echo 'w-100 h-100 d-table'; endif; ?>" role="button"><?php endif; ?>
					<?php
					if($col_1_background_image) {
						echo '<img src="' . $col_1_background_image['url'] . '" class="bg object-fit-cover" alt="' . $col_1_background_image['alt'] . '">';
						echo '<div class="z-index-1">';
					}
					?>
					<div class="row mx-0 py-3 px-4 border-top border-bottom border-before-after">
						<div class="col-12 col-md-6 align-self-center">
							<?php
							if($social_media_platforms) {
								echo '<ul class="list-social justify-content-center justify-content-md-start">';
								foreach($social_media_platforms as $social_media_platform) {
									echo '<li class="list-item">';
									echo '<a href="' . $social_media_platform['social_media_url'] . '" target="_blank" rel="noopener">';
									if($social_media_platform['social_media_platform'] == 'facebook') {
										echo '<img src="' . get_stylesheet_directory_uri() . '/images/icon-facebook.svg' . '" class="icon-social" alt="' . get_bloginfo( 'name' ) . ' Facebook Page" />';
									} elseif($social_media_platform['social_media_platform'] == 'instagram') {
										echo '<img src="' . get_stylesheet_directory_uri() . '/images/icon-instagram.svg' . '" class="icon-social" alt="' . get_bloginfo( 'name' ) . ' Instagram Page" />';
									} elseif($social_media_platform['social_media_platform'] == 'linkedin') {
										echo '<img src="' . get_stylesheet_directory_uri() . '/images/icon-linkedin.svg' . '" class="icon-social" alt="' . get_bloginfo( 'name' ) . ' FaLinkedIncebook Page" />';
									} elseif($social_media_platform['social_media_platform'] == 'twitter') {
										echo '<img src="' . get_stylesheet_directory_uri() . '/images/icon-twitter.svg' . '" class="icon-social" alt="' . get_bloginfo( 'name' ) . ' Twitter Page" />';
									} elseif($social_media_platform['social_media_platform'] == 'youtube') {
										echo '<img src="' . get_stylesheet_directory_uri() . '/images/icon-youtube.svg' . '" class="icon-social" alt="' . get_bloginfo( 'name' ) . ' YouTube Page" />';
									}
									echo '</a>';
									echo '</li>';
								}
								echo '</ul>';
							}
							?>
						</div><!-- .col -->
						<div class="col-12 col-md-6 d-md-flex">
							<div class="align-self-center text-center text-md-right pr-md-3">
								<p class="text-base-color-light">Sign up to receive email about products, events, updates &amp; more.</p>
							</div>
							<div class="align-self-center text-center text-md-right">
								<a href="https://engage.ferguson.com/email_signup" class="btn" target="_blank">Sign up</a>
							</div>
						</div><!-- .col -->
					</div><!-- .row -->
				</div>
					<?php
					if($col_1_background_image) {
						echo '</div><!-- .z-index-1 -->';
					}
					?>
				<?php if($col_1_link): echo '</a>'; endif; ?>
			</div><!-- .col -->
		</div><!-- .row -->
	</div><!-- .container -->
</div><!-- .wrapper -->