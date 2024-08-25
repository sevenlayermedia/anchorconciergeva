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
<div class="block-accordion accordion">
	<?php
	// check if the repeater field has rows of data
	if(have_rows('accordion')) {
		// loop through the rows of data
		while(have_rows('accordion')):the_row();
			// check for rows (sub repeater)
			if( have_rows('accordion_items') ):
				// loop through rows (sub repeater)
				while( have_rows('accordion_items') ): the_row();
					// vars
					$accordion_heading = get_sub_field('accordion_heading');
					$accordion_content = get_sub_field('accordion_content');
					// display a sub field value
					echo '<div class="accordion-item">';
					echo '<div class="accordion-header">';
					echo '<h3 itemprop="name" class="h5 mb-0">' . $accordion_heading . '</h3>';
					echo '</div><!-- .accordion -->';
					echo '<div class="accordion-body">';
					echo '<div class="pb-3">' . $accordion_content . '</div>';
					echo '</div><!-- .panel -->';
					echo '</div><!-- .accordion-item -->';
				endwhile;
			endif;
		endwhile;
	} else {
		// no rows found
	}
	?>
</div><!-- .block-accordion -->
<?php
// vars
$accordion = get_sub_field('accordion');
$accordion_faq = $accordion['accordion_faq'];
if ($accordion_faq == true) {
	global $schema_faq;
	$schema_faq = array(
		'@context'   => 'https://schema.org',
		'@type'      => 'FAQPage',
		'mainEntity' => array()
	);
	if ( have_rows('accordion') ) {
		while ( have_rows('accordion') ) : the_row();
			if ( have_rows('accordion_items') ) {
				while ( have_rows('accordion_items') ) : the_row();
					$questions = array(
						'@type' => 'Question',
						'name' => get_sub_field('accordion_heading'),
						'acceptedAnswer' => array(
						'@type' => 'Answer',
						'text' => get_sub_field('accordion_content')
					)
				);
				array_push($schema_faq['mainEntity'], $questions);
				endwhile;
			}
		endwhile;
		function faq_schema() {
			global $schema_faq;
			echo '<!-- auto generated faq structured data --><script type="application/ld+json">'. json_encode($schema_faq) .'</script>';
		}
		add_action( 'wp_footer', 'faq_schema');
	}
}
?>