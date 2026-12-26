<?php

// Exit if accessed directly
if ( ! defined( 'ABSPATH' ) )
	exit;

/**
 * ADBC posts meta class.
 * 
 * This class provides the posts meta functions.
 */
class ADBC_Posts_Meta {

	private const BIG_POSTMETA_THRESHOLD_WARNING = 150 * 1024; // 150 KB. (If you change this value, change it as well in js filter message and slice)
	private const TRUNCATE_LENGTH = 20; // Length to truncate the meta value for display

	// Maximum number of distinct meta keys fetched in one batch.
	private const KEY_BATCH = 1024;

	// Maximum number of ownership keys or duplicate IDs passed to the list query.
	private const MAX_FILTER_KEYS = 512;
	private const MAX_DUPLICATE_IDS = 16384;

	/**
	 * Get the rows from a post meta query.
	 *
	 * @param string $sql The SQL query.
	 * @return object[] The rows returned by the query.
	 * @throws RuntimeException If the query fails.
	 */
	private static function rows( $sql ) {

		global $wpdb;

		$rows = $wpdb->get_results( $sql );
		if ( $wpdb->last_error ) {
			throw new RuntimeException( 'Could not read post metadata.' );
		}

		return $rows;
	}

	/**
	 * Load scan results and hardcoded ownership for the given post meta rows.
	 *
	 * @param object[] $rows The rows to update. Each row includes the site ID and meta key.
	 * @return void
	 */
	private static function load_ownership( &$rows ) {

		if ( ADBC_VERSION_TYPE === 'PREMIUM' ) {
			ADBC_Scan_Results::instance()->load_scan_results_to_items_rows( $rows, 'posts_meta' );
		} else {
			ADBC_Common_Model::load_scan_results_to_items_for_free_version( $rows );
		}

		ADBC_Hardcoded_Items::instance()->load_hardcoded_scan_results_to_items_rows( $rows, 'posts_meta' );
	}

	/**
	 * Get the query for post IDs referenced by metadata whose posts are missing.
	 *
	 * @param string $prefix The table prefix for the site.
	 * @return string The SQL query for the missing post IDs.
	 */
	private static function missing_owners( $prefix ) {

		// Check each distinct post ID once using the post_id index.
		return "SELECT owners.post_id
				FROM (SELECT DISTINCT post_id FROM {$prefix}postmeta) owners
				LEFT JOIN {$prefix}posts posts ON posts.ID = owners.post_id
				WHERE posts.ID IS NULL";
	}

	/**
	 * Get the General Cleanup handler that identifies duplicated post meta.
	 *
	 * @return ADBC_Cleanup_Duplicated_Postmeta_Handler The duplicated post meta handler.
	 */
	private static function duplicate_handler() {

		if ( ! ADBC_Cleanup_Type_Registry::handler( 'duplicated_postmeta' ) ) {
			ADBC_Admin_Init::load_general_cleanup_handlers();
		}

		return ADBC_Cleanup_Type_Registry::handler( 'duplicated_postmeta' );
	}

	/**
	 * Prepare metadata IDs for use in a SQL IN clause.
	 *
	 * @param int[]|string[] $ids The metadata IDs.
	 * @return string The comma-separated IDs.
	 * @throws UnexpectedValueException If an ID is invalid.
	 */
	private static function id_list( $ids ) {

		// Keep BIGINT IDs as strings so IDs above PHP_INT_MAX retain their precision.
		foreach ( $ids as $id ) {
			if ( ! preg_match( '/^[0-9]{1,20}$/D', (string) $id ) ) {
				throw new UnexpectedValueException( 'Invalid post metadata ID.' );
			}
		}

		return implode( ',', $ids );
	}

