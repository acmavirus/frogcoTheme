<?php
/**
 * FrogcoTheme commercial admin dashboard and settings interface.
 *
 * @package FrogcoTheme
 * @since 1.0.0
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Returns the tabs structure for the FrogcoTheme admin dashboard.
 *
 * @return array<string, array{label: string, description: string, icon: string, is_form: bool}>
 */
function frogcotheme_get_admin_tabs() {
	return array(
		'dashboard'   => array(
			'label'       => __( 'Tổng quan', 'frogcotheme' ),
			'description' => __( 'Trạng thái giao diện, lối tắt nhanh và danh sách shortcode.', 'frogcotheme' ),
			'icon'        => 'dashicons-dashboard',
			'is_form'     => false,
		),
		'branding'    => array(
			'label'       => __( 'Thương hiệu', 'frogcotheme' ),
			'description' => __( 'Tên thương hiệu, logo sáng/tối và favicon.', 'frogcotheme' ),
			'icon'        => 'dashicons-format-image',
			'is_form'     => true,
		),
		'design'      => array(
			'label'       => __( 'Màu sắc & Chữ', 'frogcotheme' ),
			'description' => __( 'Bảng màu, bo góc, bố cục khung và tỷ lệ chữ.', 'frogcotheme' ),
			'icon'        => 'dashicons-art',
			'is_form'     => true,
		),
		'layout'      => array(
			'label'       => __( 'Cấu hình layout', 'frogcotheme' ),
			'description' => __( 'Cấu hình chi tiết bố cục Header, Body và Footer.', 'frogcotheme' ),
			'icon'        => 'dashicons-layout',
			'is_form'     => true,
		),
		'contact'     => array(
			'label'       => __( 'Liên hệ & MXH', 'frogcotheme' ),
			'description' => __( 'Thông tin liên hệ và liên kết mạng xã hội.', 'frogcotheme' ),
			'icon'        => 'dashicons-phone',
			'is_form'     => true,
		),
		'performance' => array(
			'label'       => __( 'SEO & Tối ưu', 'frogcotheme' ),
			'description' => __( 'Ảnh chia sẻ mặc định, màu trình duyệt và tối ưu tải trang.', 'frogcotheme' ),
			'icon'        => 'dashicons-performance',
			'is_form'     => true,
		),
		'code'        => array(
			'label'       => __( 'Mã tùy chỉnh', 'frogcotheme' ),
			'description' => __( 'Chèn CSS tùy chỉnh và mã theo dõi ở đầu/cuối trang.', 'frogcotheme' ),
			'icon'        => 'dashicons-editor-code',
			'is_form'     => true,
		),
		'tools'       => array(
			'label'       => __( 'Sao lưu & Hệ thống', 'frogcotheme' ),
			'description' => __( 'Xuất/nhập cấu hình JSON, khôi phục mặc định và thông tin môi trường.', 'frogcotheme' ),
			'icon'        => 'dashicons-admin-tools',
			'is_form'     => false,
		),
		'license'     => array(
			'label'       => __( 'Bản quyền', 'frogcotheme' ),
			'description' => __( 'Quản lý mã kích hoạt bản quyền FrogcoTheme.', 'frogcotheme' ),
			'icon'        => 'dashicons-admin-network',
			'is_form'     => false,
		),
	);
}

/**
 * Registers the FrogcoTheme top-level menu and quick submenus.
 */
function frogcotheme_register_admin_menu() {
	$icon_svg = '<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none"><rect x="3" y="3" width="18" height="18" rx="4" fill="#a7aaad"/><path d="M8 16V8h8v2h-5.8v1.3H15v2h-4.8V16H8z" fill="#1d2327"/></svg>';
	$icon_uri = 'data:image/svg+xml;base64,' . base64_encode( $icon_svg );

	add_menu_page(
		__( 'FrogcoTheme', 'frogcotheme' ),
		__( 'FrogcoTheme', 'frogcotheme' ),
		'manage_options',
		'frogcotheme',
		'frogcotheme_render_admin_page',
		$icon_uri,
		59
	);

	$submenus = array(
		'dashboard' => __( 'Tổng quan', 'frogcotheme' ),
		'branding'  => __( 'Thương hiệu', 'frogcotheme' ),
		'design'    => __( 'Màu sắc & Chữ', 'frogcotheme' ),
		'layout'    => __( 'Cấu hình layout', 'frogcotheme' ),
		'contact'   => __( 'Liên hệ & MXH', 'frogcotheme' ),
		'tools'     => __( 'Sao lưu & Hệ thống', 'frogcotheme' ),
		'license'   => __( 'Bản quyền', 'frogcotheme' ),
	);

	foreach ( $submenus as $tab_key => $label ) {
		if ( 'dashboard' === $tab_key ) {
			add_submenu_page(
				'frogcotheme',
				$label . ' — FrogcoTheme',
				$label,
				'manage_options',
				'frogcotheme',
				'frogcotheme_render_admin_page'
			);
		} else {
			add_submenu_page(
				'frogcotheme',
				$label . ' — FrogcoTheme',
				$label,
				'manage_options',
				'frogcotheme-' . $tab_key,
				function () use ( $tab_key ) {
					frogcotheme_render_admin_page( $tab_key );
				}
			);
		}
	}
}
add_action( 'admin_menu', 'frogcotheme_register_admin_menu' );

/**
 * Registers the option via Settings API (fallback for non-JS save).
 */
function frogcotheme_register_settings() {
	register_setting(
		'frogcotheme_settings_group',
		FROGCOTHEME_OPTION_KEY,
		array(
			'type'              => 'array',
			'sanitize_callback' => 'frogcotheme_sanitize_settings',
			'default'           => frogcotheme_get_default_options(),
		)
	);
}
add_action( 'admin_init', 'frogcotheme_register_settings' );

/**
 * Enqueues assets exclusively on the FrogcoTheme admin screen.
 *
 * @param string $hook_suffix Current admin page hook suffix.
 */
function frogcotheme_admin_enqueue_assets( $hook_suffix ) {
	if ( false === strpos( $hook_suffix, 'frogcotheme' ) ) {
		return;
	}

	$version = wp_get_theme()->get( 'Version' );

	wp_enqueue_media();
	wp_enqueue_style( 'wp-color-picker' );

	wp_enqueue_style(
		'frogcotheme-admin',
		get_theme_file_uri( 'assets/css/admin.css' ),
		array( 'wp-color-picker', 'dashicons' ),
		$version
	);

	$css_editor  = wp_enqueue_code_editor( array( 'type' => 'text/css' ) );
	$html_editor = wp_enqueue_code_editor( array( 'type' => 'text/html' ) );

	wp_enqueue_script(
		'frogcotheme-admin',
		get_theme_file_uri( 'assets/js/admin.js' ),
		array( 'jquery', 'wp-color-picker', 'code-editor' ),
		$version,
		true
	);

	wp_enqueue_script(
		'frogcotheme-builder',
		get_theme_file_uri( 'assets/js/builder.js' ),
		array( 'jquery', 'frogcotheme-admin' ),
		$version,
		true
	);

	wp_localize_script(
		'frogcotheme-admin',
		'frogcoAdmin',
		array(
			'ajaxUrl'      => admin_url( 'admin-ajax.php' ),
			'nonce'        => wp_create_nonce( 'frogcotheme_admin_nonce' ),
			'cssEditor'    => $css_editor ? $css_editor : false,
			'htmlEditor'   => $html_editor ? $html_editor : false,
			'builder'      => frogcotheme_get_builder_settings(),
			'headerEls'    => frogcotheme_get_header_elements(),
			'footerEls'    => frogcotheme_get_footer_elements(),
			'i18n'         => array(
				'saving'          => __( 'Đang lưu...', 'frogcotheme' ),
				'saved'           => __( 'Đã lưu cài đặt thành công.', 'frogcotheme' ),
				'saveError'       => __( 'Không thể lưu cài đặt. Vui lòng thử lại.', 'frogcotheme' ),
				'resetConfirm'    => __( 'Khôi phục toàn bộ cài đặt FrogcoTheme về mặc định? Thao tác này không thể hoàn tác.', 'frogcotheme' ),
				'resetSuccess'    => __( 'Đã khôi phục về cài đặt mặc định.', 'frogcotheme' ),
				'copied'          => __( 'Đã sao chép vào clipboard.', 'frogcotheme' ),
				'copyFailed'      => __( 'Không thể sao chép tự động.', 'frogcotheme' ),
				'unsavedWarning'  => __( 'Bạn có thay đổi chưa lưu. Rời trang sẽ mất các thay đổi này.', 'frogcotheme' ),
				'selectImage'     => __( 'Chọn hình ảnh', 'frogcotheme' ),
				'useImage'        => __( 'Sử dụng ảnh này', 'frogcotheme' ),
				'importNoFile'    => __( 'Vui lòng chọn file JSON để nhập.', 'frogcotheme' ),
				'importSuccess'   => __( 'Đã nhập cài đặt thành công. Đang tải lại...', 'frogcotheme' ),
				'importError'     => __( 'File JSON không hợp lệ hoặc bị lỗi.', 'frogcotheme' ),
				'licenseEmpty'    => __( 'Vui lòng nhập mã bản quyền.', 'frogcotheme' ),
				'licenseRequired' => __( 'Máy chủ kích hoạt chưa được kết nối.', 'frogcotheme' ),
			),
		)
	);
}
add_action( 'admin_enqueue_scripts', 'frogcotheme_admin_enqueue_assets' );

/**
 * Handles AJAX settings save.
 */
