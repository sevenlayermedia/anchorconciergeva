<?php

// Exit if accessed directly.
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Class ADBC_Cleanup_Duplicated_Postmeta_Handler
 *
 * This class finds and deletes duplicated post metadata, keeping the oldest row with the same post, key, and value.
 */
class ADBC_Cleanup_Duplicated_Postmeta_Handler extends ADBC_Cleanup_Duplicated_Meta_Handler_Base {

	private const POSTS_PER_RANGE = 64;
	private const MAX_PREVIEW_RANGES = 48;
	private const DELETE_BATCH = 128;

	protected function items_type() {
		return 'duplicated_postmeta';
	}

	protected function table() {
		global $wpdb;
		return $wpdb->postmeta;
	}

	protected function table_suffix() {
		return 'postmeta';
	}

	protected function pk() {
		return 'meta_id';
	}

	protected function parent_column() {
		return 'post_id';
	}

	protected function meta_type() {
		return 'post';
	}

	protected function sortable_columns() {
		return [ 'meta_id', 'meta_key', 'meta_value', 'size', 'site_id' ];
	}

	/**
	 * Build a deterministic sort order for the duplicate preview.
	 *
	 * @param string $column The validated sort column, or an empty string to sort by metadata ID.
	 * @param string $direction The validated sort direction.
	 * @return string The SQL ORDER BY clause.
	 */
	protected function list_order_by( $column, $direction ) {

		$order = [ $column ? "$column $direction" : 'meta_id ASC' ];

		if ( 'site_id' !== $column ) {
			$order[] = 'site_id ASC';
		}

		if ( $column && 'meta_id' !== $column ) {
			$order[] = 'meta_id ASC';
		}

		return 'ORDER BY ' . implode( ', ', $order );
	}

	/**
	 * Check whether the last duplicate metadata query succeeded.
	 *
	 * @return void
	 * @throws RuntimeException If the query failed.
	 */
	private static function check_query() {

		global $wpdb;

		if ( $wpdb->last_error ) {
			throw new RuntimeException( 'The duplicate post metadata query failed.' );
		}
	}

	/**
	 * Compare the full keys and values of two metadata rows byte for byte.
	 *
	 * @param string $left The first table alias.
	 * @param string $right The second table alias.
	 * @return string The SQL condition for an exact match.
	 */
	private function same_bytes( $left, $right ) {

		return "BINARY $left.meta_key = BINARY $right.meta_key AND BINARY $left.meta_value = BINARY $right.meta_value";
	}

	/**
	 * Get the oldest row that exactly matches the given metadata row.
	 *
	 * @param string $row The table alias for the row to compare.
	 * @return string The subquery returning the matching metadata ID.
	 */
	private function older_match( $row ) {

		$table = $this->table();

		return "SELECT older.meta_id
				FROM $table older
				WHERE older.post_id = $row.post_id
				      AND older.meta_id < $row.meta_id
				      AND {$this->same_bytes( 'older', $row )}
				ORDER BY older.meta_id
				LIMIT 1";
	}

	protected function base_where() {
		return "EXISTS ({$this->older_match( 'main' )})";
	}

	/**
	 * Get the query for duplicate post meta pairs in a range of post IDs.
	 *
	 * @param int|string      $first The first post ID in the range.
	 * @param int|string      $last The last post ID in the range.
	 * @param int|string|null $after_meta Only include duplicate rows after this metadata ID.
	 * @return string The SQL query for duplicate rows and the older rows they match.
	 */
	private function duplicate_pairs( $first, $last, $after_meta = null ) {

		$table = $this->table();
		$first = self::metadata_id( $first );
		$last = self::metadata_id( $last );

		// Find repeated keys by post ID and exact key bytes before reading their values.
		// Both joins back to post meta can use the post_id index for keys shared by many posts.
		$keys = "SELECT post_id, BINARY meta_key AS key_bytes FROM $table
			WHERE post_id BETWEEN $first AND $last AND meta_key IS NOT NULL
			GROUP BY post_id, BINARY meta_key HAVING COUNT(*) > 1";

		$ids = "SELECT DISTINCT m.meta_id FROM ($keys) repeated
			STRAIGHT_JOIN $table m ON m.post_id = repeated.post_id AND BINARY m.meta_key = repeated.key_bytes";

		$groups = "SELECT v.post_id, BINARY v.meta_key AS key_bytes, CRC32(v.meta_value) AS checksum, MIN(v.meta_id) AS first_id
			FROM ($ids) ids STRAIGHT_JOIN $table v ON v.meta_id = ids.meta_id
			WHERE v.meta_value IS NOT NULL
			GROUP BY v.post_id, BINARY v.meta_key, checksum HAVING COUNT(*) > 1";

		// Find an older exact sibling when distinct values have the same checksum.
		$after = null === $after_meta ? '' : 'WHERE victim.meta_id > ' . self::metadata_id( $after_meta );

		return "SELECT victim.meta_id AS victim_id, victim.post_id AS owner_id,
				CASE WHEN {$this->same_bytes( 'victim', 'first_row' )} THEN first_row.meta_id
					ELSE ({$this->older_match( 'victim' )}) END AS keeper_id
			FROM ($groups) g STRAIGHT_JOIN $table first_row ON first_row.meta_id = g.first_id
			STRAIGHT_JOIN $table victim ON victim.post_id = g.post_id AND BINARY victim.meta_key = g.key_bytes
				AND victim.meta_id > first_row.meta_id AND CRC32(victim.meta_value) = g.checksum
			$after HAVING keeper_id IS NOT NULL";
	}

