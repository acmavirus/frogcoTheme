<?php
/**
 * FrogcoTheme GitHub Releases Auto Updater.
 *
 * Checks https://api.github.com/repos/acmavirus/frogcoTheme/releases/latest
 * and integrates with WordPress native theme update checks.
 *
 * Optional wp-config.php constants:
 * - FROGCOTHEME_GITHUB_REPO  : Override owner/repo (default: acmavirus/frogcoTheme).
 * - FROGCOTHEME_GITHUB_TOKEN : Personal access token if the repository is private.
 *
 * @package FrogcoTheme
 * @since 1.0.0
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

define( 'FROGCOTHEME_DEFAULT_GITHUB_REPO', 'acmavirus/frogcoTheme' );
define( 'FROGCOTHEME_UPDATE_CACHE_KEY', 'frogcotheme_github_release_cache' );

/**
 * Returns the configured GitHub repository in owner/repo format.
 *
 * @return string
 */
function frogcotheme_get_github_repo() {
	$repo = FROGCOTHEME_DEFAULT_GITHUB_REPO;

	if ( defined( 'FROGCOTHEME_GITHUB_REPO' ) && is_string( FROGCOTHEME_GITHUB_REPO ) && '' !== trim( FROGCOTHEME_GITHUB_REPO ) ) {
		$repo = trim( FROGCOTHEME_GITHUB_REPO );
	}

	/**
	 * Filters the GitHub repository used for auto updates.
	 *
	 * @param string $repo Format: owner/repo.
	 */
	$repo = (string) apply_filters( 'frogcotheme_github_repo', $repo );

	return trim( $repo, '/' );
}

/**
 * Returns the optional GitHub token for private repositories.
 *
 * @return string
 */
function frogcotheme_get_github_token() {
	if ( defined( 'FROGCOTHEME_GITHUB_TOKEN' ) && is_string( FROGCOTHEME_GITHUB_TOKEN ) ) {
		return trim( FROGCOTHEME_GITHUB_TOKEN );
	}

	return '';
}

/**
 * Determines whether a valid license is required to download update packages.
 *
 * Enforced automatically when FROGCOTHEME_LICENSE_API_URL is configured.
 *
 * @return bool
 */
function frogcotheme_updates_require_license() {
	$required = '' !== frogcotheme_get_license_api_url();

	/**
	 * Filters whether an active license is required to receive auto update packages.
	 *
	 * @param bool $required Default true when FROGCOTHEME_LICENSE_API_URL is set.
	 */
	return (bool) apply_filters( 'frogcotheme_require_license_for_updates', $required );
}

/**
 * Fetches latest release metadata from GitHub Releases API (with transient cache).
 *
 * @param bool $force Bypass transient cache when true.
 * @return array<string,mixed>
 */
