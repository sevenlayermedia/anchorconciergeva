<?php
/**
 * The template for displaying search forms in Underscores.me
 *
 * @package understrap
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit; // Exit if accessed directly.
}
?>
<form method="get" id="searchForm" action="<?php echo esc_url( home_url( '/' ) ); ?>" role="search">
	<label class="sr-only" for="s"><?php esc_html_e( 'Search', 'understrap' ); ?></label>
	<div class="input-group">
		<input type="hidden" name="post_type" value="product" />
		<input class="field form-control mb-0" id="s" name="s" type="text" placeholder="Find products" value="<?php the_search_query(); ?>" onkeyup="fetch()">
		<span class="input-group-append ml-3">
			<button class="submit btn btn-primary text-white" id="searchsubmit"><i class="fa-solid fa-arrow-right"></i></button>
		</span>
	</div>
</form>
<div id="searchSuggest"></div>