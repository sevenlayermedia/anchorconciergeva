<?php
/**
 * Single post partial template.
 *
 * @package understrap
 */
if ( ! defined( 'ABSPATH' ) ) {
	exit; // Exit if accessed directly.
}
include(locate_template('inc/acf-variables.php'));
include(locate_template('inc/wp-variables.php'));
?>
<article <?php post_class(); ?> id="primary post-<?php the_ID(); ?>" class="content-area">
	<?php get_template_part( 'global-templates/page-title', 'check' ); ?>
	<div class="post-content">
		<?php the_content(); ?>
		<div class="py-4 text-center">
			<div class="h5">Share This Idea</div>
			<ul class="list-social justify-content-center">
				<li class="list-item"><a href="https://www.facebook.com/sharer/sharer.php?u=<?php the_permalink( $post->ID ); ?>" class="icon-facebook text-decoration-none" target="_blank"><i class="fa-brands fa-facebook"></i></a></li>
				<li class="list-item"><a href="https://twitter.com/intent/tweet?url=<?php the_permalink( $post->ID ); ?>" class="icon-x-twitter text-decoration-none" target="_blank"><i class="fa-brands fa-x-twitter"></i></a></li>
				<li class="list-item"><a href="http://pinterest.com/pin/create/button/?url=<?php the_permalink( $post->ID ); ?>" class="icon-pinterest text-decoration-none" target="_blank"><i class="fa-brands fa-pinterest"></i></a></li>
				<li class="list-item"><a href="mailto:?subject=<?php echo get_bloginfo( 'name' ); ?>: <?php the_title(); ?>&body=Thought you might enjoy reading this: <?php the_permalink( $post->ID ); ?>" class="text-decoration-none"><i class="fa-regular fa-envelope" aria-hidden="true"></i></a></li>
			</ul><!-- .list-social -->
		</div>
	</div><!-- .post-content -->
</article><!-- #post-## -->