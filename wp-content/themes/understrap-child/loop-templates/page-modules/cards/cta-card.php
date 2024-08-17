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
<div class="card h-100 py-3 bg-primary-color">
    <div class="card-body">
        <?php
		if($cta_heading_tag):
			echo '<' . $cta_heading_tag;
				if($cta_heading_display):
					echo ' class="card-title ' . $cta_heading_display;
                    if($cta_heading_text_alignment): 
                        echo ' ' . $cta_heading_text_alignment; 
                    endif;
                    echo '"';
				endif;
			echo '>';
			echo $cta_heading_text;
			echo '</' . $cta_heading_tag . '>';
		else: 
			echo '<h2 class="card-title">' . $cta_heading_text . '</h2>'; 
		endif;
		?>
        <?php if($cta_text_area): echo $cta_text_area; endif; ?>
    </div><!-- .card-body -->
    <div class="card-footer">
        <a class="btn" href="<?php echo esc_url($cta_button_link['url']); ?>" <?php if($cta_button_link['target']): echo 'target="' . esc_attr($cta_button_link['target']) . '"'; endif; ?> role="button" rel="noopener"><?php echo esc_html($cta_button_link['title']); ?></a>
    </div><!-- .card-footer-->
</div><!-- .card -->