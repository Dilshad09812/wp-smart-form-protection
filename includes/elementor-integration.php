<?php
/**
 * Elementor Pro Forms integration.
 *
 * Elementor form fields are configured by the site owner, so protection is
 * enabled by adding a hidden field with the ID wpsfp_honeypot. See the
 * plugin README for the exact setup steps.
 *
 * @package WP_Smart_Form_Protection
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Validate the Elementor honeypot field.
 *
 * @param mixed $record       Elementor form record.
 * @param mixed $ajax_handler Elementor AJAX handler.
 * @return void
 */
function wpsfp_validate_elementor_form( $record, $ajax_handler ) {
	/**
	 * Filter whether Elementor form protection is enabled.
	 *
	 * @param bool $enabled Whether to validate the honeypot field.
	 */
	if ( ! apply_filters( 'wpsfp_enable_elementor_protection', true ) ) {
		return;
	}

	if ( ! is_object( $record ) || ! method_exists( $record, 'get' )
		|| ! is_object( $ajax_handler )
		|| ! method_exists( $ajax_handler, 'add_error' )
		|| ! method_exists( $ajax_handler, 'add_error_message' ) ) {
		return;
	}

	$fields = $record->get( 'fields' );

	if ( ! is_array( $fields ) || ! array_key_exists( WPSFP_MANUAL_FIELD, $fields ) ) {
		return;
	}

	$field = $fields[ WPSFP_MANUAL_FIELD ];
	$value = is_array( $field ) && array_key_exists( 'value', $field ) ? $field['value'] : $field;

	if ( ! wpsfp_honeypot_value_is_spam( $value ) ) {
		return;
	}

	/** This action is documented in wp-smart-form-protection.php. */
	do_action( 'wpsfp_spam_detected', 'elementor' );

	$ajax_handler->add_error(
		WPSFP_MANUAL_FIELD,
		esc_html__( 'Spam submission detected.', 'wp-smart-form-protection' )
	);

	$ajax_handler->add_error_message(
		esc_html__( 'Your submission could not be processed.', 'wp-smart-form-protection' )
	);
}
add_action( 'elementor_pro/forms/validation', 'wpsfp_validate_elementor_form', 10, 2 );
