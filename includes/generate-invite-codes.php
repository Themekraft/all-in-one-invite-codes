<?php

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Whether the current user can create invite codes from the front end. Members
 * create codes from their BuddyPress profile (All in One Invite Codes BuddyPress,
 * which applies its own restriction settings); without it only administrators can.
 *
 * @return bool
 */
function all_in_one_invite_codes_user_can_create_codes() {
	$can = is_user_logged_in() && ( current_user_can( 'manage_options' ) || function_exists( 'all_in_one_invite_codes_profile_tab' ) );

	/**
	 * Whether the current user can create invite codes from the front end.
	 *
	 * @param bool $can     Default decision.
	 * @param int  $user_id Current user id.
	 */
	return (bool) apply_filters( 'all_in_one_invite_codes_user_can_create_codes', $can, get_current_user_id() );
}

add_action( 'wp_ajax_all_in_one_invite_codes_create_code', 'all_in_one_invite_codes_create_code' );
function all_in_one_invite_codes_create_code() {

	if ( ! is_user_logged_in() ) {
		wp_send_json( array( 'error' => esc_html__( 'You must be logged in to create invite codes.', 'all-in-one-invite-codes' ) ) );
	}

	$nonce = isset( $_POST['nonce'] ) ? sanitize_text_field( wp_unslash( $_POST['nonce'] ) ) : '';
	if ( ! wp_verify_nonce( $nonce, 'all_in_one_invite_code_nonce' ) ) {
		wp_send_json( array( 'error' => esc_html__( 'Security check failed. Please reload the page and try again.', 'all-in-one-invite-codes' ) ) );
	}

	if ( ! all_in_one_invite_codes_user_can_create_codes() ) {
		wp_send_json( array( 'error' => esc_html__( 'You are not allowed to create invite codes.', 'all-in-one-invite-codes' ) ) );
	}

	if ( empty( $_POST['tk_invite_code'] ) ) {
		return;
	}

	$tk_invite_code = sanitize_key( wp_unslash( $_POST['tk_invite_code'] ) );

	// The code comes from the form: never take over a code that exists already.
	if ( '' === $tk_invite_code || all_in_one_invite_codes_get_code_id_by_code( $tk_invite_code ) ) {
		wp_send_json( array( 'error' => esc_html__( 'This invite code cannot be used. Please reload the page and try again.', 'all-in-one-invite-codes' ) ) );
	}

	$user_id = get_current_user_id();
	$args    = array(
		'post_type'   => 'tk_invite_codes',
		'post_author' => $user_id,
		'post_status' => 'publish',
		'post_title'  => $tk_invite_code,
	);

	$email          = isset( $_POST['email'] ) ? sanitize_email( wp_unslash( $_POST['email'] ) ) : '';
	$generate_codes = isset( $_POST['generate_codes'] ) ? absint( wp_unslash( $_POST['generate_codes'] ) ) : 0;
	$generate_codes = all_in_one_invite_codes_limit_generate_codes( $generate_codes, $user_id );
	$type           = isset( $_POST['type'] ) ? sanitize_key( wp_unslash( $_POST['type'] ) ) : 'any';

	if ( ! empty( $email ) && all_in_one_invite_codes_invites_left_today( $user_id ) < 1 ) {
		wp_send_json( array( 'error' => esc_html( all_in_one_invite_codes_daily_invite_limit_message() ) ) );
	}

	switch ( $type ) {
		case 'any':
		case 'register':
			$message_text = 'message_text';
			break;
		default:
			$message_text = $type;
			break;
	}

	$all_in_one_invite_codes_new_options                   = array();
	$all_in_one_invite_codes_new_options['email']          = $email;
	$all_in_one_invite_codes_new_options['generate_codes'] = $generate_codes;
	$all_in_one_invite_codes_new_options['type']           = $type;

	$new_code_id = wp_insert_post( $args );

	update_post_meta( $new_code_id, 'tk_all_in_one_invite_code', $tk_invite_code );
	update_post_meta( $new_code_id, 'tk_all_in_one_invite_code_status', 'Active' );
	update_post_meta( $new_code_id, 'all_in_one_invite_codes_options', $all_in_one_invite_codes_new_options );

	if ( ! empty( $email ) ) {
		$all_in_one_invite_codes_mail_templates = get_option( 'all_in_one_invite_codes_mail_templates' );
		$subject   = isset( $all_in_one_invite_codes_mail_templates['subject'] )
			? wp_kses_post( $all_in_one_invite_codes_mail_templates['subject'] )
			: __( "You've Been Invited!", 'all-in-one-invite-codes' );
		$body      = isset( $all_in_one_invite_codes_mail_templates[ $message_text ] )
			? wp_kses_post( $all_in_one_invite_codes_mail_templates[ $message_text ] )
			: __( 'You got an invite from the site [site_name]. Please use this link to register with your invite code [invite_link]', 'all-in-one-invite-codes' );
		$site_name = get_bloginfo( 'name' );
		$subject   = all_in_one_invite_codes_replace_shortcode( $subject, '[site_name]', $site_name );
		$subject   = all_in_one_invite_codes_replace_shortcode( $subject, '[invite_code]', $tk_invite_code );

		$body = all_in_one_invite_codes_replace_shortcode( $body, '[site_name]', $site_name );
		$body = all_in_one_invite_codes_replace_shortcode( $body, '[invite_code]', $tk_invite_code );

		// Invite Link.
		$buddypress_active = function_exists( 'bp_is_active' );
		$separator         = ( $buddypress_active || ! all_in_one_invite_codes_is_default_registration() ) ? '?' : '&';
		$invite_link       = '<a href="' . esc_url( wp_registration_url() . $separator . 'invite_code=' . $tk_invite_code ) . '">Link</a>';

		$subject = all_in_one_invite_codes_replace_shortcode( $subject, '[invite_link]', $invite_link );
		$body    = all_in_one_invite_codes_replace_shortcode( $body, '[invite_link]', $invite_link );

		$headers     = array( 'Content-Type: text/html; charset=UTF-8' );
		$email_param = apply_filters(
			'all_in_one_invite_code_custom_email',
			array(
				'to'      => $email,
				'subject' => $subject,
				'body'    => $body,
				'headers' => $headers,
			)
		);
		$send = wp_mail( $email_param['to'], $email_param['subject'], $email_param['body'], $email_param['headers'] );

		if ( ! $send ) {
			wp_send_json( array( 'error' => esc_html__( 'Invite could not be sent. Please contact support.', 'all-in-one-invite-codes' ) ) );
		}

		all_in_one_invite_codes_count_sent_invites( 1, $user_id );
	}

	wp_send_json( array( 'message' => esc_html__( 'Invite sent successfully.', 'all-in-one-invite-codes' ) ) );
}
