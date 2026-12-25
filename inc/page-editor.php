<?php
/**
 * Per-page & per-post Standalone 4-level HTML5 Content Editor.
 *
 * Hierarchy: Section (<section>) -> Row (.ft-row) -> Column (.ft-col) -> Element
 * Route: /wp-admin/admin.php?page=frogcotheme-page-editor&post_id=<ID>
 * Saves compiled HTML5 into wp_posts.post_content and JSON tree into
 * _frogco_builder_blocks post meta.
 *
 * @package Frogco
 * @since 1.4.0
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
		__( 'Frogco Editor', 'frogco' ),
		__( 'Frogco Editor', 'frogco' ),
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
	if ( ! current_user_can( 'edit_post', $post->ID ) || ! in_array( $post->post_type, array( 'page', 'post' ), true ) ) {
		return $actions;
	}

	$actions['frogco_editor'] = sprintf(
		'<a href="%1$s" style="color:#15803d;font-weight:600;">%2$s</a>',
		esc_url( frogcotheme_get_page_editor_url( $post->ID ) ),
		esc_html__( 'Sửa bằng Frogco Editor', 'frogco' )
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
			'title' => __( 'Sửa bằng Frogco Editor', 'frogco' ),
			'href'  => frogcotheme_get_page_editor_url( $post_id ),
		)
	);
}
add_action( 'admin_bar_menu', 'frogcotheme_add_editor_admin_bar_node', 85 );

/**
 * Adds a quick-launch metabox inside the edit screen for Pages and Posts.
 */
