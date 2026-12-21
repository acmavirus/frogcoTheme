<?php
/**
 * Standalone Full-Screen Editor (Flatsome UX Builder style) — no WP Admin UI.
 *
 * Route: /wp-admin/admin.php?page=frogcotheme-editor&mode=header|body|footer
 *
 * @package FrogcoTheme
 * @since 1.2.0
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Returns the standalone editor URL for a given mode.
 *
 * @param string $mode Editor mode: header, body, or footer.
 * @return string
 */
function frogcotheme_get_editor_url( $mode = 'header' ) {
	$allowed = array( 'header', 'body', 'footer' );
	$mode    = in_array( $mode, $allowed, true ) ? $mode : 'header';

	return add_query_arg(
		array(
			'page' => 'frogcotheme-editor',
			'mode' => $mode,
		),
		admin_url( 'admin.php' )
	);
}

/**
 * Registers the hidden admin page slug so WordPress grants access checks cleanly.
 */
function frogcotheme_register_editor_route() {
	add_submenu_page(
		'options.php', // Hidden from WP sidebar menu.
		__( 'FrogcoTheme Editor', 'frogcotheme' ),
		__( 'FrogcoTheme Editor', 'frogcotheme' ),
		'manage_options',
		'frogcotheme-editor',
		'__return_empty_string'
	);
}
add_action( 'admin_menu', 'frogcotheme_register_editor_route' );

/**
 * Intercepts admin.php?page=frogcotheme-editor and outputs a standalone HTML5 studio.
 */