function frogcotheme_fetch_github_release( $force = false ) {
	if ( ! $force ) {
		$cached = get_transient( FROGCOTHEME_UPDATE_CACHE_KEY );
		if ( is_array( $cached ) && isset( $cached['status'] ) ) {
			return $cached;
		}
	}

	$repo    = frogcotheme_get_github_repo();
	$api_url = 'https://api.github.com/repos/' . $repo . '/releases/latest';
	$headers = array(
		'Accept'     => 'application/vnd.github+json',
		'User-Agent' => 'FrogcoTheme-Updater/' . wp_get_theme()->get( 'Version' ) . '; ' . home_url( '/' ),
	);

	$token = frogcotheme_get_github_token();
	if ( '' !== $token ) {
		$headers['Authorization'] = 'Bearer ' . $token;
	}

	$response = wp_remote_get(
		$api_url,
		array(
			'timeout'   => 15,
			'sslverify' => true,
			'headers'   => $headers,
		)
	);

	$checked_at = gmdate( 'Y-m-d H:i:s' );

	if ( is_wp_error( $response ) ) {
		$error_result = array(
			'status'     => 'error',
			'message'    => $response->get_error_message(),
			'checked_at' => $checked_at,
		);
		set_transient( FROGCOTHEME_UPDATE_CACHE_KEY, $error_result, 30 * MINUTE_IN_SECONDS );
		return $error_result;
	}

	$code = (int) wp_remote_retrieve_response_code( $response );

	if ( 404 === $code ) {
		$empty_result = array(
			'status'     => 'no_release',
			'message'    => __( 'Chưa có bản phát hành (Release) nào trên GitHub. Hãy tạo GitHub Release tag (ví dụ v1.0.1) để kích hoạt Auto Update.', 'frogcotheme' ),
			'checked_at' => $checked_at,
		);
		set_transient( FROGCOTHEME_UPDATE_CACHE_KEY, $empty_result, 2 * HOUR_IN_SECONDS );
		return $empty_result;
	}

	if ( $code < 200 || $code >= 300 ) {
		$http_error = array(
			'status'     => 'error',
			'message'    => sprintf(
				/* translators: %d: HTTP status code */
				__( 'Không thể kết nối GitHub API (HTTP %d).', 'frogcotheme' ),
				$code
			),
			'checked_at' => $checked_at,
		);
		set_transient( FROGCOTHEME_UPDATE_CACHE_KEY, $http_error, 30 * MINUTE_IN_SECONDS );
		return $http_error;
	}

	$body = json_decode( wp_remote_retrieve_body( $response ), true );
	if ( ! is_array( $body ) || empty( $body['tag_name'] ) ) {
		$invalid = array(
			'status'     => 'error',
			'message'    => __( 'Dữ liệu Release từ GitHub không hợp lệ.', 'frogcotheme' ),
			'checked_at' => $checked_at,
		);
		set_transient( FROGCOTHEME_UPDATE_CACHE_KEY, $invalid, 30 * MINUTE_IN_SECONDS );
		return $invalid;
	}

	$tag_name = trim( (string) $body['tag_name'] );
	$version  = ltrim( $tag_name, "vV \t\n\r\0\x0B" );
	$package  = isset( $body['zipball_url'] ) ? esc_url_raw( (string) $body['zipball_url'] ) : '';

	// Prefer a dedicated .zip release asset (clean packaged build from GitHub Actions).
	if ( ! empty( $body['assets'] ) && is_array( $body['assets'] ) ) {
		foreach ( $body['assets'] as $asset ) {
			if ( empty( $asset['browser_download_url'] ) || empty( $asset['name'] ) ) {
				continue;
			}
			if ( 'zip' === strtolower( pathinfo( (string) $asset['name'], PATHINFO_EXTENSION ) ) ) {
				$package = '' !== $token && ! empty( $asset['url'] )
					? esc_url_raw( (string) $asset['url'] )
					: esc_url_raw( (string) $asset['browser_download_url'] );
				break;
			}
		}
	}

	$result = array(
		'status'       => 'ok',
		'version'      => $version,
		'tag_name'     => $tag_name,
		'package'      => $package,
		'html_url'     => isset( $body['html_url'] ) ? esc_url_raw( (string) $body['html_url'] ) : 'https://github.com/' . $repo . '/releases',
		'notes'        => isset( $body['body'] ) ? wp_strip_all_tags( (string) $body['body'] ) : '',
		'published_at' => isset( $body['published_at'] ) ? sanitize_text_field( (string) $body['published_at'] ) : '',
		'checked_at'   => $checked_at,
	);

	set_transient( FROGCOTHEME_UPDATE_CACHE_KEY, $result, 6 * HOUR_IN_SECONDS );
	return $result;
}

/**
 * Hooks into WordPress theme update transient to advertise GitHub Releases.
 *
 * @param object $transient WordPress update_themes transient.
 * @return object
 */
function frogcotheme_check_for_theme_update( $transient ) {
	if ( ! is_object( $transient ) ) {
		return $transient;
	}

	$stylesheet      = get_stylesheet();
	$theme           = wp_get_theme( $stylesheet );
	$current_version = $theme->get( 'Version' );

	if ( '' === $current_version ) {
		return $transient;
	}

	$release = frogcotheme_fetch_github_release( false );
	if ( 'ok' !== ( $release['status'] ?? '' ) || empty( $release['version'] ) ) {
		return $transient;
	}

	$remote_version = (string) $release['version'];

	if ( version_compare( $remote_version, $current_version, '>' ) ) {
		$package = (string) ( $release['package'] ?? '' );

		// Withhold download URL until license is active when licensing server is enforced.
		if ( frogcotheme_updates_require_license() && ! frogcotheme_is_license_active() ) {
			$package = '';
		}

		$transient->response[ $stylesheet ] = array(
			'theme'       => $stylesheet,
			'new_version' => $remote_version,
			'url'         => (string) ( $release['html_url'] ?? 'https://github.com/' . frogcotheme_get_github_repo() ),
			'package'     => $package,
		);
	} elseif ( isset( $transient->response[ $stylesheet ] ) ) {
		unset( $transient->response[ $stylesheet ] );
	}

	return $transient;
}
add_filter( 'pre_set_site_transient_update_themes', 'frogcotheme_check_for_theme_update' );

