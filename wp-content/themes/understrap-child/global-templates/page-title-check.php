<?php
/**
 * page title
 *
 * @package understrap
 */
if ( ! defined( 'ABSPATH' ) ) {
	exit; // Exit if accessed directly.
}
include(locate_template('inc/acf-variables.php'));
// include(locate_template('inc/wp-variables.php'));
?>
<?php
// singular
if (is_page()) {
    if ($page_settings['page_title']) {
        echo '<h1>' . $page_settings['page_title'] . '</h1>';
        // if($page_settings['page_lead']) {
        //     echo '<p class="lead mb-0">' . $page_settings['page_lead'] . '</p>';
        // }
    } else {
        echo '<h1>' . get_the_title() . '</h1>';
        // if($page_settings['page_lead']) {
        //     echo '<p class="lead mb-0">' . $page_settings['page_lead'] . '</p>';
        // }
    }
}
// blog
if (is_home()) {
    echo '<h1>Remodeling <span class="text-primary-color">Design Ideas</span></h1>';
}
// singular
if (is_singular('post')) {
    if ($category) {
        echo '<span class="h6">' . $category_name . '</span>';
    }
    echo '<h1 class="h2">' . get_the_title() . '</h1>';
}
// archive
// if (is_post_type_archive('news')) {
//     echo '<h1>In The News</h1>';
//     echo '';
// }
// custom taxonomy
if (is_tax('')) {
    echo single_cat_title('<h1>', '</h1>');
}
// archive
if (is_category()) {
    echo the_archive_title('<h1>', '</h1>');
}
// search
if (is_search()) {
    echo '<h1>Search Results</h1>';
}
?>