	/**
	 * Get the SQL condition for including or excluding duplicated post meta.
	 *
	 * @param int|string $site_id The site ID.
	 * @param bool       $want_duplicates Whether to include duplicates.
	 * @param int        $id_budget The number of IDs that can still be stored in PHP for this request.
	 * @return string The SQL condition for the duplicate filter.
	 */
	private static function duplicate_filter( $site_id, $want_duplicates, &$id_budget ) {

		$handler = self::duplicate_handler();
		$operator = $want_duplicates ? 'IN' : 'NOT IN';
		$ids = [];

		ADBC_Sites::instance()->switch_to_blog_id( $site_id );
		try {
			foreach ( $handler->duplicate_pair_ranges() as $pairs ) {
				$limit = $id_budget - count( $ids ) + 1;
				$batch = self::rows( "SELECT victim_id FROM ($pairs) duplicates LIMIT $limit" );

				// Use a subquery when the IDs exceed the request limit.
				if ( count( $batch ) === $limit ) {
					return " AND main.meta_id $operator ({$handler->duplicate_ids_sql()})";
				}

				foreach ( $batch as $row ) {
					$ids[] = $row->victim_id;
				}
			}
		} finally {
			ADBC_Sites::instance()->restore_blog();
		}

		// Reuse these IDs for both the totals and the requested page.
		$id_budget -= count( $ids );
		if ( ! $ids ) {
			return $want_duplicates ? ' AND 1=0' : '';
		}

		return " AND main.meta_id $operator (" . self::id_list( $ids ) . ')';
	}

	/**
	 * Get the FROM and WHERE clauses for the post meta list on one site.
	 *
	 * @param array $site The site details, including its ID and table prefix.
	 * @param array $filters Output of sanitize_filters().
	 * @param int   $id_budget The remaining limit for duplicate IDs stored in PHP.
	 * @return string The SQL clauses shared by the totals and list queries.
	 */
	private static function list_source( $site, $filters, &$id_budget ) {

		global $wpdb;

		$prefix = $site['prefix'];
		$sql = "FROM {$prefix}postmeta main WHERE 1=1";

		if ( 'all' !== $filters['unused'] ) {
			$operator = 'yes' === $filters['unused'] ? 'IN' : 'NOT IN';
			$sql .= " AND main.post_id $operator (" . self::missing_owners( $prefix ) . ')';
		}

		if ( $filters['size'] > 0 ) {
			$bytes = ADBC_Common_Utils::convert_size_to_bytes( $filters['size'], $filters['size_unit'] );
			$sql .= $wpdb->prepare( ' AND OCTET_LENGTH(main.meta_value) >= %d', $bytes );
		}

		if ( '' !== $filters['search_for'] ) {
			$needle = '%' . $wpdb->esc_like( $filters['search_for'] ) . '%';
			$columns = [
				'name' => 'main.meta_key',
				'value' => 'main.meta_value',
			];

			if ( 'all' === $filters['search_in'] ) {
				$sql .= $wpdb->prepare( ' AND (main.meta_key LIKE %s OR main.meta_value LIKE %s)', $needle, $needle );
			} elseif ( isset( $columns[ $filters['search_in'] ] ) ) {
				$sql .= $wpdb->prepare( ' AND ' . $columns[ $filters['search_in'] ] . ' LIKE %s', $needle );
			}
		}

		if ( 'all' !== $filters['duplicated'] ) {
			$sql .= self::duplicate_filter( $site['id'], 'yes' === $filters['duplicated'], $id_budget );
		}

		return $sql;
	}

	/**
	 * Get batches of distinct meta keys and their row counts for a site.
	 *
	 * @param string     $source The FROM and WHERE clauses for matching post meta.
	 * @param int|string $site_id The site ID.
	 * @return Generator Batches of meta keys and their counts.
	 */
	private static function key_groups( $source, $site_id ) {

		global $wpdb;

		$after = '';
		$limit = self::KEY_BATCH;
		$site_id = (int) $site_id;

		while ( true ) {
			// Keep case and trailing spaces distinct for the ownership lookup.
			$rows = self::rows(
				"SELECT $site_id AS site_id, main.meta_key AS name, HEX(main.meta_key) AS key_bytes, COUNT(*) AS quantity
				 $source $after
				 GROUP BY main.meta_key, BINARY main.meta_key
				 ORDER BY main.meta_key, BINARY main.meta_key
				 LIMIT $limit"
			);

			if ( ! $rows ) {
				return;
			}

			yield $rows;

			if ( count( $rows ) < $limit ) {
				return;
			}

			// Resume after the last key, using its exact bytes to break collation ties.
			$last = end( $rows );
			$after = $wpdb->prepare(
				' AND main.meta_key >= %s AND (main.meta_key > %s OR BINARY main.meta_key > UNHEX(%s))',
				$last->name,
				$last->name,
				$last->key_bytes
			);
		}
	}