function frogcotheme_render_standalone_editor() {
	if ( ! is_admin() || ! isset( $_GET['page'] ) || 'frogcotheme-editor' !== sanitize_key( wp_unslash( $_GET['page'] ) ) ) {
		return;
	}

	if ( ! current_user_can( 'manage_options' ) ) {
		wp_die( esc_html__( 'Bạn không có quyền truy cập trình chỉnh sửa giao diện.', 'frogcotheme' ), 403 );
	}

	$raw_mode    = isset( $_GET['mode'] ) ? sanitize_key( wp_unslash( $_GET['mode'] ) ) : 'header';
	$mode        = in_array( $raw_mode, array( 'header', 'body', 'footer' ), true ) ? $raw_mode : 'header';
	$active_tab  = $mode . '_editor';
	$version     = wp_get_theme()->get( 'Version' );
	$preview_url = add_query_arg( array( 'ft_preview' => '1' ), home_url( '/' ) );
	$admin_url   = admin_url( 'admin.php?page=frogcotheme&tab=layout' );
	$dash_url    = includes_url( 'css/dashicons.min.css' );
	$admin_css   = get_theme_file_uri( 'assets/css/admin.css' ) . '?ver=' . rawurlencode( $version );
	$editor_css  = get_theme_file_uri( 'assets/css/editor.css' ) . '?ver=' . rawurlencode( $version );
	$jquery_js   = includes_url( 'js/jquery/jquery.min.js' );
	$builder_js  = get_theme_file_uri( 'assets/js/builder.js' ) . '?ver=' . rawurlencode( $version );
	$editor_js   = get_theme_file_uri( 'assets/js/editor.js' ) . '?ver=' . rawurlencode( $version );

	$config = array(
		'ajaxUrl'   => admin_url( 'admin-ajax.php' ),
		'nonce'     => wp_create_nonce( 'frogcotheme_admin_nonce' ),
		'builder'   => frogcotheme_get_builder_settings(),
		'headerEls' => frogcotheme_get_header_elements(),
		'footerEls' => frogcotheme_get_footer_elements(),
		'previewUrl'=> $preview_url,
		'mode'      => $mode,
	);

	nocache_headers();
	?><!DOCTYPE html>
<html <?php language_attributes(); ?>>
<head>
	<meta charset="<?php bloginfo( 'charset' ); ?>" />
	<meta name="viewport" content="width=device-width, initial-scale=1" />
	<title><?php echo esc_html( sprintf( __( 'FrogcoTheme Studio — %s Editor', 'frogcotheme' ), ucfirst( $mode ) ) ); ?></title>
	<link rel="stylesheet" href="<?php echo esc_url( $dash_url ); ?>" />
	<link rel="stylesheet" href="<?php echo esc_url( $admin_css ); ?>" />
	<link rel="stylesheet" href="<?php echo esc_url( $editor_css ); ?>" />
</head>
<body class="ft-studio-body">
	<div class="ft-studio ft-admin" id="frogcotheme-admin" data-active-tab="<?php echo esc_attr( $active_tab ); ?>" data-editor-mode="<?php echo esc_attr( $mode ); ?>">
		<!-- Top Studio Toolbar -->
		<header class="ft-studio__bar">
			<div class="ft-studio__left">
				<a href="<?php echo esc_url( $admin_url ); ?>" class="ft-studio__back" title="<?php esc_attr_e( 'Quay lại cài đặt FrogcoTheme', 'frogcotheme' ); ?>">
					<span class="dashicons dashicons-arrow-left-alt2" aria-hidden="true"></span>
					<span><?php esc_html_e( 'Admin', 'frogcotheme' ); ?></span>
				</a>
				<span class="ft-studio__divider" aria-hidden="true"></span>
				<span class="ft-logo-mark ft-logo-mark--sm" aria-hidden="true">F</span>
				<span class="ft-studio__title">FrogcoTheme Studio</span>
			</div>

			<nav class="ft-studio__modes" aria-label="<?php esc_attr_e( 'Chọn trình chỉnh sửa', 'frogcotheme' ); ?>">
				<button type="button" class="ft-mode-btn <?php echo 'header' === $mode ? 'is-active' : ''; ?>" data-mode-switch="header">
					<span class="dashicons dashicons-table-row-before" aria-hidden="true"></span>
					<span>Header</span>
				</button>
				<button type="button" class="ft-mode-btn <?php echo 'body' === $mode ? 'is-active' : ''; ?>" data-mode-switch="body">
					<span class="dashicons dashicons-columns" aria-hidden="true"></span>
					<span>Body</span>
				</button>
				<button type="button" class="ft-mode-btn <?php echo 'footer' === $mode ? 'is-active' : ''; ?>" data-mode-switch="footer">
					<span class="dashicons dashicons-table-row-after" aria-hidden="true"></span>
					<span>Footer</span>
				</button>
			</nav>

			<div class="ft-studio__right">
				<div class="ft-devices" role="group" aria-label="<?php esc_attr_e( 'Kích thước xem trước', 'frogcotheme' ); ?>">
					<button type="button" class="ft-device-btn is-active" data-device="desktop" title="Desktop">
						<span class="dashicons dashicons-desktop" aria-hidden="true"></span>
					</button>
					<button type="button" class="ft-device-btn" data-device="tablet" title="Tablet (768px)">
						<span class="dashicons dashicons-tablet" aria-hidden="true"></span>
					</button>
					<button type="button" class="ft-device-btn" data-device="mobile" title="Mobile (390px)">
						<span class="dashicons dashicons-smartphone" aria-hidden="true"></span>
					</button>
				</div>
				<a href="<?php echo esc_url( home_url( '/' ) ); ?>" target="_blank" rel="noopener noreferrer" class="ft-studio__icon-btn" title="<?php esc_attr_e( 'Mở trang web', 'frogcotheme' ); ?>">
					<span class="dashicons dashicons-external" aria-hidden="true"></span>
				</a>
				<button type="button" class="ft-studio__reset ft-builder-reset"><?php esc_html_e( 'Đặt lại', 'frogcotheme' ); ?></button>
				<button type="button" class="ft-studio__save ft-builder-save" id="ft-studio-save">
					<span class="dashicons dashicons-saved" aria-hidden="true"></span>
					<span><?php esc_html_e( 'Lưu thay đổi', 'frogcotheme' ); ?></span>
				</button>
			</div>
		</header>

		<div class="ft-toast" id="ft-toast" role="status" aria-live="polite"></div>

		<!-- Split Workspace -->
		<div class="ft-studio__workspace">
			<!-- Left Inspector & Builder Controls -->
			<aside class="ft-studio__inspector">
				<?php
				frogcotheme_render_header_editor_panel( $active_tab );
				frogcotheme_render_body_editor_panel( $active_tab );
				frogcotheme_render_footer_editor_panel( $active_tab );
				?>
			</aside>

			<!-- Right Live Preview Canvas -->
			<main class="ft-studio__canvas" data-device="desktop">
				<div class="ft-preview-frame-wrap">
					<div class="ft-preview-loader" id="ft-preview-loader"><?php esc_html_e( 'Đang tải bản xem trước...', 'frogcotheme' ); ?></div>
					<iframe
						id="ft-preview-iframe"
						src="<?php echo esc_url( $preview_url ); ?>"
						title="<?php esc_attr_e( 'Xem trước trực tiếp trang web', 'frogcotheme' ); ?>"
					></iframe>
				</div>
			</main>
		</div>
	</div>

	<script>window.frogcoAdmin = <?php echo wp_json_encode( $config ); ?>;</script>
	<script src="<?php echo esc_url( $jquery_js ); ?>"></script>
	<script src="<?php echo esc_url( $builder_js ); ?>"></script>
	<script src="<?php echo esc_url( $editor_js ); ?>"></script>
</body>
</html>
	<?php
	exit;
}
add_action( 'admin_init', 'frogcotheme_render_standalone_editor', 1 );