	/**
	 * Join duplicate pairs to their metadata rows for listing and counting.
	 *
	 * @param string $sql The query that selects duplicate pairs.
	 * @return string The SQL clauses for matching metadata rows.
	 */
	private function rows_from_pairs( $sql ) {

		return "FROM ($sql) duplicates STRAIGHT_JOIN {$this->table()} main ON main.meta_id = duplicates.victim_id WHERE 1=1";
	}

	/**
	 * Get the row source for a preview that sorts all ranges before applying pagination.
	 *
	 * @return string The SQL clauses for all matching duplicates on this site.
	 */
	protected function matching_rows() {

		global $wpdb;

		$table = $this->table();
		$bounds = $wpdb->get_row( "SELECT MIN(post_id) AS low, MAX(post_id) AS high FROM $table" );
		self::check_query();

		if ( null === $bounds->low ) {
			return "FROM $table main WHERE 1=0";
		}

		$low = (int) $bounds->low;
		$high = (int) $bounds->high;
		if ( (string) $high !== (string) $bounds->high || PHP_INT_MAX === $high ) {
			return $this->rows_from_pairs( $this->duplicate_pairs( $bounds->low, $bounds->high ) );
		}

		$width = max( self::POSTS_PER_RANGE, intdiv( $high - $low, self::MAX_PREVIEW_RANGES ) + 1 );
		$branches = [];

		do {
			$end = $low + min( $width - 1, $high - $low );
			$branches[] = $this->duplicate_pairs( $low, $end );
			$low = $end + 1;
		} while ( $low <= $high );

		return $this->rows_from_pairs( implode( ' UNION ALL ', $branches ) );
	}

	/**
	 * Get the greatest post ID in the current site's post meta table.
	 *
	 * @return string|int|null The last post ID, or null for an empty table.
	 */
	private function last_post_id() {

		global $wpdb;

		$id = $wpdb->get_var( "SELECT MAX(post_id) FROM {$this->table()}" );
		self::check_query();

		return $id;
	}

	/**
	 * Find the next populated post ID range using the post_id index.
	 *
	 * @param int|string|null $after The previous range's last ID, or null to include post ID zero.
	 * @param int|string      $maximum The greatest post ID to include in the scan.
	 * @return array|null The low and high IDs of the range, or null when none remain.
	 */
	private function next_range( $after, $maximum ) {

		global $wpdb;

		$maximum = self::metadata_id( $maximum );
		$where = null === $after ? '' : 'AND post_id > ' . self::metadata_id( $after );
		$span = self::POSTS_PER_RANGE - 1;
		$row = $wpdb->get_row(
			"SELECT MIN(post_id) AS low,
			        LEAST(CAST(MIN(post_id) AS DECIMAL(20)) + $span, $maximum) AS high
			 FROM {$this->table()}
			 WHERE post_id <= $maximum $where",
			ARRAY_A
		);
		self::check_query();

		return null === $row['low'] ? null : $row;
	}