	/**
	 * Get the SQL condition for including or excluding a set of meta keys.
	 *
	 * @param array $keys The meta keys as hex strings or null for a NULL key.
	 * @param bool  $exclude Whether to exclude the given keys.
	 * @return string The SQL condition for the ownership filter.
	 */
	private static function key_filter( $keys, $exclude ) {

		global $wpdb;

		$has_null = in_array( null, $keys, true );
		$parts = $has_null ? [ 'main.meta_key IS NULL' ] : [];
		$literals = [];

		foreach ( $keys as $hex ) {
			if ( null !== $hex ) {
				$literals[] = $wpdb->prepare( 'UNHEX(%s)', $hex );
			}
		}

		if ( $literals ) {
			$parts[] = '(main.meta_key IS NOT NULL AND BINARY main.meta_key IN (' . implode( ',', $literals ) . '))';
		}

		return ' AND ' . ( $exclude ? 'NOT ' : '' ) . '(' . implode( ' OR ', $parts ) . ')';
	}

	/**
	 * Count post meta for the site and prepare its ownership filter.
	 *
	 * @param string            $source The FROM and WHERE clauses for matching post meta.
	 * @param int               $site_id The site ID.
	 * @param array             $filters Output of sanitize_filters().
	 * @param ADBC_Scan_Counter $counter The counter for category, plugin, and theme totals.
	 * @return array The list query clauses, filtered total, and whether to filter ownership in PHP.
	 */
	private static function summarize_site( $source, $site_id, $filters, $counter ) {

		$allowed = $rejected = [];
		$total = 0;
		$filter_owner = 'all' !== $filters['belongs_to'] || $filters['belongs_to_plugin_slug']
			|| $filters['belongs_to_theme_slug'] || $filters['show_manual_corrections_only'];

		foreach ( self::key_groups( $source, $site_id ) as $groups ) {
			self::load_ownership( $groups );

			foreach ( $groups as $group ) {
				$n = (int) $group->quantity;

				// Count every row in the group before applying the selected ownership filter.
				$counter->refresh_categorization_count( $group->belongs_to, $n );

				if ( ! $filter_owner ) {
					$total += $n;
				} elseif ( ADBC_Common_Model::is_item_satisfies_belongs_to( $filters, $group->belongs_to ) ) {
					$total += $n;
					if ( count( $allowed ) <= self::MAX_FILTER_KEYS ) {
						$allowed[] = $group->key_bytes;
					}
				} elseif ( count( $rejected ) <= self::MAX_FILTER_KEYS ) {
					$rejected[] = $group->key_bytes;
				}
			}
		}

		// Use the shorter list of keys to include or exclude. Check ownership in PHP when both lists are too large.
		$filter_in_php = false;
		if ( $total && $rejected ) {
			$exclude = count( $rejected ) < count( $allowed );
			$keys = $exclude ? $rejected : $allowed;
			$filter_in_php = count( $keys ) > self::MAX_FILTER_KEYS;
			if ( ! $filter_in_php ) {
				$source .= self::key_filter( $keys, $exclude );
			}
		}

		return [
			'sql' => $source,
			'total' => $total,
			'filter_in_php' => $filter_in_php,
		];
	}

