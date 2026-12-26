<?php
/**
 * theme variables
 *
 * @package understrap
 */
// page
$page_settings = get_field('page_settings');
// if ($page_settings) {
//     $page_title = $page_settings['page_title'];
//     $page_title = $page_settings['page_excerpt'];
//     $page_heading = $page_settings['page_heading'];
//     $page_lead = $page_settings['page_lead'];
//     $page_callrail = $page_settings['page_callrail']; 
// }
// $page_background_toggle = $page_settings['page_background'];
// $page_background = get_field('page_background');
// $page_background_toggle = $page_background['background'];
// $page_background_color = $page_background['background_color'];
// header
    // hero
    $hero_settings = get_sub_field('hero_settings');
    if($hero_settings) {
        $hero_layout = $hero_settings['hero_layout'];
    }
        // hero static
        $hero_image = get_sub_field('hero_image');
        $hero_video = get_sub_field('hero_video');
// wrapper
// $wrapper_class = get_sub_field('wrapper_class');
    // wrapper options
    // $wrapper_options = get_sub_field('wrapper_options');
    // $wrapper_class = get_sub_field('wrapper_class');
    // $wrapper_background = get_sub_field('wrapper_background');
    // $wrapper_background_color = $wrapper_background['background_color'];
    // $wrapper_background_image = $wrapper_background['background_image'];
    // $wrapper_background_gallery = $wrapper_background['background_gallery'];
    // hero
    // $hero_image = get_sub_field('image');
    // $hero_gallery_rand = array_rand($wrapper_background_gallery, 1);
