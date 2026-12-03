<?php

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Validate an invite code. Every form and checkout that accepts a code calls
 * this, so it also limits failed attempts per IP address.
 *
 * @since  0.1
 *
 * @param string $code       Invite code.
 * @param string $user_email Email address of the person using the code.
 * @param string $type       Purpose the code is used for.
 *
 * @return true|array True when the code can be used, array( 'error' => message ) otherwise.
 */
function all_in_one_invite_codes_validate_code( $code, $user_email = '', $type = 'any' ) {
	if ( all_in_one_invite_codes_attempts_blocked() ) {
		return array( 'error' => __( 'Too many attempts, please try again later.', 'all-in-one-invite-codes' ) );
	}

	$result = all_in_one_invite_codes_check_code( $code, $user_email, $type );

	if ( true !== $result ) {
		all_in_one_invite_codes_record_failed_attempt( $code );
	}

	return $result;
}

/**
 * Settings of the failed attempts limit.
 *
 * @return array{attempts:int,window:int,lockout:int} Failed attempts allowed per IP address within
 *                                                    `window` seconds, and how long the address is
 *                                                    refused afterwards. `attempts` 0 disables the limit.
 */
function all_in_one_invite_codes_failed_attempts_settings() {
	$general  = get_option( 'all_in_one_invite_codes_general' );
	$attempts = is_array( $general ) && isset( $general['failed_attempts_limit'] ) && 'disabled' === $general['failed_attempts_limit'] ? 0 : 10;

	/**
	 * Limit on failed invite code attempts per IP address.
	 *
	 * @param array $settings {
	 *     @type int $attempts Failed attempts allowed, 10 by default, 0 when the limit is disabled in the settings.
	 *                         0 disables the limit.
	 *     @type int $window   Seconds in which the attempts are counted, one hour by default.
	 *     @type int $lockout  Seconds the IP address is refused once it reached the limit, one hour by default.
	 * }
	 */
	$settings = apply_filters(
		'all_in_one_invite_codes_failed_attempts_limit',
		array(
			'attempts' => $attempts,
			'window'   => HOUR_IN_SECONDS,
			'lockout'  => HOUR_IN_SECONDS,
		)
	);

	if ( ! is_array( $settings ) ) {
		$settings = array( 'attempts' => 0 );
	}

	return array(
		'attempts' => isset( $settings['attempts'] ) ? max( 0, (int) $settings['attempts'] ) : 10,
		'window'   => isset( $settings['window'] ) ? max( 1, (int) $settings['window'] ) : HOUR_IN_SECONDS,
		'lockout'  => isset( $settings['lockout'] ) ? max( 1, (int) $settings['lockout'] ) : HOUR_IN_SECONDS,
	);
}

/**
 * IP address of the visitor, REMOTE_ADDR by default. Sites behind a proxy or a
 * CDN can return the forwarded address through the filter.
 *
 * @return string Empty when no valid address is known.
 */
function all_in_one_invite_codes_client_ip() {
	$ip = isset( $_SERVER['REMOTE_ADDR'] ) ? sanitize_text_field( wp_unslash( $_SERVER['REMOTE_ADDR'] ) ) : '';

	/**
	 * IP address used to count failed invite code attempts.
	 *
	 * @param string $ip REMOTE_ADDR.
	 */
	$ip = (string) apply_filters( 'all_in_one_invite_codes_client_ip', $ip );

	return false !== filter_var( $ip, FILTER_VALIDATE_IP ) ? $ip : '';
}

/**
 * Transient name holding the failed attempts of the current IP address.
 *
 * @return string Empty when the limit does not apply.
 */
function all_in_one_invite_codes_attempts_key() {
	$ip = all_in_one_invite_codes_client_ip();
	if ( '' === $ip || 0 === all_in_one_invite_codes_failed_attempts_settings()['attempts'] ) {
		return '';
	}

	return 'aioic_attempts_' . wp_hash( $ip );
}

/**
 * Whether the current IP address reached the failed attempts limit.
 *
 * @return bool
 */
function all_in_one_invite_codes_attempts_blocked() {
	$key = all_in_one_invite_codes_attempts_key();
	if ( '' === $key ) {
		return false;
	}

	$attempts = get_transient( $key );

	return is_array( $attempts ) && ! empty( $attempts['blocked_until'] ) && $attempts['blocked_until'] > time();
}

/**
 * Count a failed attempt for the current IP address. A code is counted once per request.
 *
 * @param string $code Code that failed.
 */