function frogcotheme_ajax_save_options() {
	check_ajax_referer( 'frogcotheme_admin_nonce', 'nonce' );

	if ( ! current_user_can( 'manage_options' ) ) {
		wp_send_json_error( array( 'message' => __( 'Bạn không có quyền thực hiện thao tác này.', 'frogcotheme' ) ), 403 );
	}

	$raw_settings = isset( $_POST['settings'] ) ? wp_unslash( $_POST['settings'] ) : array(); // phpcs:ignore WordPress.Security.ValidatedSanitizedInput.InputNotSanitized -- Sanitized in frogcotheme_sanitize_settings().
	if ( is_string( $raw_settings ) ) {
		$parsed = array();
		parse_str( $raw_settings, $parsed );
		$raw_settings = isset( $parsed[ FROGCOTHEME_OPTION_KEY ] ) && is_array( $parsed[ FROGCOTHEME_OPTION_KEY ] ) ? $parsed[ FROGCOTHEME_OPTION_KEY ] : array();
	}

	if ( ! is_array( $raw_settings ) ) {
		wp_send_json_error( array( 'message' => __( 'Dữ liệu gửi lên không hợp lệ.', 'frogcotheme' ) ), 400 );
	}

	$sanitized = frogcotheme_sanitize_settings( $raw_settings );
	update_option( FROGCOTHEME_OPTION_KEY, $sanitized );

	wp_send_json_success(
		array(
			'message' => __( 'Đã lưu cài đặt thành công.', 'frogcotheme' ),
		)
	);
}
add_action( 'wp_ajax_frogcotheme_save_options', 'frogcotheme_ajax_save_options' );

/**
 * Handles AJAX reset to default options.
 */
function frogcotheme_ajax_reset_options() {
	check_ajax_referer( 'frogcotheme_admin_nonce', 'nonce' );

	if ( ! current_user_can( 'manage_options' ) ) {
		wp_send_json_error( array( 'message' => __( 'Bạn không có quyền thực hiện thao tác này.', 'frogcotheme' ) ), 403 );
	}

	update_option( FROGCOTHEME_OPTION_KEY, frogcotheme_get_default_options() );

	wp_send_json_success(
		array(
			'message' => __( 'Đã khôi phục cài đặt mặc định.', 'frogcotheme' ),
		)
	);
}
add_action( 'wp_ajax_frogcotheme_reset_options', 'frogcotheme_ajax_reset_options' );

/**
 * Handles JSON settings export download.
 */
function frogcotheme_handle_export_json() {
	if ( ! current_user_can( 'manage_options' ) ) {
		wp_die( esc_html__( 'Bạn không có quyền truy cập.', 'frogcotheme' ), 403 );
	}

	check_admin_referer( 'frogcotheme_export_nonce' );

	$payload = array(
		'theme'       => 'frogcoTheme',
		'version'     => wp_get_theme()->get( 'Version' ),
		'exported_at' => gmdate( 'c' ),
		'settings'    => frogcotheme_get_all_options(),
	);

	$filename = 'frogcotheme-settings-' . gmdate( 'Y-m-d' ) . '.json';

	nocache_headers();
	header( 'Content-Type: application/json; charset=utf-8' );
	header( 'Content-Disposition: attachment; filename="' . $filename . '"' );

	echo wp_json_encode( $payload, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES );
	exit;
}
add_action( 'admin_post_frogcotheme_export_json', 'frogcotheme_handle_export_json' );

/**
 * Handles AJAX JSON settings import.
 */
function frogcotheme_ajax_import_json() {
	check_ajax_referer( 'frogcotheme_admin_nonce', 'nonce' );

	if ( ! current_user_can( 'manage_options' ) ) {
		wp_send_json_error( array( 'message' => __( 'Bạn không có quyền thực hiện thao tác này.', 'frogcotheme' ) ), 403 );
	}

	if ( empty( $_FILES['import_file']['tmp_name'] ) || ! is_uploaded_file( $_FILES['import_file']['tmp_name'] ) ) {
		wp_send_json_error( array( 'message' => __( 'Không tìm thấy file tải lên.', 'frogcotheme' ) ), 400 );
	}

	$file_size = isset( $_FILES['import_file']['size'] ) ? (int) $_FILES['import_file']['size'] : 0;
	if ( $file_size <= 0 || $file_size > 1048576 ) {
		wp_send_json_error( array( 'message' => __( 'Kích thước file phải nhỏ hơn 1MB.', 'frogcotheme' ) ), 400 );
	}

	$file_name = isset( $_FILES['import_file']['name'] ) ? sanitize_file_name( wp_unslash( $_FILES['import_file']['name'] ) ) : '';
	if ( 'json' !== strtolower( pathinfo( $file_name, PATHINFO_EXTENSION ) ) ) {
		wp_send_json_error( array( 'message' => __( 'Chỉ chấp nhận file định dạng .json.', 'frogcotheme' ) ), 400 );
	}

	$raw_content = file_get_contents( $_FILES['import_file']['tmp_name'] ); // phpcs:ignore WordPress.WP.AlternativeFunctions.file_get_contents_file_get_contents
	if ( false === $raw_content ) {
		wp_send_json_error( array( 'message' => __( 'Không thể đọc nội dung file.', 'frogcotheme' ) ), 400 );
	}

	$decoded = json_decode( $raw_content, true );
	if ( ! is_array( $decoded ) ) {
		wp_send_json_error( array( 'message' => __( 'Nội dung JSON không hợp lệ.', 'frogcotheme' ) ), 400 );
	}

	$settings = isset( $decoded['settings'] ) && is_array( $decoded['settings'] ) ? $decoded['settings'] : $decoded;
	$defaults = frogcotheme_get_default_options();
	$merged   = array_intersect_key( $settings, $defaults );

	if ( empty( $merged ) ) {
		wp_send_json_error( array( 'message' => __( 'File JSON không chứa cài đặt tương thích với FrogcoTheme.', 'frogcotheme' ) ), 400 );
	}

	$sanitized = frogcotheme_sanitize_settings( wp_parse_args( $merged, frogcotheme_get_all_options() ) );
	update_option( FROGCOTHEME_OPTION_KEY, $sanitized );

	wp_send_json_success(
		array(
			'message' => __( 'Đã nhập cài đặt thành công.', 'frogcotheme' ),
		)
	);
}
add_action( 'wp_ajax_frogcotheme_import_json', 'frogcotheme_ajax_import_json' );

/**
 * Handles license activation request via filter hook (no fake activation).
 *
 * Developers selling this theme can attach to `frogcotheme_verify_license`
 * to validate against their real licensing server API.
 */
function frogcotheme_ajax_activate_license() {
	check_ajax_referer( 'frogcotheme_admin_nonce', 'nonce' );

	if ( ! current_user_can( 'manage_options' ) ) {
		wp_send_json_error( array( 'message' => __( 'Bạn không có quyền thực hiện thao tác này.', 'frogcotheme' ) ), 403 );
	}

	$license_key = isset( $_POST['license_key'] ) ? trim( sanitize_text_field( wp_unslash( $_POST['license_key'] ) ) ) : '';
	if ( '' === $license_key ) {
		wp_send_json_error( array( 'message' => __( 'Vui lòng nhập mã bản quyền.', 'frogcotheme' ) ), 400 );
	}

	/**
	 * Filters license verification result.
	 *
	 * Return array( 'valid' => true, 'message' => '...' ) on success,
	 * or array( 'valid' => false, 'message' => '...' ) on failure.
	 *
	 * @param array{valid: bool, message: string} $result      Default unconfigured result.
	 * @param string                              $license_key Submitted license key.
	 */
	$result = apply_filters(
		'frogcotheme_verify_license',
		array(
			'valid'   => false,
			'message' => __( 'Chưa cấu hình máy chủ xác thực bản quyền. Kết nối filter frogcotheme_verify_license để kích hoạt trực tuyến.', 'frogcotheme' ),
		),
		$license_key
	);

	if ( ! empty( $result['valid'] ) ) {
		$masked = frogcotheme_mask_license_key( $license_key );

		update_option(
			FROGCOTHEME_LICENSE_KEY,
			array(
				'license_key'  => $license_key,
				'key_masked'   => $masked,
				'status'       => 'active',
				'activated_at' => gmdate( 'Y-m-d H:i:s' ),
				'expires_at'   => isset( $result['expires_at'] ) ? sanitize_text_field( (string) $result['expires_at'] ) : '',
				'is_lifetime'  => ! empty( $result['is_lifetime'] ),
				'product'      => isset( $result['product'] ) ? sanitize_text_field( (string) $result['product'] ) : '',
			),
			false
		);

		wp_send_json_success(
			array(
				'message' => ! empty( $result['message'] ) ? $result['message'] : __( 'Đã kích hoạt bản quyền thành công.', 'frogcotheme' ),
				'status'  => 'active',
				'masked'  => $masked,
			)
		);
	}

	wp_send_json_error(
		array(
			'message' => ! empty( $result['message'] ) ? $result['message'] : __( 'Mã bản quyền không hợp lệ.', 'frogcotheme' ),
		),
		400
	);
}
add_action( 'wp_ajax_frogcotheme_activate_license', 'frogcotheme_ajax_activate_license' );

/**
 * Handles license deactivation.
 */
function frogcotheme_ajax_deactivate_license() {
	check_ajax_referer( 'frogcotheme_admin_nonce', 'nonce' );

	if ( ! current_user_can( 'manage_options' ) ) {
		wp_send_json_error( array( 'message' => __( 'Bạn không có quyền thực hiện thao tác này.', 'frogcotheme' ) ), 403 );
	}

	$license = frogcotheme_get_license_data();

	/**
	 * Action fired when deactivating a license.
	 *
	 * @param array{key_masked: string, status: string, activated_at: string} $license Current license data.
	 */
	do_action( 'frogcotheme_deactivate_license', $license );

	delete_option( FROGCOTHEME_LICENSE_KEY );

	wp_send_json_success(
		array(
			'message' => __( 'Đã hủy kích hoạt bản quyền trên trang này.', 'frogcotheme' ),
		)
	);
}
add_action( 'wp_ajax_frogcotheme_deactivate_license', 'frogcotheme_ajax_deactivate_license' );

/**
 * Collects real system environment information for the Tools tab.
 *
 * @return array<int, array{label: string, value: string}>
 */
