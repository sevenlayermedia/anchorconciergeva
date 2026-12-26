<?php

// Exit if accessed directly
if ( ! defined( 'ABSPATH' ) )
	exit;

require_once dirname( __DIR__ ) . '/class-adbc-cleanup-meta-handler.php';

/**
 * Class ADBC_Cleanup_Unused_Meta_Handler_Base
 *
 * This class provides shared cleanup logic for metadata whose parent item no longer exists.
 */
abstract class ADBC_Cleanup_Unused_Meta_Handler_Base extends ADBC_Cleanup_Meta_Handler {

	abstract protected function parent_table();

	protected function items_type() {
		return 'unused_' . $this->table_suffix();
	}


	protected function parent_pk() {
		return 'ID';
	}


	protected function extra_joins() {
		return "LEFT JOIN {$this->parent_table()} parent ON parent.{$this->parent_pk()} = main.{$this->parent_column()}";
	}


	protected function base_where() {
		return "parent.{$this->parent_pk()} IS NULL";
	}

	/**
	 * Get the SQL clauses for metadata whose parent no longer exists.
	 *
	 * @return string The SQL clauses for the preview and count queries.
	 */
	protected function matching_rows() {

		$table = $this->table();
		$owner = $this->parent_column();

		// Use the parent ID index to check each distinct parent before loading its metadata.
		return "FROM (SELECT DISTINCT $owner FROM $table) owners
			LEFT JOIN {$this->parent_table()} parent ON parent.{$this->parent_pk()} = owners.$owner
			STRAIGHT_JOIN $table main ON main.$owner = owners.$owner
			WHERE {$this->base_where()}";
	}

	/**
	 * Resume a cleanup batch in parent ID and metadata ID order.
	 *
	 * @param array $cursor The parent and metadata IDs of the last processed row.
	 * @return string The optional cursor condition and SQL ORDER BY clause.
	 */
	protected function purge_order( $cursor ) {

		$owner = $this->parent_column();
		$pk = $this->pk();
		$after = '';

		if ( isset( $cursor['owner'] ) ) {
			$last_owner = self::metadata_id( $cursor['owner'] );
			$last_id = self::metadata_id( $cursor['mid'] );
			$after = "AND (main.$owner > $last_owner OR (main.$owner = $last_owner AND main.$pk > $last_id))";
		}

		// Include the metadata ID so a row still advances the cursor if a WordPress hook prevents deletion.
		return "$after ORDER BY main.$owner, main.$pk";
	}

}

/**
 * Class ADBC_Cleanup_Unused_Postmeta_Handler
 * 
 * This class handles the cleanup of unused post metadata in WordPress.
 */
class ADBC_Cleanup_Unused_Postmeta_Handler extends ADBC_Cleanup_Unused_Meta_Handler_Base {

	protected function parent_table() {
		global $wpdb;
		return $wpdb->posts;
	}

	protected function meta_type() {
		return 'post';
	}

}

/**
 * Class ADBC_Cleanup_Unused_Commentmeta_Handler
 *
 * This class handles the cleanup of unused comment metadata in WordPress.
 */
class ADBC_Cleanup_Unused_Commentmeta_Handler extends ADBC_Cleanup_Unused_Meta_Handler_Base {

	protected function parent_table() {
		global $wpdb;
		return $wpdb->comments;
	}

	protected function parent_pk() {
		return 'comment_ID';
	}

	protected function meta_type() {
		return 'comment';
	}

}

/**
 * Class ADBC_Cleanup_Unused_Usermeta_Handler
 * 
 * This class handles the cleanup of unused user metadata in WordPress.
 */
class ADBC_Cleanup_Unused_Usermeta_Handler extends ADBC_Cleanup_Unused_Meta_Handler_Base {

	protected function parent_table() {
		global $wpdb;
		return $wpdb->users;
	}

	protected function meta_type() {
		return 'user';
	}

	/**
	 * Count unused user metadata once because multisite shares the user meta table.
	 *
	 * @param array $args The cleanup filters.
	 * @return array The matching count and size.
	 */
	public function count_filtered( $args = [] ) {

		$args['site_id'] = get_current_blog_id();
		return parent::count_filtered( $args );
	}

	/**
	 * List unused user metadata from the shared user meta table.
	 *
	 * @param array $args The cleanup filters and pagination settings.
	 * @return array The items on the requested page.
	 */
	public function list( $args ) {

		$args['site_id'] = get_current_blog_id();
		return parent::list( $args );
	}

}

/**
 * Class ADBC_Cleanup_Unused_Termmeta_Handler
 * 
 * This class handles the cleanup of unused term metadata in WordPress.
 */
class ADBC_Cleanup_Unused_Termmeta_Handler extends ADBC_Cleanup_Unused_Meta_Handler_Base {

	protected function parent_table() {
		global $wpdb;
		return $wpdb->terms;
	}

	protected function parent_pk() {
		return 'term_id';
	}

	protected function meta_type() {
		return 'term';
	}

}

/**
 * Class ADBC_Cleanup_Oembed_Cache_Meta_Handler
 * 
 * This class handles the cleanup of oEmbed cache metadata in WordPress.
 */
class ADBC_Cleanup_Oembed_Cache_Meta_Handler extends ADBC_Cleanup_Meta_Handler {

	// Required methods from ADBC_Abstract_Cleanup_Handler
	protected function items_type() {
		return 'oembed_caches';
	}

	protected function meta_type() {
		return 'post';
	}

	protected function base_where() {

		// Use LIKE for the index lookup and a byte comparison for WordPress's case-sensitive prefix.
		return "main.meta_key LIKE '!_oembed!_%' ESCAPE '!' AND CAST(LEFT(main.meta_key, 8) AS BINARY) = '_oembed_'";
	}

	protected function candidate_rows() {

		// Let the key filter find sparse cache entries before sorting the matching IDs.
		return "FROM {$this->table()} main IGNORE INDEX FOR ORDER BY (PRIMARY) WHERE {$this->base_where()}";
	}

}

// Register the handler with the cleanup type registry.
ADBC_Cleanup_Type_Registry::register( 'unused_postmeta', new ADBC_Cleanup_Unused_Postmeta_Handler );
ADBC_Cleanup_Type_Registry::register( 'unused_commentmeta', new ADBC_Cleanup_Unused_Commentmeta_Handler );
ADBC_Cleanup_Type_Registry::register( 'unused_usermeta', new ADBC_Cleanup_Unused_Usermeta_Handler );
ADBC_Cleanup_Type_Registry::register( 'unused_termmeta', new ADBC_Cleanup_Unused_Termmeta_Handler );
ADBC_Cleanup_Type_Registry::register( 'oembed_caches', new ADBC_Cleanup_Oembed_Cache_Meta_Handler );
