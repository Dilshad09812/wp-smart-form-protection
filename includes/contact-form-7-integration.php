<?php
/**
 * Contact Form 7 integration.
 *
 * The honeypot is appended automatically to Contact Form 7 forms and the
 * submission is marked as spam when a bot completes it. A manually added
 * field named wpsfp_honeypot is also recognised for site owners who prefer
 * to place the field themselves.
 *
 * @package WP_Smart_Form_Protection
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Append the honeypot field to Contact Form 7 form markup.
 *
 * @param string $elements Rendered Contact Form 7 form elements.
 * @return string Form elements with the honeypot appended when enabled.
 */
function wpsfp_add_cf7_honeypot( $elements ) {
	/**
	 * Filter whether Contact Form 7 protection is enabled.
	 *
	 * @param bool $enabled Whether to add and validate the honeypot.
	 */
	if ( ! apply_filters( 'wpsfp_enable_contact_form_7_protection', true ) ) {
		return $elements;
	}

	if ( ! is_string( $elements ) ) {
		return $elements;
	}

	// Do not add a second field when the form already contains one.
	if ( false !== strpos( $elements, 'name="' . WPSFP_CF7_FIELD . '"' )
		|| false !== strpos( $elements, "name='" . WPSFP_CF7_FIELD . "'" )
		|| false !== strpos( $elements, 'name="' . WPSFP_MANUAL_FIELD . '"' )
		|| false !== strpos( $elements, "name='" . WPSFP_MANUAL_FIELD . "'" ) ) {
		return $elements;
	}

	return $elements . wpsfp_get_honeypot_html( WPSFP_CF7_FIELD, WPSFP_CF7_FIELD );
}
add_filter( 'wpcf7_form_elements', 'wpsfp_add_cf7_honeypot' );

/**
 * Mark Contact Form 7 submissions as spam when the honeypot is completed.
 *
 * @param bool  $spam       Whether Contact Form 7 already considers this spam.
 * @param mixed $submission Contact Form 7 submission object.
 * @return bool Whether the submission should be treated as spam.
 */
function wpsfp_validate_cf7_submission( $spam, $submission = null ) {
	if ( $spam || ! apply_filters( 'wpsfp_enable_contact_form_7_protection', true ) ) {
		return $spam;
	}

	if ( ! is_object( $submission ) || ! method_exists( $submission, 'get_posted_data' ) ) {
		return $spam;
	}

	$posted_data = $submission->get_posted_data();

	if ( ! is_array( $posted_data ) ) {
		return $spam;
	}

	foreach ( array( WPSFP_CF7_FIELD, WPSFP_MANUAL_FIELD ) as $field_name ) {
		if ( array_key_exists( $field_name, $posted_data )
			&& wpsfp_honeypot_value_is_spam( $posted_data[ $field_name ] ) ) {
			/** This action is documented in wp-smart-form-protection.php. */
			do_action( 'wpsfp_spam_detected', 'contact-form-7' );
			return true;
		}
	}

	return $spam;
}
add_filter( 'wpcf7_spam', 'wpsfp_validate_cf7_submission', 10, 2 );
