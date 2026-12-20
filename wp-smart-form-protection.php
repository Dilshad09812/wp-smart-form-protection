<?php
/**
 * Plugin Name:       WP Smart Form Protection
 * Plugin URI:        https://github.com/Dilshad09812/wp-smart-form-protection
 * Description:       Lightweight honeypot spam protection for WordPress comments, Contact Form 7, and Elementor Pro forms. No CAPTCHA or external services.
 * Version:           1.1.0
 * Author:            Dilshad Abbas
 * Author URI:        https://webwolfz.com/
 * License:           GPL-2.0-or-later
 * License URI:       https://www.gnu.org/licenses/gpl-2.0.html
 * Text Domain:       wp-smart-form-protection
 * Requires at least: 6.0
 * Requires PHP:      7.4
 *
 * @package WP_Smart_Form_Protection
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

define( 'WPSFP_VERSION', '1.1.0' );
define( 'WPSFP_COMMENT_FIELD', 'wpsfp_website' );
define( 'WPSFP_CF7_FIELD', 'wpsfp_cf7_website' );
define( 'WPSFP_MANUAL_FIELD', 'wpsfp_honeypot' );

/**
 * Decide whether a submitted honeypot value looks like spam.
 *
 * A legitimate visitor never sees or completes the field, so it should
 * arrive as an empty string. Non-scalar values are treated as spam because
 * the rendered field can only submit a string.
 *
 * @param mixed $value Submitted honeypot value.
 * @return bool True when the value indicates an automated submission.
 */
function wpsfp_honeypot_value_is_spam( $value ) {
	if ( null === $value ) {
		return false;
	}

	if ( ! is_scalar( $value ) ) {
		return true;
	}

	return '' !== trim( (string) $value );
}

/**
 * Render a honeypot field.
 *
 * The field is removed from keyboard and assistive-technology navigation,
 * while remaining present in the submitted form data for server-side
 * validation. Password-manager ignore attributes reduce accidental
 * autofill by legitimate visitors.
 *
 * @param string $field_name Form field name.
 * @param string $field_id   HTML id attribute.
 * @return string Honeypot HTML.
 */
function wpsfp_get_honeypot_html( $field_name, $field_id ) {
	$label = __( 'Leave this field empty', 'wp-smart-form-protection' );

	return sprintf(
		'<div class="wpsfp-honeypot" aria-hidden="true" style="position:absolute!important;width:1px!important;height:1px!important;padding:0!important;margin:-1px!important;overflow:hidden!important;clip:rect(0,0,0,0)!important;white-space:nowrap!important;border:0!important;opacity:0!important;pointer-events:none!important;">' .
			'<label for="%1$s">%2$s</label>' .
			'<input type="text" name="%3$s" id="%1$s" value="" tabindex="-1" autocomplete="off" data-lpignore="true" data-1p-ignore="true" />' .
		'</div>',
		esc_attr( $field_id ),
		esc_html( $label ),
		esc_attr( $field_name )
	);
}

/**
 * Add the honeypot field to the WordPress comment form.
 *
 * @return void
 */
function wpsfp_add_comment_honeypot() {
	/**
	 * Filter whether comment-form protection is enabled.
	 *
	 * @param bool $enabled Whether to add and validate the honeypot.
	 */
	if ( ! apply_filters( 'wpsfp_enable_comment_protection', true ) ) {
		return;
	}

	// phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- Markup is built with escaped attributes and text.
	echo wpsfp_get_honeypot_html( WPSFP_COMMENT_FIELD, WPSFP_COMMENT_FIELD );
}
add_action( 'comment_form_after_fields', 'wpsfp_add_comment_honeypot' );
add_action( 'comment_form_logged_in_after', 'wpsfp_add_comment_honeypot' );

/**
 * Reject comment submissions that complete the honeypot field.
 *
 * @param array $commentdata Comment data passed through preprocess_comment.
 * @return array Unmodified comment data for legitimate submissions.
 */
function wpsfp_validate_comment( $commentdata ) {
	if ( ! apply_filters( 'wpsfp_enable_comment_protection', true ) ) {
		return $commentdata;
	}

	// phpcs:ignore WordPress.Security.NonceVerification.Missing -- WordPress core verifies the comment form request; this only reads the honeypot value.
	$value = isset( $_POST[ WPSFP_COMMENT_FIELD ] ) ? wp_unslash( $_POST[ WPSFP_COMMENT_FIELD ] ) : null; // phpcs:ignore WordPress.Security.ValidatedSanitizedInput.InputNotSanitized -- Value is only checked for emptiness and is never stored or output.

	if ( ! wpsfp_honeypot_value_is_spam( $value ) ) {
		return $commentdata;
	}

	/**
	 * Fires when a honeypot submission is detected.
	 *
	 * @param string $context Form context: comment, contact-form-7, or elementor.
	 */
	do_action( 'wpsfp_spam_detected', 'comment' );

	/**
	 * Filter the message shown when a comment is rejected as spam.
	 *
	 * @param string $message Rejection message.
	 */
	$message = apply_filters(
		'wpsfp_comment_spam_message',
		__( 'Spam submission detected.', 'wp-smart-form-protection' )
	);

	wp_die(
		esc_html( $message ),
		'',
		array( 'response' => 403 )
	);
}
add_filter( 'preprocess_comment', 'wpsfp_validate_comment' );

require_once plugin_dir_path( __FILE__ ) . 'includes/contact-form-7-integration.php';
require_once plugin_dir_path( __FILE__ ) . 'includes/elementor-integration.php';
