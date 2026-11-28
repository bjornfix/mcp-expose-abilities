<?php
/** Verify sibling restoration using the real WordPress database; validation site only. */
if ( ! defined( 'ABSPATH' ) || ! function_exists( 'mcp_expose_capture_translation_sibling_state' ) ) {
	throw new RuntimeException( 'WordPress and MCP Expose Abilities are required.' );
}
$admins = get_users( array( 'role' => 'administrator', 'number' => 1, 'fields' => 'ID' ) );
if ( ! $admins ) { throw new RuntimeException( 'Validation administrator required.' ); }
wp_set_current_user( (int) $admins[0] );
$ids = array();
$check = static function ( bool $ok, string $message ): void {
	if ( ! $ok ) { throw new RuntimeException( $message ); }
};
$read = static function ( int $id, array $fields ): array {
	clean_post_cache( $id );
	$post = get_post( $id );
	$result = array();
	foreach ( $fields as $field ) { $result[ $field ] = $post->{$field}; }
	return $result;
};
$cleanup = static function () use ( &$ids ): void {
	$remaining = array();
	foreach ( $ids as $id ) {
		wp_delete_post( $id, true );
		clean_post_cache( $id );
		if ( get_post( $id ) ) { $remaining[] = $id; }
	}
	$ids = array();
	if ( $remaining ) { WP_CLI::error( 'Validation fixtures still exist: ' . implode( ', ', $remaining ) ); }
};
try {
	foreach ( array( 'Source', 'Translation' ) as $label ) {
		$id = wp_insert_post( array( 'post_type' => 'post', 'post_status' => 'draft', 'post_title' => 'Sibling field validation ' . wp_generate_uuid4() . ' ' . $label, 'post_content' => '<p>Original</p>', 'post_date' => '2021-02-03 04:05:06', 'post_date_gmt' => '2021-02-03 04:05:06' ), true );
		if ( is_wp_error( $id ) ) { throw new RuntimeException( $id->get_error_message() ); }
		$ids[] = (int) $id;
	}
	list( $source, $translation ) = $ids;
	$provider = static function ( array $siblings, int $id ) use ( $source, $translation ): array {
		return $id === $source ? array( $translation ) : ( $id === $translation ? array( $source ) : $siblings );
	};
	add_filter( 'mcp_expose_translation_sibling_post_ids', $provider, 999, 2 );
	global $wpdb;
	$wpdb->update( $wpdb->posts, array( 'post_status' => 'publish', 'menu_order' => -7 ), array( 'ID' => $translation ) );
	clean_post_cache( $translation );
	$snapshot = mcp_expose_capture_translation_sibling_state( $source );
	$expected = $snapshot['posts'][ $translation ];
	$fields = array_keys( $expected );
	$unchanged = mcp_expose_restore_translation_sibling_state( $snapshot );
	$check( empty( $unchanged['restored_post_ids'] ) && $read( $translation, $fields ) === $expected, 'Unchanged sibling was written or altered.' );
	$wpdb->update( $wpdb->posts, array( 'post_title' => 'Incidental source title', 'post_content' => '<p>Incidental source body</p>' ), array( 'ID' => $translation ) );
	$restored = mcp_expose_restore_translation_sibling_state( $snapshot );
	$actual = $read( $translation, $fields );
	$check( $actual === $expected, 'Full sibling restore changed fields: ' . implode( ', ', array_keys( array_diff_assoc( $expected, $actual ) ) ) );
	$check( in_array( $translation, $restored['restored_post_ids'], true ), 'Changed sibling was not restored.' );
	// A pending explicit target uses a subset in caller order, not snapshot order.
	$sparse_fields = array( 'menu_order', 'post_parent', 'post_author', 'post_title', 'post_content', 'post_status', 'post_date_gmt' );
	$sparse = array();
	foreach ( $sparse_fields as $field ) { $sparse[ $field ] = $expected[ $field ]; }
	$wpdb->update( $wpdb->posts, array( 'post_title' => 'Incidental reordered title' ), array( 'ID' => $translation ) );
	mcp_expose_restore_translation_sibling_state( array( 'sibling_ids' => array( $translation ), 'posts' => array( $translation => $sparse ), 'meta' => array() ) );
	$check( $read( $translation, $fields ) === $expected, 'Sparse reordered restore changed publication, date or native integer fields.' );
	// Exercise a real Content caller and the same deferred restore used by builders.
	$mutate = static function ( int $id ) use ( $source, $translation, $wpdb ): void {
		if ( $id === $source ) { $wpdb->update( $wpdb->posts, array( 'post_content' => '<p>Incidental synchronous copy</p>' ), array( 'ID' => $translation ) ); }
	};
	add_action( 'wp_after_insert_post', $mutate, 999, 1 );
	register_shutdown_function( static function () use ( $translation, $wpdb ): void {
		$wpdb->update( $wpdb->posts, array( 'post_title' => 'Incidental late copy' ), array( 'ID' => $translation ) );
	} );
	$result = wp_get_ability( 'content/update-post' )->execute( array( 'id' => $source, 'title' => 'Explicit source title' ) );
	remove_action( 'wp_after_insert_post', $mutate, 999 );
	$check( ! is_wp_error( $result ) && ! empty( $result['success'] ), 'Registered Content writer failed.' );
	$check( $read( $translation, $fields ) === $expected, 'Registered Content writer corrupted the sibling before returning.' );
	mcp_expose_schedule_translation_sibling_state_restore( array(), $translation, $sparse_fields );

	$original = '<!-- wp:paragraph --><p>Original C:\\guides</p><!-- /wp:paragraph -->';
	$localized = '<!-- wp:paragraph --><p>Translated text</p><!-- /wp:paragraph -->';
	$elementor = wp_json_encode( array( array( 'settings' => array( 'text' => 'Translated widget' ) ) ) );
	$patch_pairs = array();
	foreach ( array( 'post', 'page' ) as $type ) {
		$pair = array();
		foreach ( array( $original, $localized ) as $content ) {
			$id = wp_insert_post(
				wp_slash( array( 'post_type' => $type, 'post_status' => 'draft', 'post_title' => 'Patch validation ' . wp_generate_uuid4(), 'post_content' => $content ) ),
				true
			);
			if ( is_wp_error( $id ) ) { throw new RuntimeException( $id->get_error_message() ); }
			$ids[] = $id;
			$pair[] = $id;
		}
		update_post_meta( $pair[1], '_elementor_data', $elementor );
		$patch_pairs[ $pair[0] ] = array( 'translation' => $pair[1], 'type' => $type );
	}
	$patch_provider = static function ( array $siblings, int $id ) use ( $patch_pairs ): array {
		return isset( $patch_pairs[ $id ] ) ? array( $patch_pairs[ $id ]['translation'] ) : $siblings;
	};
	add_filter( 'mcp_expose_translation_sibling_post_ids', $patch_provider, 999, 2 );
	$patch_writes = array();
	$sync_patch = static function ( int $id ) use ( $patch_pairs, $wpdb, &$patch_writes ): void {
		if ( ! isset( $patch_pairs[ $id ] ) ) { return; }
		$other = $patch_pairs[ $id ]['translation'];
		$patch_writes[ $id ] = ( $patch_writes[ $id ] ?? 0 ) + 1;
		$wpdb->update( $wpdb->posts, array( 'post_content' => '<p>Incidental source copy</p>' ), array( 'ID' => $other ) );
		update_post_meta( $other, '_elementor_data', '[{"settings":{"text":"Incidental source widget"}}]' );
	};
	add_action( 'wp_after_insert_post', $sync_patch, 999, 1 );
	add_action( 'shutdown', static function () use ( &$patch_writes, $sync_patch ): void {
		foreach ( array_keys( $patch_writes ) as $source_id ) { $sync_patch( $source_id ); }
	}, 999 );
	$expected_patch = str_replace( 'Original', 'Corrected', $original );
	$check_patch = static function ( int $source_id, int $other, string $target_content ) use ( $check, $read, $localized, $elementor ): void {
		$check( $read( $source_id, array( 'post_content' ) )['post_content'] === $target_content, 'Patch did not preserve the exact expected source markup.' );
		$check( $read( $other, array( 'post_content' ) )['post_content'] === $localized, 'Patch changed the translated body.' );
		wp_cache_delete( $other, 'post_meta' );
		$check( get_post_meta( $other, '_elementor_data', true ) === $elementor, 'Patch changed the translated Elementor data.' );
	};
	foreach ( $patch_pairs as $source_id => $case ) {
		$ability = wp_get_ability( 'content/patch-' . $case['type'] );
		$input = array( 'id' => $source_id, 'find' => 'Original', 'replace' => 'Corrected' );
		$no_match = $ability->execute( array_replace( $input, array( 'find' => 'Absent text' ) ) );
		$check( ! is_wp_error( $no_match ) && $no_match['success'] && 0 === $no_match['replacements'], 'No-match patch changed its result.' );
		if ( 'post' === $case['type'] ) {
			$dry_run = $ability->execute( $input + array( 'dry_run' => true ) );
			$check( ! is_wp_error( $dry_run ) && $dry_run['success'] && $dry_run['dry_run'] && 1 === $dry_run['replacements'], 'Patch dry run changed its result.' );
		}
		$check_patch( $source_id, $case['translation'], $original );
		$check( empty( $patch_writes[ $source_id ] ), 'A no-match or dry-run patch invoked the write hook.' );
		$patch = $ability->execute( $input );
		$check( ! is_wp_error( $patch ) && $patch['success'] && 1 === $patch['replacements'], 'Registered patch ability failed.' );
		$check( 1 === ( $patch_writes[ $source_id ] ?? 0 ), 'The simulated sibling sync did not run.' );
		$check_patch( $source_id, $case['translation'], $expected_patch );
	}
	remove_action( 'wp_after_insert_post', $sync_patch, 999 );

	register_shutdown_function( static function () use ( $translation, $fields, $expected, $read, $check, $cleanup, $provider, $patch_provider, $patch_pairs, $check_patch, $expected_patch, &$patch_writes ): void {
		try {
			$check( $read( $translation, $fields ) === $expected, 'Deferred sibling/explicit-target restore corrupted native fields.' );
			echo "PASS: unchanged, full, sparse/reordered, registered Content and deferred restoration preserve publication status, both dates, native integer fields and text in real WordPress storage.\n";
			foreach ( $patch_pairs as $source_id => $case ) {
				$check( 2 === $patch_writes[ $source_id ], 'The simulated shutdown sync did not run.' );
				$check_patch( $source_id, $case['translation'], $expected_patch );
			}
			echo "PASS: post and page patches preserve exact block markup and translated body and Elementor data during save and shutdown sync.\n";
		} finally {
			remove_filter( 'mcp_expose_translation_sibling_post_ids', $provider, 999 );
			remove_filter( 'mcp_expose_translation_sibling_post_ids', $patch_provider, 999 );
			$cleanup();
			echo "Sibling validation fixtures removed.\n";
		}
	} );
} catch ( Throwable $error ) {
	register_shutdown_function( $cleanup );
	WP_CLI::error( $error->getMessage() );
}
