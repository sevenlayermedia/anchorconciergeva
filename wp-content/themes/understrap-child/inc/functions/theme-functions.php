<?php
if ( ! defined( 'ABSPATH' ) ) {
	exit; // Exit if accessed directly.
}

// Removes the parent themes stylesheet and scripts from inc/enqueue.php
function understrap_remove_scripts() {
    wp_dequeue_style( 'wp-block-library' );
    wp_dequeue_style( 'understrap-styles' );
    wp_deregister_style( 'understrap-styles' );

    wp_dequeue_script( 'understrap-scripts' );
    wp_deregister_script( 'understrap-scripts' );
}
add_action( 'wp_enqueue_scripts', 'understrap_remove_scripts', 20 );

// ===========================================================
// Child theme styles with preload + cache busting
// ===========================================================
function theme_enqueue_styles() {
	$the_theme = wp_get_theme();
	$css_file  = get_stylesheet_directory() . '/css/child-theme.min.css';
	$js_file   = get_stylesheet_directory() . '/js/child-theme.min.js';

	// --- Cache buster for CSS ---
	if ( file_exists( $css_file ) ) {
		$cache_buster = date( "YmdHi", filemtime( $css_file ) );
	} else {
		$cache_buster = date( "YmdHi" ); // fallback
	}

	// Enqueue child theme CSS
	wp_enqueue_style(
		'child-understrap-styles',
		get_stylesheet_directory_uri() . '/css/child-theme.min.css',
		array(),
		$cache_buster,
		'all'
	);

	// --- Enqueue Scripts ---
	wp_enqueue_script( 'jquery' );

	if ( file_exists( $js_file ) ) {
		$js_version = date( "YmdHi", filemtime( $js_file ) );
	} else {
		$js_version = $the_theme->get( 'Version' );
	}

	wp_enqueue_script(
		'child-understrap-scripts',
		get_stylesheet_directory_uri() . '/js/child-theme.min.js',
		array(),
		$js_version,
		true
	);

	// Threaded comments
	if ( is_singular() && comments_open() && get_option( 'thread_comments' ) ) {
		wp_enqueue_script( 'comment-reply' );
	}
}
add_action( 'wp_enqueue_scripts', 'theme_enqueue_styles', 20 );

// ===========================================================
// Safe preload for child theme stylesheet
// ===========================================================
function child_theme_preload_styles( $html, $handle ) {
	if ( $handle === 'child-understrap-styles' ) {
		$css_file = get_stylesheet_directory() . '/css/child-theme.min.css';
		$cache_buster = file_exists( $css_file ) ? date( "YmdHi", filemtime( $css_file ) ) : date( "YmdHi" );
		$href = esc_url( get_stylesheet_directory_uri() . '/css/child-theme.min.css?ver=' . $cache_buster );

		// Match the enqueued stylesheet exactly
		$preload  = '<link rel="preload" href="' . $href . '" as="style" />';
		$preload .= "\n" . $html;

		return $preload;
	}
	return $html;
}
add_filter( 'style_loader_tag', 'child_theme_preload_styles', 10, 2 );

// Textdomain, page templates, and image sizes
function add_child_theme_textdomain() {
    load_child_theme_textdomain( 'understrap-child', get_stylesheet_directory() . '/languages' );
}
add_action( 'after_setup_theme', 'add_child_theme_textdomain' );

// remove parent theme page templates
function tfc_remove_page_templates( $templates ) {
    unset($templates['page-templates/blank.php']);
    unset($templates['page-templates/both-sidebarspage.php']);
    unset($templates['page-templates/empty.php']);
    unset($templates['page-templates/left-sidebarpage.php']);
    // unset($templates['page-templates/right-sidebarpage.php']);
    return $templates;
}
add_filter( 'theme_page_templates', 'tfc_remove_page_templates' );

// default page template
function default_page_template() {
    global $post;
    if ( 'page' == $post->post_type 
        && 0 != count( get_page_templates( $post ) ) 
        && get_option( 'page_for_posts' ) != $post->ID // not the page for listing posts
        && '' == $post->page_template // only when page_template is not set
    ) {
        $post->page_template = "page-templates/fullwidthpage.php";
    }
}
add_action('add_meta_boxes', 'default_page_template', 1);

// disable wordpress default images sizes
function disable_default_image_sizes($sizes) {
  
    /* default wordpress */
    unset($sizes['thumbnail']);       // disable thumbnail (150 x 150 hard cropped)
    unset($sizes['medium']);          // disable medium resolution (300 x 300 max height 300px)
    unset($sizes['medium_large']);    // disable medium large (added in WP 4.4) resolution (768 x 0 infinite height)
    unset($sizes['large']);           // disable large resolution (1024 x 1024 max height 1024px)
    unset($sizes['1536x1536']);       // disable 2x medium-large size
    unset($sizes['2048x2048']);       // disable 2x large size
    
    /* with woocommerce */
    unset($sizes['shop_thumbnail']);  // disable shop thumbnail (180 x 180 hard cropped)
    unset($sizes['shop_catalog']);    // disable shop catalog (300 x 300 hard cropped)
    unset($sizes['shop_single']);     // shop single (600 x 600 hard cropped)
    
    return $sizes;
}
add_filter('intermediate_image_sizes_advanced', 'disable_default_image_sizes');