// block settings
$block_settings = get_sub_field('block_settings');
if ($block_settings) {
    $block_title = $block_settings['block_title'];
}
$target_posts = get_sub_field('target_posts');
$exclude_posts = get_sub_field('exclude_posts');
// bootstrap customization
if ($block_settings) {
    $layout_bootstrap_customization = $block_settings['bootstrap_customization'];
}
// content
$content = get_sub_field('content');
// wrapper
// clone
if ($block_settings) {
    $wrapper = $layout_bootstrap_customization['wrapper_settings'];
    // $wrapper_options = $wrapper['wrapper_options'];
    $wrapper_class = $wrapper['wrapper_class'];
    $wrapper_background = $wrapper['wrapper_background'];
    // $wrapper_background_options = $wrapper_background['background_options'];
    $wrapper_background_color = $wrapper_background['background_color'];
    $wrapper_background_image = $wrapper_background['background_image'];
    $wrapper_background_video = $wrapper_background['background_video'];
}
$call_to_action_section = get_sub_field('call_to_action_section');
// container
if ($block_settings) {
    $container = $layout_bootstrap_customization['container_settings'];
    $container_fluid = $container['container_fluid'];
    // $container_options = $container['container_options'];
    $container_class = $container['container_class'];
    $container_background = $container['container_background'];
    // $container_background_options = $container_background['background_options'];
    $container_background_color = $container_background['background_color'];
    $container_background_image = $container_background['background_image'];
}
// row
if ($block_settings) {
    $row = $layout_bootstrap_customization['row_settings'];
    // $row_options = $row['row_options'];
    $row_class = $row['row_class'];
    $row_background = $row['row_background'];
    // $row_background_options = $row_background['background_options'];
    $row_background_color = $row_background['background_color'];
    $row_background_image = $row_background['background_image'];
}
// columns
$col_1_settings = get_sub_field('col_1_settings_col_settings');
$col_2_settings = get_sub_field('col_2_settings_col_settings');
$col_3_settings = get_sub_field('col_3_settings_col_settings');
$col_4_settings = get_sub_field('col_4_settings_col_settings');
$col_5_settings = get_sub_field('col_5_settings_col_settings');
$col_6_settings = get_sub_field('col_6_settings_col_settings');
    // column options
        // column 1 options
        if ($col_1_settings) {
            // $col_1_options = $col_1_settings['col_options'];
            $col_1_class = $col_1_settings['col_class'];
            $col_1_background = $col_1_settings['col_background'];
            $col_1_background_color = $col_1_background['background_color'];
            $col_1_background_image = $col_1_background['background_image'];
            $col_1_link = $col_1_settings['col_link'];
            $col_1_anchor_link = $col_1_settings['col_anchor_link'];
            // $col_1_link = $col_1_link_group['button_link'];
        }
        // column 2 options
        if ($col_2_settings) {
            // $col_2_options = $col_2_settings['col_options'];
            $col_2_class = $col_2_settings['col_class'];
            $col_2_background = $col_2_settings['col_background'];
            $col_2_background_color = $col_2_background['background_color'];
            $col_2_background_image = $col_2_background['background_image'];
            $col_2_link = $col_2_settings['col_link'];
            $col_2_anchor_link = $col_2_settings['col_anchor_link'];
            // $col_2_link = $col_2_link_group['button_link'];
        }
        // column 3 options
        if ($col_3_settings) {
            // $col_3_options = $col_3_settings['col_options'];
            $col_3_class = $col_3_settings['col_class'];
            $col_3_background = $col_3_settings['col_background'];
            $col_3_background_color = $col_3_background['background_color'];
            $col_3_background_image = $col_3_background['background_image'];
            $col_3_link = $col_3_settings['col_link'];
            $col_3_anchor_link = $col_3_settings['col_anchor_link'];
            // $col_3_link = $col_3_link_group['button_link'];
        }
        // column 4 options
        if ($col_4_settings) {
            // $col_4_options = $col_4_settings['col_options'];
            $col_4_class = $col_4_settings['col_class'];
            $col_4_background = $col_4_settings['col_background'];
            $col_4_background_color = $col_4_background['background_color'];
            $col_4_background_image = $col_4_background['background_image'];
            $col_4_link = $col_4_settings['col_link'];
            $col_4_anchor_link = $col_4_settings['col_anchor_link'];
            // $col_4_link = $col_4_link_group['button_link'];
        }
    // header
    $heading_group = get_sub_field('heading');
    if ($heading_group) {
        $heading_tag = $heading_group['heading_tag'] ?? '';
        $heading_display = $heading_group['heading_display'] ?? '';
        $heading_eyebrow = $heading_group['heading_eyebrow'] ?? '';
        $heading_text = $heading_group['heading_text'] ?? '';
        $heading_text_alignment = $heading_group['heading_text_alignment'] ?? '';
    }
    // slider
    $image_slide = get_sub_field('image');
    // text area
    $text_area = get_sub_field('text_area');
    // accordion
    $accordion_heading = get_sub_field('accordion_heading');
    $accordion_content = get_sub_field('accordion_content');
    // column list
    $list = get_sub_field('list');
    if ($list) {
        $list_settings = $list['list_settings'];
        $list_style = $list_settings['list_style'];
        $list_column_count = $list_settings['list_column_count'];
        $list_items = $list['list_items'];
        // $list_item_icon = $list_items['list_item_icon'];
        // $list_item_type = $list_items['list_item_type'];
        // $list_item_text_area = $list_items['list_item_text_area'];
        // $list_item_file = $list_items['list_item_file'];
        // $list_item_link = $list_items['list_item_link'];
    }
    // form
    $form = get_sub_field('form');
    if ($form) {
        $form_type = $form['form_type'];
        $form_gravity_form = $form['select_gf_form_id'];
    }
    // shortcode
    $shortcode = get_sub_field('shortcode');
    // video player
    $video_url = get_sub_field('video_url');
    // image
    $image_group = get_sub_field('image');
    if ($image_group) {
        $image_file = $image_group['image_file'];
        // $image_file_url = wp_get_attachment_image_src($image_file, 'full');
        // $image_file_ext = pathinfo($image_file_url[0], PATHINFO_EXTENSION);
        $image_size = $image_group['image_size'];
        $image_alignment = $image_group['image_alignment'];
        $image_class = $image_group['image_class'];
    }
    // gallery
    $gallery_group = get_sub_field('gallery');
    if ($gallery_group) {
        $gallery_settings = $gallery_group['gallery_settings'];
        if ($gallery_settings) {
            $gallery_id = $gallery_settings['gallery_id'];
            $gallery_layout = $gallery_settings['gallery_layout'];
            $gallery_column_count = $gallery_settings['gallery_column_count'];
            $gallery_modal = $gallery_settings['gallery_modal'];
        }
        $gallery = $gallery_group['gallery'];
    }
    // button
    $button = get_sub_field('button');
    if ($button) {
        $button_link = $button['button_link'];
        // $button_style = $button['button_style'];
        $button_modal = $button['button_modal'];
        $button_modal_target = $button['button_modal_target'];
        // event tracking
        // $event_tracking = $button['event_tracking'];
        // $event_tracking_variables = $button['event_tracking_variables'];
            // event tracking variables
            // $event_tracking_category = $button['event_tracking_variables']['category'];
            // $event_tracking_action = $button['event_tracking_variables']['action'];
            // $event_tracking_label = $button['event_tracking_variables']['label'];
            // $event_tracking_value = $button['event_tracking_variables']['value'];
            // $event_tracking_noninteraction = $button['event_tracking_variables']['noninteraction'];
    }
    // spacer
    $spacing = get_sub_field('spacing');