	/**
	 * Get the ordered post meta IDs for the requested page.
	 *
	 * @param array $sources The list query details indexed by site ID.
	 * @param array $filters Output of sanitize_filters().
	 * @param int   $offset The number of matching rows to skip.
	 * @param int   $limit The maximum number of IDs to return.
	 * @param bool  $normalize_names Whether to use a common collation for meta keys across sites.
	 * @return object[] The site IDs and post meta IDs in display order.
	 */
	private static function ordered_ids( $sources, $filters, $offset, $limit, $normalize_names ) {

		global $wpdb;

		$check_owners = in_array( true, array_column( $sources, 'filter_in_php' ), true );
		$collation = preg_match( '/^utf8mb4_[a-z0-9_]+$/D', (string) $wpdb->collate ) ? $wpdb->collate : 'utf8mb4_unicode_ci';
		$name = $normalize_names ? "CONVERT(main.meta_key USING utf8mb4) COLLATE $collation" : 'main.meta_key';
		$sorts = [
			'meta_key' => $name,
			'post_id' => 'main.post_id',
			'size' => 'OCTET_LENGTH(main.meta_value)',
		];
		$sort = $sorts[ $filters['sort_by'] ] ?? '';
		$direction = 'DESC' === $filters['sort_order'] ? 'DESC' : 'ASC';

		// Include the site ID and metadata ID to order ties consistently across pages.
		$order = $sort ? "sort_value $direction, site_id ASC, meta_id $direction" : 'site_id ASC, meta_id ASC';
		$local_order = $sort ? "sort_value $direction, main.meta_id $direction" : 'main.meta_id ASC';
		$columns = $sort ? ", $sort AS sort_value" : '';
		if ( $check_owners ) {
			$columns .= ", $name AS name";
		}

		// When filtering ownership in PHP, apply the requested offset after the ownership check.
		$skip = $check_owners ? 0 : $offset;
		$take = $check_owners ? self::KEY_BATCH : $limit;
		$wanted = [];
		$single = 1 === count( $sources );

		do {
			$branches = [];
			$bounds = $single ? "LIMIT $take OFFSET $skip" : 'LIMIT ' . ( $skip + $take );
			foreach ( $sources as $site_id => $site ) {
				$branches[] = "SELECT main.meta_id, $site_id AS site_id $columns {$site['sql']} ORDER BY $local_order $bounds";
			}

			if ( $single ) {
				$sql = $branches[0];
			} else {
				$sql = 'SELECT * FROM ((' . implode( ') UNION ALL (', $branches ) . ")) candidates ORDER BY $order LIMIT $take OFFSET $skip";
			}

			$rows = self::rows( $sql );
			if ( ! $check_owners ) {
				return $rows;
			}

			self::load_ownership( $rows );
			foreach ( $rows as $row ) {
				if ( $sources[ $row->site_id ]['filter_in_php'] && ! ADBC_Common_Model::is_item_satisfies_belongs_to( $filters, $row->belongs_to ) ) {
					continue;
				}
				if ( $offset > 0 ) {
					--$offset;
				} else {
					$wanted[] = $row;
					if ( count( $wanted ) === $limit ) {
						return $wanted;
					}
				}
			}

			$skip += $take;
		} while ( count( $rows ) === $take );

		return $wanted;
	}

	/**
	 * Get the post meta IDs for the requested page across the selected sites.
	 *
	 * @param array $sources The list query details indexed by site ID.
	 * @param array $filters Output of sanitize_filters().
	 * @param int   $offset The number of matching rows to skip.
	 * @param int   $limit The maximum number of IDs to return.
	 * @return object[] The site IDs and post meta IDs in display order.
	 */
	private static function page_ids( $sources, $filters, $offset, $limit ) {

		if ( ! $sources ) {
			return [];
		}

		if ( in_array( $filters['sort_by'], [ 'post_id', 'size', 'meta_key' ], true ) ) {
			$text_sort = 'meta_key' === $filters['sort_by'] || in_array( true, array_column( $sources, 'filter_in_php' ), true );
			$normalize = $text_sort && count( $sources ) > 1 && ! ADBC_Database::is_collaction_unified( 'postmeta', false, $filters['site_id'] );
			return self::ordered_ids( $sources, $filters, $offset, $limit, $normalize );
		}

		// When sorting by site, use the per-site totals to skip sites outside the requested page.
		if ( 'site_id' === $filters['sort_by'] && 'DESC' === $filters['sort_order'] ) {
			krsort( $sources, SORT_NUMERIC );
		} else {
			ksort( $sources, SORT_NUMERIC );
		}

		$rows = [];
		foreach ( $sources as $site_id => $site ) {
			if ( $offset >= $site['total'] ) {
				$offset -= $site['total'];
				continue;
			}
			$rows = array_merge( $rows, self::ordered_ids( [ $site_id => $site ], $filters, $offset, $limit - count( $rows ), false ) );
			$offset = 0;
			if ( count( $rows ) === $limit ) {
				break;
			}
		}

		return $rows;
	}

