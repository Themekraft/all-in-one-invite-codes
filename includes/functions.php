<?php

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Get existing or create new Invite Code
 *
 * @since  0.1
 *
 * return md5 code
 */
function all_in_one_invite_codes_md5( $post_id = false ) {
	global $post;

	if ( ! $post_id && $post instanceof WP_Post ) {
		$post_id = $post->ID;
	}

	$md5 = get_post_meta( $post_id, 'tk_all_in_one_invite_code', true );

	if ( ! $md5 ) {
		$md5 = all_in_one_invite_codes_generate_code_string();
	}

	$md5 = sanitize_key( $md5 );
	return $md5;
}

/**
 * Length of newly generated invite codes. Codes that exist already keep
 * working whatever their length, and codes typed by hand are not checked.
 *
 * The settings page saved 5 characters as the default, so shorter saved values
 * are raised to 12. Use the filter to choose another length.
 *
 * @return int Between 5 and 32 characters.
 */
function all_in_one_invite_codes_code_length() {
	$general = get_option( 'all_in_one_invite_codes_general' );
	$length  = is_array( $general ) && ! empty( $general['character_length'] ) ? absint( $general['character_length'] ) : 12;
	$length  = max( 12, $length );

	/**
	 * Length of newly generated invite codes.
	 *
	 * @param int $length Number of characters, 12 by default.
	 */
	$length = (int) apply_filters( 'all_in_one_invite_codes_code_length', $length );

	return min( 32, max( 5, $length ) );
}

/**
 * Generate a new random invite code string (lowercase hexadecimal).
 *
 * @return string
 */
function all_in_one_invite_codes_generate_code_string() {
	try {
		$random = bin2hex( random_bytes( 16 ) );
	} catch ( Exception $e ) {
		$random = md5( wp_generate_password( 32, true, true ) . microtime() );
	}

	return substr( $random, 0, all_in_one_invite_codes_code_length() );
}

/**
 * Check if the WordPress default registration should get protected with an invite only form element
 *
 * @since  0.1
 *
 * return boolean
 */
function all_in_one_invite_codes_is_default_registration() {
	$all_in_one_invite_codes_general = get_option( 'all_in_one_invite_codes_general' );
	if ( isset( $all_in_one_invite_codes_general['default_registration'] ) && $all_in_one_invite_codes_general['default_registration'] == 'disable' ) {
		return false;
	}

	return true;
}

/**
 * Get the invite code status in a readable form
 *
 * @since  0.1
 *
 * return text
 */
function all_in_one_invite_codes_get_status( $post_id ) {

	$status = get_post_meta( $post_id, 'tk_all_in_one_invite_code_status', true );

	switch ( $status ) {
		case 'disabled':
			$status = __( 'Disabled', 'all-in-one-invite-codes' );
			break;
		case 'used':
			$status = __( 'Used', 'all-in-one-invite-codes' );
			break;
		case 'valide':
			$status = __( 'Valid', 'all-in-one-invite-codes' );
			break;
	}

	return $status;
}

/**
 * Look up the post id for a given invite code string.
 *
 * @param string $code Invite code (already sanitized by the caller).
 *
 * @return int Post id, or 0 if not found.
 */
function all_in_one_invite_codes_get_code_id_by_code( $code ) {
	$code = sanitize_key( $code );
	if ( '' === $code ) {
		return 0;
	}

	$args = array(
		'post_type'              => 'tk_invite_codes',
		'posts_per_page'         => 1,
		'no_found_rows'          => true,
		'update_post_term_cache' => false,
		// phpcs:ignore WordPress.DB.SlowDBQuery.slow_db_query_meta_query -- meta_query is required to look up an invite code by its hash; result is bounded to 1 post.
		'meta_query'             => array(
			array(
				'key'     => 'tk_all_in_one_invite_code',
				'value'   => $code,
				'compare' => '=',
			),
		),
	);

	$query = new WP_Query( $args );

	$post_id = 0;
	if ( $query->have_posts() ) {
		while ( $query->have_posts() ) :
			$query->the_post();
			$post_id = get_the_ID();
		endwhile;
	}

	wp_reset_postdata();
	return $post_id;
}

function all_in_one_invite_codes_is_valide( $code_id ) {

	$status = get_post_meta( $code_id, 'tk_all_in_one_invite_code_status', true );

	if ( ! $status || $status == 'valide' || $status == 'Active' ) {
		return true;
	}

	return false;
}


/**
 * Process the email notification shortcodes
 *
 * @since  0.1
 *
 * return text
 */
function all_in_one_invite_codes_replace_shortcode( $string, $shortcode, $value ) {
	if ( strpos( $string, $shortcode ) >= 0 ) {
		$string = str_replace( $shortcode, $value, $string );
	}

	return $string;
}

/**
 * Create the code default values
 */
function all_in_one_invite_codes_options_defaults() {
	$all_in_one_invite_codes_general = get_option( 'all_in_one_invite_codes_general' );

	return array(
		'email'          => '',
		'generate_codes' => isset( $all_in_one_invite_codes_general['generate_codes_amount'] ) ? $all_in_one_invite_codes_general['generate_codes_amount'] : '',
	);
}
