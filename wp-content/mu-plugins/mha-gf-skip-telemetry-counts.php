<?php
/**
 * Plugin Name: MHA - Skip Gravity Forms telemetry row counts
 * Description: Gravity Forms counts every row in wp_gf_entry_meta and wp_gf_entry_notes each time it builds
 *              its update-check payload (GFCommon::get_remote_post_params). On a large entry history that
 *              single query takes tens of seconds, blocking whichever request refreshes the
 *              update_plugins transient and causing 502 gateway timeouts. The counts are only
 *              usage statistics sent to gravityapi.com, so this replaces that one query with constants.
 *
 * Remove this file if Gravity Forms changes how the counts are gathered, or once the tables are small.
 */

defined( 'ABSPATH' ) || exit;

add_filter( 'query', function ( $query ) {

	// Cheap pre-check so the regex only runs for the query we care about.
	if ( false === stripos( $query, 'gf_entry_meta' ) || false === stripos( $query, 'gf_entry_notes' ) ) {
		return $query;
	}

	// Matches exactly: SELECT (SELECT count(0) FROM <meta table>) as meta, (SELECT count(0) FROM <notes table>) as notes
	$pattern = '/^\s*SELECT\s*\(\s*SELECT\s+count\(0\)\s+FROM\s+`?\w*gf_entry_meta`?\s*\)\s+as\s+meta\s*,\s*\(\s*SELECT\s+count\(0\)\s+FROM\s+`?\w*gf_entry_notes`?\s*\)\s+as\s+notes\s*$/i';

	if ( preg_match( $pattern, $query ) ) {
		return 'SELECT 0 AS meta, 0 AS notes';
	}

	return $query;
} );