	/**
	 * Load the details and value previews for the post meta IDs on the page.
	 *
	 * @param object[] $ids The site IDs and post meta IDs in display order.
	 * @param array    $sources The list query details indexed by site ID.
	 * @return array The post meta items to display.
	 */
	private static function page_items( $ids, $sources ) {

		$by_site = $details = $items = [];
		foreach ( $ids as $row ) {
			$by_site[ $row->site_id ][] = $row->meta_id;
		}

		$length = self::TRUNCATE_LENGTH;
		foreach ( $by_site as $site_id => $site_ids ) {
			$table = $sources[ $site_id ]['table'];
			$list = self::id_list( $site_ids );
			$rows = self::rows(
				"SELECT $site_id AS site_id, meta_id, post_id, meta_key AS name,
				        SUBSTRING(meta_value, 1, $length) AS value, OCTET_LENGTH(meta_value) AS size
				 FROM $table
				 WHERE meta_id IN ($list)"
			);

			self::load_ownership( $rows );

			foreach ( $rows as $row ) {
				$details[ $site_id ][ $row->meta_id ] = [
					'composite_id' => [
						'items_type' => 'posts_meta',
						'site_id' => (int) $site_id,
						'id' => (int) $row->meta_id,
						'name' => $row->name,
					],
					'id' => $row->meta_id,
					'name' => $row->name,
					'meta_key' => $row->name,
					'value' => $row->value,
					'size' => $row->size,
					'post_id' => $row->post_id,
					'site_id' => (string) $site_id,
					'belongs_to' => $row->belongs_to,
					'known_plugins' => $row->known_plugins,
					'known_themes' => $row->known_themes,
				];
			}
		}

		// Restore the page order after fetching the details by site.
		foreach ( $ids as $row ) {
			if ( isset( $details[ $row->site_id ][ $row->meta_id ] ) ) {
				$items[] = $details[ $row->site_id ][ $row->meta_id ];
			}
		}

		return $items;
	}

	/**
	 * Get the posts meta list for the endpoint.
	 *
	 * @param array $filters Output of sanitize_filters().
	 * @return WP_REST_Response The requested page, its total, and the category, plugin, and theme counts.
	 */
	public static function get_posts_meta_list( $filters ) {

		// The optional REST search parameter is null when the caller omits it.
		$filters['search_for'] = $filters['search_for'] ?? '';
		$counter = new ADBC_Scan_Counter();
		$id_budget = self::MAX_DUPLICATE_IDS;
		$total = 0;
		$sources = [];

		// Count rows by meta key before fetching the details for the requested page.
		foreach ( ADBC_Sites::instance()->get_sites_list( $filters['site_id'] ) as $site ) {
			$sql = self::list_source( $site, $filters, $id_budget );
			$summary = self::summarize_site( $sql, (int) $site['id'], $filters, $counter );
			if ( $summary['total'] ) {
				$summary['table'] = $site['prefix'] . 'postmeta';
				$sources[ (int) $site['id'] ] = $summary;
				$total += $summary['total'];
			}
		}

		// Return the last available page when the requested page is out of range.
		$limit = (int) $filters['items_per_page'];
		$page = min( $filters['current_page'], max( 1, (int) ceil( $total / $limit ) ) );
		$ids = self::page_ids( $sources, $filters, ( $page - 1 ) * $limit, $limit );
		$items = self::page_items( $ids, $sources );

		if ( ADBC_VERSION_TYPE === 'PREMIUM' ) {
			ADBC_Dictionary::add_missing_addons_names_from_dictionary( $items, $counter, 'posts_meta' );
		}

		return ADBC_Rest::success( '', [
			'items' => $items,
			'total_items' => $total,
			'real_current_page' => $page,
			'categorization_count' => $counter->get_categorization_count(),
			'plugins_count' => $counter->get_plugins_count(),
			'themes_count' => $counter->get_themes_count(),
		] );
	}

	/**
	 * Count posts meta with a value of at least 150 KiB across all sites.
	 *
	 * @return int The total count of large post meta values.
	 */
	public static function count_big_posts_meta() {

		$total = 0;
		$bytes = self::BIG_POSTMETA_THRESHOLD_WARNING;

		foreach ( ADBC_Sites::instance()->get_sites_list() as $site ) {
			$total += (int) self::rows(
				"SELECT COUNT(*) AS n
				 FROM {$site['prefix']}postmeta
				 WHERE OCTET_LENGTH(meta_value) >= $bytes"
			)[0]->n;
		}

		return $total;
	}