// post/page element variables
    // image
    $postImage = array(
        'hero_image' => get_field('page_hero_image'),
        'col_1_image' => get_field('col_1_image_group'),
        'col_2_image' => get_field('col_2_image_group'),
        'col_3_image' => get_field('col_3_image_group'),
        'block_image' => get_sub_field('image_group'),
        'block_gallery' => get_sub_field('gallery'),
    );
    // image sizes
    $postImageSize = array(
        'post_unlimited_height' => 'post_unlimited_height',
        'post_landscape_thumb' => 'post_landscape_thumb',
        'post_landscape_medium' => 'post_landscape_medium',
        'post_landscape_large' => 'post_landscape_large',
        'post_square_thumb' => 'post_square_thumb',
        'post_square_medium' => 'post_square_medium',
        'post_square_large' => 'post_square_large'
    );
    $post_image_unlimited_height = 'post_unlimited_height';
    $post_image_landscape_thumb = 'post_landscape_thumb';
    $post_image_landscape_medium = 'post_landscape_medium';
    $post_image_landscape_large = 'post_landscape_large';
    $post_image_square_thumb = 'post_square_thumb';
    $post_image_square_medium = 'post_square_medium';
    $post_image_square_large = 'post_square_large';
    // content
        // media attachments
        // $media_attachment_url = get_field('media_attachment_url');
        // image 
        $image_group = get_sub_field('image_group');
        if ($image_group) {
            $image = $image_group['image'];
            // $image_size = $image_group['image_size'];
        }
        // posts settings
        $posts_settings = get_sub_field('post_list_settings');
        if ($posts_settings) {
            // $posts_display = $posts_settings['posts_display'];
            $posts_categories = $posts_settings['posts_categories'];
            $posts_tags = $posts_settings['posts_tags'];
            $posts_per_page = $posts_settings['posts_per_page'];
            // posts_order = $posts_settings['posts_order'];
        }
        // categories settings
        // $categories_cpt_settings = get_sub_field('categories_cpt_settings');
        // if ($categories_cpt_settings) {
        //     $categories_cpt = $categories_cpt_settings['categories_cpt'];
        // }
        // gallery
        $gallery_group = get_sub_field('gallery_group');
        if($gallery_group) {
            $gallery_random_images = $gallery_group['gallery_random_images'];
            $gallery_options = $gallery_group['gallery_options'];
            $gallery = $gallery_group['gallery'];
        }
        // product
        $product_image = get_field('product_image');
        $product_image_size = 'full'; // (thumbnail, medium, large, full or custom size)
        $product_description = get_field('product_description');
        $product_documents = get_field('product_documents');
        $product_file = get_sub_field('file');
        $product_details = get_field('product_details');
        $product_details_value = get_sub_field('value');
        $products_settings = get_sub_field('products_settings');
        // if($products_settings) {
        //     $products_list = $products_settings['products_list'];
        //     $products_orderby = $products_settings['products_orderby'];
        //     $products_filter = $products_settings['products_filter'];
        // }
        // distributor
        // $distributor_company = get_field('distributor_company');
        // $distributor_location = get_field('distributor_address');
        // $distributor_address = explode(',',$distributor_location['address']);
        // $distributor_directions = 'https://www.google.com/maps/dir/?api=1&destination=' . $distributor_location['lat'] .','. $distributor_location['lng'];
        // $distributor_phone = get_field('distributor_phone');
		// $distributor_url = get_field('distributor_url');
        // $distributors_settings = get_sub_field('distributors_settings');
        // if($distributors_settings) {
        //     $distributors_map = $distributors_settings['distributors_map'];
        //     $distributors_list = $distributors_settings['distributors_list'];
        //     $distributors_orderby = $distributors_settings['distributors_orderby'];
        // }
        // case study
        $case_study_hero_image = get_field('case_study_hero_image');
        $case_study_excerpt = get_field('case_study_excerpt');
        $case_study_customer = get_field('case_study_customer');
        $case_study_location = get_field('case_study_location');
        $case_study_products = get_field('case_study_products');
        $case_study_file = get_field('case_study_file');
        $case_study_gallery = get_field('case_study_gallery');
        $case_study_url = get_field('case_study_url');
        // lead generation
        $lead_generation_callrail = get_field('lead_generation_callrail');
    // cta
    $cta = get_sub_field('call_to_action');
    if ($cta) {
        $cta_heading = $cta['heading'];
        $cta_heading_tag = $cta_heading['heading_tag'];
        $cta_heading_display = $cta_heading['heading_display'];
        $cta_heading_text = $cta_heading['heading_text'];
        $cta_heading_text_alignment = $cta_heading['heading_text_alignment'];
        $cta_button = $cta['button'];
        $cta_button_link = $cta_button['button_link'];
        // $cta_button_style = $cta_button['button_style'];
        $cta_button_modal = $cta_button['button_modal'];
        $cta_button_modal_target = $cta_button['button_modal_target'];
        // $cta_text_area = $cta['text_area'];
    }
    // page list
    $page_list = get_sub_field('post_type_page');
    // product list
    $product_list = get_sub_field('post_type_product');
    // case study list
    // post list settings
    $post_list_settings = get_sub_field('post_list_settings');
    // if ($post_list_settings) {
    //     $post_list_column_count = $post_list_settings['post_list_column_count'];
    //     $post_list_orderby = $post_list_settings['post_list_orderby'];
    // }
    // listing settings
    // $listing_settings = get_sub_field('listing_settings');
    // if ($listing_settings) {
    //     $listing_paged = $listing_settings['listing_paged'];
    //     $listing_count = $listing_settings['listing_count'];
    //     $listing_sort = $listing_settings['listing_sort'];
    // }
    // team
    $profile_name = get_field('profile_name');
    $profile_fullname = get_field('profile_fullname');
    // if ($profile_fullname) {
    //     $profile_first_name = $profile_fullname['profile_first_name'];
    //     $profile_middle_name = $profile_fullname['profile_middle_initial'];
    //     $profile_last_name = $profile_fullname['profile_last_name'];
    //     $profile_degrees_certifications = $profile_fullname['profile_degree_certifications'];
    // }
    $profile_job_title = get_field('profile_job_title');
    $profile_phone = get_field('profile_phone');
    $profile_email = get_field('profile_email');
    $profile_sales_territories = get_field('profile_sales_territories');
    // reviews
    $review_settings = get_sub_field('review_settings');
    if(!empty($review_settings)) {
        $review_minimum_rating = $review_settings['review_minimum_rating'];
        $review_date_show = $review_settings['review_date_show'];
    }