function frogcotheme_get_system_info() {
	global $wp_version;

	$theme          = wp_get_theme();
	$active_plugins = get_option( 'active_plugins', array() );
	$templates_dir  = get_theme_file_path( 'templates' );
	$patterns_dir   = get_theme_file_path( 'patterns' );
	$template_count = is_dir( $templates_dir ) ? count( glob( $templates_dir . '/*.html' ) ?: array() ) : 0;
	$pattern_count  = is_dir( $patterns_dir ) ? count( glob( $patterns_dir . '/*.php' ) ?: array() ) : 0;

	return array(
		array(
			'label' => __( 'Phiên bản theme', 'frogcotheme' ),
			'value' => $theme->get( 'Version' ),
		),
		array(
			'label' => __( 'Phiên bản WordPress', 'frogcotheme' ),
			'value' => $wp_version,
		),
		array(
			'label' => __( 'Phiên bản PHP', 'frogcotheme' ),
			'value' => PHP_VERSION,
		),
		array(
			'label' => __( 'Memory Limit', 'frogcotheme' ),
			'value' => WP_MEMORY_LIMIT,
		),
		array(
			'label' => __( 'Max Upload Size', 'frogcotheme' ),
			'value' => size_format( wp_max_upload_size() ),
		),
		array(
			'label' => __( 'HTTPS / SSL', 'frogcotheme' ),
			'value' => is_ssl() ? __( 'Đang bật', 'frogcotheme' ) : __( 'Chưa bật', 'frogcotheme' ),
		),
		array(
			'label' => __( 'Multisite', 'frogcotheme' ),
			'value' => is_multisite() ? __( 'Có', 'frogcotheme' ) : __( 'Không', 'frogcotheme' ),
		),
		array(
			'label' => __( 'Plugin đang kích hoạt', 'frogcotheme' ),
			'value' => (string) ( is_array( $active_plugins ) ? count( $active_plugins ) : 0 ),
		),
		array(
			'label' => __( 'Block Templates / Patterns', 'frogcotheme' ),
			'value' => sprintf( '%d templates / %d patterns', $template_count, $pattern_count ),
		),
		array(
			'label' => __( 'Cấu trúc đường dẫn', 'frogcotheme' ),
			'value' => get_option( 'permalink_structure' ) ? (string) get_option( 'permalink_structure' ) : __( 'Mặc định (?p=123)', 'frogcotheme' ),
		),
	);
}

/**
 * Helper to render a toggle switch field.
 *
 * @param string $key         Option key.
 * @param string $label       Field label.
 * @param string $description Helper description.
 * @param mixed  $value       Current value.
 */
function frogcotheme_ui_toggle( $key, $label, $description, $value ) {
	?>
	<div class="ft-field ft-field--toggle">
		<div class="ft-field__info">
			<label class="ft-field__label" for="ft-<?php echo esc_attr( $key ); ?>"><?php echo esc_html( $label ); ?></label>
			<?php if ( '' !== $description ) : ?>
				<p class="ft-field__desc"><?php echo esc_html( $description ); ?></p>
			<?php endif; ?>
		</div>
		<div class="ft-field__control">
			<label class="ft-switch">
				<input type="hidden" name="<?php echo esc_attr( FROGCOTHEME_OPTION_KEY . '[' . $key . ']' ); ?>" value="0" />
				<input type="checkbox" id="ft-<?php echo esc_attr( $key ); ?>" name="<?php echo esc_attr( FROGCOTHEME_OPTION_KEY . '[' . $key . ']' ); ?>" value="1" <?php checked( (bool) $value ); ?> />
				<span class="ft-switch__track" aria-hidden="true"></span>
			</label>
		</div>
	</div>
	<?php
}

/**
 * Helper to render a media uploader field.
 *
 * @param string $key         Option key.
 * @param string $label       Field label.
 * @param string $description Helper description.
 * @param int    $image_id    Attachment ID.
 */
function frogcotheme_ui_media( $key, $label, $description, $image_id ) {
	$image_id = absint( $image_id );
	$url      = $image_id > 0 ? wp_get_attachment_image_url( $image_id, 'medium' ) : '';
	?>
	<div class="ft-field">
		<div class="ft-field__info">
			<label class="ft-field__label" for="ft-<?php echo esc_attr( $key ); ?>"><?php echo esc_html( $label ); ?></label>
			<?php if ( '' !== $description ) : ?>
				<p class="ft-field__desc"><?php echo esc_html( $description ); ?></p>
			<?php endif; ?>
		</div>
		<div class="ft-field__control ft-media" data-target="<?php echo esc_attr( $key ); ?>">
			<input type="hidden" id="ft-<?php echo esc_attr( $key ); ?>" name="<?php echo esc_attr( FROGCOTHEME_OPTION_KEY . '[' . $key . ']' ); ?>" value="<?php echo esc_attr( $image_id ); ?>" class="ft-media__input" />
			<div class="ft-media__preview <?php echo $url ? 'has-image' : ''; ?>">
				<?php if ( $url ) : ?>
					<img src="<?php echo esc_url( $url ); ?>" alt="" />
				<?php else : ?>
					<span class="dashicons dashicons-format-image" aria-hidden="true"></span>
				<?php endif; ?>
			</div>
			<div class="ft-media__actions">
				<button type="button" class="button ft-media__select"><?php esc_html_e( 'Chọn ảnh', 'frogcotheme' ); ?></button>
				<button type="button" class="button-link ft-media__remove <?php echo $url ? '' : 'is-hidden'; ?>"><?php esc_html_e( 'Gỡ ảnh', 'frogcotheme' ); ?></button>
			</div>
		</div>
	</div>
	<?php
}

/**
 * Helper to render a color picker field.
 *
 * @param string $key         Option key.
 * @param string $label       Field label.
 * @param string $description Helper description.
 * @param string $value       Current hex color.
 * @param string $default     Default hex color.
 */
function frogcotheme_ui_color( $key, $label, $description, $value, $default ) {
	?>
	<div class="ft-field ft-field--color">
		<div class="ft-field__info">
			<label class="ft-field__label" for="ft-<?php echo esc_attr( $key ); ?>"><?php echo esc_html( $label ); ?></label>
			<?php if ( '' !== $description ) : ?>
				<p class="ft-field__desc"><?php echo esc_html( $description ); ?></p>
			<?php endif; ?>
		</div>
		<div class="ft-field__control">
			<input
				type="text"
				id="ft-<?php echo esc_attr( $key ); ?>"
				name="<?php echo esc_attr( FROGCOTHEME_OPTION_KEY . '[' . $key . ']' ); ?>"
				value="<?php echo esc_attr( $value ); ?>"
				data-default-color="<?php echo esc_attr( $default ); ?>"
				data-preview-key="<?php echo esc_attr( $key ); ?>"
				class="ft-color-picker"
			/>
		</div>
	</div>
	<?php
}

/**
 * Helper to render a range slider with numeric readout.
 *
 * @param string $key         Option key.
 * @param string $label       Field label.
 * @param string $description Helper description.
 * @param int    $value       Current integer value.
 * @param int    $min         Minimum value.
 * @param int    $max         Maximum value.
 * @param string $unit        Unit label (e.g., px).
 */
function frogcotheme_ui_range( $key, $label, $description, $value, $min, $max, $unit = 'px' ) {
	?>
	<div class="ft-field">
		<div class="ft-field__info">
			<label class="ft-field__label" for="ft-<?php echo esc_attr( $key ); ?>"><?php echo esc_html( $label ); ?></label>
			<?php if ( '' !== $description ) : ?>
				<p class="ft-field__desc"><?php echo esc_html( $description ); ?></p>
			<?php endif; ?>
		</div>
		<div class="ft-field__control ft-range">
			<input
				type="range"
				id="ft-<?php echo esc_attr( $key ); ?>"
				name="<?php echo esc_attr( FROGCOTHEME_OPTION_KEY . '[' . $key . ']' ); ?>"
				value="<?php echo esc_attr( (int) $value ); ?>"
				min="<?php echo esc_attr( $min ); ?>"
				max="<?php echo esc_attr( $max ); ?>"
				data-preview-key="<?php echo esc_attr( $key ); ?>"
				class="ft-range__input"
			/>
			<span class="ft-range__value"><strong data-range-for="ft-<?php echo esc_attr( $key ); ?>"><?php echo esc_html( (int) $value ); ?></strong><?php echo esc_html( $unit ); ?></span>
		</div>
	</div>
	<?php
}

/**
 * Renders the main FrogcoTheme admin page.
 *
 * @param string $forced_tab Optional tab key forced by a submenu callback.
 */
