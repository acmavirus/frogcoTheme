<?php
/**
 * Frogco License API client compatible with thuc.app (/api/v1).
 *
 * Connected endpoints:
 * - POST {base}/license/activate   { license_key (uuid), domain, plugin_slug, wp_version, plugin_version }
 * - POST {base}/license/deactivate { license_key (uuid), domain }
 * - GET  {base}/license/check      ?license_key=<uuid>&domain=<domain>&wp_version=...&plugin_version=...
 *
 * Override base URL in wp-config.php if needed:
 *   define( 'FROGCOTHEME_LICENSE_API_URL', 'https://thuc.app/api/v1' );
 *
 * @package Frogco
 * @since 1.0.0
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

define( 'FROGCOTHEME_DEFAULT_LICENSE_API_URL', 'https://thuc.app/api/v1' );

/**
 * Returns the configured License API base URL (without trailing slash).
 *
 * @return string
 */
function frogcotheme_get_license_api_url() {
	$url = FROGCOTHEME_DEFAULT_LICENSE_API_URL;

	if ( defined( 'FROGCOTHEME_LICENSE_API_URL' ) && is_string( FROGCOTHEME_LICENSE_API_URL ) ) {
		$url = trim( FROGCOTHEME_LICENSE_API_URL );
	}

	/**
	 * Filters the Frogco License API base URL.
	 *
	 * @param string $url Base URL without trailing slash.
	 */
	$url = (string) apply_filters( 'frogcotheme_license_api_url', $url );

	return rtrim( esc_url_raw( $url ), '/' );
}

/**
 * Normalizes the site domain to match thuc.app LicenseController::normalizeDomain().
 *
 * @param string $url Site URL or domain.
 * @return string
 */
function frogcotheme_normalize_domain( $url = '' ) {
	if ( '' === $url ) {
		$url = home_url( '/' );
	}

	$domain = preg_replace( '#^https?://#i', '', trim( $url ) );
	$domain = preg_replace( '#^www\.#i', '', (string) $domain );
	$parts  = explode( '/', (string) $domain );

	return rtrim( strtolower( $parts[0] ), '/' );
}

/**
 * Masks a UUID license key for safe display in the admin UI.
 *
 * @param string $key Raw license key.
 * @return string
 */