// add images sizes
if(function_exists('add_image_size')) add_theme_support( 'post-thumbnails');

if(function_exists('add_image_size')) {
    // enable only for posts
    add_image_size('post_landscape_small', 576, 324, array('center', 'top')); // hard crop mode
    add_image_size('post_landscape_medium', 768, 432, array('center', 'top')); // hard crop mode
    add_image_size('post_landscape_large', 992, 558, array('center', 'top')); // hard crop mode
    add_image_size('post_landscape_xlarge', 1200, 675, array('center', 'top')); // hard crop mode
    add_image_size('post_square_thumb', 150, 150, array('center', 'top')); // hard crop mode
    add_image_size('post_square_small', 576, 576, array('center', 'top')); // hard crop mode
    add_image_size('post_square_medium', 768, 768, array('center', 'top')); // hard crop mode
    add_image_size('post_square_large', 992, 992, array('center', 'top')); // hard crop mode
    add_image_size('post_square_xlarge', 1200, 1200, array('center', 'top')); // hard crop mode
}

function custom_image_sizes_choose($sizes) {
    $custom_sizes = array(
        'post_landscape_small' => 'Landscape Thumbnail',
        'post_landscape_medium' => 'Landscape Medium',
        'post_landscape_large' => 'Landscape Large',
        'post_landscape_xlarge' => 'Landscape Extra Large',
        'post_square_thumb' => 'Square Thumbnail',
        'post_square_small' => 'Square Small',
        'post_square_medium' => 'Square Medium',
        'post_square_large' => 'Square Large',
        'post_square_xlarge' => 'Square Extra Large',
    );
    return array_merge($sizes, $custom_sizes);
}
add_filter('image_size_names_choose', 'custom_image_sizes_choose');

// adds mime type image support to media uploader.
function allow_mime_types($mimes) {
    $mimes['svg'] = 'image/svg+xml';
    return $mimes;
}
add_filter('upload_mimes', 'allow_mime_types');

// override yoast breadcrumb for cpt
// function cpt_override_yoast_breadcrumb_trail( $links ) {
//     global $post;

//     if ($post->post_type == 'products') {
//         $products_page = get_field('products_page', 'option');
//         $breadcrumb[] = array(
//             'url' => $products_page,
//             'text' => 'Products',
//         );
//         array_splice( $links, 1, -2, $breadcrumb );
//     }
//     return $links;
// }
// add_filter( 'wpseo_breadcrumb_links', 'cpt_override_yoast_breadcrumb_trail' );

// custom post type pagination function 
function understrap_pagination( $args = array(), $class = 'pagination' ) {
    $args = wp_parse_args(
        $args,
        array(
            'mid_size'           => 2,
            'prev_next'          => true,
            'prev_text'          => __( '&laquo;', 'understrap' ),
            'next_text'          => __( '&raquo;', 'understrap' ),
            'screen_reader_text' => __( 'Posts navigation', 'understrap' ),
            'type'               => 'array',
            'current'            => max( 1, get_query_var( 'paged' ) ),
            'total'              => $GLOBALS['wp_query']->max_num_pages,
        )
    );
    // nothing to paginate, so let's bail.
    if ( ! $links = paginate_links( $args ) ) {
        return;
    }
    ?>
    <nav aria-label="<?php echo $args['screen_reader_text']; ?>">
        <ul class="pagination">
            <?php
            foreach ( $links as $key => $link ) {
                ?>
                <li class="page-item <?php echo strpos( $link, 'current' ) ? 'active' : ''; ?>">
                    <?php echo str_replace( 'page-numbers', 'page-link', $link ); ?>
                </li>
                <?php
            }
            ?>
        </ul>
    </nav>
    <?php
}

// filter in search toggle to end of primary menu
// function wp_add_search_toggle($items, $args) {
//     if( $args->theme_location == 'main-navbar' ) //Swap to your location
//         $items .= '<li class="menu-item nav-item search-form"><a class="nav-link nav-link-search search-icon"><i class="fa fa-search"></i></a></li>';
//     return $items;
// }
// add_filter('wp_nav_menu_items', 'wp_add_search_toggle', 10, 2);

//display template file in the footer
// function which_template_is_loaded() {
// 	if ( is_super_admin() ) {
// 		global $template;
// 		print_r( $template );
// 	}
// }
 
// add_action( 'wp_footer', 'which_template_is_loaded' );