// theme element variables
    // site settings
    $site_layout = get_field('site_layout', 'option');
    $site_background_color = get_field('site_background_color', 'option');
    $site_background_image = get_field('site_background_image', 'option');
    // brand
        // logo
        $logo = get_field('logo', 'option');
        if($logo) {
            $site_logo_options = $logo['site_logo_options'];
            $site_primary_logo = $logo['site_primary_logo'];
            // $site_primary_logo_svg = get_field('site_primary_logo_svg', 'option');
            $site_alternate_logo = $logo['site_alternate_logo'];
            // $site_alternate_logo_svg = get_field('site_alternate_logo_svg', 'option');
            $site_mobile_logo = $logo['site_mobile_logo'];
        }
        // and the image size you want to return
        $site_primary_logo_size = 'logo';
        $site_alternate_logo_size = 'logo';
        // now, we'll exctract the image URL from $image_object
        // $site_primary_logo_url = $site_primary_logo['sizes'][$site_primary_logo_size];
        // $site_alternate_logo_url = $site_alternate_logo['sizes'][$site_alternate_logo_size];
        // favicons
        $favicon_settings = get_field('favicon_settings', 'option');
        if($favicon_settings) {
            $favicon_theme_color = $favicon_settings['favicon_theme_color'];
            $favicon_background_color = $favicon_settings['favicon_background_color'];
            $favicon_color = $favicon_settings['favicon_color'];
            $favicon_16x16 = $favicon_settings['favicon_16x16'];
            $favicon_32x32 = $favicon_settings['favicon_32x32'];
            $favicon_180x180 = $favicon_settings['favicon_180x180'];
        }
    // social
    $social_media_platforms = get_field('social_media_platforms', 'option');
    $social_media_platform = get_sub_field_object('social_media_platform');
    $social_media_platform_value = get_sub_field('social_media_platform');
    if ($social_media_platform_value) {
        $social_media_platform_label = $social_media_platform['choices'][$social_media_platform_value];
        $social_media_url = get_sub_field('social_media_url');
    }
    // header
        // notification bar
        $notification_bar_schedule = get_field('notification_bar_schedule');
        // if ($notification_bar_schedule) {
        //     $notification_bar_start_date = $notification_bar_schedule['start_date'];
        //     $notification_bar_end_date = $notification_bar_schedule['end_date'];
        // }
        $notification_bar_content = get_sub_field('notification_bar_content');
        // utility navbar
        // $header_top_bar = get_field('header_top_bar', 'option');
        // $header_top_bar_settings = get_field('header_top_bar_settings', 'option');
        // if ($header_top_bar_settings) {
        //     $header_top_bar_wrapper_class = $header_top_bar_settings['header_top_bar_wrapper_class'];
        //     $header_top_bar_wrapper_background = $header_top_bar_settings['header_top_bar_wrapper_background'];
        //     $header_top_bar_wrapper_background_color = $header_top_bar_wrapper_background['background_color'];
        //     $header_top_bar_wrapper_background_image = $header_top_bar_wrapper_background['background_image'];
        // }
        // wrapper
        $header_wrapper_class = get_field('header_wrapper_class', 'option');
        // container
        $header_container_class = get_field('header_container_class', 'option');
        // navbar
        // $header_navbar_class = get_field('header_navbar_class', 'option');
        // $header_menu_class = get_field('header_menu_class', 'option');
        //hero
        $hero_exclude_pages = get_field('hero_exclude_pages', 'option');
    // pre-footer
    $pre_footer_exclude_pages = get_field('pre_footer_exclude_pages', 'option');
    // $pre_footer_exclude_page = explode(',', $pre_footer_exclude_pages);
        // comma seperated pages
    // footer
        // footer bootstrap customization
        $footer_bootstrap_customization = get_field('bootstrap_customization', 'option');
        if($footer_bootstrap_customization) {
            // footer wrapper
            $footer_wrapper = $footer_bootstrap_customization['wrapper_settings'];
            // $footer_wrapper_options = $footer_wrapper['wrapper_options'];
            $footer_wrapper_class = $footer_wrapper['wrapper_class'];
            $footer_wrapper_background = $footer_wrapper['wrapper_background'];
            // $footer_wrapper_background_options = $footer_wrapper_background['background_options'];
            $footer_wrapper_background_color = $footer_wrapper_background['background_color'];
            $footer_wrapper_background_image = $footer_wrapper_background['background_image'];
            // container
            $footer_container = $footer_bootstrap_customization['container_settings'];
            $footer_container_fluid = $footer_container['container_fluid'];
            // $footer_container_options = $footer_container['container_options'];
            $footer_container_class = $footer_container['container_class'];
            $footer_container_background = $footer_container['container_background'];
            // $footer_container_background_options = $footer_container_background['background_options'];
            $footer_container_background_color = $footer_container_background['background_color'];
            $footer_container_background_image = $footer_container_background['background_image'];
            // row
            $footer_row = $footer_bootstrap_customization['row_settings'];
            // $footer_row_options = $footer_row['row_options'];
            $footer_row_class = $footer_row['row_class'];
            $footer_row_background = $footer_row['row_background'];
            // $footer_row_background_options = $footer_row_background['background_options'];
            $footer_row_background_color = $footer_row_background['background_color'];
            $footer_row_background_image = $footer_row_background['background_image'];
        }
        //copyright
        $copyright = get_sub_field('copyright');
        if ($copyright) {
            $copyright_customize = $copyright['copyright_customize'];
            $copyright_text_area = $copyright['copyright_text_area'];
        }
    // posts
    $post_default_image = get_field('post_default_image', 'option');
    // offices
    $office_default_contact_info = get_field('office_default_contact_info', 'option');
    if($office_default_contact_info) {
        $office_default_email = $office_default_contact_info['office_email'];
    }
    // team
    // $profile_default_photo = get_field('profile_default_photo', 'option');
    // products
    $product_default_image = get_field('product_default_image', 'option');
    // $products_page = get_field('products_page', 'option');
    // css and js
        // enqueue css
        $css = get_field('enqueue_css', 'option');
        // enqueue js
        $js = get_field('enqueue_js', 'option');
        // cookies
        $cookie = get_field('cookies', 'option');
        $cookieUsage = get_sub_field('usage', 'option');
        $cookieSecure = get_sub_field('secure', 'option');
        $cookieName = get_sub_field('name', 'option');
        $cookieValue = get_sub_field('value', 'option');
        $cookieExpires = get_sub_field('expires', 'option');
        $cookiePath = get_sub_field('path', 'option');
        // modernizr detects
        $modernizr_detects = get_field('modernizr_detects', 'option');
    // intergrations
    $applications = get_field('enqueue_applications', 'option');
    $application_google_analytics_id = get_field('application_google_analytics_id', 'option');
    $application_google_tag_manager = get_field('application_google_tag_manager', 'option');
    $application_google_ads_conversion_id = get_field('application_google_ads_conversion_id', 'option');
    $application_google_maps_api_key = get_field('application_google_maps_api_key', 'option');
    $application_google_maps_settings = get_field('application_google_maps_settings', 'option');
    if ($application_google_maps_settings) {
        // google maps settings
        $google_maps_marker = $application_google_maps_settings['google_maps_marker'];
    }
    $application_google_places_id = get_field('application_google_places_id', 'option');
?>