	/**
	 * Count large post meta values for one dashboard request.
	 *
	 * @param string $cursor 'start' for the first request or the cursor returned by the previous request.
	 * @return array The count for this request and the next cursor. The cursor is null when the count is complete.
	 * @throws InvalidArgumentException If the cursor format is invalid.
	 */
	public static function count_big_posts_meta_batch( $cursor ) {

		$position = [];
		if ( 'start' !== $cursor && ( ! is_string( $cursor ) || ! preg_match( '/^([0-9]{1,20})(?::([0-9]{1,20}):([0-9]{1,20}))?$/D', $cursor, $position ) ) ) {
			throw new InvalidArgumentException( 'Invalid post meta count cursor.' );
		}

		$prefixes = array_flip( ADBC_Sites::instance()->get_all_prefixes() );
		ksort( $prefixes, SORT_NUMERIC );

		// Check the time between batches and let the browser resume the count when needed.
		$deadline = microtime( true ) + 2;
		$count = 0;
		$finished_site = false;
		$threshold = self::BIG_POSTMETA_THRESHOLD_WARNING;
		$batch_size = 1024;

		foreach ( $prefixes as $site_id => $prefix ) {
			if ( $site_id < ( $position[1] ?? 0 ) ) {
				continue;
			}

			if ( $finished_site && microtime( true ) >= $deadline ) {
				return [ 'count' => $count, 'next' => (string) $site_id ];
			}

			$table = $prefix . 'postmeta';
			$resuming = isset( $position[3] ) && (string) $site_id === $position[1];
			$last = $resuming ? $position[2] : null;

			// Keep the initial maximum ID for this site so later inserts cannot extend the scan.
			$upper = $resuming ? $position[3] : self::rows( "SELECT MAX(meta_id) AS id FROM $table" )[0]->id;

			while ( null !== $upper ) {
				$after = null === $last ? '' : " AND meta_id > $last";
				$row = self::rows(
					"SELECT MAX(meta_id) AS last_id, COUNT(*) AS seen, SUM(is_large) AS quantity
					 FROM (
						SELECT meta_id, OCTET_LENGTH(meta_value) >= $threshold AS is_large
						FROM $table
						WHERE meta_id <= $upper $after
						ORDER BY meta_id
						LIMIT $batch_size
					 ) batch"
				)[0];

				$count += (int) $row->quantity;
				$last = $row->last_id;

				if ( (int) $row->seen < $batch_size || (string) $last === (string) $upper ) {
					break;
				}

				if ( microtime( true ) >= $deadline ) {
					return [ 'count' => $count, 'next' => "$site_id:$last:$upper" ];
				}
			}

			$finished_site = true;
		}

		return [ 'count' => $count, 'next' => null ];
	}

	/**
	 * Count the total number of duplicated posts meta across all sites.
	 *
	 * @return int The number of duplicate rows, excluding the oldest row for each match.
	 */
	public static function count_duplicated_posts_meta() {

		$handler = self::duplicate_handler();
		$total = 0;

		foreach ( ADBC_Sites::instance()->get_sites_list() as $site ) {
			ADBC_Sites::instance()->switch_to_blog_id( $site['id'] );
			try {
				foreach ( $handler->duplicate_pair_ranges() as $pairs ) {
					$total += (int) self::rows( "SELECT COUNT(*) AS n FROM ($pairs) duplicates" )[0]->n;
				}
			} finally {
				ADBC_Sites::instance()->restore_blog();
			}
		}

		return $total;
	}

	/**
	 * Count the total number of posts meta linked to missing posts.
	 *
	 * @return int The total count of unused posts meta across all sites.
	 */
	public static function count_unused_posts_meta() {

		$total = 0;

		foreach ( ADBC_Sites::instance()->get_sites_list() as $site ) {
			$prefix = $site['prefix'];
			$owners = self::missing_owners( $prefix );
			$total += (int) self::rows(
				"SELECT COUNT(*) AS n
				 FROM {$prefix}postmeta
				 WHERE post_id IN ($owners)"
			)[0]->n;
		}

		return $total;
	}

