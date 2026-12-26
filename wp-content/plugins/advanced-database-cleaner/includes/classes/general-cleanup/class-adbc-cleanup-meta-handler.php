<?php

// Exit if accessed directly.
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Class ADBC_Cleanup_Meta_Handler
 *
 * This class provides shared preview and batch deletion methods for unused metadata and oEmbed caches.
 */
abstract class ADBC_Cleanup_Meta_Handler extends ADBC_Abstract_Cleanup_Handler {

	private const DELETE_BATCH = 256;

	abstract protected function meta_type();

	protected function table() {

		global $wpdb;

		return $wpdb->{$this->table_suffix()};
	}

	protected function table_suffix() {

		return $this->meta_type() . 'meta';
	}

	protected function pk() {

		return 'user' === $this->meta_type() ? 'umeta_id' : 'meta_id';
	}

	protected function parent_column() {

		return $this->meta_type() . '_id';
	}

	protected function name_column() {

		return 'meta_key';
	}

	protected function value_column() {

		return 'meta_value';
	}

	protected function is_all_sites_sortable() {

		return true;
	}

	protected function sortable_columns() {

		return [ $this->pk(), 'meta_key', 'meta_value', 'size', 'site_id' ];
	}

	/**
	 * Order preview rows by the requested column, then use site and metadata IDs to break ties.
	 *
	 * @param string $column The validated column, or an empty string to use the default order.
	 * @param string $direction The validated sort direction.
	 * @return string The SQL ORDER BY clause.
	 */
	protected function list_order_by( $column, $direction ) {

		$order = $column ? [ "$column $direction" ] : [];

		if ( 'site_id' !== $column ) {
			$order[] = 'site_id ASC';
		}

		if ( $this->pk() !== $column ) {
			$order[] = $this->pk() . ' ASC';
		}

		return 'ORDER BY ' . implode( ', ', $order );
	}

	protected function delete_helper() {

		return function ( $id ) {
			return delete_metadata_by_mid( $this->meta_type(), $id );
		};
	}

	/**
	 * Get the SQL clauses for selecting candidate metadata IDs.
	 * Subclasses may choose a different index for ID-only queries.
	 *
	 * @return string The SQL clauses for selecting metadata IDs.
	 */
	protected function candidate_rows() {

		return parent::matching_rows();
	}

	protected function matching_rows() {

		return $this->candidate_rows();
	}

	/**
	 * Build the DELETE query for selected metadata rows.
	 *
	 * @param array $rows The candidate metadata IDs and parent IDs.
	 * @return string The DELETE query that rechecks the cleanup condition.
	 */
	private function guarded_delete_sql( $rows ) {

		$ids = implode( ',', array_map( [ self::class, 'metadata_id' ], array_column( $rows, 'mid' ) ) );
		$owners = implode( ',', array_unique( array_map( [ self::class, 'metadata_id' ], array_column( $rows, 'owner' ) ) ) );

		return "DELETE main FROM {$this->table()} main FORCE INDEX (PRIMARY) {$this->extra_joins()}
			WHERE main.{$this->pk()} IN ($ids) AND main.{$this->parent_column()} IN ($owners) AND {$this->base_where()}";
	}

	/**
	 * Delete a batch of matching metadata rows and invalidate their cached values.
	 *
	 * @param array $rows The candidate metadata IDs and parent IDs.
	 * @param bool  $native Whether to use the WordPress deletion method.
	 * @return int The number of rows deleted.
	 */
	private function delete_rows( $rows, $native ) {

		if ( ! $rows ) {
			return 0;
		}

		if ( $native ) {
			$deleted = 0;
			foreach ( $rows as $row ) {
				$deleted += $this->delete_guarded_metadata_by_mid(
					$this->meta_type(),
					self::metadata_id( $row['mid'] ),
					$this->guarded_delete_sql( [ $row ] )
				);
			}

			return $deleted;
		}

		$deleted = ADBC_Change_Log::query( $this->guarded_delete_sql( $rows ) );
		if ( 0 !== $deleted ) {
			foreach ( array_unique( array_column( $rows, 'owner' ) ) as $owner ) {
				wp_cache_delete( $owner, $this->meta_type() . '_meta' );
			}
		}

		if ( false === $deleted ) {
			throw new RuntimeException( 'Could not delete cleanup metadata.' );
		}

		return (int) $deleted;
	}

	/**
	 * Fetch only the metadata and parent IDs needed for a cleanup batch.
	 *
	 * @param string $conditions The additional SQL filters, order, and limit for this batch.
	 * @return array The candidate metadata IDs and parent IDs.
	 * @throws RuntimeException If the selection query fails.
	 */
	private function candidates( $conditions ) {

		global $wpdb;

		$rows = $wpdb->get_results(
			"SELECT main.{$this->pk()} AS mid, main.{$this->parent_column()} AS owner
			 {$this->candidate_rows()} $conditions",
			ARRAY_A
		);

		if ( $wpdb->last_error ) {
			throw new RuntimeException( 'Could not select cleanup metadata.' );
		}

		return $rows;
	}