function frogcotheme_mask_license_key( $key ) {
	$length = strlen( $key );
	if ( $length <= 8 ) {
		return str_repeat( '•', $length );
	}

	return substr( $key, 0, 4 ) . str_repeat( '•', max( 4, $length - 8 ) ) . substr( $key, -4 );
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
 * Sends a POST JSON or GET request to the thuc.app License API.
 *
 * @param string               $method   HTTP method ('POST' or 'GET').
 * @param string               $endpoint Relative endpoint path (e.g. 'license/activate').
 * @param array<string,string> $payload  Body payload for POST or query params for GET.
 * @return array<string,mixed>|WP_Error
 */
function frogcotheme_license_api_request( $method, $endpoint, $payload ) {
	$base_url = frogcotheme_get_license_api_url();
	if ( '' === $base_url ) {
		return new WP_Error(
			'missing_license_api',
			__( 'Chưa cấu hình địa chỉ máy chủ bản quyền.', 'frogco' )
		);
	}

	$url  = $base_url . '/' . ltrim( $endpoint, '/' );
	$args = array(
		'timeout'   => 15,
		'sslverify' => true,
		'headers'   => array(
			'Accept' => 'application/json',
		),
	);

	if ( 'GET' === strtoupper( $method ) ) {
		$url      = add_query_arg( $payload, $url );
		$response = wp_remote_get( $url, $args );
	} else {
		$args['headers']['Content-Type'] = 'application/json';
		$args['body']                    = wp_json_encode( $payload );
		$response                        = wp_remote_post( $url, $args );
	}

	if ( is_wp_error( $response ) ) {
		return $response;
	}

	$code = (int) wp_remote_retrieve_response_code( $response );
	$body = wp_remote_retrieve_body( $response );
	$data = json_decode( $body, true );

	if ( ! is_array( $data ) ) {
		return new WP_Error(
			'invalid_license_response',
			sprintf(
				/* translators: %d: HTTP status code */
				__( 'Phản hồi từ máy chủ bản quyền không hợp lệ (HTTP %d).', 'frogco' ),
				$code
			)
		);
	}

	$data['_http_code'] = $code;
	return $data;
}

/**
 * Returns the product slug registered on thuc.app for this theme.
 *
 * @return string
 */
function frogcotheme_get_product_slug() {
	$slug = get_stylesheet();
	if ( 'frogco' === $slug ) {
		// Keep the registered license product when installing the renamed package.
		$slug = 'frogcoTheme';
	}
	if ( defined( 'FROGCOTHEME_PRODUCT_SLUG' ) && is_string( FROGCOTHEME_PRODUCT_SLUG ) && '' !== trim( FROGCOTHEME_PRODUCT_SLUG ) ) {
		$slug = trim( FROGCOTHEME_PRODUCT_SLUG );
	}

	/**
	 * Filters the product slug sent to thuc.app OAuth and License API.
	 *
	 * @param string $slug Product slug.
	 */
	return (string) apply_filters( 'frogcotheme_product_slug', $slug );
}

/**
 * Verifies and activates a UUID license key on thuc.app.
 *
 * @param array<string,mixed> $result      Current verification result.
 * @param string              $license_key Submitted license key.
 * @return array<string,mixed>
 */
function frogcotheme_remote_verify_license( $result, $license_key ) {
	global $wp_version;

	$license_key = trim( $license_key );
	if ( ! preg_match( '/^[0-9a-f]{8}-[0-9a-f]{4}-[0-9a-f]{4}-[0-9a-f]{4}-[0-9a-f]{12}$/i', $license_key ) ) {
		return array(
			'valid'   => false,
			'message' => __( 'Định dạng mã bản quyền không hợp lệ (phải là UUID).', 'frogco' ),
		);
	}

	$response = frogcotheme_license_api_request(
		'POST',
		'license/activate',
		array(
			'license_key'    => $license_key,
			'domain'         => frogcotheme_normalize_domain(),
			'theme_slug'     => frogcotheme_get_product_slug(),
			'wp_version'     => (string) $wp_version,
			'plugin_version' => (string) wp_get_theme()->get( 'Version' ),
		)
	);

	if ( is_wp_error( $response ) ) {
		return array(
			'valid'   => false,
			'message' => $response->get_error_message(),
		);
	}

	$http_code = (int) ( $response['_http_code'] ?? 0 );
	$success   = ! empty( $response['success'] ) && $http_code >= 200 && $http_code < 300;

	if ( $success ) {
		set_transient( 'frogcotheme_license_last_check', time(), DAY_IN_SECONDS );
		return array(
			'valid'       => true,
			'license_key' => $license_key,
			'message'     => __( 'Đã kích hoạt bản quyền thành công.', 'frogco' ),
			'expires_at'  => ! empty( $response['expires_at'] ) ? sanitize_text_field( (string) $response['expires_at'] ) : '',
			'is_lifetime' => ! empty( $response['is_lifetime'] ),
			'product'     => ! empty( $response['product'] ) ? sanitize_text_field( (string) $response['product'] ) : '',
		);
	}

	$error_msg = '';
	if ( ! empty( $response['error'] ) ) {
		$error_msg = sanitize_text_field( (string) $response['error'] );
	} elseif ( ! empty( $response['message'] ) ) {
		$error_msg = sanitize_text_field( (string) $response['message'] );
	}

	return array(
		'valid'   => false,
		'message' => '' !== $error_msg ? $error_msg : __( 'Mã bản quyền không hợp lệ hoặc đã hết hạn.', 'frogco' ),
	);
}
add_filter( 'frogcotheme_verify_license', 'frogcotheme_remote_verify_license', 10, 2 );

/**
 * Deactivates the license on thuc.app using the stored UUID key.
 *
 * @param array<string,mixed> $license Current license data.
 */
function frogcotheme_remote_deactivate_license( $license ) {
	$license_key = isset( $license['license_key'] ) ? trim( (string) $license['license_key'] ) : '';
	if ( '' === $license_key || '' === frogcotheme_get_license_api_url() ) {
		return;
	}

	frogcotheme_license_api_request(
		'POST',
		'license/deactivate',
		array(
			'license_key' => $license_key,
			'domain'      => frogcotheme_normalize_domain(),
		)
	);

	delete_transient( 'frogcotheme_license_last_check' );
}
add_action( 'frogcotheme_deactivate_license', 'frogcotheme_remote_deactivate_license' );

/**
 * Schedules a daily license status check when a license is active.
 */
function frogcotheme_schedule_license_check() {
	$scheduled = wp_next_scheduled( 'frogcotheme_daily_license_check' );
	if ( '' === frogcotheme_get_license_api_url() || ! frogcotheme_is_license_active() ) {
		if ( $scheduled ) {
			wp_clear_scheduled_hook( 'frogcotheme_daily_license_check' );
		}
		return;
	}

	if ( ! $scheduled ) {
		wp_schedule_event( time() + DAY_IN_SECONDS, 'daily', 'frogcotheme_daily_license_check' );
	}
}
add_action( 'init', 'frogcotheme_schedule_license_check' );

/**
 * Performs daily GET /api/v1/license/check and syncs status locally.
 */
function frogcotheme_run_daily_license_check() {
	global $wp_version;

	if ( '' === frogcotheme_get_license_api_url() || ! frogcotheme_is_license_active() ) {
		return;
	}

	$license     = frogcotheme_get_license_data();
	$license_key = isset( $license['license_key'] ) ? trim( (string) $license['license_key'] ) : '';
	if ( '' === $license_key ) {
		return;
	}

	$response = frogcotheme_license_api_request(
		'GET',
		'license/check',
		array(
			'license_key'    => $license_key,
			'domain'         => frogcotheme_normalize_domain(),
			'wp_version'     => (string) $wp_version,
			'plugin_version' => (string) wp_get_theme()->get( 'Version' ),
		)
	);

	if ( is_wp_error( $response ) ) {
		// Keep current status on transient network failure.
		return;
	}

	set_transient( 'frogcotheme_license_last_check', time(), DAY_IN_SECONDS );

	if ( array_key_exists( 'valid', $response ) ) {
		$license['status']      = ! empty( $response['valid'] ) ? 'active' : 'inactive';
		$license['is_lifetime'] = ! empty( $response['is_lifetime'] );
		if ( array_key_exists( 'expires_at', $response ) ) {
			$license['expires_at'] = $response['expires_at'] ? sanitize_text_field( (string) $response['expires_at'] ) : '';
		}
		update_option( FROGCOTHEME_LICENSE_KEY, $license, false );
	}
}
add_action( 'frogcotheme_daily_license_check', 'frogcotheme_run_daily_license_check' );

/**
 * Derives the OAuth origin URL from the configured License API base URL.
 *
 * e.g. https://thuc.app/api/v1 -> https://thuc.app
 *
 * @return string
 */
function frogcotheme_get_oauth_base_url() {
	$api_url = frogcotheme_get_license_api_url();
	if ( '' === $api_url ) {
		return '';
	}

	$parts = wp_parse_url( $api_url );
	if ( empty( $parts['scheme'] ) || empty( $parts['host'] ) ) {
		return '';
	}

	$origin = $parts['scheme'] . '://' . $parts['host'];
	if ( ! empty( $parts['port'] ) ) {
		$origin .= ':' . (int) $parts['port'];
	}

	return $origin;
}

/**
 * Builds the OAuth authorization URL to log in and retrieve a license key.
 *
 * @return string
 */
function frogcotheme_get_oauth_authorize_url() {
	$origin = frogcotheme_get_oauth_base_url();
	if ( '' === $origin ) {
		return '';
	}

	$callback_url = add_query_arg(
		array(
			'page'           => 'frogcotheme',
			'tab'            => 'license',
			'ft_oauth_nonce' => wp_create_nonce( 'frogcotheme_oauth_callback' ),
		),
		admin_url( 'admin.php' )
	);

	return add_query_arg(
		array(
			'theme_slug'   => rawurlencode( frogcotheme_get_product_slug() ),
			'redirect_uri' => rawurlencode( $callback_url ),
			'domain'       => rawurlencode( frogcotheme_normalize_domain() ),
		),
		$origin . '/oauth/authorize'
	);
}

/**
 * Handles the OAuth callback returning thucme_license_key from thuc.app.
 *
 * Verifies user capability, nonce, UUID format, and re-validates the key
 * directly against GET /api/v1/license/check before activating locally.
 */
function frogcotheme_handle_oauth_callback() {
	global $wp_version;

	if ( ! is_admin() || ! isset( $_GET['thucme_license_key'] ) ) {
		return;
	}

	if ( ! current_user_can( 'manage_options' ) ) {
		return;
	}

	$clean_redirect = add_query_arg(
		array(
			'page' => 'frogcotheme',
			'tab'  => 'license',
		),
		admin_url( 'admin.php' )
	);

	$nonce = isset( $_GET['ft_oauth_nonce'] ) ? sanitize_text_field( wp_unslash( $_GET['ft_oauth_nonce'] ) ) : '';
	if ( ! wp_verify_nonce( $nonce, 'frogcotheme_oauth_callback' ) ) {
		set_transient(
			'frogcotheme_oauth_notice_' . get_current_user_id(),
			array(
				'type'    => 'error',
				'message' => __( 'Phiên xác thực không hợp lệ hoặc đã hết hạn. Vui lòng thử lại.', 'frogco' ),
			),
			60
		);
		wp_safe_redirect( $clean_redirect );
		exit;
	}

	$license_key = trim( sanitize_text_field( wp_unslash( $_GET['thucme_license_key'] ) ) );
	if ( ! preg_match( '/^[0-9a-f]{8}-[0-9a-f]{4}-[0-9a-f]{4}-[0-9a-f]{4}-[0-9a-f]{12}$/i', $license_key ) ) {
		set_transient(
			'frogcotheme_oauth_notice_' . get_current_user_id(),
			array(
				'type'    => 'error',
				'message' => __( 'Mã bản quyền nhận về không hợp lệ.', 'frogco' ),
			),
			60
		);
		wp_safe_redirect( $clean_redirect );
		exit;
	}

	// Re-verify directly with the server rather than trusting URL parameters.
	$response = frogcotheme_license_api_request(
		'GET',
		'license/check',
		array(
			'license_key'    => $license_key,
			'domain'         => frogcotheme_normalize_domain(),
			'wp_version'     => (string) $wp_version,
			'plugin_version' => (string) wp_get_theme()->get( 'Version' ),
		)
	);

	if ( is_wp_error( $response ) || empty( $response['valid'] ) ) {
		$err = is_wp_error( $response )
			? $response->get_error_message()
			: ( ! empty( $response['error'] ) ? sanitize_text_field( (string) $response['error'] ) : __( 'Không thể xác thực mã bản quyền vừa nhận.', 'frogco' ) );

		set_transient(
			'frogcotheme_oauth_notice_' . get_current_user_id(),
			array(
				'type'    => 'error',
				'message' => $err,
			),
			60
		);
		wp_safe_redirect( $clean_redirect );
		exit;
	}

	update_option(
		FROGCOTHEME_LICENSE_KEY,
		array(
			'license_key'  => $license_key,
			'key_masked'   => frogcotheme_mask_license_key( $license_key ),
			'status'       => 'active',
			'activated_at' => gmdate( 'Y-m-d H:i:s' ),
			'expires_at'   => ! empty( $response['expires_at'] ) ? sanitize_text_field( (string) $response['expires_at'] ) : '',
			'is_lifetime'  => ! empty( $response['is_lifetime'] ),
			'product'      => ! empty( $response['product'] ) ? sanitize_text_field( (string) $response['product'] ) : '',
		),
		false
	);

	set_transient( 'frogcotheme_license_last_check', time(), DAY_IN_SECONDS );
	set_transient(
		'frogcotheme_oauth_notice_' . get_current_user_id(),
		array(
			'type'    => 'success',
			'message' => __( 'Đã kích hoạt bản quyền thành công.', 'frogco' ),
		),
		60
	);

	wp_safe_redirect( $clean_redirect );
	exit;
}
add_action( 'admin_init', 'frogcotheme_handle_oauth_callback' );