	/**
	 * Count the total number of posts meta that are not scanned.
	 *
	 * @return int The total count of unscanned posts meta across all sites.
	 */
	public static function count_total_not_scanned_posts_meta() {

		$total = 0;

		foreach ( ADBC_Sites::instance()->get_sites_list() as $site ) {
			foreach ( self::key_groups( "FROM {$site['prefix']}postmeta main WHERE 1=1", $site['id'] ) as $groups ) {
				$names = array_column( $groups, 'name' );

				if ( ADBC_VERSION_TYPE === 'PREMIUM' ) {
					ADBC_Scan_Utils::count_not_scanned_items_in_list( 'posts_meta', $names );
				} else {
					ADBC_Common_Model::count_not_scanned_items_in_list_for_free( 'posts_meta', $names );
				}

				// The scan helpers remove known keys and preserve the indexes of unscanned keys.
				foreach ( array_keys( $names ) as $index ) {
					$total += (int) $groups[ $index ]->quantity;
				}
			}
		}

		return $total;
	}

	/**
	 * Get post meta keys for a specific site.
	 * 
	 * @param string $site_prefix Site prefix.
	 * @param int $limit Limit.
	 * @param int $offset Offset.
	 * @param boolean $keyed wether or not to key the array by names
	 * 
	 * @return array Post meta keys.
	 */
	public static function get_posts_meta_names( $site_prefix, $limit, $offset, $keyed = true ) {

		global $wpdb;
		$table = $site_prefix . 'postmeta'; // $site_prefix is safe to use here as it is validated in the calling function.

		$query = $wpdb->prepare(
			"SELECT meta_key FROM `$table` 
			 LIMIT %d OFFSET %d",
			absint( $limit ),
			absint( $offset )
		);

		$posts_meta_names = $wpdb->get_col( $query );

		if ( $keyed )
			return array_fill_keys( $posts_meta_names, true );
		else
			return $posts_meta_names;

	}

	/**
	 * Get post meta keys from their ids in a specific site prefix.
	 * 
	 * @param string $site_prefix Site prefix of the post meta.
	 * @param array $posts_meta_ids Post meta ids to get their keys.
	 * 
	 * @return array Associative post meta keys.
	 */
	public static function get_posts_meta_names_from_ids( $site_prefix, $posts_meta_ids ) {

		global $wpdb;
		$table = $site_prefix . 'postmeta'; // $site_prefix is safe to use here as it is validated in the calling function.

		if ( empty( $posts_meta_ids ) )
			return [];

		$in_placeholders = implode( ',', array_fill( 0, count( $posts_meta_ids ), '%d' ) );

		$query = $wpdb->prepare(
			"SELECT DISTINCT meta_key
			 FROM `$table`
			 WHERE meta_id IN ($in_placeholders)",
			...$posts_meta_ids
		);

		$posts_meta_names = $wpdb->get_col( $query );

		// transform the posts_meta names array to associative array with the option name as key and true as value
		$posts_meta_names = array_fill_keys( $posts_meta_names, true );

		return $posts_meta_names;

	}

	/**
	 * Delete grouped posts meta. Posts meta are grouped by site ID as key.
	 *
	 * @param array $grouped_selected Grouped selected posts meta to delete.
	 *
	 * @return array An array of posts meta names that were not processed (not deleted).
	 */
	public static function delete_posts_meta( $grouped_selected ) {
		return ADBC_Change_Log::run( 'delete_posts_meta', [ 'items_type' => 'posts_meta', 'selected' => $grouped_selected ], function () use ($grouped_selected) {

			$cleanup_method = ADBC_Settings::instance()->get_setting( 'sql_or_native_cleanup_method' );

			if ( $cleanup_method === 'native' ) {
				return self::delete_posts_meta_native( $grouped_selected );
			}

			return self::delete_posts_meta_sql( $grouped_selected );

		}, [ 'failures' => true ] );
	}

