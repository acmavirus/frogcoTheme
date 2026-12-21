<?php
/**
 * Per-page & per-post Standalone Content Editor (Flatsome UX Builder style).
 *
 * Route: /wp-admin/admin.php?page=frogcotheme-page-editor&post_id=<ID>
 * Saves compiled HTML5/Gutenberg content directly into wp_posts.post_content
 * and stores block structure in _frogco_builder_blocks post meta.
 *
 * @package FrogcoTheme
 * @since 1.3.0
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

define( 'FROGCOTHEME_PAGE_BLOCKS_META', '_frogco_builder_blocks' );

/**
 * Returns the standalone editor URL for a specific page or post.
 *
 * @param int $post_id Post ID.
 * @return string
 */
function frogcotheme_get_page_editor_url( $post_id ) {
	return add_query_arg(
		array(
			'page'    => 'frogcotheme-page-editor',
			'post_id' => absint( $post_id ),
		),
		admin_url( 'admin.php' )
	);
}

/**
 * Registers the hidden route for the per-page/post editor.
 */
function frogcotheme_register_page_editor_route() {
	add_submenu_page(
		'options.php',
		__( 'Frogco Editor', 'frogcotheme' ),
		__( 'Frogco Editor', 'frogcotheme' ),
		'edit_posts',
		'frogcotheme-page-editor',
		'__return_empty_string'
	);
}
add_action( 'admin_menu', 'frogcotheme_register_page_editor_route' );

/**
 * Adds "Sửa bằng Frogco Editor" link to Pages and Posts list tables.
 *
 * @param array<string,string> $actions Existing row actions.
 * @param WP_Post              $post    Post object.
 * @return array<string,string>
 */
function frogcotheme_add_editor_row_action( $actions, $post ) {
	if ( ! current_user_can( 'edit_post', $post->ID ) ) {
		return $actions;
	}

	if ( ! in_array( $post->post_type, array( 'page', 'post' ), true ) ) {
		return $actions;
	}

	$actions['frogco_editor'] = sprintf(
		'<a href="%1$s" style="color:#15803d;font-weight:600;">%2$s</a>',
		esc_url( frogcotheme_get_page_editor_url( $post->ID ) ),
		esc_html__( 'Sửa bằng Frogco Editor', 'frogcotheme' )
	);

	return $actions;
}
add_filter( 'page_row_actions', 'frogcotheme_add_editor_row_action', 10, 2 );
add_filter( 'post_row_actions', 'frogcotheme_add_editor_row_action', 10, 2 );

/**
 * Adds "Sửa bằng Frogco Editor" button to the WordPress Admin Bar on singular pages/posts.
 *
 * @param WP_Admin_Bar $wp_admin_bar Admin bar object.
 */
function frogcotheme_add_editor_admin_bar_node( $wp_admin_bar ) {
	if ( is_admin() || ! is_singular( array( 'page', 'post' ) ) ) {
		return;
	}

	$post_id = get_queried_object_id();
	if ( ! $post_id || ! current_user_can( 'edit_post', $post_id ) ) {
		return;
	}

	$wp_admin_bar->add_node(
		array(
			'id'    => 'frogco-edit-content',
			'title' => __( 'Sửa bằng Frogco Editor', 'frogcotheme' ),
			'href'  => frogcotheme_get_page_editor_url( $post_id ),
		)
	);
}
add_action( 'admin_bar_menu', 'frogcotheme_add_editor_admin_bar_node', 85 );

/**
 * Adds a quick-launch metabox inside the classic/block edit screen for Pages and Posts.
 */
function frogcotheme_add_editor_metabox() {
	foreach ( array( 'page', 'post' ) as $post_type ) {
		add_meta_box(
			'frogco_editor_launch',
			__( 'Frogco Editor', 'frogcotheme' ),
			'frogcotheme_render_editor_metabox',
			$post_type,
			'side',
			'high'
		);
	}
}
add_action( 'add_meta_boxes', 'frogcotheme_add_editor_metabox' );

/**
 * Renders the sidebar metabox launching the standalone editor.
 *
 * @param WP_Post $post Current post object.
 */