	/**
	 * Get queries for exact duplicate pairs in the current site's post meta table.
	 *
	 * @return Generator One SQL query per post ID range, without cleanup retention filters.
	 */
	public function duplicate_pair_ranges() {

		$maximum = $this->last_post_id();
		$after = null;

		while ( null !== $maximum && $after !== $maximum && ( $range = $this->next_range( $after, $maximum ) ) ) {
			yield $this->duplicate_pairs( $range['low'], $range['high'] );
			$after = $range['high'];
		}
	}

	protected function count_sources() {

		foreach ( $this->duplicate_pair_ranges() as $pairs ) {
			yield $this->rows_from_pairs( $pairs );
		}
	}

	/**
	 * Get the query for duplicated post meta IDs on the current site.
	 *
	 * @return string The subquery used when the list exceeds its limit for duplicate IDs stored in PHP.
	 */
	public function duplicate_ids_sql() {

		return "SELECT main.meta_id {$this->matching_rows()}";
	}

	/**
	 * Build the DELETE query that rechecks each pair against the current metadata.
	 *
	 * @param array $pairs The duplicate ID, older matching ID, and post ID for each pair.
	 * @return string The DELETE query restricted to the still-matching duplicates.
	 */
	private function guarded_delete_sql( $pairs ) {

		$table = $this->table();
		$targets = [];

		foreach ( $pairs as $pair ) {
			$targets[] = sprintf(
				'SELECT %s AS victim_id, %s AS keeper_id, %s AS owner_id',
				self::metadata_id( $pair['victim_id'] ),
				self::metadata_id( $pair['keeper_id'] ),
				self::metadata_id( $pair['owner_id'] )
			);
		}

		$ids = implode( ' UNION ALL ', $targets );

		return "DELETE victim FROM ($ids) targets
			STRAIGHT_JOIN $table victim ON victim.meta_id = targets.victim_id
			STRAIGHT_JOIN $table keeper ON keeper.meta_id = targets.keeper_id
			WHERE keeper.meta_id < victim.meta_id AND victim.post_id = targets.owner_id
				AND keeper.post_id = victim.post_id AND {$this->same_bytes( 'keeper', 'victim' )}";
	}

	/**
	 * Delete a batch of still-matching duplicate rows and invalidate their cached metadata.
	 *
	 * @param array $pairs The duplicate ID, older matching ID, and post ID for each pair.
	 * @param bool  $native Whether to use the WordPress deletion method.
	 * @return int The number of rows deleted.
	 */
	private function delete_pairs( $pairs, $native ) {

		if ( ! $pairs ) {
			return 0;
		}

		if ( $native ) {
			$count = 0;
			foreach ( $pairs as $pair ) {
				$count += $this->delete_guarded_metadata_by_mid(
					'post',
					self::metadata_id( $pair['victim_id'] ),
					$this->guarded_delete_sql( [ $pair ] )
				);
			}

			return $count;
		}

		$count = ADBC_Change_Log::query( $this->guarded_delete_sql( $pairs ) );
		if ( 0 !== $count ) {
			foreach ( array_unique( array_column( $pairs, 'owner_id' ) ) as $owner ) {
				wp_cache_delete( $owner, 'post_meta' );
			}
		}

		if ( false === $count ) {
			throw new RuntimeException( 'Could not delete duplicate post metadata.' );
		}

		return (int) $count;
	}

	/**
	 * Delete the selected post meta rows that still have an older exact match.
	 *
	 * @param array $items The selected items with their site and metadata IDs.
	 * @param bool  $native Whether to use the WordPress deletion method.
	 * @return int The number of rows deleted.
	 */
	private function delete_selected( $items, $native ) {

		global $wpdb;

		$by_site = [];
		foreach ( $items as $item ) {
			$by_site[ $item['site_id'] ][] = self::metadata_id( $item['id'] );
		}

		$count = 0;
		foreach ( $by_site as $site_id => $ids ) {
			ADBC_Sites::instance()->switch_to_blog_id( $site_id );
			try {
				foreach ( array_chunk( array_unique( $ids ), self::DELETE_BATCH ) as $chunk ) {
					$selected = implode( ',', $chunk );
					$pairs = $wpdb->get_results(
						"SELECT victim.meta_id AS victim_id, victim.post_id AS owner_id,
						        ({$this->older_match( 'victim' )}) AS keeper_id
						 FROM {$this->table()} victim
						 WHERE victim.meta_id IN ($selected)
						 HAVING keeper_id IS NOT NULL",
						ARRAY_A
					);
					self::check_query();
					$count += $this->delete_pairs( $pairs, $native );
				}
			} finally {
				ADBC_Sites::instance()->restore_blog();
			}
		}

		return $count;
	}

