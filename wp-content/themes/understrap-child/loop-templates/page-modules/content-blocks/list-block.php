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
<div class="block-list">
	<?php
	// check if the repeater field has rows of data
	if($list) {
		if(($list_style == 'card') || ($list_style == 'circle') || ($list_style == 'image') || ($list_style == 'none') || ($list_style == 'square')) {
			echo '<ul class="';
				if($list_style == 'card') {
					echo 'list-card';
				} elseif($list_style == 'circle') {
					echo 'list-circle';
				} elseif($list_style == 'image') {
					echo 'list-image';
				} elseif($list_style == 'none') {
					echo 'list-unstyled';
				} elseif($list_style == 'square') {
					echo 'list-square';
				} elseif($list_style == 'decimal') {
				} else {
					// do nothing
				}
			echo ' row">';
		} elseif($list_style == 'decimal') {
			echo '<ol class="list-decimal row">';
		} else {
			echo '<ul class="row">';
		}
		// loop through the rows of data
		// if($list_column_count == '1'):
			if($list_items) {
				foreach ( $list_items as $list_item) {
					include(locate_template('inc/acf-variables.php'));
					$list_item_image_group = $list_item['list_item_image'];
					$list_item_image = $list_item_image_group['image_file'];
					$list_item_class = $list_item_image_group['image_class'];
					$list_item_type = $list_item['list_item_type'];
					$list_item_text_area = $list_item['list_item_text_area'];
					$list_item_file = $list_item['list_item_file'];
					$list_item_link = $list_item['list_item_link'];
					// $list_item_heading_group = $list_item['list_item_heading'];
					// $list_item_heading = $list_item_heading_group['heading'];
					// $list_item_heading_tag = $list_item_heading['heading_tag'];
					// $list_item_heading_display = $list_item_heading['heading_display'];
					// $list_item_heading_text = $list_item_heading['heading_text'];
					// $list_item_heading_text_alignment = $list_item_heading['heading_text_alignment'];
					// display a sub field value
					echo '<li class="list-item';
						if($list_column_count == '1') {
							echo ' col-12';
						} if($list_column_count == '2') {
							echo ' col-md-6';
						} if($list_column_count == '3') { 
							 echo ' col-lg-4';
						} if($list_column_count == '4') { 
							echo ' col-lg-3';
					   	}
						if(str_contains($list_item_class, 'float')) {
							echo ' d-flex justify-content-lg-center align-items-center px-md-3';
						}
					echo '">';
					if($list_item_text_area) {
						if($list_item_image) {
							echo '<picture';
							if($list_item_class) {
								echo ' class="' . $list_item_class . '">';
							} else {
								echo '>';
							}
								echo wp_get_attachment_image($list_item_image, 'full');
							echo '</picture>';
						}
						// if($list_item_heading_tag) {
						// 	echo '<' . $list_item_heading_tag;
						// 		if($list_item_heading_display) {
						// 			echo ' class="' . $list_item_heading_display . '"';
						// 		}
						// 	echo '>';
						// 	echo $list_item_heading_text;
						// 	echo '</' . $list_item_heading_tag . '>';
						// } else {
						// 	// do nothing
						// }
						if(str_contains($list_item_class, 'float')) {
							echo '<div class="overflow-hidden">' . $list_item_text_area . '</div>';
						} else {
							echo '<div class="pt-3">' . $list_item_text_area . '</div>';
						}
					} elseif($list_item_file) {
						if($list_item_image) {
							echo '<picture';
							if($list_item_class) {
								echo ' class="' . $list_item_class . '">';
							} else {
								echo '>';
							}
								echo wp_get_attachment_image($list_item_image, 'full');
							echo '</picture>';
						}
						echo '<a href="' . $list_item_file['url'] . '" target="' . $list_item_link['target'] . '" rel="noopener">' . $list_item_file['title'] . '</a>';
					} elseif($list_item_link) {
						if($list_item_image) {
							echo '<picture';
							if($list_item_class) {
								echo ' class="' . $list_item_class . '">';
							} else {
								echo '>';
							}
								echo wp_get_attachment_image($list_item_image, 'full');
							echo '</picture>';
						}
						echo '<a href="' . $list_item_link['url'] . '" target="' . $list_item_link['target'] . '" rel="noopener">' . $list_item_link['title'] . '</a>';
					}
					echo '</li>';
				}
			}
		if(($list_style == 'card') || ($list_style == 'circle') || ($list_style == 'image') || ($list_style == 'none') || ($list_style == 'square')) {
			echo '</ul>';
		} elseif($list_style == 'decimal') {
			echo '</ol>';
		}
	} else {
		// no rows found
	}
	?>
</div><!-- .col-button -->