	/**
	 * Delete the selected metadata that still matches the cleanup conditions.
	 *
	 * @param array $items The selected items with their site and metadata IDs.
	 * @param bool  $native Whether to use the WordPress deletion method.
	 * @return int The number of rows deleted.
	 */
	private function delete_selected( $items, $native ) {

		$by_site = [];
		foreach ( $items as $item ) {
			$by_site[ $item['site_id'] ][] = self::metadata_id( $item['id'] );
		}

		$deleted = 0;
		foreach ( $by_site as $site_id => $ids ) {
			ADBC_Sites::instance()->switch_to_blog_id( $site_id );
			try {
				foreach ( array_chunk( array_unique( $ids ), self::DELETE_BATCH ) as $chunk ) {
					$ids_sql = implode( ',', $chunk );
					$rows = $this->candidates( "AND main.{$this->pk()} IN ($ids_sql)" );
					$deleted += $this->delete_rows( $rows, $native );
				}
			} finally {
				ADBC_Sites::instance()->restore_blog();
			}
		}

		return $deleted;
	}

	protected function delete_sql( $items ) {

		return $this->delete_selected( $items, false );
	}

	protected function delete_native( $items ) {

		return $this->delete_selected( $items, true );
	}

	/**
	 * Build the SQL condition and order for the next batch.
	 *
	 * @param array $cursor The position of the previous batch.
	 * @return string The optional cursor condition and SQL ORDER BY clause.
	 */
	protected function purge_order( $cursor ) {

		$pk = $this->pk();
		$after = isset( $cursor['mid'] ) ? "AND main.$pk > " . self::metadata_id( $cursor['mid'] ) : '';
		return "$after ORDER BY main.$pk";
	}

	/**
	 * Purge one page of eligible metadata on the current site.
	 *
	 * @param array $cursor The position of the previous batch, or an empty array to start.
	 * @param int   $limit The maximum number of rows to process.
	 * @param bool  $native Whether to use the WordPress deletion method.
	 * @return array The processed and deleted counts, and the next cursor.
	 */
	private function purge_page( $cursor, $limit, $native ) {

		global $wpdb;

		// Keep the original maximum ID for each run so later inserts cannot extend it.
		$maximum = $cursor['maximum'] ?? null;
		if ( null === $maximum ) {
			$maximum = $wpdb->get_var( "SELECT MAX({$this->pk()}) FROM {$this->table()}" );
			if ( $wpdb->last_error ) {
				throw new RuntimeException( 'Could not inspect cleanup metadata.' );
			}
		}

		$rows = [];
		if ( null !== $maximum ) {
			$maximum = self::metadata_id( $maximum );
			$rows = $this->candidates( "AND main.{$this->pk()} <= $maximum {$this->purge_order( $cursor )} LIMIT $limit" );
		}

		$next = count( $rows ) === $limit ? [ 'maximum' => $maximum ] + end( $rows ) : null;

		return [
			'processed' => count( $rows ),
			'deleted' => $this->delete_rows( $rows, $native ),
			'cursor' => $next,
		];
	}

	/**
	 * Run one cleanup batch for a background job on the given site.
	 *
	 * @param int   $site_id The site ID.
	 * @param int   $limit The requested batch size.
	 * @param array $cursor The position of the previous batch, or an empty array to start.
	 * @return array The processed and deleted counts, and the next cursor when more rows may remain.
	 */
	public function purge_batch( $site_id, $limit = 20, $cursor = [] ) {

		$limit = max( 1, min( self::DELETE_BATCH, (int) $limit ) );

		return ADBC_Change_Log::run( 'purge_items', [ 'items_type' => $this->items_type() ], function () use ( $site_id, $limit, $cursor ) {
			ADBC_Sites::instance()->switch_to_blog_id( $site_id );
			try {
				if ( ! ADBC_Tables::is_table_exists( $this->table() ) ) {
					return [ 'processed' => 0, 'deleted' => 0, 'cursor' => null ];
				}

				$native = 'native' === ADBC_Settings::instance()->get_setting( 'sql_or_native_cleanup_method' );
				return $this->purge_page( $cursor, $limit, $native );
			} finally {
				ADBC_Sites::instance()->restore_blog();
			}
		} );
	}

	/**
	 * Purge matching metadata in batches across the applicable sites.
	 *
	 * @param bool $native Whether to use the WordPress deletion method.
	 * @return int The total number of rows deleted.
	 */
	private function purge_sites( $native ) {

		$deleted = 0;

		// WordPress stores user metadata once for the entire network.
		$scope = 'user' === $this->meta_type() ? get_current_blog_id() : 'all';

		foreach ( ADBC_Sites::instance()->get_sites_list( $scope ) as $site ) {
			ADBC_Sites::instance()->switch_to_blog_id( $site['id'] );
			try {
				if ( ! ADBC_Tables::is_table_exists( $this->table() ) ) {
					continue;
				}

				$cursor = [];
				do {
					$page = $this->purge_page( $cursor, self::DELETE_BATCH, $native );
					$deleted += $page['deleted'];
					$cursor = $page['cursor'];
				} while ( null !== $cursor );
			} finally {
				ADBC_Sites::instance()->restore_blog();
			}
		}

		return $deleted;
	}

	protected function purge_sql() {

		return $this->purge_sites( false );
	}

	protected function purge_native() {

		return $this->purge_sites( true );
	}

}