function frogcotheme_add_editor_metabox() {
	foreach ( array( 'page', 'post' ) as $post_type ) {
		add_meta_box(
			'frogco_editor_launch',
			__( 'Frogco Editor', 'frogco' ),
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
		<?php esc_html_e( 'Mở trình chỉnh sửa cấu trúc cây HTML5 toàn màn hình (Section → Row → Column → Element).', 'frogco' ); ?>
	</p>
	<a href="<?php echo esc_url( frogcotheme_get_page_editor_url( $post->ID ) ); ?>" class="button button-primary" style="width:100%;text-align:center;background:#16a34a;border-color:#16a34a;">
		<?php esc_html_e( 'Sửa bằng Frogco Editor', 'frogco' ); ?>
	</a>
	<?php
}

/**
 * Returns allowed leaf Element definitions (Level 4).
 *
 * @return array<string, array{label: string, desc: string, icon: string}>
 */
function frogcotheme_get_content_block_types() {
	return array(
		'heading' => array( 'label' => __( 'Tiêu đề', 'frogco' ), 'desc' => __( 'Thẻ tiêu đề H2 / H3 / H4', 'frogco' ), 'icon' => 'dashicons-heading' ),
		'text'    => array( 'label' => __( 'Đoạn văn', 'frogco' ), 'desc' => __( 'Nội dung văn bản / HTML cơ bản', 'frogco' ), 'icon' => 'dashicons-editor-paragraph' ),
		'image'   => array( 'label' => __( 'Hình ảnh', 'frogco' ), 'desc' => __( 'Ảnh kèm alt text và chú thích', 'frogco' ), 'icon' => 'dashicons-format-image' ),
		'button'  => array( 'label' => __( 'Nút CTA', 'frogco' ), 'desc' => __( 'Nút bấm liên kết hành động', 'frogco' ), 'icon' => 'dashicons-button' ),
		'card'    => array( 'label' => __( 'Thẻ Article', 'frogco' ), 'desc' => __( 'Khối nội dung độc lập <article>', 'frogco' ), 'icon' => 'dashicons-id-alt' ),
		'divider' => array( 'label' => __( 'Đường kẻ', 'frogco' ), 'desc' => __( 'Phân cách nội dung <hr>', 'frogco' ), 'icon' => 'dashicons-minus' ),
		'html'    => array( 'label' => __( 'HTML / Shortcode', 'frogco' ), 'desc' => __( 'Mã HTML hoặc shortcode WordPress', 'frogco' ), 'icon' => 'dashicons-html' ),
	);
}

/**
 * Sanitizes a single leaf element node.
 *
 * @param mixed $el Raw element node.
 * @return array<string,mixed>|null
 */
function frogcotheme_sanitize_leaf_element( $el ) {
	if ( ! is_array( $el ) || empty( $el['type'] ) ) {
		return null;
	}

	$allowed = array_keys( frogcotheme_get_content_block_types() );
	$type    = sanitize_key( (string) $el['type'] );
	if ( ! in_array( $type, $allowed, true ) ) {
		return null;
	}

	$data = isset( $el['data'] ) && is_array( $el['data'] ) ? $el['data'] : array();
	switch ( $type ) {
		case 'heading':
			return array(
				'type' => 'heading',
				'data' => array(
					'text'  => sanitize_text_field( (string) ( $data['text'] ?? '' ) ),
					'level' => in_array( (string) ( $data['level'] ?? 'h2' ), array( 'h2', 'h3', 'h4' ), true ) ? (string) $data['level'] : 'h2',
					'align' => in_array( (string) ( $data['align'] ?? 'left' ), array( 'left', 'center', 'right' ), true ) ? (string) $data['align'] : 'left',
				),
			);

		case 'text':
			return array(
				'type' => 'text',
				'data' => array(
					'content' => wp_kses_post( (string) ( $data['content'] ?? '' ) ),
				),
			);

		case 'image':
			return array(
				'type' => 'image',
				'data' => array(
					'url'     => esc_url_raw( trim( (string) ( $data['url'] ?? '' ) ) ),
					'alt'     => sanitize_text_field( (string) ( $data['alt'] ?? '' ) ),
					'caption' => sanitize_text_field( (string) ( $data['caption'] ?? '' ) ),
				),
			);

		case 'button':
			return array(
				'type' => 'button',
				'data' => array(
					'label' => sanitize_text_field( (string) ( $data['label'] ?? '' ) ),
					'url'   => esc_url_raw( trim( (string) ( $data['url'] ?? '' ) ) ),
					'align' => in_array( (string) ( $data['align'] ?? 'left' ), array( 'left', 'center', 'right' ), true ) ? (string) $data['align'] : 'left',
				),
			);

		case 'card':
			return array(
				'type' => 'card',
				'data' => array(
					'title'    => sanitize_text_field( (string) ( $data['title'] ?? '' ) ),
					'desc'     => sanitize_textarea_field( (string) ( $data['desc'] ?? '' ) ),
					'link_lbl' => sanitize_text_field( (string) ( $data['link_lbl'] ?? '' ) ),
					'link_url' => esc_url_raw( trim( (string) ( $data['link_url'] ?? '' ) ) ),
				),
			);

		case 'divider':
			return array(
				'type' => 'divider',
				'data' => array(),
			);

		case 'html':
			$raw = (string) ( $data['content'] ?? '' );
			return array(
				'type' => 'html',
				'data' => array(
					'content' => current_user_can( 'unfiltered_html' ) ? $raw : wp_kses_post( $raw ),
				),
			);
	}

	return null;
}

/**
 * Sanitizes a full 4-level HTML5 tree: Section -> Row -> Column -> Element.
 *
 * @param mixed $sections Raw tree array.
 * @return array<int, array<string, mixed>>
 */
function frogcotheme_sanitize_tree( $sections ) {
	if ( ! is_array( $sections ) ) {
		return array();
	}

	$allowed_spans = array( 12, 9, 8, 6, 4, 3 );
	$clean_tree    = array();

	foreach ( $sections as $sec ) {
		if ( ! is_array( $sec ) || 'section' !== ( $sec['type'] ?? '' ) ) {
			continue;
		}
		$sd   = isset( $sec['data'] ) && is_array( $sec['data'] ) ? $sec['data'] : array();
		$rows = array();

		foreach ( ( $sec['children'] ?? array() ) as $row ) {
			if ( ! is_array( $row ) || 'row' !== ( $row['type'] ?? '' ) ) {
				continue;
			}
			$rd   = isset( $row['data'] ) && is_array( $row['data'] ) ? $row['data'] : array();
			$cols = array();

			foreach ( ( $row['children'] ?? array() ) as $col ) {
				if ( ! is_array( $col ) || 'col' !== ( $col['type'] ?? '' ) ) {
					continue;
				}
				$cd   = isset( $col['data'] ) && is_array( $col['data'] ) ? $col['data'] : array();
				$span = (int) ( $cd['span'] ?? 12 );
				if ( ! in_array( $span, $allowed_spans, true ) ) {
					$span = 12;
				}

				$els = array();
				foreach ( ( $col['children'] ?? array() ) as $el ) {
					$clean_el = frogcotheme_sanitize_leaf_element( $el );
					if ( null !== $clean_el ) {
						$els[] = $clean_el;
					}
				}

				$cols[] = array(
					'type'     => 'col',
					'data'     => array(
						'span'    => $span,
						'align'   => in_array( (string) ( $cd['align'] ?? 'left' ), array( 'left', 'center', 'right' ), true ) ? (string) $cd['align'] : 'left',
						'bg'      => sanitize_hex_color( (string) ( $cd['bg'] ?? '' ) ) ?: '',
						'padding' => max( 0, min( 64, (int) ( $cd['padding'] ?? 0 ) ) ),
					),
					'children' => $els,
				);
			}

			$rows[] = array(
				'type'     => 'row',
				'data'     => array(
					'gap'   => max( 0, min( 64, (int) ( $rd['gap'] ?? 24 ) ) ),
					'align' => in_array( (string) ( $rd['align'] ?? 'top' ), array( 'top', 'center', 'bottom' ), true ) ? (string) $rd['align'] : 'top',
				),
				'children' => $cols,
			);
		}

		$clean_tree[] = array(
			'type'     => 'section',
			'data'     => array(
				'label'     => sanitize_text_field( (string) ( $sd['label'] ?? '' ) ),
				'bg'        => sanitize_hex_color( (string) ( $sd['bg'] ?? '' ) ) ?: '',
				'color'     => sanitize_hex_color( (string) ( $sd['color'] ?? '' ) ) ?: '',
				'padding_y' => max( 0, min( 140, (int) ( $sd['padding_y'] ?? 40 ) ) ),
				'width'     => in_array( (string) ( $sd['width'] ?? 'boxed' ), array( 'boxed', 'full' ), true ) ? (string) $sd['width'] : 'boxed',
			),
			'children' => $rows,
		);
	}

	return $clean_tree;
}

/**
 * Compiles a leaf element to semantic HTML5.
 *
 * @param array<string,mixed> $el Sanitized element.
 * @return string
 */
function frogcotheme_compile_leaf_to_html( $el ) {
	$type = $el['type'] ?? '';
	$d    = isset( $el['data'] ) && is_array( $el['data'] ) ? $el['data'] : array();

	switch ( $type ) {
		case 'heading':
			$tag   = in_array( $d['level'] ?? 'h2', array( 'h2', 'h3', 'h4' ), true ) ? $d['level'] : 'h2';
			$align = in_array( $d['align'] ?? 'left', array( 'left', 'center', 'right' ), true ) ? $d['align'] : 'left';
			return sprintf(
				'<%1$s style="text-align:%2$s;">%3$s</%1$s>',
				$tag,
				esc_attr( $align ),
				esc_html( (string) ( $d['text'] ?? '' ) )
			);

		case 'text':
			return wpautop( wp_kses_post( (string) ( $d['content'] ?? '' ) ) );

		case 'image':
			if ( empty( $d['url'] ) ) {
				return '';
			}
			$cap = '' !== ( $d['caption'] ?? '' ) ? '<figcaption>' . esc_html( (string) $d['caption'] ) . '</figcaption>' : '';
			return sprintf(
				'<figure class="ft-figure"><img src="%1$s" alt="%2$s" style="max-width:100%%;height:auto;border-radius:var(--ft-radius,6px);" />%3$s</figure>',
				esc_url( (string) $d['url'] ),
				esc_attr( (string) ( $d['alt'] ?? '' ) ),
				$cap
			);

		case 'button':
			if ( empty( $d['label'] ) ) {
				return '';
			}
			$align = in_array( $d['align'] ?? 'left', array( 'left', 'center', 'right' ), true ) ? $d['align'] : 'left';
			return sprintf(
				'<p style="text-align:%1$s;"><a class="wp-element-button" href="%2$s">%3$s</a></p>',
				esc_attr( $align ),
				esc_url( ( $d['url'] ?? '' ) ?: '#' ),
				esc_html( (string) $d['label'] )
			);

		case 'card':
			$link = '';
			if ( '' !== ( $d['link_lbl'] ?? '' ) ) {
				$link = sprintf(
					'<p><a class="ft-card-article__link" href="%1$s">%2$s &rarr;</a></p>',
					esc_url( ( $d['link_url'] ?? '' ) ?: '#' ),
					esc_html( (string) $d['link_lbl'] )
				);
			}
			return sprintf(
				'<article class="ft-feature-card ft-card-article"><h3>%1$s</h3><p>%2$s</p>%3$s</article>',
				esc_html( (string) ( $d['title'] ?? '' ) ),
				esc_html( (string) ( $d['desc'] ?? '' ) ),
				$link
			);

		case 'divider':
			return '<hr class="wp-block-separator" />';

		case 'html':
			$raw = (string) ( $d['content'] ?? '' );
			return current_user_can( 'unfiltered_html' ) ? $raw : wp_kses_post( $raw );
	}

	return '';
}

/**
 * Compiles a 4-level tree into semantic HTML5 (<section> -> .ft-row -> .ft-col -> elements).
 *
 * @param array<int, array<string, mixed>> $tree Sanitized tree.
 * @return string
 */
function frogcotheme_compile_tree_to_html( $tree ) {
	$out = array();

	foreach ( $tree as $sec ) {
		$sd        = $sec['data'] ?? array();
		$sec_style = 'padding:' . (int) ( $sd['padding_y'] ?? 40 ) . 'px 0;';
		if ( ! empty( $sd['bg'] ) ) {
			$sec_style .= 'background:' . $sd['bg'] . ';';
		}
		if ( ! empty( $sd['color'] ) ) {
			$sec_style .= 'color:' . $sd['color'] . ';';
		}
		$aria       = ! empty( $sd['label'] ) ? ' aria-label="' . esc_attr( (string) $sd['label'] ) . '"' : '';
		$inner_cls  = ( 'full' === ( $sd['width'] ?? 'boxed' ) ) ? 'ft-section-inner ft-section-inner--full' : 'ft-section-inner';
		$rows_html  = '';

		foreach ( ( $sec['children'] ?? array() ) as $row ) {
			$rd        = $row['data'] ?? array();
			$gap       = (int) ( $rd['gap'] ?? 24 );
			$align_map = array(
				'top'    => 'start',
				'center' => 'center',
				'bottom' => 'end',
			);
			$va        = $align_map[ $rd['align'] ?? 'top' ] ?? 'start';
			$cols_html = '';

			foreach ( ( $row['children'] ?? array() ) as $col ) {
				$cd        = $col['data'] ?? array();
				$span      = (int) ( $cd['span'] ?? 12 );
				$col_style = 'text-align:' . esc_attr( (string) ( $cd['align'] ?? 'left' ) ) . ';';
				if ( ! empty( $cd['bg'] ) ) {
					$col_style .= 'background:' . esc_attr( (string) $cd['bg'] ) . ';border-radius:var(--ft-radius,6px);';
				}
				if ( ! empty( $cd['padding'] ) ) {
					$col_style .= 'padding:' . (int) $cd['padding'] . 'px;';
				}

				$els_html = '';
				foreach ( ( $col['children'] ?? array() ) as $el ) {
					$els_html .= frogcotheme_compile_leaf_to_html( $el );
				}

				$cols_html .= sprintf(
					'<div class="ft-col ft-col--%1$d" style="%2$s">%3$s</div>',
					$span,
					esc_attr( $col_style ),
					$els_html
				);
			}

			$rows_html .= sprintf(
				'<div class="ft-row" style="gap:%1$dpx;align-items:%2$s;">%3$s</div>',
				$gap,
				esc_attr( $va ),
				$cols_html
			);
		}

		$out[] = sprintf(
			'<section class="ft-section-wrap" style="%1$s"%2$s><div class="%3$s">%4$s</div></section>',
			esc_attr( $sec_style ),
			$aria,
			esc_attr( $inner_cls ),
			$rows_html
		);
	}

	return implode( "\n\n", $out );
}

/**
 * Loads tree for a post, automatically migrating legacy flat blocks or raw post_content.
 *
 * @param WP_Post $post Post object.
 * @return array<int, array<string, mixed>>
 */
function frogcotheme_get_post_builder_blocks( $post ) {
	$saved = get_post_meta( $post->ID, FROGCOTHEME_PAGE_BLOCKS_META, true );

	if ( is_array( $saved ) && ! empty( $saved ) ) {
		// Already 4-level tree format.
		if ( isset( $saved[0]['type'] ) && 'section' === $saved[0]['type'] ) {
			return frogcotheme_sanitize_tree( $saved );
		}

		// Legacy flat blocks: wrap safely into one Section -> Row -> Col(12).
		$legacy_els = array();
		foreach ( $saved as $b ) {
			if ( ! is_array( $b ) || empty( $b['type'] ) ) {
				continue;
			}
			$clean = frogcotheme_sanitize_leaf_element( $b );
			if ( null !== $clean ) {
				$legacy_els[] = $clean;
			}
		}

		if ( ! empty( $legacy_els ) ) {
			return array(
				array(
					'type'     => 'section',
					'data'     => array( 'label' => 'Section', 'bg' => '', 'color' => '', 'padding_y' => 32, 'width' => 'boxed' ),
					'children' => array(
						array(
							'type'     => 'row',
							'data'     => array( 'gap' => 24, 'align' => 'top' ),
							'children' => array(
								array(
									'type'     => 'col',
									'data'     => array( 'span' => 12, 'align' => 'left', 'bg' => '', 'padding' => 0 ),
									'children' => $legacy_els,
								),
							),
						),
					),
				),
			);
		}
	}

	if ( '' !== trim( (string) $post->post_content ) ) {
		return array(
			array(
				'type'     => 'section',
				'data'     => array( 'label' => 'Section', 'bg' => '', 'color' => '', 'padding_y' => 24, 'width' => 'boxed' ),
				'children' => array(
					array(
						'type'     => 'row',
						'data'     => array( 'gap' => 24, 'align' => 'top' ),
						'children' => array(
							array(
								'type'     => 'col',
								'data'     => array( 'span' => 12, 'align' => 'left', 'bg' => '', 'padding' => 0 ),
								'children' => array(
									array(
										'type' => 'html',
										'data' => array( 'content' => (string) $post->post_content ),
									),
								),
							),
						),
					),
				),
			),
		);
	}

	return array();
}

/**
 * AJAX handler: saves 4-level HTML5 tree directly into wp_posts.post_content.
 */
function frogcotheme_ajax_save_page_content() {
	check_ajax_referer( 'frogcotheme_page_editor_nonce', 'nonce' );

	$post_id = isset( $_POST['post_id'] ) ? absint( $_POST['post_id'] ) : 0;
	$post    = $post_id ? get_post( $post_id ) : null;

	if ( ! $post || ! in_array( $post->post_type, array( 'page', 'post' ), true ) ) {
		wp_send_json_error( array( 'message' => __( 'Không tìm thấy trang hoặc bài viết.', 'frogco' ) ), 404 );
	}

	if ( ! current_user_can( 'edit_post', $post_id ) ) {
		wp_send_json_error( array( 'message' => __( 'Bạn không có quyền chỉnh sửa nội dung này.', 'frogco' ) ), 403 );
	}

	$edit_mode = isset( $_POST['edit_mode'] ) ? sanitize_key( wp_unslash( $_POST['edit_mode'] ) ) : 'blocks';
	$title     = isset( $_POST['title'] ) ? sanitize_text_field( wp_unslash( $_POST['title'] ) ) : $post->post_title;
	$status    = isset( $_POST['post_status'] ) ? sanitize_key( wp_unslash( $_POST['post_status'] ) ) : $post->post_status;

	if ( ! in_array( $status, array( 'publish', 'draft', 'pending', 'private' ), true ) ) {
		$status = $post->post_status;
	}
	$post_type = get_post_type_object( $post->post_type );
	if ( $status !== $post->post_status && in_array( $status, array( 'publish', 'private' ), true ) && ! current_user_can( $post_type->cap->publish_posts ) ) {
		wp_send_json_error( array( 'message' => __( 'Bạn không có quyền xuất bản nội dung này.', 'frogco' ) ), 403 );
	}

	if ( 'html' === $edit_mode ) {
		if ( ! isset( $_POST['raw_html'] ) || ! is_string( $_POST['raw_html'] ) ) {
			wp_send_json_error( array( 'message' => __( 'Dữ liệu HTML không hợp lệ.', 'frogco' ) ), 400 );
		}
		$raw_html = isset( $_POST['raw_html'] ) ? (string) wp_unslash( $_POST['raw_html'] ) : ''; // phpcs:ignore WordPress.Security.ValidatedSanitizedInput.InputNotSanitized
		$content  = current_user_can( 'unfiltered_html' ) ? $raw_html : wp_kses_post( $raw_html );
		$tree     = array(
			array(
				'type'     => 'section',
				'data'     => array( 'label' => 'HTML', 'bg' => '', 'color' => '', 'padding_y' => 0, 'width' => 'boxed' ),
				'children' => array(
					array(
						'type'     => 'row',
						'data'     => array( 'gap' => 0, 'align' => 'top' ),
						'children' => array(
							array(
								'type'     => 'col',
								'data'     => array( 'span' => 12, 'align' => 'left', 'bg' => '', 'padding' => 0 ),
								'children' => array(
									array(
										'type' => 'html',
										'data' => array( 'content' => $content ),
									),
								),
							),
						),
					),
				),
			),
		);
	} else {
		$raw_blocks = isset( $_POST['blocks'] ) && is_string( $_POST['blocks'] ) ? wp_unslash( $_POST['blocks'] ) : ''; // phpcs:ignore WordPress.Security.ValidatedSanitizedInput.InputNotSanitized
		$decoded    = json_decode( $raw_blocks, true );
		if ( ! is_array( $decoded ) || '[' !== substr( ltrim( $raw_blocks ), 0, 1 ) ) {
			wp_send_json_error( array( 'message' => __( 'Dữ liệu cấu trúc trang không hợp lệ.', 'frogco' ) ), 400 );
		}
		$tree = frogcotheme_sanitize_tree( $decoded );
		if ( $decoded && ! $tree ) {
			wp_send_json_error( array( 'message' => __( 'Dữ liệu cấu trúc trang không hợp lệ.', 'frogco' ) ), 400 );
		}
		$content = frogcotheme_compile_tree_to_html( $tree );
	}

	$update_result = wp_update_post(
		array(
			'ID'           => $post_id,
			'post_title'   => wp_slash( $title ),
			'post_content' => wp_slash( $content ),
			'post_status'  => $status,
		),
		true
	);

	if ( is_wp_error( $update_result ) ) {
		wp_send_json_error( array( 'message' => $update_result->get_error_message() ), 500 );
	}

	update_post_meta( $post_id, FROGCOTHEME_PAGE_BLOCKS_META, wp_slash( $tree ) );
	$saved_post = get_post( $post_id );

	wp_send_json_success(
		array(
			'message'  => __( 'Đã lưu nội dung trang thành công.', 'frogco' ),
			'raw_html' => $saved_post->post_content,
			'blocks'   => $tree,
			'status'   => $saved_post->post_status,
			'previewUrl' => frogcotheme_get_page_preview_url( $saved_post ),
		)
	);
}
add_action( 'wp_ajax_frogcotheme_save_page_content', 'frogcotheme_ajax_save_page_content' );

/**
 * Returns a WordPress preview link for unpublished content.
 *
 * @param WP_Post $post Post being edited.
 * @return string
 */
function frogcotheme_get_page_preview_url( $post ) {
	$url = 'publish' === $post->post_status ? get_permalink( $post ) : get_preview_post_link( $post );
	return add_query_arg( 'ft_preview', '1', $url );
}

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
		wp_die( esc_html__( 'Không tìm thấy trang hoặc bài viết hợp lệ.', 'frogco' ), '', array( 'response' => 404 ) );
	}

	if ( ! current_user_can( 'edit_post', $post_id ) ) {
		wp_die( esc_html__( 'Bạn không có quyền chỉnh sửa trang hoặc bài viết này.', 'frogco' ), '', array( 'response' => 403 ) );
	}

	$version     = wp_get_theme()->get( 'Version' );
	$block_types = frogcotheme_get_content_block_types();
	$tree        = frogcotheme_get_post_builder_blocks( $post );
	$templates   = function_exists( 'frogcotheme_get_page_templates' ) ? frogcotheme_get_page_templates() : array();
	$preview_url = frogcotheme_get_page_preview_url( $post );
	$back_url    = admin_url( 'page' === $post->post_type ? 'edit.php?post_type=page' : 'edit.php' );

	$config = array(
		'ajaxUrl'    => admin_url( 'admin-ajax.php' ),
		'nonce'      => wp_create_nonce( 'frogcotheme_page_editor_nonce' ),
		'postId'     => $post_id,
		'previewUrl' => $preview_url,
		'blockTypes' => $block_types,
		'blocks'     => $tree,
		'templates'  => $templates,
		'rawHtml'    => (string) $post->post_content,
	);

	nocache_headers();
	?><!DOCTYPE html>
<html <?php language_attributes(); ?>>
<head>
	<meta charset="<?php bloginfo( 'charset' ); ?>" />
	<meta name="viewport" content="width=device-width, initial-scale=1" />
	<title><?php echo esc_html( sprintf( __( 'Frogco Editor — %s', 'frogco' ), $post->post_title ) ); ?></title>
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
					<span><?php echo 'page' === $post->post_type ? esc_html__( 'Trang', 'frogco' ) : esc_html__( 'Bài viết', 'frogco' ); ?></span>
				</a>
				<span class="ft-studio__divider" aria-hidden="true"></span>
				<span class="ft-logo-mark ft-logo-mark--sm" aria-hidden="true">F</span>
				<input type="text" id="ft-pe-title" class="ft-pe-title-input" value="<?php echo esc_attr( $post->post_title ); ?>" placeholder="<?php esc_attr_e( 'Tiêu đề trang / bài viết', 'frogco' ); ?>" />
			</div>

			<div class="ft-studio__modes" role="tablist">
				<button type="button" class="ft-mode-btn is-active" data-pe-mode="blocks">
					<span class="dashicons dashicons-networking" aria-hidden="true"></span>
					<span><?php esc_html_e( 'Cấu trúc cây', 'frogco' ); ?></span>
				</button>
				<button type="button" class="ft-mode-btn" data-pe-mode="html">
					<span class="dashicons dashicons-editor-code" aria-hidden="true"></span>
					<span>HTML</span>
				</button>
			</div>

			<div class="ft-studio__right">
				<select id="ft-pe-status" class="ft-pe-status-select" aria-label="<?php esc_attr_e( 'Trạng thái bài viết', 'frogco' ); ?>">
					<option value="publish" <?php selected( $post->post_status, 'publish' ); ?>><?php esc_html_e( 'Đã xuất bản', 'frogco' ); ?></option>
					<option value="draft" <?php selected( $post->post_status, 'draft' ); ?>><?php esc_html_e( 'Bản nháp', 'frogco' ); ?></option>
					<option value="pending" <?php selected( $post->post_status, 'pending' ); ?>><?php esc_html_e( 'Chờ duyệt', 'frogco' ); ?></option>
					<option value="private" <?php selected( $post->post_status, 'private' ); ?>><?php esc_html_e( 'Riêng tư', 'frogco' ); ?></option>
					<?php if ( ! in_array( $post->post_status, array( 'publish', 'draft', 'pending', 'private' ), true ) ) : ?>
						<option value="<?php echo esc_attr( $post->post_status ); ?>" selected><?php echo esc_html( get_post_status_object( $post->post_status )->label ?? $post->post_status ); ?></option>
					<?php endif; ?>
				</select>
				<div class="ft-devices" role="group" aria-label="<?php esc_attr_e( 'Kích thước xem trước', 'frogco' ); ?>">
					<button type="button" class="ft-device-btn is-active" data-device="desktop" title="Desktop"><span class="dashicons dashicons-desktop" aria-hidden="true"></span></button>
					<button type="button" class="ft-device-btn" data-device="tablet" title="Tablet (768px)"><span class="dashicons dashicons-tablet" aria-hidden="true"></span></button>
					<button type="button" class="ft-device-btn" data-device="mobile" title="Mobile (390px)"><span class="dashicons dashicons-smartphone" aria-hidden="true"></span></button>
				</div>
				<a href="<?php echo esc_url( get_permalink( $post_id ) ); ?>" target="_blank" rel="noopener noreferrer" class="ft-studio__icon-btn" title="<?php esc_attr_e( 'Mở trang web', 'frogco' ); ?>">
					<span class="dashicons dashicons-external" aria-hidden="true"></span>
				</a>
				<button type="button" class="ft-studio__reset" id="ft-pe-open-tpl-modal">
					<span class="dashicons dashicons-layout" style="font-size:14px;width:14px;height:14px;vertical-align:middle;" aria-hidden="true"></span>
					<span><?php esc_html_e( 'Import mẫu', 'frogco' ); ?></span>
				</button>
				<button type="button" class="ft-studio__save" id="ft-pe-save">
					<span class="dashicons dashicons-saved" aria-hidden="true"></span>
					<span><?php esc_html_e( 'Lưu nội dung', 'frogco' ); ?></span>
				</button>
			</div>
		</header>

		<div class="ft-toast" id="ft-toast" role="status" aria-live="polite"></div>

		<!-- Split Workspace -->
		<div class="ft-studio__workspace">
			<aside class="ft-studio__inspector">
				<!-- Flat Figma/Flatsome Layers + Dedicated Inspector View -->
				<div id="ft-pe-pane-blocks" class="ft-pe-pane is-active">
					<!-- View 1: Layers Tree -->
					<div id="ft-pe-view-tree" class="ft-pe-view is-active">
						<div class="ft-pe-layers-head">
							<span class="ft-pe-layers-head__title" id="ft-pe-root-title"><?php echo esc_html( $post->post_title ? $post->post_title : __( 'Nội dung trang', 'frogco' ) ); ?></span>
							<span class="ft-pe-layers-head__count" id="ft-pe-tree-count">0</span>
						</div>

						<div id="ft-pe-block-list" class="ft-pe-layers"></div>

						<button type="button" class="ft-pe-add-trigger" id="ft-pe-open-section-modal">
							<span class="dashicons dashicons-plus-alt2" aria-hidden="true"></span>
							<span><?php esc_html_e( 'Thêm Section', 'frogco' ); ?></span>
						</button>
					</div>

					<!-- View 2: Focused Inspector (Flatsome style) -->
					<div id="ft-pe-view-inspector" class="ft-pe-view">
						<div class="ft-pe-insp-bar">
							<button type="button" class="ft-pe-insp-back" id="ft-pe-insp-back">
								<span class="dashicons dashicons-arrow-left-alt2" aria-hidden="true"></span>
								<span><?php esc_html_e( 'Layers', 'frogco' ); ?></span>
							</button>
							<strong id="ft-pe-insp-title" class="ft-pe-insp-title"></strong>
							<button type="button" class="ft-pe-act" id="ft-pe-insp-dup" title="<?php esc_attr_e( 'Nhân bản node này', 'frogco' ); ?>"><span class="dashicons dashicons-admin-page" style="font-size:13px;width:13px;height:13px;" aria-hidden="true"></span></button>
							<button type="button" class="ft-pe-act ft-pe-act--del" id="ft-pe-insp-del" title="<?php esc_attr_e( 'Xóa node này', 'frogco' ); ?>">&times;</button>
						</div>
						<div id="ft-pe-insp-body" class="ft-pe-insp-body"></div>
					</div>
				</div>

				<!-- Raw HTML / Content Mode -->
				<div id="ft-pe-pane-html" class="ft-pe-pane">
					<div class="ft-card">
						<div class="ft-card__head">
							<h3><?php esc_html_e( 'Mã HTML / Nội dung WordPress', 'frogco' ); ?></h3>
							<p><?php esc_html_e( 'Chỉnh sửa trực tiếp post_content.', 'frogco' ); ?></p>
						</div>
						<textarea id="ft-pe-raw-html" rows="24" class="ft-pe-raw-textarea"><?php echo esc_textarea( (string) $post->post_content ); ?></textarea>
					</div>
				</div>

				<!-- Context-Aware Add Modal (Section / Row / Element) -->
				<div class="ft-pe-modal" id="ft-pe-element-modal" role="dialog" aria-modal="true" aria-labelledby="ft-pe-modal-title" hidden>
					<div class="ft-pe-modal__backdrop" data-pe-close-modal></div>
					<div class="ft-pe-modal__dialog">
						<div class="ft-pe-modal__head">
							<h3 id="ft-pe-modal-title"><?php esc_html_e( 'Thêm Element', 'frogco' ); ?></h3>
							<button type="button" class="ft-pe-modal__close" data-pe-close-modal aria-label="<?php esc_attr_e( 'Đóng', 'frogco' ); ?>">&times;</button>
						</div>
						<div class="ft-pe-modal__search">
							<input type="search" id="ft-pe-modal-search" placeholder="<?php esc_attr_e( 'Tìm nhanh...', 'frogco' ); ?>" autocomplete="off" />
						</div>
						<div class="ft-pe-modal__grid" id="ft-pe-modal-grid"></div>
					</div>
				</div>

				<!-- Page Templates Import Modal -->
				<div class="ft-pe-modal" id="ft-pe-template-modal" role="dialog" aria-modal="true" aria-labelledby="ft-pe-tpl-title" hidden>
					<div class="ft-pe-modal__backdrop" data-pe-close-tpl></div>
					<div class="ft-pe-modal__dialog ft-pe-modal__dialog--wide">
						<div class="ft-pe-modal__head">
							<h3 id="ft-pe-tpl-title"><?php esc_html_e( 'Thư viện mẫu trang', 'frogco' ); ?></h3>
							<button type="button" class="ft-pe-modal__close" data-pe-close-tpl aria-label="<?php esc_attr_e( 'Đóng', 'frogco' ); ?>">&times;</button>
						</div>
						<div class="ft-pe-tpl-bar">
							<input type="search" id="ft-pe-tpl-search" placeholder="<?php esc_attr_e( 'Tìm mẫu trang...', 'frogco' ); ?>" autocomplete="off" />
							<label class="ft-pe-tpl-mode">
								<span><?php esc_html_e( 'Chế độ:', 'frogco' ); ?></span>
								<select id="ft-pe-tpl-import-mode">
									<option value="replace"><?php esc_html_e( 'Thay thế nội dung hiện tại', 'frogco' ); ?></option>
									<option value="append"><?php esc_html_e( 'Chèn thêm xuống cuối', 'frogco' ); ?></option>
								</select>
							</label>
						</div>
						<div class="ft-pe-tpl-grid" id="ft-pe-tpl-grid">
							<?php foreach ( $templates as $tpl ) : ?>
								<div class="ft-pe-tpl-card" data-tpl-search="<?php echo esc_attr( strtolower( $tpl['name'] . ' ' . $tpl['category'] . ' ' . $tpl['desc'] ) ); ?>">
									<div class="ft-pe-tpl-wire ft-wire--<?php echo esc_attr( $tpl['wireframe'] ); ?>" aria-hidden="true">
										<span class="w-hero"></span>
										<span class="w-row"><i></i><i></i><i></i></span>
										<span class="w-foot"></span>
									</div>
									<div class="ft-pe-tpl-info">
										<span class="ft-pe-tpl-cat"><?php echo esc_html( $tpl['category'] ); ?></span>
										<strong><?php echo esc_html( $tpl['name'] ); ?></strong>
										<small><?php echo esc_html( $tpl['desc'] ); ?></small>
									</div>
									<button type="button" class="ft-pe-tpl-use" data-import-tpl="<?php echo esc_attr( $tpl['id'] ); ?>">
										<?php esc_html_e( 'Import mẫu này', 'frogco' ); ?>
									</button>
								</div>
							<?php endforeach; ?>
						</div>
					</div>
				</div>
			</aside>

			<main class="ft-studio__canvas" data-device="desktop">
				<div class="ft-preview-frame-wrap">
					<div class="ft-preview-loader" id="ft-preview-loader"><?php esc_html_e( 'Đang tải bản xem trước...', 'frogco' ); ?></div>
					<iframe
						id="ft-preview-iframe"
						src="<?php echo esc_url( $preview_url ); ?>"
						title="<?php esc_attr_e( 'Xem trước trực tiếp nội dung', 'frogco' ); ?>"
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
