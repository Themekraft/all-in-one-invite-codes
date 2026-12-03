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
 * The amount of follow-up codes set in the settings ("How many new Invite Codes
 * should be generated after a new user is activated?").
 *
 * @return int
 */
function all_in_one_invite_codes_default_generate_codes() {
	$general = get_option( 'all_in_one_invite_codes_general' );
	if ( ! is_array( $general ) || ! isset( $general['generate_codes_amount'] ) || '' === $general['generate_codes_amount'] ) {
		return 5;
	}

	return absint( $general['generate_codes_amount'] );
}

/**
 * Limit the follow-up codes a member sets on a code they create or send. Only
 * administrators can go above the amount set in the settings.
 *
 * @param mixed $amount  Requested amount of follow-up codes.
 * @param int   $user_id User creating the code, the current user by default.
 *
 * @return int
 */
function all_in_one_invite_codes_limit_generate_codes( $amount, $user_id = 0 ) {
	$amount  = absint( $amount );
	$user_id = $user_id ? (int) $user_id : get_current_user_id();

	if ( user_can( $user_id, 'manage_options' ) ) {
		return $amount;
	}

	/**
	 * Highest amount of follow-up codes a member can set on a code.
	 *
	 * @param int $max     The amount set in the settings.
	 * @param int $user_id User creating the code.
	 */
	$max = (int) apply_filters( 'all_in_one_invite_codes_max_generate_codes', all_in_one_invite_codes_default_generate_codes(), $user_id );

	return min( $amount, max( 0, $max ) );
}

/**
 * How many invitations a member can send per day. Administrators have no limit.
 *
 * @param int $user_id User id, the current user by default.
 *
 * @return int The limit, 0 when there is none.
 */
function all_in_one_invite_codes_daily_invite_limit( $user_id = 0 ) {
	$user_id = $user_id ? (int) $user_id : get_current_user_id();
	$limit   = user_can( $user_id, 'manage_options' ) ? 0 : 20;

	/**
	 * How many invitations a member can send per day, counting every invite form.
	 *
	 * @param int $limit   20 for members, 0 (no limit) for administrators.
	 * @param int $user_id User sending the invitations.
	 */
	return max( 0, (int) apply_filters( 'all_in_one_invite_codes_daily_invite_limit', $limit, $user_id ) );
}

/**
 * How many more invitations a member can send today.
 *
 * @param int $user_id User id, the current user by default.
 *
 * @return int PHP_INT_MAX when there is no limit.
 */
function all_in_one_invite_codes_invites_left_today( $user_id = 0 ) {
	$user_id = $user_id ? (int) $user_id : get_current_user_id();
	$limit   = all_in_one_invite_codes_daily_invite_limit( $user_id );
	if ( 0 === $limit ) {
		return PHP_INT_MAX;
	}

	$sent = get_user_meta( $user_id, 'all_in_one_invite_codes_invites_sent', true );
	$used = is_array( $sent ) && isset( $sent['day'], $sent['count'] ) && wp_date( 'Y-m-d' ) === $sent['day'] ? (int) $sent['count'] : 0;

	return max( 0, $limit - $used );
}

/**
 * Count invitations a member sent today.
 *
 * @param int $count   Invitations sent.
 * @param int $user_id User id, the current user by default.
 */
function all_in_one_invite_codes_count_sent_invites( $count = 1, $user_id = 0 ) {
	$user_id = $user_id ? (int) $user_id : get_current_user_id();
	if ( ! $user_id || $count < 1 ) {
		return;
	}

	$today = wp_date( 'Y-m-d' );
	$sent  = get_user_meta( $user_id, 'all_in_one_invite_codes_invites_sent', true );
	$used  = is_array( $sent ) && isset( $sent['day'], $sent['count'] ) && $today === $sent['day'] ? (int) $sent['count'] : 0;

	update_user_meta(
		$user_id,
		'all_in_one_invite_codes_invites_sent',
		array(
			'day'   => $today,
			'count' => $used + (int) $count,
		)
	);
}

/**
 * Message shown when a member has no invitations left today.
 *
 * @return string
 */
function all_in_one_invite_codes_daily_invite_limit_message() {
	return __( 'You have reached the daily limit of invitations. Please try again tomorrow.', 'all-in-one-invite-codes' );
}

/**
 * Create the code default values
 */
function all_in_one_invite_codes_options_defaults() {
	return array(
		'email'          => '',
		'generate_codes' => (string) all_in_one_invite_codes_default_generate_codes(),
	);
}

/**
 * Default General settings. The settings page and plugin activation save them
 * when the option does not exist yet.
 *
 * @return array<string,string>
 */
function all_in_one_invite_codes_general_defaults() {
	return array(
		'default_registration'  => 'enabled',
		'generate_codes_amount' => '5',
		'character_length'      => '12',
	);
}

/**
 * Default mail templates.
 *
 * @return array<string,string>
 */
function all_in_one_invite_codes_mail_templates_defaults() {
	return array(
		'subject'      => __( 'Invite code', 'all-in-one-invite-codes' ),
		'message_text' => __( 'You got an invite from the site [site_name]. Please use this link to register with your invite code [invite_link]', 'all-in-one-invite-codes' ),
	);
}

/**
 * Saved mail templates, with the defaults for the subject and message when
 * they were never saved or are empty, so invites never go out blank.
 *
 * @return array<string,string>
 */
function all_in_one_invite_codes_mail_templates() {
	$templates = get_option( 'all_in_one_invite_codes_mail_templates' );
	if ( ! is_array( $templates ) ) {
		$templates = array();
	}

	foreach ( all_in_one_invite_codes_mail_templates_defaults() as $key => $value ) {
		if ( empty( $templates[ $key ] ) ) {
			$templates[ $key ] = $value;
		}
	}

	return $templates;
}

/**
 * Save the default General settings and mail templates when they do not exist
 * yet. Saved settings are never changed.
 */
function all_in_one_invite_codes_add_default_options() {
	if ( false === get_option( 'all_in_one_invite_codes_general' ) ) {
		add_option( 'all_in_one_invite_codes_general', all_in_one_invite_codes_general_defaults(), '', 'yes' );
	}
	if ( false === get_option( 'all_in_one_invite_codes_mail_templates' ) ) {
		add_option( 'all_in_one_invite_codes_mail_templates', all_in_one_invite_codes_mail_templates_defaults(), '', 'yes' );
	}
}