	/**
	 * Deletes posts meta using WordPress native delete logic (current logic, unchanged).
	 *
	 * @param array $grouped_selected
	 * @return array Not processed posts meta names.
	 */
	protected static function delete_posts_meta_native( $grouped_selected ) {

		global $wpdb;

		$not_processed = [];

		foreach ( $grouped_selected as $site_id => $group ) {

			ADBC_Sites::instance()->switch_to_blog_id( $site_id );

			foreach ( $group as $selected ) {

				// try deleting using standard wordpress function
				$success = delete_metadata_by_mid( 'post', $selected['id'] );

				// try deleting using direct sql by meta id to be sure there's no problem in the name
				if ( ! $success )
					$success = $wpdb->delete( $wpdb->postmeta, array( 'meta_id' => $selected['id'] ) );

				if ( ! $success )
					$not_processed[] = $selected['name'];

			}

			ADBC_Sites::instance()->restore_blog();

		}

		return $not_processed;

	}

	/**
	 * Deletes posts meta using direct SQL (bulk delete by meta_id) for each site.
	 *
	 * @param array $grouped_selected
	 * @return array Not processed posts meta names.
	 */
	protected static function delete_posts_meta_sql( $grouped_selected ) {

		global $wpdb;

		$not_processed = [];

		foreach ( $grouped_selected as $site_id => $group ) {

			$ids = [];
			foreach ( $group as $selected )
				$ids[] = $selected['id'];

			ADBC_Sites::instance()->switch_to_blog_id( $site_id );

			$placeholders = implode( ',', array_fill( 0, count( $ids ), '%d' ) );

			// Bulk delete.
			$sql = "DELETE FROM {$wpdb->postmeta} WHERE meta_id IN ($placeholders)";
			$sql = $wpdb->prepare( $sql, ...$ids );
			ADBC_Change_Log::query( $sql );

			// Identify any remaining rows (not processed) deterministically (get names directly).
			$check_sql = "SELECT meta_key FROM {$wpdb->postmeta} WHERE meta_id IN ($placeholders)";
			$check_sql = $wpdb->prepare( $check_sql, ...$ids );

			$remaining_keys = $wpdb->get_col( $check_sql );

			if ( ! empty( $remaining_keys ) ) {
				foreach ( $remaining_keys as $meta_key ) {
					$not_processed[] = $meta_key;
				}
			}

			ADBC_Sites::instance()->restore_blog();

		}

		return $not_processed;

	}

	/**
	 * Get posts meta names that still exist anywhere across the network from a provided list.
	 *
	 * @param array $posts_meta_names List of meta_key names to check for existence.
	 *
	 * @return array Existing names, or all requested names if the lookup cannot be completed.
	 */
	public static function get_posts_meta_names_that_exists_from_list( $posts_meta_names ) {

		global $wpdb;

		if ( empty( $posts_meta_names ) || ! is_array( $posts_meta_names ) )
			return [];

		$existing_names = [];
		$sites = ADBC_Sites::instance()->get_sites_list();
		if ( empty( $sites ) )
			return array_values( array_unique( $posts_meta_names ) );

		$in_placeholders = implode( ',', array_fill( 0, count( $posts_meta_names ), '%s' ) );

		foreach ( $sites as $site ) {
			$table = $site['prefix'] . 'postmeta';
			// Compare using the table's collation, but keep distinct spellings in the results.
			$sql = $wpdb->prepare(
				"SELECT DISTINCT meta_key, CAST(meta_key AS BINARY)
				 FROM `{$table}`
				 WHERE meta_key IN ( {$in_placeholders} )",
				...$posts_meta_names
			);
			if ( false === $wpdb->query( $sql ) ) {
				// A failed lookup must not remove potentially valid scan classifications.
				return array_values( array_unique( $posts_meta_names ) );
			}
			foreach ( $wpdb->get_col() as $name ) {
				$existing_names[ $name ] = $name;
			}
		}

		return array_values( $existing_names );
	}

	/**
	 * Get total posts meta count across all sites.
	 * 
	 * @return int Total posts meta count.
	 */
	public static function get_total_posts_meta_count() {

		global $wpdb;
		$total_posts_meta = 0;

		$sites = ADBC_Sites::instance()->get_sites_list();

		foreach ( $sites as $site ) {

			$table = $site['prefix'] . "postmeta";

			$count = (int) $wpdb->get_var( "SELECT COUNT(*)	FROM `$table`" );

			$total_posts_meta += $count;

		}

		return $total_posts_meta;

	}

}