function frogcotheme_render_editor_metabox( $post ) {
	if ( ! current_user_can( 'edit_post', $post->ID ) ) {
		return;
	}
	?>
	<p style="margin-top:0;color:#4b5563;">
		<?php esc_html_e( 'Mở trình chỉnh sửa toàn màn hình và lưu trực tiếp vào nội dung trang này.', 'frogcotheme' ); ?>
	</p>
	<a href="<?php echo esc_url( frogcotheme_get_page_editor_url( $post->ID ) ); ?>" class="button button-primary" style="width:100%;text-align:center;background:#16a34a;border-color:#16a34a;">
		<?php esc_html_e( 'Sửa bằng Frogco Editor', 'frogcotheme' ); ?>
	</a>
	<?php
}

/**
 * Returns allowed content block definitions for the Page/Post Editor.
 *
 * @return array<string, array{label: string, icon: string}>
 */
function frogcotheme_get_content_block_types() {
	return array(
		'hero'     => array( 'label' => __( 'Hero Banner', 'frogcotheme' ), 'icon' => 'dashicons-cover-image' ),
		'heading'  => array( 'label' => __( 'Tiêu đề', 'frogcotheme' ), 'icon' => 'dashicons-heading' ),
		'text'     => array( 'label' => __( 'Đoạn văn', 'frogcotheme' ), 'icon' => 'dashicons-editor-paragraph' ),
		'features' => array( 'label' => __( '3 Tính năng', 'frogcotheme' ), 'icon' => 'dashicons-grid-view' ),
		'button'   => array( 'label' => __( 'Nút CTA', 'frogcotheme' ), 'icon' => 'dashicons-button' ),
		'image'    => array( 'label' => __( 'Hình ảnh', 'frogcotheme' ), 'icon' => 'dashicons-format-image' ),
		'divider'  => array( 'label' => __( 'Đường kẻ', 'frogcotheme' ), 'icon' => 'dashicons-minus' ),
		'html'     => array( 'label' => __( 'HTML / Shortcode', 'frogcotheme' ), 'icon' => 'dashicons-html' ),
	);
}

/**
 * Sanitizes a list of content blocks.
 *
 * @param mixed $blocks Raw decoded blocks array.
 * @return array<int, array<string, mixed>>
 */
