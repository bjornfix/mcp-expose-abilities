<?php
/** Run with WP-CLI on a test site with a post, page and attachment. No fixtures are saved. */
if ( ! defined( 'WP_CLI' ) || ! WP_CLI || ! function_exists( 'wp_get_ability' ) ) {
	throw new RuntimeException( 'Run this test through WP-CLI.' );
}

$verify = static function ( $condition, string $message ): void {
	if ( ! $condition ) {
		throw new RuntimeException( $message );
	}
	echo 'PASS ' . $message . PHP_EOL;
};
$actor   = get_current_user_id();
$admins  = get_users( array( 'role' => 'administrator', 'fields' => 'ID', 'number' => 1 ) );
$ability = wp_get_ability( 'content/get-discussion-status' );
$verify( $admins && $ability, 'Read ability and test account available' );
$before = array();
$saved  = 0;
$count  = static function () use ( &$saved ) {
	++$saved;
};
$invert = static function ( $open ) {
	return ! $open;
};
try {
	wp_set_current_user( (int) $admins[0] );
	foreach ( array( 'post', 'page', 'attachment' ) as $type ) {
		$records = get_posts( array(
			'post_type'   => $type,
			'post_status' => 'attachment' === $type ? 'inherit' : 'any',
			'numberposts' => 1,
		) );
		$verify( $records && current_user_can( 'edit_post', $records[0]->ID ), 'Editable ' . $type . ' available' );
		$before[ $records[0]->ID ] = $records[0];
	}
	$ids = array_keys( $before );
	add_action( 'save_post', $count );
	$result = $ability->execute( array( 'ids' => $ids ) );
	$verify( ! is_wp_error( $result ) && array_column( $result['items'], 'id' ) === $ids && ! $result['unavailable'], 'Every requested ID returned in order' );
	foreach ( $result['items'] as $row ) {
		$post = $before[ $row['id'] ];
		$verify( $row === array(
			'id'             => $post->ID,
			'post_type'      => $post->post_type,
			'comment_status' => $post->comment_status,
			'ping_status'    => $post->ping_status,
			'comments_open'  => (bool) comments_open( $post ),
			'pings_open'     => (bool) pings_open( $post ),
		), 'Only native discussion fields on ' . $post->post_type );
	}
	$verify( ! empty( $result['defaults'] ), 'Defaults available for supported types' );
	foreach ( $result['defaults'] as $default ) {
		$type = $default['post_type'];
		$verify( is_post_type_viewable( $type ) && post_type_supports( $type, 'comments' )
			&& $default['comment_status'] === get_default_comment_status( $type )
			&& $default['ping_status'] === get_default_comment_status( $type, 'pingback' ), 'Default matches WordPress for ' . $type );
	}
	add_filter( 'comments_open', $invert, PHP_INT_MAX );
	$filtered = $ability->execute( array( 'ids' => array( $ids[0] ) ) );
	remove_filter( 'comments_open', $invert, PHP_INT_MAX );
	$verify( $filtered['items'][0]['comment_status'] === $result['items'][0]['comment_status']
		&& $filtered['items'][0]['comments_open'] !== $result['items'][0]['comments_open'], 'Filtered decision is separate from the saved status' );
	$deny = static function ( $caps, $cap, $user_id, $args ) use ( $ids ) {
		return 'edit_post' === $cap && ( $args[0] ?? 0 ) === $ids[1] ? array( 'do_not_allow' ) : $caps;
	};
	add_filter( 'map_meta_cap', $deny, PHP_INT_MAX, 4 );
	$limited = $ability->execute( array( 'ids' => array( $ids[0], $ids[1], PHP_INT_MAX ) ) );
	remove_filter( 'map_meta_cap', $deny, PHP_INT_MAX );
	$verify( array_column( $limited['items'], 'id' ) === array( $ids[0] ) && $limited['unavailable'] === array( $ids[1], PHP_INT_MAX ), 'Missing and denied records are indistinguishable' );
	foreach ( array( array(), array( 0 ), array( -1 ), array( 1, 1 ), range( 1, 101 ) ) as $invalid ) {
		$verify( is_wp_error( $ability->execute( array( 'ids' => $invalid ) ) ), 'Invalid ID selection refused' );
	}
	$verify( is_wp_error( $ability->execute( array( 'ids' => $ids, 'comment_status' => 'open' ) ) ), 'Write input refused' );
	wp_set_current_user( 0 );
	$verify( is_wp_error( $ability->execute( array( 'ids' => $ids ) ) ), 'Anonymous access refused' );
	$verify( 0 === $saved, 'No posts saved' );
} finally {
	remove_action( 'save_post', $count );
	remove_filter( 'comments_open', $invert, PHP_INT_MAX );
	if ( isset( $deny ) ) {
		remove_filter( 'map_meta_cap', $deny, PHP_INT_MAX );
	}
	wp_set_current_user( $actor );
}
