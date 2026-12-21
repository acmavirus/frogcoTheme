<?php
/**
 * FrogcoTheme License API client.
 *
 * Configure FROGCOTHEME_LICENSE_API_URL in wp-config.php to connect to your
 * real licensing server without hard-coding endpoints or secrets in the theme.
 *
 * Expected API responses (HTTP 200 JSON):
 * - POST {base}/activate   -> { "valid": true, "message": "...", "expires_at": "YYYY-MM-DD" }
 * - POST {base}/deactivate -> { "success": true, "message": "..." }
 * - POST {base}/check      -> { "valid": true, "status": "active|expired|revoked" }
 *
 * @package FrogcoTheme
 * @since 1.0.0
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Returns the configured License API base URL, or empty string if unconfigured.
 *
 * @return string
 */
function frogcotheme_get_license_api_url() {
	$url = '';
	if ( defined( 'FROGCOTHEME_LICENSE_API_URL' ) && is_string( FROGCOTHEME_LICENSE_API_URL ) ) {
		$url = trim( FROGCOTHEME_LICENSE_API_URL );
	}

	/**
	 * Filters the FrogcoTheme License API base URL.
	 *
	 * @param string $url Base URL without trailing slash.
	 */
	$url = (string) apply_filters( 'frogcotheme_license_api_url', $url );

	return rtrim( esc_url_raw( $url ), '/' );
}

/**
 * Returns true when a license is currently marked active locally.
 *
 * @return bool
 */
function frogcotheme_is_license_active() {
	$data = frogcotheme_get_license_data();
	return isset( $data['status'] ) && 'active' === $data['status'];
}

/**
 * Sends a POST JSON request to the License API server.
 *
 * @param string               $endpoint Relative endpoint path (activate|deactivate|check).
 * @param array<string,string> $payload  Request payload.
 * @return array<string,mixed>|WP_Error
 */
function frogcotheme_license_api_request( $endpoint, $payload ) {
	$base_url = frogcotheme_get_license_api_url();
	if ( '' === $base_url ) {
		return new WP_Error(
			'missing_license_api',
			__( 'Chưa cấu hình FROGCOTHEME_LICENSE_API_URL trong wp-config.php.', 'frogcotheme' )
		);
	}

	$url = $base_url . '/' . ltrim( $endpoint, '/' );

	$headers = array(
		'Content-Type' => 'application/json',
		'Accept'       => 'application/json',
	);

	if ( defined( 'FROGCOTHEME_LICENSE_API_KEY' ) && is_string( FROGCOTHEME_LICENSE_API_KEY ) && '' !== FROGCOTHEME_LICENSE_API_KEY ) {
		$headers['Authorization'] = 'Bearer ' . trim( FROGCOTHEME_LICENSE_API_KEY );
	}

	$response = wp_remote_post(
		$url,
		array(
			'timeout'   => 15,
			'sslverify' => true,
			'headers'   => $headers,
			'body'      => wp_json_encode( $payload ),
		)
	);

	if ( is_wp_error( $response ) ) {
		return $response;
	}

	$code = wp_remote_retrieve_response_code( $response );
	$body = wp_remote_retrieve_body( $response );
	$data = json_decode( $body, true );

	if ( ! is_array( $data ) ) {
		return new WP_Error(
			'invalid_license_response',
			sprintf(
				/* translators: %d: HTTP status code */
				__( 'Phản hồi từ máy chủ bản quyền không hợp lệ (HTTP %d).', 'frogcotheme' ),
				$code
			)
		);
	}

	$data['_http_code'] = $code;
	return $data;
}

/**
 * Verifies a license key against the configured License API server.
 *
 * @param array{valid: bool, message: string} $result      Current verification result.
 * @param string                              $license_key Submitted license key.
 * @return array{valid: bool, message: string, expires_at?: string}
 */