function frogcotheme_sanitize_content_blocks( $blocks ) {
	if ( ! is_array( $blocks ) ) {
		return array();
	}

	$allowed = array_keys( frogcotheme_get_content_block_types() );
	$clean   = array();

	foreach ( $blocks as $block ) {
		if ( ! is_array( $block ) || empty( $block['type'] ) ) {
			continue;
		}
		$type = sanitize_key( (string) $block['type'] );
		if ( ! in_array( $type, $allowed, true ) ) {
			continue;
		}

		$data = isset( $block['data'] ) && is_array( $block['data'] ) ? $block['data'] : array();
		switch ( $type ) {
			case 'hero':
				$clean[] = array(
					'type' => 'hero',
					'data' => array(
						'title'    => sanitize_text_field( (string) ( $data['title'] ?? '' ) ),
						'subtitle' => sanitize_textarea_field( (string) ( $data['subtitle'] ?? '' ) ),
						'cta_text' => sanitize_text_field( (string) ( $data['cta_text'] ?? '' ) ),
						'cta_url'  => esc_url_raw( trim( (string) ( $data['cta_url'] ?? '' ) ) ),
						'bg'       => sanitize_hex_color( (string) ( $data['bg'] ?? '#F3F4F6' ) ) ?: '#F3F4F6',
					),
				);
				break;

			case 'heading':
				$level   = in_array( (string) ( $data['level'] ?? 'h2' ), array( 'h2', 'h3', 'h4' ), true ) ? (string) $data['level'] : 'h2';
				$align   = in_array( (string) ( $data['align'] ?? 'left' ), array( 'left', 'center', 'right' ), true ) ? (string) $data['align'] : 'left';
				$clean[] = array(
					'type' => 'heading',
					'data' => array(
						'text'  => sanitize_text_field( (string) ( $data['text'] ?? '' ) ),
						'level' => $level,
						'align' => $align,
					),
				);
				break;

			case 'text':
				$clean[] = array(
					'type' => 'text',
					'data' => array(
						'content' => wp_kses_post( (string) ( $data['content'] ?? '' ) ),
					),
				);
				break;

			case 'features':
				$items = array();
				for ( $i = 0; $i < 3; $i++ ) {
					$item    = isset( $data['items'][ $i ] ) && is_array( $data['items'][ $i ] ) ? $data['items'][ $i ] : array();
					$items[] = array(
						'title' => sanitize_text_field( (string) ( $item['title'] ?? '' ) ),
						'desc'  => sanitize_textarea_field( (string) ( $item['desc'] ?? '' ) ),
					);
				}
				$clean[] = array(
					'type' => 'features',
					'data' => array( 'items' => $items ),
				);
				break;

			case 'button':
				$align   = in_array( (string) ( $data['align'] ?? 'left' ), array( 'left', 'center', 'right' ), true ) ? (string) $data['align'] : 'left';
				$clean[] = array(
					'type' => 'button',
					'data' => array(
						'label' => sanitize_text_field( (string) ( $data['label'] ?? '' ) ),
						'url'   => esc_url_raw( trim( (string) ( $data['url'] ?? '' ) ) ),
						'align' => $align,
					),
				);
				break;

			case 'image':
				$clean[] = array(
					'type' => 'image',
					'data' => array(
						'url'     => esc_url_raw( trim( (string) ( $data['url'] ?? '' ) ) ),
						'alt'     => sanitize_text_field( (string) ( $data['alt'] ?? '' ) ),
						'caption' => sanitize_text_field( (string) ( $data['caption'] ?? '' ) ),
					),
				);
				break;

			case 'divider':
				$clean[] = array(
					'type' => 'divider',
					'data' => array(),
				);
				break;

			case 'html':
				$raw_html = (string) ( $data['content'] ?? '' );
				$clean[]  = array(
					'type' => 'html',
					'data' => array(
						'content' => current_user_can( 'unfiltered_html' ) ? $raw_html : wp_kses_post( $raw_html ),
					),
				);
				break;
		}
	}

	return $clean;
}

/**
 * Compiles structured blocks into clean semantic HTML5 / WordPress post_content.
 *
 * @param array<int, array<string, mixed>> $blocks Sanitized blocks array.
 * @return string
 */