/**
 * Normalizes the extracted folder name from GitHub zipball (e.g. owner-repo-sha -> frogcoTheme).
 *
 * @param string|WP_Error $source        File source location.
 * @param string          $remote_source Remote file source location.
 * @param WP_Upgrader     $upgrader      WP_Upgrader instance.
 * @param array           $hook_extra    Extra arguments passed to hooked filters.
 * @return string|WP_Error
 */
function frogcotheme_fix_github_zip_folder( $source, $remote_source, $upgrader, $hook_extra ) {
	if ( is_wp_error( $source ) || ! is_array( $hook_extra ) ) {
		return $source;
	}

	$stylesheet = get_stylesheet();
	if ( ! isset( $hook_extra['theme'] ) || $hook_extra['theme'] !== $stylesheet ) {
		return $source;
	}

	global $wp_filesystem;
	if ( ! $wp_filesystem ) {
		return $source;
	}

	$expected = trailingslashit( $remote_source ) . $stylesheet;
	if ( untrailingslashit( $source ) === untrailingslashit( $expected ) ) {
		return $source;
	}

	if ( $wp_filesystem->move( $source, $expected, true ) ) {
		return trailingslashit( $expected );
	}

	return $source;
}
add_filter( 'upgrader_source_selection', 'frogcotheme_fix_github_zip_folder', 10, 4 );

/**
 * Attaches Authorization header only when downloading private GitHub release packages.
 *
 * @param array  $args HTTP request arguments.
 * @param string $url  Request URL.
 * @return array
 */
function frogcotheme_github_http_headers( $args, $url ) {
	$token = frogcotheme_get_github_token();
	if ( '' === $token ) {
		return $args;
	}

	$host = wp_parse_url( $url, PHP_URL_HOST );
	if ( ! in_array( $host, array( 'api.github.com', 'github.com', 'codeload.github.com' ), true ) ) {
		return $args;
	}

	$repo = frogcotheme_get_github_repo();
	if ( false === strpos( $url, $repo ) ) {
		return $args;
	}

	if ( ! isset( $args['headers'] ) || ! is_array( $args['headers'] ) ) {
		$args['headers'] = array();
	}

	$args['headers']['Authorization'] = 'Bearer ' . $token;
	if ( 'api.github.com' === $host && false !== strpos( $url, '/releases/assets/' ) ) {
		$args['headers']['Accept'] = 'application/octet-stream';
	}

	return $args;
}
add_filter( 'http_request_args', 'frogcotheme_github_http_headers', 10, 2 );

/**
 * AJAX handler for manual "Kiểm tra cập nhật ngay" button in FrogcoTheme Admin.
 */
function frogcotheme_ajax_check_update() {
	check_ajax_referer( 'frogcotheme_admin_nonce', 'nonce' );

	if ( ! current_user_can( 'manage_options' ) ) {
		wp_send_json_error( array( 'message' => __( 'Bạn không có quyền thực hiện thao tác này.', 'frogcotheme' ) ), 403 );
	}

	delete_transient( FROGCOTHEME_UPDATE_CACHE_KEY );
	delete_site_transient( 'update_themes' );

	$release         = frogcotheme_fetch_github_release( true );
	$current_version = wp_get_theme( get_stylesheet() )->get( 'Version' );

	if ( 'no_release' === $release['status'] ) {
		wp_send_json_success(
			array(
				'state'           => 'no_release',
				'current_version' => $current_version,
				'latest_version'  => '',
				'message'         => $release['message'],
				'checked_at'      => $release['checked_at'],
			)
		);
	}

	if ( 'error' === $release['status'] ) {
		wp_send_json_error(
			array(
				'message' => $release['message'],
			),
			502
		);
	}

	$has_update = version_compare( (string) $release['version'], $current_version, '>' );

	wp_send_json_success(
		array(
			'state'           => $has_update ? 'update_available' : 'up_to_date',
			'current_version' => $current_version,
			'latest_version'  => (string) $release['version'],
			'html_url'        => (string) $release['html_url'],
			'notes'           => (string) $release['notes'],
			'checked_at'      => (string) $release['checked_at'],
			'updates_url'     => admin_url( 'update-core.php' ),
			'message'         => $has_update
				? sprintf(
					/* translators: %s: remote version number */
					__( 'Có phiên bản mới: v%s. Vào Dashboard → Updates để cập nhật.', 'frogcotheme' ),
					$release['version']
				)
				: __( 'Bạn đang sử dụng phiên bản mới nhất.', 'frogcotheme' ),
		)
	);
}
add_action( 'wp_ajax_frogcotheme_check_update', 'frogcotheme_ajax_check_update' );