function frogcotheme_render_admin_page( $forced_tab = '' ) {
	if ( ! current_user_can( 'manage_options' ) ) {
		return;
	}

	global $wp_version;

	$tabs       = frogcotheme_get_admin_tabs();
	$raw_tab    = '' !== $forced_tab ? $forced_tab : ( isset( $_GET['tab'] ) ? sanitize_key( wp_unslash( $_GET['tab'] ) ) : 'dashboard' );
	$active_tab = isset( $tabs[ $raw_tab ] ) ? $raw_tab : 'dashboard';

	$options    = frogcotheme_get_all_options();
	$defaults   = frogcotheme_get_default_options();
	$license    = frogcotheme_get_license_data();
	$theme      = wp_get_theme();
	$sys_info   = frogcotheme_get_system_info();
	$templates  = glob( get_theme_file_path( 'templates' ) . '/*.html' ) ?: array();
	$patterns   = glob( get_theme_file_path( 'patterns' ) . '/*.php' ) ?: array();
	$shortcodes = array(
		array( 'code' => '[frogco_logo]', 'desc' => __( 'Logo thương hiệu (tự đổi logo nền tối)', 'frogcotheme' ) ),
		array( 'code' => '[frogco_tagline]', 'desc' => __( 'Khẩu hiệu thương hiệu', 'frogcotheme' ) ),
		array( 'code' => '[frogco_contact_list]', 'desc' => __( 'Danh sách liên hệ đầy đủ (tự ẩn mục trống)', 'frogcotheme' ) ),
		array( 'code' => '[frogco_contact type="phone"]', 'desc' => __( 'Số điện thoại có link gọi', 'frogcotheme' ) ),
		array( 'code' => '[frogco_contact type="email"]', 'desc' => __( 'Email liên hệ chống spam', 'frogcotheme' ) ),
		array( 'code' => '[frogco_contact type="address"]', 'desc' => __( 'Địa chỉ', 'frogcotheme' ) ),
		array( 'code' => '[frogco_contact type="hours"]', 'desc' => __( 'Giờ làm việc', 'frogcotheme' ) ),
		array( 'code' => '[frogco_social]', 'desc' => __( 'Danh sách mạng xã hội', 'frogcotheme' ) ),
		array( 'code' => '[frogco_copyright]', 'desc' => __( 'Dòng bản quyền footer', 'frogcotheme' ) ),
	);
	?>
	<div class="wrap ft-admin" id="frogcotheme-admin" data-active-tab="<?php echo esc_attr( $active_tab ); ?>">
		<!-- Top bar -->
		<header class="ft-header">
			<div class="ft-header__brand">
				<span class="ft-logo-mark" aria-hidden="true">F</span>
				<div>
					<div class="ft-header__title-row">
						<h1>FrogcoTheme</h1>
						<span class="ft-badge">v<?php echo esc_html( $theme->get( 'Version' ) ); ?></span>
						<span class="ft-status-pill <?php echo 'active' === $license['status'] ? 'is-active' : 'is-neutral'; ?>">
							<?php echo 'active' === $license['status'] ? esc_html__( 'Đã kích hoạt', 'frogcotheme' ) : esc_html__( 'Chưa kích hoạt', 'frogcotheme' ); ?>
						</span>
					</div>
					<p class="ft-header__subtitle"><?php esc_html_e( 'Bảng điều khiển cài đặt giao diện', 'frogcotheme' ); ?></p>
				</div>
			</div>
			<div class="ft-header__actions">
				<a href="<?php echo esc_url( admin_url( 'site-editor.php' ) ); ?>" class="button ft-btn-ghost">
					<span class="dashicons dashicons-layout" aria-hidden="true"></span>
					<?php esc_html_e( 'Site Editor', 'frogcotheme' ); ?>
				</a>
				<a href="<?php echo esc_url( home_url( '/' ) ); ?>" target="_blank" rel="noopener noreferrer" class="button ft-btn-ghost">
					<span class="dashicons dashicons-external" aria-hidden="true"></span>
					<?php esc_html_e( 'Xem trang web', 'frogcotheme' ); ?>
				</a>
				<button type="button" class="button button-primary ft-btn-save" id="ft-save-top">
					<span class="dashicons dashicons-saved" aria-hidden="true"></span>
					<span class="ft-btn-save__text"><?php esc_html_e( 'Lưu thay đổi', 'frogcotheme' ); ?></span>
				</button>
			</div>
		</header>

		<div class="ft-toast" id="ft-toast" role="status" aria-live="polite"></div>

		<div class="ft-layout">
			<!-- Navigation Sidebar -->
			<nav class="ft-sidebar" aria-label="<?php esc_attr_e( 'Menu cài đặt FrogcoTheme', 'frogcotheme' ); ?>">
				<ul class="ft-nav">
					<?php foreach ( $tabs as $tab_key => $tab ) : ?>
						<li>
							<a
								href="<?php echo esc_url( admin_url( 'admin.php?page=frogcotheme&tab=' . $tab_key ) ); ?>"
								class="ft-nav__item <?php echo $active_tab === $tab_key ? 'is-active' : ''; ?>"
								data-tab="<?php echo esc_attr( $tab_key ); ?>"
								data-is-form="<?php echo $tab['is_form'] ? '1' : '0'; ?>"
							>
								<span class="dashicons <?php echo esc_attr( $tab['icon'] ); ?>" aria-hidden="true"></span>
								<span><?php echo esc_html( $tab['label'] ); ?></span>
							</a>
						</li>
					<?php endforeach; ?>
				</ul>
			</nav>

			<!-- Main Content -->
			<main class="ft-main">
				<!-- Tab: Dashboard -->
				<section class="ft-panel <?php echo 'dashboard' === $active_tab ? 'is-active' : ''; ?>" data-panel="dashboard">
					<div class="ft-panel__head">
						<h2><?php esc_html_e( 'Tổng quan', 'frogcotheme' ); ?></h2>
						<p><?php echo esc_html( $tabs['dashboard']['description'] ); ?></p>
					</div>

					<div class="ft-stats-grid">
						<div class="ft-stat-card">
							<span class="ft-stat-card__label"><?php esc_html_e( 'Phiên bản theme', 'frogcotheme' ); ?></span>
							<strong class="ft-stat-card__value"><?php echo esc_html( $theme->get( 'Version' ) ); ?></strong>
						</div>
						<div class="ft-stat-card">
							<span class="ft-stat-card__label"><?php esc_html_e( 'WordPress', 'frogcotheme' ); ?></span>
							<strong class="ft-stat-card__value"><?php echo esc_html( $wp_version ); ?></strong>
						</div>
						<div class="ft-stat-card">
							<span class="ft-stat-card__label"><?php esc_html_e( 'Templates', 'frogcotheme' ); ?></span>
							<strong class="ft-stat-card__value"><?php echo esc_html( (string) count( $templates ) ); ?></strong>
						</div>
						<div class="ft-stat-card">
							<span class="ft-stat-card__label"><?php esc_html_e( 'Patterns', 'frogcotheme' ); ?></span>
							<strong class="ft-stat-card__value"><?php echo esc_html( (string) count( $patterns ) ); ?></strong>
						</div>
					</div>

					<div class="ft-card">
						<div class="ft-card__head">
							<h3><?php esc_html_e( 'Trình chỉnh sửa giao diện (Studio riêng)', 'frogcotheme' ); ?></h3>
							<p><?php esc_html_e( 'Mở toàn màn hình không kèm giao diện quản trị WordPress, xem trước trực tiếp.', 'frogcotheme' ); ?></p>
						</div>
						<div class="ft-preset-grid" style="grid-template-columns:repeat(3,minmax(0,1fr));">
							<a href="<?php echo esc_url( frogcotheme_get_editor_url( 'header' ) ); ?>" class="ft-preset-btn" style="text-decoration:none;">
								<strong><?php esc_html_e( 'Header Editor', 'frogcotheme' ); ?> &rarr;</strong>
								<small><?php esc_html_e( 'Thiết kế 3 hàng × 3 cột', 'frogcotheme' ); ?></small>
							</a>
							<a href="<?php echo esc_url( admin_url( 'edit.php?post_type=page' ) ); ?>" class="ft-preset-btn" style="text-decoration:none;">
								<strong><?php esc_html_e( 'Page / Post Editor', 'frogcotheme' ); ?> &rarr;</strong>
								<small><?php esc_html_e( 'Chỉnh sửa & lưu content từng trang', 'frogcotheme' ); ?></small>
							</a>
							<a href="<?php echo esc_url( frogcotheme_get_editor_url( 'footer' ) ); ?>" class="ft-preset-btn" style="text-decoration:none;">
								<strong><?php esc_html_e( 'Footer Editor', 'frogcotheme' ); ?> &rarr;</strong>
								<small><?php esc_html_e( 'Lưới 1–4 cột & thanh bản quyền', 'frogcotheme' ); ?></small>
							</a>
						</div>
					</div>

					<div class="ft-card">
						<div class="ft-card__head">
							<h3><?php esc_html_e( 'Lối tắt nhanh', 'frogcotheme' ); ?></h3>
						</div>
						<div class="ft-quick-links">
							<a href="<?php echo esc_url( admin_url( 'site-editor.php?postType=wp_template' ) ); ?>" class="ft-quick-link">
								<span class="dashicons dashicons-welcome-widgets-menus" aria-hidden="true"></span>
								<span>
									<strong><?php esc_html_e( 'Quản lý Templates', 'frogcotheme' ); ?></strong>
									<small><?php esc_html_e( 'Chỉnh sửa bố cục trang bài viết, lưu trữ, 404.', 'frogcotheme' ); ?></small>
								</span>
							</a>
							<a href="<?php echo esc_url( admin_url( 'site-editor.php?path=%2Fwp_global_styles' ) ); ?>" class="ft-quick-link">
								<span class="dashicons dashicons-admin-customizer" aria-hidden="true"></span>
								<span>
									<strong><?php esc_html_e( 'Global Styles', 'frogcotheme' ); ?></strong>
									<small><?php esc_html_e( 'Chuyển đổi biến thể màu Sáng/Tối trực tiếp.', 'frogcotheme' ); ?></small>
								</span>
							</a>
							<a href="<?php echo esc_url( admin_url( 'site-editor.php?postType=wp_template_part' ) ); ?>" class="ft-quick-link">
								<span class="dashicons dashicons-schedule" aria-hidden="true"></span>
								<span>
									<strong><?php esc_html_e( 'Header & Footer Parts', 'frogcotheme' ); ?></strong>
									<small><?php esc_html_e( 'Thiết kế đầu trang và chân trang bằng block.', 'frogcotheme' ); ?></small>
								</span>
							</a>
							<a href="<?php echo esc_url( admin_url( 'admin.php?page=frogcotheme&tab=design' ) ); ?>" class="ft-quick-link" data-jump-tab="design">
								<span class="dashicons dashicons-art" aria-hidden="true"></span>
								<span>
									<strong><?php esc_html_e( 'Bảng màu & Thương hiệu', 'frogcotheme' ); ?></strong>
									<small><?php esc_html_e( 'Đổi màu chủ đạo, logo, bo góc, cỡ chữ.', 'frogcotheme' ); ?></small>
								</span>
							</a>
						</div>
					</div>

					<div class="ft-card">
						<div class="ft-card__head">
							<h3><?php esc_html_e( 'Shortcode sẵn có', 'frogcotheme' ); ?></h3>
							<p><?php esc_html_e( 'Sao chép và dán vào khối Shortcode trong bất kỳ trang hoặc template part nào.', 'frogcotheme' ); ?></p>
						</div>
						<table class="ft-table">
							<thead>
								<tr>
									<th><?php esc_html_e( 'Shortcode', 'frogcotheme' ); ?></th>
									<th><?php esc_html_e( 'Mô tả', 'frogcotheme' ); ?></th>
									<th class="ft-table__action"><?php esc_html_e( 'Sao chép', 'frogcotheme' ); ?></th>
								</tr>
							</thead>
							<tbody>
								<?php foreach ( $shortcodes as $sc ) : ?>
									<tr>
										<td><code><?php echo esc_html( $sc['code'] ); ?></code></td>
										<td><?php echo esc_html( $sc['desc'] ); ?></td>
										<td class="ft-table__action">
											<button type="button" class="button button-small ft-copy-btn" data-copy="<?php echo esc_attr( $sc['code'] ); ?>">
												<?php esc_html_e( 'Copy', 'frogcotheme' ); ?>
											</button>
										</td>
									</tr>
								<?php endforeach; ?>
							</tbody>
						</table>
					</div>
				</section>

				<!-- Settings Form covering all option tabs -->
				<form id="ft-settings-form" method="post" action="options.php">
					<?php settings_fields( 'frogcotheme_settings_group' ); ?>

					<!-- Tab: Branding -->
					<section class="ft-panel <?php echo 'branding' === $active_tab ? 'is-active' : ''; ?>" data-panel="branding">
						<div class="ft-panel__head">
							<h2><?php esc_html_e( 'Thương hiệu', 'frogcotheme' ); ?></h2>
							<p><?php echo esc_html( $tabs['branding']['description'] ); ?></p>
						</div>

						<div class="ft-card">
							<div class="ft-field">
								<div class="ft-field__info">
									<label class="ft-field__label" for="ft-brand_name"><?php esc_html_e( 'Tên thương hiệu', 'frogcotheme' ); ?></label>
									<p class="ft-field__desc"><?php esc_html_e( 'Để trống sẽ dùng tên website mặc định trong WordPress.', 'frogcotheme' ); ?></p>
								</div>
								<div class="ft-field__control">
									<input type="text" id="ft-brand_name" name="<?php echo esc_attr( FROGCOTHEME_OPTION_KEY . '[brand_name]' ); ?>" value="<?php echo esc_attr( $options['brand_name'] ); ?>" class="regular-text" placeholder="<?php echo esc_attr( get_bloginfo( 'name' ) ); ?>" />
								</div>
							</div>

							<div class="ft-field">
								<div class="ft-field__info">
									<label class="ft-field__label" for="ft-brand_tagline"><?php esc_html_e( 'Khẩu hiệu (Tagline)', 'frogcotheme' ); ?></label>
									<p class="ft-field__desc"><?php esc_html_e( 'Mô tả ngắn gọn về thương hiệu.', 'frogcotheme' ); ?></p>
								</div>
								<div class="ft-field__control">
									<input type="text" id="ft-brand_tagline" name="<?php echo esc_attr( FROGCOTHEME_OPTION_KEY . '[brand_tagline]' ); ?>" value="<?php echo esc_attr( $options['brand_tagline'] ); ?>" class="regular-text" />
								</div>
							</div>

							<?php
							frogcotheme_ui_media( 'logo_id', __( 'Logo chính', 'frogcotheme' ), __( 'Hiển thị qua shortcode [frogco_logo] hoặc vị trí logo giao diện.', 'frogcotheme' ), (int) $options['logo_id'] );
							frogcotheme_ui_media( 'logo_dark_id', __( 'Logo nền tối', 'frogcotheme' ), __( 'Dành cho giao diện hoặc header nền tối.', 'frogcotheme' ), (int) $options['logo_dark_id'] );
							frogcotheme_ui_range( 'logo_width', __( 'Chiều rộng tối đa Logo', 'frogcotheme' ), __( 'Giới hạn kích thước hiển thị logo theo chiều ngang.', 'frogcotheme' ), (int) $options['logo_width'], 40, 480, 'px' );
							frogcotheme_ui_media( 'favicon_id', __( 'Favicon dự phòng', 'frogcotheme' ), __( 'Tự động dùng nếu chưa thiết lập Site Icon trong WordPress.', 'frogcotheme' ), (int) $options['favicon_id'] );
							?>
						</div>
					</section>

					<!-- Tab: Design (Colors & Typography & Layout width) -->
					<section class="ft-panel <?php echo 'design' === $active_tab ? 'is-active' : ''; ?>" data-panel="design">
						<div class="ft-panel__head">
							<h2><?php esc_html_e( 'Màu sắc & Chữ', 'frogcotheme' ); ?></h2>
							<p><?php echo esc_html( $tabs['design']['description'] ); ?></p>
						</div>

						<!-- Live Mini Preview -->
						<div class="ft-card ft-preview-card">
							<div class="ft-card__head">
								<h3><?php esc_html_e( 'Xem trước trực tiếp', 'frogcotheme' ); ?></h3>
							</div>
							<div class="ft-live-preview" id="ft-live-preview" style="background:<?php echo esc_attr( $options['color_base'] ); ?>;color:<?php echo esc_attr( $options['color_contrast'] ); ?>;border-radius:<?php echo esc_attr( (int) $options['border_radius'] ); ?>px;">
								<div class="ft-live-preview__surface" style="background:<?php echo esc_attr( $options['color_surface'] ); ?>;border-radius:<?php echo esc_attr( (int) $options['border_radius'] ); ?>px;">
									<h4 style="font-weight:<?php echo esc_attr( $options['heading_weight'] ); ?>;color:<?php echo esc_attr( $options['color_contrast'] ); ?>;">
										<?php esc_html_e( 'Tiêu đề mẫu FrogcoTheme', 'frogcotheme' ); ?>
									</h4>
									<p style="color:<?php echo esc_attr( $options['color_muted'] ); ?>;font-size:<?php echo esc_attr( (int) $options['base_font_size'] ); ?>px;line-height:<?php echo esc_attr( $options['base_line_height'] ); ?>;">
										<?php esc_html_e( 'Đoạn văn bản minh họa bảng màu, cỡ chữ và độ bo góc áp dụng lên giao diện thật.', 'frogcotheme' ); ?>
									</p>
									<span class="ft-live-preview__btn" style="background:<?php echo esc_attr( $options['color_primary'] ); ?>;border-radius:<?php echo esc_attr( (int) $options['border_radius'] ); ?>px;">
										<?php esc_html_e( 'Nút hành động', 'frogcotheme' ); ?>
									</span>
								</div>
							</div>
						</div>

						<div class="ft-card">
							<div class="ft-card__head">
								<h3><?php esc_html_e( 'Bảng màu hệ thống', 'frogcotheme' ); ?></h3>
							</div>
							<?php
							frogcotheme_ui_color( 'color_primary', __( 'Màu chủ đạo (Primary)', 'frogcotheme' ), __( 'Dùng cho nút bấm, liên kết và điểm nhấn.', 'frogcotheme' ), $options['color_primary'], $defaults['color_primary'] );
							frogcotheme_ui_color( 'color_primary_dark', __( 'Màu chủ đạo đậm (Hover)', 'frogcotheme' ), __( 'Dùng khi rê chuột lên nút hoặc liên kết.', 'frogcotheme' ), $options['color_primary_dark'], $defaults['color_primary_dark'] );
							frogcotheme_ui_color( 'color_base', __( 'Màu nền chính (Base)', 'frogcotheme' ), __( 'Màu nền mặc định của trang.', 'frogcotheme' ), $options['color_base'], $defaults['color_base'] );
							frogcotheme_ui_color( 'color_contrast', __( 'Màu chữ chính (Contrast)', 'frogcotheme' ), __( 'Màu văn bản và tiêu đề chính.', 'frogcotheme' ), $options['color_contrast'], $defaults['color_contrast'] );
							frogcotheme_ui_color( 'color_surface', __( 'Màu nền phụ (Surface)', 'frogcotheme' ), __( 'Dùng cho thẻ, đường viền nhẹ, khung nổi bật.', 'frogcotheme' ), $options['color_surface'], $defaults['color_surface'] );
							frogcotheme_ui_color( 'color_muted', __( 'Màu chữ phụ (Muted)', 'frogcotheme' ), __( 'Dùng cho ngày đăng, chú thích, văn bản phụ.', 'frogcotheme' ), $options['color_muted'], $defaults['color_muted'] );
							?>
						</div>

						<div class="ft-card">
							<div class="ft-card__head">
								<h3><?php esc_html_e( 'Khung bố cục & Kiểu chữ', 'frogcotheme' ); ?></h3>
							</div>
							<?php
							frogcotheme_ui_range( 'border_radius', __( 'Bo góc (Border Radius)', 'frogcotheme' ), __( 'Áp dụng cho nút bấm và thành phần giao diện.', 'frogcotheme' ), (int) $options['border_radius'], 0, 32, 'px' );
							frogcotheme_ui_range( 'content_width', __( 'Độ rộng nội dung (Content)', 'frogcotheme' ), __( 'Chiều rộng cột đọc bài viết tiêu chuẩn.', 'frogcotheme' ), (int) $options['content_width'], 560, 1200, 'px' );
							frogcotheme_ui_range( 'wide_width', __( 'Độ rộng khung lớn (Wide)', 'frogcotheme' ), __( 'Chiều rộng cho khối căn rộng (alignwide).', 'frogcotheme' ), (int) $options['wide_width'], 960, 1600, 'px' );
							frogcotheme_ui_range( 'base_font_size', __( 'Cỡ chữ cơ bản', 'frogcotheme' ), __( 'Áp dụng cho nội dung đoạn văn bản chính.', 'frogcotheme' ), (int) $options['base_font_size'], 13, 22, 'px' );
							?>

							<div class="ft-field">
								<div class="ft-field__info">
									<label class="ft-field__label" for="ft-base_line_height"><?php esc_html_e( 'Giãn dòng (Line Height)', 'frogcotheme' ); ?></label>
								</div>
								<div class="ft-field__control">
									<select id="ft-base_line_height" name="<?php echo esc_attr( FROGCOTHEME_OPTION_KEY . '[base_line_height]' ); ?>" data-preview-key="base_line_height">
										<?php foreach ( array( '1.4', '1.5', '1.6', '1.7', '1.8' ) as $lh ) : ?>
											<option value="<?php echo esc_attr( $lh ); ?>" <?php selected( $options['base_line_height'], $lh ); ?>><?php echo esc_html( $lh ); ?></option>
										<?php endforeach; ?>
									</select>
								</div>
							</div>

							<div class="ft-field">
								<div class="ft-field__info">
									<label class="ft-field__label" for="ft-heading_weight"><?php esc_html_e( 'Độ đậm tiêu đề', 'frogcotheme' ); ?></label>
								</div>
								<div class="ft-field__control">
									<select id="ft-heading_weight" name="<?php echo esc_attr( FROGCOTHEME_OPTION_KEY . '[heading_weight]' ); ?>" data-preview-key="heading_weight">
										<?php
										$weights = array(
											'500' => 'Medium (500)',
											'600' => 'SemiBold (600)',
											'700' => 'Bold (700)',
											'800' => 'ExtraBold (800)',
										);
										foreach ( $weights as $val => $text ) :
											?>
											<option value="<?php echo esc_attr( $val ); ?>" <?php selected( $options['heading_weight'], $val ); ?>><?php echo esc_html( $text ); ?></option>
										<?php endforeach; ?>
									</select>
								</div>
							</div>
						</div>
					</section>

					<!-- Tab: Cấu hình layout (3 sub-tabs: Header, Body, Footer) -->
					<section class="ft-panel <?php echo 'layout' === $active_tab ? 'is-active' : ''; ?>" data-panel="layout">
						<div class="ft-panel__head">
							<h2><?php esc_html_e( 'Cấu hình layout', 'frogcotheme' ); ?></h2>
							<p><?php echo esc_html( $tabs['layout']['description'] ); ?></p>
						</div>

						<div class="ft-subtabs" role="tablist" aria-label="<?php esc_attr_e( 'Chọn khu vực layout', 'frogcotheme' ); ?>">
							<button type="button" role="tab" class="ft-subtab is-active" data-subtab="layout-header" aria-selected="true">
								<span class="dashicons dashicons-table-row-before" aria-hidden="true"></span>
								<span>Header</span>
							</button>
							<button type="button" role="tab" class="ft-subtab" data-subtab="layout-body" aria-selected="false">
								<span class="dashicons dashicons-columns" aria-hidden="true"></span>
								<span>Body</span>
							</button>
							<button type="button" role="tab" class="ft-subtab" data-subtab="layout-footer" aria-selected="false">
								<span class="dashicons dashicons-table-row-after" aria-hidden="true"></span>
								<span>Footer</span>
							</button>
						</div>

						<!-- Sub-tab: Header -->
						<div class="ft-subpanel is-active" data-subpanel="layout-header">
							<?php
							if ( function_exists( 'frogcotheme_render_layout_header_config' ) ) {
								frogcotheme_render_layout_header_config();
							}
							?>
							<div class="ft-card">
								<div class="ft-card__head">
									<h3><?php esc_html_e( 'Hành vi & Thanh thông báo (Topbar)', 'frogcotheme' ); ?></h3>
								</div>
								<?php
								frogcotheme_ui_toggle( 'sticky_header', __( 'Ghim Header khi cuộn (Sticky)', 'frogcotheme' ), __( 'Giữ thanh menu luôn cố định ở cạnh trên màn hình.', 'frogcotheme' ), $options['sticky_header'] );
								frogcotheme_ui_toggle( 'smooth_scroll', __( 'Cuộn mượt (Smooth Scroll)', 'frogcotheme' ), __( 'Hiệu ứng cuộn mượt cho liên kết neo trong trang.', 'frogcotheme' ), $options['smooth_scroll'] );
								frogcotheme_ui_toggle( 'topbar_enable', __( 'Bật Topbar thông báo', 'frogcotheme' ), __( 'Hiển thị một dải thông báo nhỏ phía trên header.', 'frogcotheme' ), $options['topbar_enable'] );
								?>
								<div class="ft-field">
									<div class="ft-field__info">
										<label class="ft-field__label" for="ft-topbar_text"><?php esc_html_e( 'Nội dung Topbar', 'frogcotheme' ); ?></label>
										<p class="ft-field__desc"><?php esc_html_e( 'Hỗ trợ văn bản và liên kết HTML cơ bản.', 'frogcotheme' ); ?></p>
									</div>
									<div class="ft-field__control">
										<textarea id="ft-topbar_text" name="<?php echo esc_attr( FROGCOTHEME_OPTION_KEY . '[topbar_text]' ); ?>" rows="2" class="large-text"><?php echo esc_textarea( $options['topbar_text'] ); ?></textarea>
									</div>
								</div>
								<?php
								frogcotheme_ui_color( 'topbar_bg', __( 'Màu nền Topbar', 'frogcotheme' ), '', $options['topbar_bg'], $defaults['topbar_bg'] );
								frogcotheme_ui_color( 'topbar_color', __( 'Màu chữ Topbar', 'frogcotheme' ), '', $options['topbar_color'], $defaults['topbar_color'] );
								?>
							</div>
						</div>

						<!-- Sub-tab: Body -->
						<div class="ft-subpanel" data-subpanel="layout-body">
							<?php
							if ( function_exists( 'frogcotheme_render_layout_body_config' ) ) {
								frogcotheme_render_layout_body_config();
							}
							?>
							<div class="ft-card">
								<div class="ft-card__head">
									<h3><?php esc_html_e( 'Tiện ích hiển thị trang', 'frogcotheme' ); ?></h3>
								</div>
								<?php frogcotheme_ui_toggle( 'back_to_top', __( 'Nút lên đầu trang (Back to Top)', 'frogcotheme' ), __( 'Hiển thị nút cuộn nhanh khi người dùng cuộn xuống.', 'frogcotheme' ), $options['back_to_top'] ); ?>
							</div>
						</div>

						<!-- Sub-tab: Footer -->
						<div class="ft-subpanel" data-subpanel="layout-footer">
							<?php
							if ( function_exists( 'frogcotheme_render_layout_footer_config' ) ) {
								frogcotheme_render_layout_footer_config();
							}
							?>
							<div class="ft-card">
								<div class="ft-card__head">
									<h3><?php esc_html_e( 'Nội dung bản quyền', 'frogcotheme' ); ?></h3>
								</div>
								<div class="ft-field">
									<div class="ft-field__info">
										<label class="ft-field__label" for="ft-footer_copyright"><?php esc_html_e( 'Dòng bản quyền', 'frogcotheme' ); ?></label>
										<p class="ft-field__desc"><?php esc_html_e( 'Hỗ trợ biến {year} và {site_name}. Hiển thị bằng shortcode [frogco_copyright].', 'frogcotheme' ); ?></p>
									</div>
									<div class="ft-field__control">
										<textarea id="ft-footer_copyright" name="<?php echo esc_attr( FROGCOTHEME_OPTION_KEY . '[footer_copyright]' ); ?>" rows="2" class="large-text"><?php echo esc_textarea( $options['footer_copyright'] ); ?></textarea>
									</div>
								</div>
								<?php frogcotheme_ui_toggle( 'footer_show_powered_by', __( 'Hiện "Powered by FrogcoTheme"', 'frogcotheme' ), __( 'Cho phép khách hàng bật/tắt dòng ghi nguồn theme.', 'frogcotheme' ), $options['footer_show_powered_by'] ); ?>
							</div>
						</div>
					</section>

					<!-- Tab: Contact & Social -->
					<section class="ft-panel <?php echo 'contact' === $active_tab ? 'is-active' : ''; ?>" data-panel="contact">
						<div class="ft-panel__head">
							<h2><?php esc_html_e( 'Liên hệ & Mạng xã hội', 'frogcotheme' ); ?></h2>
							<p><?php echo esc_html( $tabs['contact']['description'] ); ?></p>
						</div>

						<div class="ft-card">
							<div class="ft-card__head">
								<h3><?php esc_html_e( 'Thông tin liên hệ', 'frogcotheme' ); ?></h3>
							</div>
							<?php
							$contact_fields = array(
								'contact_email'   => array( 'label' => __( 'Email liên hệ', 'frogcotheme' ), 'type' => 'email', 'placeholder' => 'you@example.com' ),
								'contact_phone'   => array( 'label' => __( 'Số điện thoại', 'frogcotheme' ), 'type' => 'text', 'placeholder' => '' ),
								'contact_address' => array( 'label' => __( 'Địa chỉ', 'frogcotheme' ), 'type' => 'text', 'placeholder' => '' ),
								'contact_hours'   => array( 'label' => __( 'Giờ làm việc', 'frogcotheme' ), 'type' => 'text', 'placeholder' => '08:00 - 17:30' ),
							);
							foreach ( $contact_fields as $key => $meta ) :
								?>
								<div class="ft-field">
									<div class="ft-field__info">
										<label class="ft-field__label" for="ft-<?php echo esc_attr( $key ); ?>"><?php echo esc_html( $meta['label'] ); ?></label>
									</div>
									<div class="ft-field__control">
										<input type="<?php echo esc_attr( $meta['type'] ); ?>" id="ft-<?php echo esc_attr( $key ); ?>" name="<?php echo esc_attr( FROGCOTHEME_OPTION_KEY . '[' . $key . ']' ); ?>" value="<?php echo esc_attr( $options[ $key ] ); ?>" placeholder="<?php echo esc_attr( $meta['placeholder'] ); ?>" class="regular-text" />
									</div>
								</div>
							<?php endforeach; ?>
						</div>

						<div class="ft-card">
							<div class="ft-card__head">
								<h3><?php esc_html_e( 'Mạng xã hội', 'frogcotheme' ); ?></h3>
								<p><?php esc_html_e( 'Nhập URL đầy đủ (https://...). Để trống những kênh không sử dụng.', 'frogcotheme' ); ?></p>
							</div>
							<?php
							$social_fields = array(
								'social_facebook'  => 'Facebook',
								'social_instagram' => 'Instagram',
								'social_youtube'   => 'YouTube',
								'social_tiktok'    => 'TikTok',
								'social_x'         => 'X (Twitter)',
								'social_linkedin'  => 'LinkedIn',
								'social_zalo'      => 'Zalo',
							);
							foreach ( $social_fields as $key => $label ) :
								?>
								<div class="ft-field">
									<div class="ft-field__info">
										<label class="ft-field__label" for="ft-<?php echo esc_attr( $key ); ?>"><?php echo esc_html( $label ); ?></label>
									</div>
									<div class="ft-field__control">
										<input type="url" id="ft-<?php echo esc_attr( $key ); ?>" name="<?php echo esc_attr( FROGCOTHEME_OPTION_KEY . '[' . $key . ']' ); ?>" value="<?php echo esc_url( $options[ $key ] ); ?>" placeholder="https://" class="regular-text" />
									</div>
								</div>
							<?php endforeach; ?>
						</div>
					</section>

					<!-- Tab: Performance & SEO -->
					<section class="ft-panel <?php echo 'performance' === $active_tab ? 'is-active' : ''; ?>" data-panel="performance">
						<div class="ft-panel__head">
							<h2><?php esc_html_e( 'SEO & Tối ưu', 'frogcotheme' ); ?></h2>
							<p><?php echo esc_html( $tabs['performance']['description'] ); ?></p>
						</div>

						<div class="ft-card">
							<div class="ft-card__head">
								<h3><?php esc_html_e( 'Chia sẻ mạng xã hội', 'frogcotheme' ); ?></h3>
							</div>
							<?php
							frogcotheme_ui_toggle( 'enable_meta_tags', __( 'Tự động xuất ảnh OG mặc định', 'frogcotheme' ), __( 'Tự nhường quyền nếu phát hiện Yoast SEO hoặc Rank Math đang chạy.', 'frogcotheme' ), $options['enable_meta_tags'] );
							frogcotheme_ui_media( 'og_default_image_id', __( 'Ảnh chia sẻ mặc định (OG Image)', 'frogcotheme' ), __( 'Khuyên dùng tỷ lệ 1200×630px.', 'frogcotheme' ), (int) $options['og_default_image_id'] );
							frogcotheme_ui_color( 'meta_theme_color', __( 'Màu thanh trình duyệt mobile', 'frogcotheme' ), __( 'Thẻ meta theme-color cho trình duyệt trên điện thoại.', 'frogcotheme' ), $options['meta_theme_color'], $defaults['meta_theme_color'] );
							?>
						</div>

						<div class="ft-card">
							<div class="ft-card__head">
								<h3><?php esc_html_e( 'Trình soạn thảo cổ điển (Classic Mode)', 'frogcotheme' ); ?></h3>
								<p><?php esc_html_e( 'Tích hợp sẵn Classic Editor và Classic Widgets, không cần cài thêm plugin rời.', 'frogcotheme' ); ?></p>
							</div>
							<?php
							frogcotheme_ui_toggle( 'enable_classic_editor', __( 'Bật Classic Editor', 'frogcotheme' ), __( 'Dùng trình soạn thảo cổ điển cho Bài viết và Trang thay cho Gutenberg.', 'frogcotheme' ), $options['enable_classic_editor'] );
							frogcotheme_ui_toggle( 'enable_classic_widgets', __( 'Bật Classic Widgets', 'frogcotheme' ), __( 'Dùng giao diện kéo-thả Widget cổ điển tại Giao diện → Widgets.', 'frogcotheme' ), $options['enable_classic_widgets'] );
							?>
						</div>

						<div class="ft-card">
							<div class="ft-card__head">
								<h3><?php esc_html_e( 'Tối ưu tải trang', 'frogcotheme' ); ?></h3>
							</div>
							<?php
							frogcotheme_ui_toggle( 'disable_emojis', __( 'Tắt Emoji Scripts mặc định', 'frogcotheme' ), __( 'Giảm request CSS/JS thừa trên front end.', 'frogcotheme' ), $options['disable_emojis'] );
							frogcotheme_ui_toggle( 'remove_wp_version', __( 'Ẩn thẻ meta phiên bản WordPress', 'frogcotheme' ), __( 'Gỡ bỏ thẻ generator khỏi mã nguồn HTML.', 'frogcotheme' ), $options['remove_wp_version'] );
							frogcotheme_ui_toggle( 'remove_rsd_wlw', __( 'Gỡ liên kết RSD / WLW / Shortlink', 'frogcotheme' ), __( 'Dọn gọn phần <head> của website.', 'frogcotheme' ), $options['remove_rsd_wlw'] );
							frogcotheme_ui_toggle( 'disable_xmlrpc', __( 'Tắt XML-RPC', 'frogcotheme' ), __( 'Chỉ tắt nếu website không dùng ứng dụng hoặc dịch vụ kết nối qua XML-RPC.', 'frogcotheme' ), $options['disable_xmlrpc'] );
							frogcotheme_ui_toggle( 'lazy_load_iframes', __( 'Bật Lazy Load mặc định', 'frogcotheme' ), __( 'Ưu tiên tải trễ ảnh và iframe ngoài vùng nhìn thấy.', 'frogcotheme' ), $options['lazy_load_iframes'] );
							?>
						</div>
					</section>

					<!-- Tab: Custom Code -->
					<section class="ft-panel <?php echo 'code' === $active_tab ? 'is-active' : ''; ?>" data-panel="code">
						<div class="ft-panel__head">
							<h2><?php esc_html_e( 'Mã tùy chỉnh', 'frogcotheme' ); ?></h2>
							<p><?php echo esc_html( $tabs['code']['description'] ); ?></p>
						</div>

						<div class="ft-card">
							<div class="ft-card__head">
								<h3><?php esc_html_e( 'Custom CSS', 'frogcotheme' ); ?></h3>
								<p><?php esc_html_e( 'CSS này được tải sau stylesheet chính của theme.', 'frogcotheme' ); ?></p>
							</div>
							<textarea id="ft-custom_css" name="<?php echo esc_attr( FROGCOTHEME_OPTION_KEY . '[custom_css]' ); ?>" rows="10" class="large-text code ft-code-editor" data-mode="css"><?php echo esc_textarea( $options['custom_css'] ); ?></textarea>
						</div>

						<?php if ( current_user_can( 'unfiltered_html' ) ) : ?>
							<div class="ft-card">
								<div class="ft-card__head">
									<h3><?php esc_html_e( 'Mã chèn vào <head>', 'frogcotheme' ); ?></h3>
									<p><?php esc_html_e( 'Phù hợp để gắn mã xác minh tên miền hoặc script đo lường.', 'frogcotheme' ); ?></p>
								</div>
								<textarea id="ft-custom_head_code" name="<?php echo esc_attr( FROGCOTHEME_OPTION_KEY . '[custom_head_code]' ); ?>" rows="7" class="large-text code ft-code-editor" data-mode="html"><?php echo esc_textarea( $options['custom_head_code'] ); ?></textarea>
							</div>

							<div class="ft-card">
								<div class="ft-card__head">
									<h3><?php esc_html_e( 'Mã chèn trước </body>', 'frogcotheme' ); ?></h3>
									<p><?php esc_html_e( 'Phù hợp để gắn chat widget hoặc script cuối trang.', 'frogcotheme' ); ?></p>
								</div>
								<textarea id="ft-custom_footer_code" name="<?php echo esc_attr( FROGCOTHEME_OPTION_KEY . '[custom_footer_code]' ); ?>" rows="7" class="large-text code ft-code-editor" data-mode="html"><?php echo esc_textarea( $options['custom_footer_code'] ); ?></textarea>
							</div>
						<?php else : ?>
							<div class="ft-card">
								<p class="ft-field__desc"><?php esc_html_e( 'Tài khoản hiện tại không có quyền chỉnh sửa mã HTML/Script trực tiếp.', 'frogcotheme' ); ?></p>
							</div>
						<?php endif; ?>
					</section>

					<!-- Floating Save Footer (visible on form tabs) -->
					<div class="ft-form-footer" id="ft-form-footer">
						<span class="ft-dirty-hint" id="ft-dirty-hint"><?php esc_html_e( 'Có thay đổi chưa lưu.', 'frogcotheme' ); ?></span>
						<button type="submit" class="button button-primary ft-btn-save" id="ft-save-bottom">
							<span class="dashicons dashicons-saved" aria-hidden="true"></span>
							<span class="ft-btn-save__text"><?php esc_html_e( 'Lưu thay đổi', 'frogcotheme' ); ?></span>
						</button>
					</div>
				</form>

				<!-- Tab: Tools (Export / Import / Reset / System Info) -->
				<section class="ft-panel <?php echo 'tools' === $active_tab ? 'is-active' : ''; ?>" data-panel="tools">
					<div class="ft-panel__head">
						<h2><?php esc_html_e( 'Sao lưu & Hệ thống', 'frogcotheme' ); ?></h2>
						<p><?php echo esc_html( $tabs['tools']['description'] ); ?></p>
					</div>

					<div class="ft-tools-grid">
						<div class="ft-card">
							<div class="ft-card__head">
								<h3><?php esc_html_e( 'Xuất cài đặt (Export)', 'frogcotheme' ); ?></h3>
								<p><?php esc_html_e( 'Tải xuống toàn bộ cấu hình hiện tại dưới dạng file .json để sao lưu hoặc chuyển sang website khác.', 'frogcotheme' ); ?></p>
							</div>
							<a href="<?php echo esc_url( wp_nonce_url( admin_url( 'admin-post.php?action=frogcotheme_export_json' ), 'frogcotheme_export_nonce' ) ); ?>" class="button button-secondary">
								<span class="dashicons dashicons-download" aria-hidden="true"></span>
								<?php esc_html_e( 'Tải xuống JSON', 'frogcotheme' ); ?>
							</a>
						</div>

						<div class="ft-card">
							<div class="ft-card__head">
								<h3><?php esc_html_e( 'Nhập cài đặt (Import)', 'frogcotheme' ); ?></h3>
								<p><?php esc_html_e( 'Khôi phục hoặc sao chép cài đặt từ file .json đã xuất trước đó.', 'frogcotheme' ); ?></p>
							</div>
							<div class="ft-import-box">
								<input type="file" id="ft-import-file" accept=".json,application/json" />
								<button type="button" class="button button-secondary" id="ft-import-btn">
									<span class="dashicons dashicons-upload" aria-hidden="true"></span>
									<?php esc_html_e( 'Nhập cấu hình', 'frogcotheme' ); ?>
								</button>
							</div>
						</div>
					</div>

					<div class="ft-card">
						<div class="ft-card__head ft-card__head--row">
							<div>
								<h3><?php esc_html_e( 'Thông tin môi trường', 'frogcotheme' ); ?></h3>
								<p><?php esc_html_e( 'Dữ liệu thực tế từ hệ thống để phục vụ hỗ trợ kỹ thuật khi cần.', 'frogcotheme' ); ?></p>
							</div>
							<button type="button" class="button button-small" id="ft-copy-sysinfo">
								<?php esc_html_e( 'Sao chép báo cáo', 'frogcotheme' ); ?>
							</button>
						</div>
						<table class="ft-table" id="ft-sysinfo-table">
							<tbody>
								<?php foreach ( $sys_info as $row ) : ?>
									<tr>
										<th scope="row"><?php echo esc_html( $row['label'] ); ?></th>
										<td><?php echo esc_html( $row['value'] ); ?></td>
									</tr>
								<?php endforeach; ?>
							</tbody>
						</table>
					</div>

					<div class="ft-card ft-card--danger">
						<div class="ft-card__head">
							<h3><?php esc_html_e( 'Khôi phục cài đặt mặc định', 'frogcotheme' ); ?></h3>
							<p><?php esc_html_e( 'Đưa toàn bộ tùy chọn của FrogcoTheme về giá trị ban đầu.', 'frogcotheme' ); ?></p>
						</div>
						<button type="button" class="button ft-btn-danger" id="ft-reset-btn">
							<?php esc_html_e( 'Đặt lại mặc định', 'frogcotheme' ); ?>
						</button>
					</div>
				</section>

				<!-- Tab: License & Updates -->
				<section class="ft-panel <?php echo 'license' === $active_tab ? 'is-active' : ''; ?>" data-panel="license">
					<div class="ft-panel__head">
						<h2><?php esc_html_e( 'Bản quyền & Cập nhật', 'frogcotheme' ); ?></h2>
						<p><?php echo esc_html( $tabs['license']['description'] ); ?></p>
					</div>

					<?php
					$github_repo    = frogcotheme_get_github_repo();
					$oauth_url      = frogcotheme_get_oauth_authorize_url();
					$oauth_notice   = get_transient( 'frogcotheme_oauth_notice_' . get_current_user_id() );
					if ( is_array( $oauth_notice ) ) {
						delete_transient( 'frogcotheme_oauth_notice_' . get_current_user_id() );
					}
					$cached_release = get_transient( FROGCOTHEME_UPDATE_CACHE_KEY );
					$latest_label   = ( is_array( $cached_release ) && ! empty( $cached_release['version'] ) )
						? 'v' . $cached_release['version']
						: __( 'Chưa kiểm tra', 'frogcotheme' );
					?>

					<?php if ( is_array( $oauth_notice ) && ! empty( $oauth_notice['message'] ) ) : ?>
						<div class="notice notice-<?php echo 'success' === ( $oauth_notice['type'] ?? '' ) ? 'success' : 'error'; ?> inline">
							<p><?php echo esc_html( (string) $oauth_notice['message'] ); ?></p>
						</div>
					<?php endif; ?>

					<div class="ft-card">
						<div class="ft-card__head ft-card__head--row">
							<div>
								<h3><?php esc_html_e( 'Trạng thái kích hoạt', 'frogcotheme' ); ?></h3>
								<p>
									<?php esc_html_e( 'Nhập mã bản quyền để mở khóa cập nhật tự động và hỗ trợ chính thức.', 'frogcotheme' ); ?>
								</p>
							</div>
							<span class="ft-status-pill <?php echo 'active' === $license['status'] ? 'is-active' : 'is-neutral'; ?>" id="ft-license-pill">
								<?php echo 'active' === $license['status'] ? esc_html__( 'Đã kích hoạt', 'frogcotheme' ) : esc_html__( 'Chưa kích hoạt', 'frogcotheme' ); ?>
							</span>
						</div>

						<?php if ( 'active' === $license['status'] ) : ?>
							<div class="ft-field">
								<div class="ft-field__info">
									<span class="ft-field__label"><?php esc_html_e( 'Mã bản quyền', 'frogcotheme' ); ?></span>
									<p class="ft-field__desc">
										<?php
										printf(
											/* translators: %s: activation timestamp */
											esc_html__( 'Kích hoạt lúc: %s UTC', 'frogcotheme' ),
											esc_html( $license['activated_at'] )
										);
										if ( ! empty( $license['is_lifetime'] ) ) {
											echo ' &middot; ' . esc_html__( 'Trọn đời (Lifetime)', 'frogcotheme' );
										} elseif ( ! empty( $license['expires_at'] ) ) {
											echo ' &middot; ' . esc_html( sprintf( __( 'Hết hạn: %s', 'frogcotheme' ), $license['expires_at'] ) );
										}
										if ( ! empty( $license['product'] ) ) {
											echo ' &middot; ' . esc_html( (string) $license['product'] );
										}
										?>
									</p>
								</div>
								<div class="ft-field__control ft-license-row">
									<code class="ft-license-mask"><?php echo esc_html( $license['key_masked'] ); ?></code>
									<button type="button" class="button ft-btn-danger" id="ft-license-deactivate">
										<?php esc_html_e( 'Hủy kích hoạt', 'frogcotheme' ); ?>
									</button>
								</div>
							</div>
						<?php else : ?>
							<?php if ( '' !== $oauth_url ) : ?>
								<div class="ft-field">
									<div class="ft-field__info">
										<span class="ft-field__label"><?php esc_html_e( 'Kích hoạt nhanh', 'frogcotheme' ); ?></span>
										<p class="ft-field__desc"><?php esc_html_e( 'Đăng nhập tài khoản để tự động nhận và kích hoạt mã bản quyền cho tên miền này.', 'frogcotheme' ); ?></p>
									</div>
									<div class="ft-field__control">
										<a href="<?php echo esc_url( $oauth_url ); ?>" class="button button-primary">
											<span class="dashicons dashicons-admin-users" aria-hidden="true"></span>
											<?php esc_html_e( 'Đăng nhập để kích hoạt', 'frogcotheme' ); ?>
										</a>
									</div>
								</div>
							<?php endif; ?>
							<div class="ft-field">
								<div class="ft-field__info">
									<label class="ft-field__label" for="ft-license-input"><?php esc_html_e( 'Mã kích hoạt', 'frogcotheme' ); ?></label>
									<p class="ft-field__desc"><?php esc_html_e( 'Hoặc nhập thủ công mã bản quyền của bạn.', 'frogcotheme' ); ?></p>
								</div>
								<div class="ft-field__control ft-license-row">
									<input type="text" id="ft-license-input" class="regular-text" placeholder="xxxxxxxx-xxxx-xxxx-xxxx-xxxxxxxxxxxx" autocomplete="off" />
									<button type="button" class="button button-secondary" id="ft-license-activate">
										<?php esc_html_e( 'Kích hoạt', 'frogcotheme' ); ?>
									</button>
								</div>
							</div>
						<?php endif; ?>
					</div>

					<div class="ft-card">
						<div class="ft-card__head ft-card__head--row">
							<div>
								<h3><?php esc_html_e( 'Cập nhật tự động', 'frogcotheme' ); ?></h3>
								<p><?php esc_html_e( 'Kiểm tra và nhận bản phát hành mới trực tiếp từ kho mã nguồn đã kết nối.', 'frogcotheme' ); ?></p>
							</div>
							<button type="button" class="button button-secondary" id="ft-check-update">
								<span class="dashicons dashicons-update" aria-hidden="true"></span>
								<?php esc_html_e( 'Kiểm tra cập nhật ngay', 'frogcotheme' ); ?>
							</button>
						</div>
						<table class="ft-table">
							<tbody>
								<tr>
									<th scope="row"><?php esc_html_e( 'Phiên bản hiện tại', 'frogcotheme' ); ?></th>
									<td><strong>v<?php echo esc_html( $theme->get( 'Version' ) ); ?></strong></td>
								</tr>
								<tr>
									<th scope="row"><?php esc_html_e( 'Phiên bản mới nhất', 'frogcotheme' ); ?></th>
									<td id="ft-latest-version"><?php echo esc_html( $latest_label ); ?></td>
								</tr>
								<tr>
									<th scope="row"><?php esc_html_e( 'Kho cập nhật', 'frogcotheme' ); ?></th>
									<td><code><?php echo esc_html( $github_repo ); ?></code></td>
								</tr>
								<tr>
									<th scope="row"><?php esc_html_e( 'Trạng thái kiểm tra', 'frogcotheme' ); ?></th>
									<td id="ft-update-status">
										<?php
										if ( is_array( $cached_release ) && ! empty( $cached_release['message'] ) ) {
											echo esc_html( (string) $cached_release['message'] );
										} elseif ( is_array( $cached_release ) && ! empty( $cached_release['version'] ) ) {
											echo version_compare( (string) $cached_release['version'], $theme->get( 'Version' ), '>' )
												? esc_html__( 'Có bản cập nhật mới.', 'frogcotheme' )
												: esc_html__( 'Đang sử dụng phiên bản mới nhất.', 'frogcotheme' );
										} else {
											esc_html_e( 'Chưa có dữ liệu kiểm tra gần đây.', 'frogcotheme' );
										}
										?>
									</td>
								</tr>
							</tbody>
						</table>
					</div>
				</section>
			</main>
		</div>
	</div>
	<?php
}