	protected function delete_sql( $items ) {
		return $this->delete_selected( $items, false );
	}

	protected function delete_native( $items ) {
		return $this->delete_selected( $items, true );
	}

	/**
	 * Purge one batch from a populated post ID range.
	 *
	 * @param array $cursor The current range and last processed ID, or an empty array to start.
	 * @param int   $limit The maximum number of duplicate rows to process.
	 * @param bool  $native Whether to use the WordPress deletion method.
	 * @return array The processed and deleted counts, and the next cursor.
	 */
	private function purge_range( $cursor, $limit, $native ) {

		global $wpdb;

		$maximum = $cursor['maximum'] ?? $this->last_post_id();
		$range = $cursor['range'] ?? null;
		if ( null === $range && null !== $maximum ) {
			$range = $this->next_range( $cursor['after_post'] ?? null, $maximum );
		}

		if ( null === $range ) {
			return [ 'processed' => 0, 'deleted' => 0, 'cursor' => null ];
		}

		$sql = $this->duplicate_pairs( $range['low'], $range['high'], $cursor['after_meta'] ?? null );
		$pairs = $wpdb->get_results( "$sql ORDER BY victim_id LIMIT $limit", ARRAY_A );
		self::check_query();
		$processed = count( $pairs );
		$deleted = $this->delete_pairs( $pairs, $native );
		$next = null;

		// Resume within this range if the batch filled, or move to the next range.
		if ( $processed === $limit ) {
			$next = [ 'maximum' => $maximum, 'range' => $range, 'after_meta' => end( $pairs )['victim_id'] ];
		} elseif ( (string) $range['high'] !== (string) $maximum ) {
			$next = [ 'maximum' => $maximum, 'after_post' => $range['high'] ];
		}

		return [
			'processed' => $processed,
			'deleted' => $deleted,
			'cursor' => $next,
		];
	}

	/**
	 * Run one duplicate cleanup batch on the given site.
	 *
	 * @param int        $site_id The site ID.
	 * @param int        $limit The requested batch size.
	 * @param array|null $cursor The previous cursor, an empty array to start, or null to skip empty ranges.
	 * @return array The processed and deleted counts, and the next cursor when more ranges may remain.
	 */
	public function purge_batch( $site_id, $limit = 20, $cursor = null ) {

		$limit = max( 1, min( self::DELETE_BATCH, (int) $limit ) );
		$resumable = null !== $cursor;
		$cursor = $cursor ?? [];

		return ADBC_Change_Log::run( 'purge_items', [ 'items_type' => $this->items_type() ], function () use ( $site_id, $limit, $cursor, $resumable ) {
			ADBC_Sites::instance()->switch_to_blog_id( $site_id );
			try {
				if ( ! ADBC_Tables::is_table_exists( $this->table() ) ) {
					return [ 'processed' => 0, 'deleted' => 0, 'cursor' => null ];
				}

				$native = 'native' === ADBC_Settings::instance()->get_setting( 'sql_or_native_cleanup_method' );

				do {
					$step = $this->purge_range( $cursor, $limit, $native );
					$cursor = $step['cursor'];
				} while ( ! $resumable && ! $step['processed'] && null !== $cursor );

				return $step;
			} finally {
				ADBC_Sites::instance()->restore_blog();
			}
		}, [] );
	}

	/**
	 * Purge duplicated post metadata in batches across all sites.
	 *
	 * @param bool $native Whether to use the WordPress deletion method.
	 * @return int The total number of rows deleted.
	 */
	private function purge_sites( $native ) {

		$count = 0;

		foreach ( ADBC_Sites::instance()->get_sites_list() as $site ) {
			ADBC_Sites::instance()->switch_to_blog_id( $site['id'] );
			try {
				if ( ! ADBC_Tables::is_table_exists( $this->table() ) ) {
					continue;
				}

				$cursor = [];
				do {
					$step = $this->purge_range( $cursor, self::DELETE_BATCH, $native );
					$count += $step['deleted'];
					$cursor = $step['cursor'];
				} while ( null !== $cursor );
			} finally {
				ADBC_Sites::instance()->restore_blog();
			}
		}

		return $count;
	}

	protected function purge_sql() {
		return $this->purge_sites( false );
	}

	protected function purge_native() {
		return $this->purge_sites( true );
	}

}
