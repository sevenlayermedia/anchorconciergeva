<?php
if ( ! defined( 'ABSPATH' ) ) {
	exit; // Exit if accessed directly.
}

// Adds options page to admin area (load after ACF initializes)
add_action( 'acf/init', function() {
	if ( function_exists( 'acf_add_options_page' ) ) {
		acf_add_options_page( array(
			'page_title'  => 'Theme Settings',
			'menu_title'  => 'Theme Settings',
			'menu_slug'   => 'theme-settings',
			'capability'  => 'edit_posts',
			'redirect'    => false,
		) );
	}
});

// extend wordpress search to include custom fields
// function cf_search_join( $join ) {
//     global $wpdb;
//     if ( is_search() ) {    
//         $join .=' LEFT JOIN '.$wpdb->postmeta. ' ON '. $wpdb->posts . '.ID = ' . $wpdb->postmeta . '.post_id ';
//     }
//     return $join;
// }
// add_filter('posts_join', 'cf_search_join' );

// populate ACF select field options with Gravity Forms
function acf_populate_gf_forms_ids( $field ) {
	if ( class_exists( 'GFFormsModel' ) ) {
		$choices = [];
		foreach ( \GFFormsModel::get_forms() as $form ) {
			$choices[ $form->id ] = $form->title;
		}
		$field['choices'] = $choices;
	}
	return $field;
}
add_filter( 'acf/load_field/name=select_gf_form_id', 'acf_populate_gf_forms_ids' );

function custom_confirmation( $confirmation, $entry, $form )  { 
	$file = get_field('product_design_tool_file');
    $confirmation = $file['url'];
	return $confirmation;
}
add_action( 'gform_confirmation', 'custom_confirmation', 11, 3 );

// add acf columns to custom post type post list (i.e. Status)
// function add_acf_columns ( $columns ) {
//     return array_merge ( $columns, array ( 
//       'post_type_status' => __ ( 'Status' )
//     ) );
//   }
// add_filter ( 'manage_post_type_posts_columns', 'add_acf_columns' );

// function post_type_custom_column ( $column, $post_id ) {
//     switch ( $column ) {
//       case 'post_type_status':
//         echo get_post_meta ( $post_id, 'post_type_status', true );
//         break;
//     }
//   }
// add_action ( 'manage_post_type_posts_custom_column', 'post_type_custom_column', 10, 2 );

// friendly layout/block title
function custom_layout_title($title, $field, $layout, $i) {
	$block_settings = get_sub_field('block_settings');
	if (!empty($block_settings['block_title'])) {
		return $block_title = $block_settings['block_title'];
	} else {
		foreach($layout['sub_fields'] as $sub) {
			if($sub['name'] == 'block_title') {
				$key = $sub['key'];
				if(array_key_exists($i, $field['value']) && $value = $field['value'][$i][$key])
					return $block_title;
			}
		}
	}
	return $title;
}
add_filter('acf/fields/flexible_content/layout_title', 'custom_layout_title', 10, 4);

// add acf admin columns
function location_custom_columns ( $columns ) {
	return array_merge ( $columns, array ( 
	  'branch' => __ ( 'Branch' )
	) );
  }
add_filter ( 'manage_location_posts_columns', 'location_custom_columns' );

// add columns to products post list
function location_custom_column ( $column, $post_id ) {
	switch ( $column ) {
		case 'branch':
			$location_branch = get_field('location_branch');
			if ($location_branch) {
				echo $location_branch;
			} else {
				echo '';
			}
			// echo get_post_meta ( $post_id, 'product_status', true );
			// echo get_field( 'product_status', $post_id->ID );
			// echo implode( ', ', $product_status);
			break;
	}
}
add_action ( 'manage_location_posts_custom_column', 'location_custom_column', 10, 2 );

add_filter( 'manage_location_posts_columns', 'location_columns' );
function location_columns( $columns ) {
    $columns = array(
      'cb' => $columns['cb'],
      'title' => __( 'Title' ),
      'branch' => __( 'Branch', 'branch' ),
    );
  return $columns;
}

// sort acf admin columns
// function location_custom_column_register_sortable( $columns ) {
// 	$columns['branch'] = 'branch';
// 	return $columns;
// }
// add_filter('manage_edit-location_sortable_columns', 'location_custom_column_register_sortable' );

// Google Map API settings.
function my_acf_init() {
    $application_google_maps_api_key = get_field('application_google_maps_api_key', 'option');
    acf_update_setting('google_api_key', $application_google_maps_api_key);
}
add_action('acf/init', 'my_acf_init');