function all_in_one_invite_codes_record_failed_attempt( $code ) {
	static $counted = array();

	$code = sanitize_key( (string) $code );
	$key  = all_in_one_invite_codes_attempts_key();
	if ( '' === $code || '' === $key || isset( $counted[ $code ] ) ) {
		return;
	}
	$counted[ $code ] = true;

	$settings = all_in_one_invite_codes_failed_attempts_settings();
	$now      = time();
	$attempts = get_transient( $key );

	if ( ! is_array( $attempts ) || empty( $attempts['start'] ) || $attempts['start'] + $settings['window'] <= $now ) {
		$attempts = array(
			'start' => $now,
			'count' => 0,
		);
	}

	++$attempts['count'];

	if ( $attempts['count'] >= $settings['attempts'] ) {
		$attempts['blocked_until'] = $now + $settings['lockout'];
		$expiration                = $settings['lockout'];
	} else {
		$expiration = max( 1, $attempts['start'] + $settings['window'] - $now );
	}

	set_transient( $key, $attempts, $expiration );
}

/**
 * Check an invite code: whether it exists, is active, and can be used by this
 * email address for this purpose.
 *
 * @param string $code       Invite code.
 * @param string $user_email Email address of the person using the code.
 * @param string $type       Purpose the code is used for.
 *
 * @return true|array True when the code can be used, array( 'error' => message ) otherwise.
 */
function all_in_one_invite_codes_check_code( $code, $user_email = '', $type = 'any' ) {

	// Get all invite codes with this code. Should only be one post.
	$args  = array(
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

	// If have posts means we have a valid code.
	if ( $query->have_posts() ) {

		while ( $query->have_posts() ) :
			$query->the_post();

			// IF the code is multi uyse  check if the use limit have being reached.
			$all_in_one_invite_codes_options = get_post_meta( get_the_ID(), 'all_in_one_invite_codes_options', true );
			$is_multiple_use                 = isset( $all_in_one_invite_codes_options['multiple_use'] ) ? true : false;

			if ( $is_multiple_use ) {
				// A disabled multiple use code stops working, like a single use one.
				if ( ! all_in_one_invite_codes_is_valide( get_the_ID() ) ) {
					$result['error'] = __( 'This invite code has already been used or has been deactivated.', 'all-in-one-invite-codes' );

					return $result;
				}

				$code_amount = isset( $all_in_one_invite_codes_options['generate_codes'] ) ? intval( $all_in_one_invite_codes_options['generate_codes'] ) : 0;
				if ( $code_amount <= 0 ) {

					$all_in_one_invite_codes_options['generate_codes'] = 0;
					update_post_meta( get_the_ID(), 'all_in_one_invite_codes_options', $all_in_one_invite_codes_options );
					$result['error'] = __( 'Use limit reached for this multi-use invite code.', 'all-in-one-invite-codes' );
					return $result;

				}
			} else {
				// IF the status is set this code is not free to use and was already used before or got deactivated.
				if ( ! all_in_one_invite_codes_is_valide( get_the_ID() ) ) {
					$result['error'] = __( 'This invite code has already been used or has been deactivated.', 'all-in-one-invite-codes' );

					return $result;
				} else {

					// Alright, this is a valid code let us check if the code options are also valid for this user
					$all_in_one_invite_codes_options = get_post_meta( get_the_ID(), 'all_in_one_invite_codes_options', true );

					// Check if the code is assigned to an email address and if the email address of the code is the same trying to register.
					if ( isset( $all_in_one_invite_codes_options['email'] ) ) {

						if ( ! empty( $all_in_one_invite_codes_options['email'] ) && strtolower( $all_in_one_invite_codes_options['email'] ) != strtolower( $user_email ) ) {
							$result['error'] = __( 'Email address does not belong to this invite code.', 'all-in-one-invite-codes' );

							return $result;
						}
					}
					// Check if the invite  code propose type match the one registered.
					if ( isset( $all_in_one_invite_codes_options['type'] ) ) {

						if ( ! empty( $all_in_one_invite_codes_options['type'] ) && $all_in_one_invite_codes_options['type'] != 'any' ) {
							// Check if the code propose is for an especific type
							if ( strtolower( $all_in_one_invite_codes_options['type'] ) != $type ) {
								$result['error'] = sprintf(
									/* translators: %s: page type / purpose for which the invite code was issued. */
									__( 'This invite code can\'t be applied on this page; it is for the %s page only.', 'all-in-one-invite-codes' ),
									$all_in_one_invite_codes_options['type']
								);

								return $result;
							}
						}
					}
				}
			}

		endwhile;

	} else {
		// Error, something went wrong there where no code found
		$result['error'] = __( 'Invite code does not exist.', 'all-in-one-invite-codes' );

		return $result;

	}

	return true;
}