function frogcotheme_compile_blocks_to_html( $blocks ) {
	$parts = array();

	foreach ( $blocks as $block ) {
		$type = $block['type'] ?? '';
		$d    = isset( $block['data'] ) && is_array( $block['data'] ) ? $block['data'] : array();

		switch ( $type ) {
			case 'hero':
				$cta = '';
				if ( '' !== ( $d['cta_text'] ?? '' ) ) {
					$cta = sprintf(
						'<p><a class="wp-element-button ft-hero__cta" href="%1$s">%2$s</a></p>',
						esc_url( ( $d['cta_url'] ?? '' ) ?: '#' ),
						esc_html( (string) $d['cta_text'] )
					);
				}
				$subtitle = '' !== ( $d['subtitle'] ?? '' )
					? '<p class="ft-hero__subtitle">' . esc_html( (string) $d['subtitle'] ) . '</p>'
					: '';
				$parts[]  = sprintf(
					'<section class="ft-section ft-section--hero" style="background:%1$s;padding:3.5rem 2rem;border-radius:var(--ft-radius,6px);">'
					. '<div class="ft-hero"><h2>%2$s</h2>%3$s%4$s</div></section>',
					esc_attr( (string) ( $d['bg'] ?? '#F3F4F6' ) ),
					esc_html( (string) ( $d['title'] ?? '' ) ),
					$subtitle,
					$cta
				);
				break;

			case 'heading':
				$tag     = in_array( $d['level'] ?? 'h2', array( 'h2', 'h3', 'h4' ), true ) ? $d['level'] : 'h2';
				$align   = in_array( $d['align'] ?? 'left', array( 'left', 'center', 'right' ), true ) ? $d['align'] : 'left';
				$parts[] = sprintf(
					'<%1$s style="text-align:%2$s;">%3$s</%1$s>',
					$tag,
					esc_attr( $align ),
					esc_html( (string) ( $d['text'] ?? '' ) )
				);
				break;

			case 'text':
				$parts[] = wpautop( wp_kses_post( (string) ( $d['content'] ?? '' ) ) );
				break;

			case 'features':
				$cards = '';
				foreach ( ( $d['items'] ?? array() ) as $item ) {
					if ( ! is_array( $item ) ) {
						continue;
					}
					$cards .= sprintf(
						'<article class="ft-feature-card"><h3>%1$s</h3><p>%2$s</p></article>',
						esc_html( (string) ( $item['title'] ?? '' ) ),
						esc_html( (string) ( $item['desc'] ?? '' ) )
					);
				}
				$parts[] = '<section class="ft-section ft-section--features" style="padding:1.5rem 0;"><div class="ft-features-grid">' . $cards . '</div></section>';
				break;

			case 'button':
				if ( '' !== ( $d['label'] ?? '' ) ) {
					$align   = in_array( $d['align'] ?? 'left', array( 'left', 'center', 'right' ), true ) ? $d['align'] : 'left';
					$parts[] = sprintf(
						'<p style="text-align:%1$s;"><a class="wp-element-button" href="%2$s">%3$s</a></p>',
						esc_attr( $align ),
						esc_url( ( $d['url'] ?? '' ) ?: '#' ),
						esc_html( (string) $d['label'] )
					);
				}
				break;

			case 'image':
				if ( '' !== ( $d['url'] ?? '' ) ) {
					$cap     = '' !== ( $d['caption'] ?? '' ) ? '<figcaption>' . esc_html( (string) $d['caption'] ) . '</figcaption>' : '';
					$parts[] = sprintf(
						'<figure class="wp-block-image"><img src="%1$s" alt="%2$s" style="max-width:100%;height:auto;border-radius:var(--ft-radius,6px);" />%3$s</figure>',
						esc_url( (string) $d['url'] ),
						esc_attr( (string) ( $d['alt'] ?? '' ) ),
						$cap
					);
				}
				break;

			case 'divider':
				$parts[] = '<hr class="wp-block-separator" />';
				break;

			case 'html':
				$raw     = (string) ( $d['content'] ?? '' );
				$parts[] = current_user_can( 'unfiltered_html' ) ? $raw : wp_kses_post( $raw );
				break;
		}
	}

	return implode( "\n\n", array_filter( $parts ) );
}

/**
 * Loads blocks for a post (preserving existing post_content if never edited with Frogco Editor).
 *
 * @param WP_Post $post Post object.
 * @return array<int, array<string, mixed>>
 */
function frogcotheme_get_post_builder_blocks( $post ) {
	$saved = get_post_meta( $post->ID, FROGCOTHEME_PAGE_BLOCKS_META, true );
	if ( is_array( $saved ) ) {
		return frogcotheme_sanitize_content_blocks( $saved );
	}

	if ( '' !== trim( (string) $post->post_content ) ) {
		return array(
			array(
				'type' => 'html',
				'data' => array(
					'content' => (string) $post->post_content,
				),
			),
		);
	}

	return array();
}

/**
 * AJAX handler: saves Page/Post content directly into wp_posts.post_content.
 */