function frogcotheme_remote_verify_license( $result, $license_key ) {
	if ( '' === frogcotheme_get_license_api_url() ) {
		return array(
			'valid'   => false,
			'message' => __( 'Chưa cấu hình FROGCOTHEME_LICENSE_API_URL trong wp-config.php nên chưa thể xác thực bản quyền trực tuyến.', 'frogcotheme' ),
		);
	}

	$response = frogcotheme_license_api_request(
		'activate',
		array(
			'license_key' => $license_key,
			'site_url'    => home_url( '/' ),
			'theme'       => get_stylesheet(),
			'version'     => wp_get_theme()->get( 'Version' ),
		)
	);

	if ( is_wp_error( $response ) ) {
		return array(
			'valid'   => false,
			'message' => $response->get_error_message(),
		);
	}

	$is_valid = ! empty( $response['valid'] ) && (int) ( $response['_http_code'] ?? 0 ) >= 200 && (int) ( $response['_http_code'] ?? 0 ) < 300;
	$message  = isset( $response['message'] ) ? sanitize_text_field( (string) $response['message'] ) : '';

	if ( $is_valid ) {
		// Store the license hash (never log plaintext key unnecessarily) for periodic checks.
		set_transient( 'frogcotheme_license_last_check', time(), DAY_IN_SECONDS );
		return array(
			'valid'      => true,
			'message'    => '' !== $message ? $message : __( 'Đã kích hoạt bản quyền thành công.', 'frogcotheme' ),
			'expires_at' => isset( $response['expires_at'] ) ? sanitize_text_field( (string) $response['expires_at'] ) : '',
		);
	}

	return array(
		'valid'   => false,
		'message' => '' !== $message ? $message : __( 'Mã bản quyền không hợp lệ hoặc đã hết hạn.', 'frogcotheme' ),
	);
}
add_filter( 'frogcotheme_verify_license', 'frogcotheme_remote_verify_license', 10, 2 );

/**
 * Notifies the License API server when deactivating a license.
 *
 * @param array{key_masked: string, status: string, activated_at: string} $license Current license data.
 */
function frogcotheme_remote_deactivate_license( $license ) {
	if ( '' === frogcotheme_get_license_api_url() ) {
		return;
	}

	frogcotheme_license_api_request(
		'deactivate',
		array(
			'key_masked' => isset( $license['key_masked'] ) ? (string) $license['key_masked'] : '',
			'site_url'   => home_url( '/' ),
			'theme'      => get_stylesheet(),
			'version'    => wp_get_theme()->get( 'Version' ),
		)
	);

	delete_transient( 'frogcotheme_license_last_check' );
}
add_action( 'frogcotheme_deactivate_license', 'frogcotheme_remote_deactivate_license' );

/**
 * Schedules a daily license status check when an API URL is configured.
 */
function frogcotheme_schedule_license_check() {
	if ( '' === frogcotheme_get_license_api_url() || ! frogcotheme_is_license_active() ) {
		wp_clear_scheduled_hook( 'frogcotheme_daily_license_check' );
		return;
	}

	if ( ! wp_next_scheduled( 'frogcotheme_daily_license_check' ) ) {
		wp_schedule_event( time() + DAY_IN_SECONDS, 'daily', 'frogcotheme_daily_license_check' );
	}
}
add_action( 'init', 'frogcotheme_schedule_license_check' );

/**
 * Performs daily remote license status check and revokes local state if invalid.
 */
function frogcotheme_run_daily_license_check() {
	if ( '' === frogcotheme_get_license_api_url() || ! frogcotheme_is_license_active() ) {
		return;
	}

	$license  = frogcotheme_get_license_data();
	$response = frogcotheme_license_api_request(
		'check',
		array(
			'key_masked' => isset( $license['key_masked'] ) ? (string) $license['key_masked'] : '',
			'site_url'   => home_url( '/' ),
			'theme'      => get_stylesheet(),
			'version'    => wp_get_theme()->get( 'Version' ),
		)
	);

	if ( is_wp_error( $response ) ) {
		// Keep current status on transient network failure.
		return;
	}

	set_transient( 'frogcotheme_license_last_check', time(), DAY_IN_SECONDS );

	if ( array_key_exists( 'valid', $response ) && empty( $response['valid'] ) ) {
		$license['status'] = 'inactive';
		update_option( FROGCOTHEME_LICENSE_KEY, $license );
	}
}
add_action( 'frogcotheme_daily_license_check', 'frogcotheme_run_daily_license_check' );