function frogcotheme_ajax_save_page_content() {
	check_ajax_referer( 'frogcotheme_page_editor_nonce', 'nonce' );

	$post_id = isset( $_POST['post_id'] ) ? absint( $_POST['post_id'] ) : 0;
	$post    = $post_id ? get_post( $post_id ) : null;

	if ( ! $post || ! in_array( $post->post_type, array( 'page', 'post' ), true ) ) {
		wp_send_json_error( array( 'message' => __( 'Không tìm thấy trang hoặc bài viết.', 'frogcotheme' ) ), 404 );
	}

	if ( ! current_user_can( 'edit_post', $post_id ) ) {
		wp_send_json_error( array( 'message' => __( 'Bạn không có quyền chỉnh sửa nội dung này.', 'frogcotheme' ) ), 403 );
	}

	$edit_mode = isset( $_POST['edit_mode'] ) ? sanitize_key( wp_unslash( $_POST['edit_mode'] ) ) : 'blocks';
	$title     = isset( $_POST['title'] ) ? sanitize_text_field( wp_unslash( $_POST['title'] ) ) : $post->post_title;
	$status    = isset( $_POST['post_status'] ) ? sanitize_key( wp_unslash( $_POST['post_status'] ) ) : $post->post_status;

	if ( ! in_array( $status, array( 'publish', 'draft', 'pending', 'private' ), true ) ) {
		$status = $post->post_status;
	}
	if ( 'publish' === $status && ! current_user_can( 'publish_posts' ) ) {
		$status = $post->post_status;
	}

	if ( 'html' === $edit_mode ) {
		$raw_html = isset( $_POST['raw_html'] ) ? (string) wp_unslash( $_POST['raw_html'] ) : ''; // phpcs:ignore WordPress.Security.ValidatedSanitizedInput.InputNotSanitized -- Filtered below by capability.
		$content  = current_user_can( 'unfiltered_html' ) ? $raw_html : wp_kses_post( $raw_html );
		$blocks   = array(
			array(
				'type' => 'html',
				'data' => array( 'content' => $content ),
			),
		);
	} else {
		$raw_blocks = isset( $_POST['blocks'] ) ? (string) wp_unslash( $_POST['blocks'] ) : '[]'; // phpcs:ignore WordPress.Security.ValidatedSanitizedInput.InputNotSanitized -- Sanitized in frogcotheme_sanitize_content_blocks().
		$decoded    = json_decode( $raw_blocks, true );
		$blocks     = frogcotheme_sanitize_content_blocks( $decoded );
		$content    = frogcotheme_compile_blocks_to_html( $blocks );
	}

	$update_result = wp_update_post(
		array(
			'ID'           => $post_id,
			'post_title'   => $title,
			'post_content' => $content,
			'post_status'  => $status,
		),
		true
	);

	if ( is_wp_error( $update_result ) ) {
		wp_send_json_error( array( 'message' => $update_result->get_error_message() ), 500 );
	}

	update_post_meta( $post_id, FROGCOTHEME_PAGE_BLOCKS_META, $blocks );

	wp_send_json_success(
		array(
			'message'  => __( 'Đã lưu nội dung trang thành công.', 'frogcotheme' ),
			'raw_html' => $content,
			'blocks'   => $blocks,
			'status'   => $status,
			'saved_at' => current_time( 'H:i:s' ),
		)
	);
}
add_action( 'wp_ajax_frogcotheme_save_page_content', 'frogcotheme_ajax_save_page_content' );

/**
 * Intercepts admin.php?page=frogcotheme-page-editor&post_id=X and renders standalone HTML5 editor.
 */
function frogcotheme_render_standalone_page_editor() {
	if ( ! is_admin() || ! isset( $_GET['page'] ) || 'frogcotheme-page-editor' !== sanitize_key( wp_unslash( $_GET['page'] ) ) ) {
		return;
	}

	$post_id = isset( $_GET['post_id'] ) ? absint( $_GET['post_id'] ) : 0;
	$post    = $post_id ? get_post( $post_id ) : null;

	if ( ! $post || ! in_array( $post->post_type, array( 'page', 'post' ), true ) ) {
		wp_die( esc_html__( 'Không tìm thấy trang hoặc bài viết hợp lệ.', 'frogcotheme' ), 404 );
	}

	if ( ! current_user_can( 'edit_post', $post_id ) ) {
		wp_die( esc_html__( 'Bạn không có quyền chỉnh sửa trang hoặc bài viết này.', 'frogcotheme' ), 403 );
	}

	$version     = wp_get_theme()->get( 'Version' );
	$block_types = frogcotheme_get_content_block_types();
	$blocks      = frogcotheme_get_post_builder_blocks( $post );
	$preview_url = add_query_arg( array( 'ft_preview' => '1' ), get_permalink( $post_id ) );
	$back_url    = admin_url( 'page' === $post->post_type ? 'edit.php?post_type=page' : 'edit.php' );

	$config = array(
		'ajaxUrl'    => admin_url( 'admin-ajax.php' ),
		'nonce'      => wp_create_nonce( 'frogcotheme_page_editor_nonce' ),
		'postId'     => $post_id,
		'previewUrl' => $preview_url,
		'blockTypes' => $block_types,
		'blocks'     => $blocks,
		'rawHtml'    => (string) $post->post_content,
	);

	nocache_headers();
	?><!DOCTYPE html>
<html <?php language_attributes(); ?>>
<head>
	<meta charset="<?php bloginfo( 'charset' ); ?>" />
	<meta name="viewport" content="width=device-width, initial-scale=1" />
	<title><?php echo esc_html( sprintf( __( 'Frogco Editor — %s', 'frogcotheme' ), $post->post_title ) ); ?></title>
	<link rel="stylesheet" href="<?php echo esc_url( includes_url( 'css/dashicons.min.css' ) ); ?>" />
	<link rel="stylesheet" href="<?php echo esc_url( get_theme_file_uri( 'assets/css/admin.css' ) . '?ver=' . rawurlencode( $version ) ); ?>" />
	<link rel="stylesheet" href="<?php echo esc_url( get_theme_file_uri( 'assets/css/editor.css' ) . '?ver=' . rawurlencode( $version ) ); ?>" />
	<link rel="stylesheet" href="<?php echo esc_url( get_theme_file_uri( 'assets/css/page-editor.css' ) . '?ver=' . rawurlencode( $version ) ); ?>" />
</head>
<body class="ft-studio-body">
	<div class="ft-studio ft-admin ft-page-studio" id="frogco-page-studio">
		<!-- Top Studio Bar -->
		<header class="ft-studio__bar">
			<div class="ft-studio__left">
				<a href="<?php echo esc_url( $back_url ); ?>" class="ft-studio__back">
					<span class="dashicons dashicons-arrow-left-alt2" aria-hidden="true"></span>
					<span><?php echo 'page' === $post->post_type ? esc_html__( 'Trang', 'frogcotheme' ) : esc_html__( 'Bài viết', 'frogcotheme' ); ?></span>
				</a>
				<span class="ft-studio__divider" aria-hidden="true"></span>
				<span class="ft-logo-mark ft-logo-mark--sm" aria-hidden="true">F</span>
				<input type="text" id="ft-pe-title" class="ft-pe-title-input" value="<?php echo esc_attr( $post->post_title ); ?>" placeholder="<?php esc_attr_e( 'Tiêu đề trang / bài viết', 'frogcotheme' ); ?>" />
			</div>

			<div class="ft-studio__modes" role="tablist">
				<button type="button" class="ft-mode-btn is-active" data-pe-mode="blocks">
					<span class="dashicons dashicons-block-default" aria-hidden="true"></span>
					<span><?php esc_html_e( 'Khối', 'frogcotheme' ); ?></span>
				</button>
				<button type="button" class="ft-mode-btn" data-pe-mode="html">
					<span class="dashicons dashicons-editor-code" aria-hidden="true"></span>
					<span>HTML</span>
				</button>
			</div>

			<div class="ft-studio__right">
				<select id="ft-pe-status" class="ft-pe-status-select" aria-label="<?php esc_attr_e( 'Trạng thái bài viết', 'frogcotheme' ); ?>">
					<option value="publish" <?php selected( $post->post_status, 'publish' ); ?>><?php esc_html_e( 'Đã xuất bản', 'frogcotheme' ); ?></option>
					<option value="draft" <?php selected( $post->post_status, 'draft' ); ?>><?php esc_html_e( 'Bản nháp', 'frogcotheme' ); ?></option>
					<option value="private" <?php selected( $post->post_status, 'private' ); ?>><?php esc_html_e( 'Riêng tư', 'frogcotheme' ); ?></option>
				</select>
				<div class="ft-devices" role="group" aria-label="<?php esc_attr_e( 'Kích thước xem trước', 'frogcotheme' ); ?>">
					<button type="button" class="ft-device-btn is-active" data-device="desktop" title="Desktop"><span class="dashicons dashicons-desktop" aria-hidden="true"></span></button>
					<button type="button" class="ft-device-btn" data-device="tablet" title="Tablet (768px)"><span class="dashicons dashicons-tablet" aria-hidden="true"></span></button>
					<button type="button" class="ft-device-btn" data-device="mobile" title="Mobile (390px)"><span class="dashicons dashicons-smartphone" aria-hidden="true"></span></button>
				</div>
				<a href="<?php echo esc_url( get_permalink( $post_id ) ); ?>" target="_blank" rel="noopener noreferrer" class="ft-studio__icon-btn" title="<?php esc_attr_e( 'Mở trang web', 'frogcotheme' ); ?>">
					<span class="dashicons dashicons-external" aria-hidden="true"></span>
				</a>
				<button type="button" class="ft-studio__save" id="ft-pe-save">
					<span class="dashicons dashicons-saved" aria-hidden="true"></span>
					<span><?php esc_html_e( 'Lưu nội dung', 'frogcotheme' ); ?></span>
				</button>
			</div>
		</header>

		<div class="ft-toast" id="ft-toast" role="status" aria-live="polite"></div>

		<!-- Split Workspace -->
		<div class="ft-studio__workspace">
			<aside class="ft-studio__inspector">
				<!-- Blocks Composer -->
				<div id="ft-pe-pane-blocks" class="ft-pe-pane is-active">
					<div class="ft-card">
						<div class="ft-card__head">
							<h3><?php esc_html_e( 'Thêm khối nội dung', 'frogcotheme' ); ?></h3>
							<p><?php esc_html_e( 'Nhấn để thêm khối vào trang, chỉnh trực tiếp và lưu thật vào WordPress.', 'frogcotheme' ); ?></p>
						</div>
						<div class="ft-pe-palette">
							<?php foreach ( $block_types as $bkey => $bmeta ) : ?>
								<button type="button" class="ft-chip ft-pe-add-btn" data-add-block="<?php echo esc_attr( $bkey ); ?>">
									<span class="dashicons <?php echo esc_attr( $bmeta['icon'] ); ?>" aria-hidden="true"></span>
									<span><?php echo esc_html( $bmeta['label'] ); ?></span>
								</button>
							<?php endforeach; ?>
						</div>
					</div>

					<div id="ft-pe-block-list" class="ft-pe-block-list"></div>
				</div>

				<!-- Raw HTML / Content Mode -->
				<div id="ft-pe-pane-html" class="ft-pe-pane">
					<div class="ft-card">
						<div class="ft-card__head">
							<h3><?php esc_html_e( 'Mã HTML / Nội dung WordPress', 'frogcotheme' ); ?></h3>
							<p><?php esc_html_e( 'Chỉnh sửa trực tiếp post_content. Lưu ở chế độ này sẽ ghi đè nội dung bài/trang.', 'frogcotheme' ); ?></p>
						</div>
						<textarea id="ft-pe-raw-html" rows="24" class="ft-pe-raw-textarea"><?php echo esc_textarea( (string) $post->post_content ); ?></textarea>
					</div>
				</div>
			</aside>

			<main class="ft-studio__canvas" data-device="desktop">
				<div class="ft-preview-frame-wrap">
					<div class="ft-preview-loader" id="ft-preview-loader"><?php esc_html_e( 'Đang tải bản xem trước...', 'frogcotheme' ); ?></div>
					<iframe
						id="ft-preview-iframe"
						src="<?php echo esc_url( $preview_url ); ?>"
						title="<?php esc_attr_e( 'Xem trước trực tiếp nội dung', 'frogcotheme' ); ?>"
					></iframe>
				</div>
			</main>
		</div>
	</div>

	<script>window.frogcoPageEditor = <?php echo wp_json_encode( $config ); ?>;</script>
	<script src="<?php echo esc_url( includes_url( 'js/jquery/jquery.min.js' ) ); ?>"></script>
	<script src="<?php echo esc_url( get_theme_file_uri( 'assets/js/page-editor.js' ) . '?ver=' . rawurlencode( $version ) ); ?>"></script>
</body>
</html>
	<?php
	exit;
}
add_action( 'admin_init', 'frogcotheme_render_standalone_page_editor', 1 );
