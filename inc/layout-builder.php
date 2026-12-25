<?php
/**
 * Frogco Layout Builder Engine (Header, Body, Footer).
 *
 * Provides Flatsome-style 3-row Header Builder, HTML5 Body/Main Layout Editor,
 * and Multi-column Footer Builder with full front-end rendering.
 *
 * @package Frogco
 * @since 1.1.0
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

define( 'FROGCOTHEME_BUILDER_KEY', 'frogcotheme_builder' );

/**
 * Returns allowed Header Builder elements metadata.
 *
 * @return array<string, array{label: string, icon: string}>
 */
function frogcotheme_get_header_elements() {
	return array(
		'logo'        => array( 'label' => __( 'Logo', 'frogco' ), 'icon' => 'dashicons-format-image' ),
		'nav'         => array( 'label' => __( 'Menu chính', 'frogco' ), 'icon' => 'dashicons-menu' ),
		'search'      => array( 'label' => __( 'Tìm kiếm', 'frogco' ), 'icon' => 'dashicons-search' ),
		'phone'       => array( 'label' => __( 'Điện thoại', 'frogco' ), 'icon' => 'dashicons-phone' ),
		'email'       => array( 'label' => __( 'Email', 'frogco' ), 'icon' => 'dashicons-email' ),
		'social'      => array( 'label' => __( 'Mạng xã hội', 'frogco' ), 'icon' => 'dashicons-share' ),
		'cta'         => array( 'label' => __( 'Nút CTA', 'frogco' ), 'icon' => 'dashicons-button' ),
		'topbar_text' => array( 'label' => __( 'Thông báo', 'frogco' ), 'icon' => 'dashicons-megaphone' ),
		'html'        => array( 'label' => __( 'HTML tùy chỉnh', 'frogco' ), 'icon' => 'dashicons-html' ),
	);
}

/**
 * Returns allowed Footer Builder elements metadata.
 *
 * @return array<string, array{label: string, icon: string}>
 */
function frogcotheme_get_footer_elements() {
	return array(
		'logo'      => array( 'label' => __( 'Logo', 'frogco' ), 'icon' => 'dashicons-format-image' ),
		'tagline'   => array( 'label' => __( 'Khẩu hiệu', 'frogco' ), 'icon' => 'dashicons-text' ),
		'contact'   => array( 'label' => __( 'Liên hệ', 'frogco' ), 'icon' => 'dashicons-phone' ),
		'social'    => array( 'label' => __( 'Mạng xã hội', 'frogco' ), 'icon' => 'dashicons-share' ),
		'menu'      => array( 'label' => __( 'Menu Footer', 'frogco' ), 'icon' => 'dashicons-list-view' ),
		'copyright' => array( 'label' => __( 'Bản quyền', 'frogco' ), 'icon' => 'dashicons-awards' ),
		'html'      => array( 'label' => __( 'HTML tùy chỉnh', 'frogco' ), 'icon' => 'dashicons-html' ),
	);
}

/**
 * Returns allowed Homepage Body Sections metadata.
 *
 * @return array<string, array{label: string, desc: string}>
 */
function frogcotheme_get_body_sections() {
	return array(
		'hero'       => array(
			'label' => __( 'Hero Banner', 'frogco' ),
			'desc'  => __( 'Tiêu đề lớn, mô tả ngắn và nút hành động chính.', 'frogco' ),
		),
		'features'   => array(
			'label' => __( 'Khối tính năng (3 cột)', 'frogco' ),
			'desc'  => __( 'Trình bày 3 điểm nổi bật theo kiểu Icon Box.', 'frogco' ),
		),
		'content'    => array(
			'label' => __( 'Nội dung / Bài viết chính', 'frogco' ),
			'desc'  => __( 'Vùng <article> hiển thị nội dung WordPress.', 'frogco' ),
		),
		'cta_banner' => array(
			'label' => __( 'Banner kêu gọi hành động', 'frogco' ),
			'desc'  => __( 'Khối CTA toàn chiều rộng trước Footer.', 'frogco' ),
		),
	);
}

/**
 * Returns default builder configuration for Header, Body, and Footer.
 *
 * @return array<string,mixed>
 */
function frogcotheme_get_default_builder() {
	return array(
		'header' => array(
			'preset'      => 'classic',
			'cta_label'   => __( 'Liên hệ ngay', 'frogco' ),
			'cta_url'     => '#contact',
			'custom_html' => '',
			'rows'        => array(
				'top'    => array(
					'enabled' => false,
					'height'  => 36,
					'bg'      => '#111827',
					'color'   => '#FFFFFF',
					'border'  => false,
					'sticky'  => false,
					'slots'   => array(
						'left'   => array( 'topbar_text' ),
						'center' => array(),
						'right'  => array( 'phone', 'email' ),
					),
				),
				'main'   => array(
					'enabled' => true,
					'height'  => 72,
					'bg'      => '#FFFFFF',
					'color'   => '#111827',
					'border'  => true,
					'sticky'  => false,
					'slots'   => array(
						'left'   => array( 'logo' ),
						'center' => array(),
						'right'  => array( 'nav', 'cta' ),
					),
				),
				'bottom' => array(
					'enabled' => false,
					'height'  => 46,
					'bg'      => '#F3F4F6',
					'color'   => '#111827',
					'border'  => true,
					'sticky'  => false,
					'slots'   => array(
						'left'   => array( 'nav' ),
						'center' => array(),
						'right'  => array( 'search' ),
					),
				),
			),
		),
		'body'   => array(
			'site_layout'      => 'full', // full | boxed | framed
			'boxed_bg'         => '#E5E7EB',
			'sidebar_position' => 'none', // none | right | left
			'sidebar_width'    => 300,
			'sidebar_gap'      => 36,
			'main_padding_y'   => 48,
			'show_breadcrumbs' => false,
			'home_sections'    => array(
				array( 'id' => 'hero', 'enabled' => true ),
				array( 'id' => 'features', 'enabled' => true ),
				array( 'id' => 'content', 'enabled' => true ),
				array( 'id' => 'cta_banner', 'enabled' => false ),
			),
			'hero_title'       => __( 'Xây dựng website hiện đại với Frogco', 'frogco' ),
			'hero_subtitle'    => __( 'Nhẹ, chuẩn SEO, HTML5 ngữ nghĩa và tùy biến Header / Body / Footer trực quan.', 'frogco' ),
			'hero_cta_text'    => __( 'Khám phá ngay', 'frogco' ),
			'hero_cta_url'     => '#main-content',
			'cta_title'        => __( 'Sẵn sàng triển khai dự án của bạn?', 'frogco' ),
			'cta_text'         => __( 'Liên hệ với chúng tôi ngay', 'frogco' ),
			'cta_url'          => '#contact',
		),
		'footer' => array(
			'columns'      => 3,
			'bg'           => '#FFFFFF',
			'color'        => '#111827',
			'padding_y'    => 56,
			'border_top'   => true,
			'bottom_bg'    => '#F9FAFB',
			'bottom_color' => '#4B5563',
			'col_titles'   => array(
				'col_1' => '',
				'col_2' => __( 'Liên hệ', 'frogco' ),
				'col_3' => __( 'Kết nối', 'frogco' ),
				'col_4' => __( 'Thông tin', 'frogco' ),
			),
			'col_html'     => array(
				'col_1' => '',
				'col_2' => '',
				'col_3' => '',
				'col_4' => '',
			),
			'slots'        => array(
				'col_1'         => array( 'logo', 'tagline' ),
				'col_2'         => array( 'contact' ),
				'col_3'         => array( 'social' ),
				'col_4'         => array( 'menu' ),
				'bottom_left'   => array( 'copyright' ),
				'bottom_center' => array(),
				'bottom_right'  => array(),
			),
		),
	);
}

/**
 * Retrieves current builder configuration merged cleanly with defaults.
 *
 * @return array<string,mixed>
 */
function frogcotheme_get_builder_settings() {
	$defaults = frogcotheme_get_default_builder();
	$saved    = get_option( FROGCOTHEME_BUILDER_KEY, array() );
	if ( ! is_array( $saved ) ) {
		return $defaults;
	}

	// Merge Header safely without array_replace_recursive restoring deleted indexed arrays (slots).
	$header = $defaults['header'];
	if ( isset( $saved['header'] ) && is_array( $saved['header'] ) ) {
		foreach ( array( 'preset', 'cta_label', 'cta_url', 'custom_html' ) as $hk ) {
			if ( array_key_exists( $hk, $saved['header'] ) ) {
				$header[ $hk ] = $saved['header'][ $hk ];
			}
		}
		if ( isset( $saved['header']['rows'] ) && is_array( $saved['header']['rows'] ) ) {
			foreach ( array( 'top', 'main', 'bottom' ) as $rk ) {
				if ( ! isset( $saved['header']['rows'][ $rk ] ) || ! is_array( $saved['header']['rows'][ $rk ] ) ) {
					continue;
				}
				$sr = $saved['header']['rows'][ $rk ];
				foreach ( array( 'enabled', 'height', 'bg', 'color', 'border', 'sticky' ) as $prop ) {
					if ( array_key_exists( $prop, $sr ) ) {
						$header['rows'][ $rk ][ $prop ] = $sr[ $prop ];
					}
				}
				if ( isset( $sr['slots'] ) && is_array( $sr['slots'] ) ) {
					foreach ( array( 'left', 'center', 'right' ) as $sk ) {
						if ( array_key_exists( $sk, $sr['slots'] ) && is_array( $sr['slots'][ $sk ] ) ) {
							// Preserve empty arrays [] intentionally cleared by user!
							$header['rows'][ $rk ]['slots'][ $sk ] = array_values( $sr['slots'][ $sk ] );
						}
					}
				}
			}
		}
	}

	// Merge Body safely.
	$body = isset( $saved['body'] ) && is_array( $saved['body'] )
		? array_replace( $defaults['body'], $saved['body'] )
		: $defaults['body'];

	// Merge Footer safely without restoring cleared slot arrays.
	$footer = $defaults['footer'];
	if ( isset( $saved['footer'] ) && is_array( $saved['footer'] ) ) {
		foreach ( array( 'columns', 'bg', 'color', 'padding_y', 'border_top', 'bottom_bg', 'bottom_color' ) as $fk ) {
			if ( array_key_exists( $fk, $saved['footer'] ) ) {
				$footer[ $fk ] = $saved['footer'][ $fk ];
			}
		}
		if ( isset( $saved['footer']['col_titles'] ) && is_array( $saved['footer']['col_titles'] ) ) {
			$footer['col_titles'] = array_replace( $footer['col_titles'], $saved['footer']['col_titles'] );
		}
		if ( isset( $saved['footer']['col_html'] ) && is_array( $saved['footer']['col_html'] ) ) {
			$footer['col_html'] = array_replace( $footer['col_html'], $saved['footer']['col_html'] );
		}
		if ( isset( $saved['footer']['slots'] ) && is_array( $saved['footer']['slots'] ) ) {
			foreach ( array( 'col_1', 'col_2', 'col_3', 'col_4', 'bottom_left', 'bottom_center', 'bottom_right' ) as $sk ) {
				if ( array_key_exists( $sk, $saved['footer']['slots'] ) && is_array( $saved['footer']['slots'][ $sk ] ) ) {
					$footer['slots'][ $sk ] = array_values( $saved['footer']['slots'][ $sk ] );
				}
			}
		}
	}

	return array(
		'header' => $header,
		'body'   => $body,
		'footer' => $footer,
	);
}

/**
 * Sanitizes a list of element slugs against an allow-list.
 *
 * @param mixed             $list    Raw array of element IDs.
 * @param array<int,string> $allowed Allowed element IDs.
 * @return array<int,string>
 */
function frogcotheme_sanitize_element_list( $list, $allowed ) {
	if ( ! is_array( $list ) ) {
		return array();
	}

	$clean = array();
	foreach ( $list as $item ) {
		$id = sanitize_key( (string) $item );
		if ( in_array( $id, $allowed, true ) ) {
			$clean[] = $id;
		}
	}

	return array_values( array_unique( $clean ) );
}

/**
 * Sanitizes the full builder configuration payload.
 *
 * @param mixed $input Raw builder array.
 * @return array<string,mixed>
 */
function frogcotheme_sanitize_builder( $input ) {
	$defaults       = frogcotheme_get_default_builder();
	$header_allowed = array_keys( frogcotheme_get_header_elements() );
	$footer_allowed = array_keys( frogcotheme_get_footer_elements() );
	$body_allowed   = array_keys( frogcotheme_get_body_sections() );

	if ( ! is_array( $input ) ) {
		return $defaults;
	}

	// Sanitize Header.
	$in_h  = isset( $input['header'] ) && is_array( $input['header'] ) ? $input['header'] : array();
	$out_h = array(
		'preset'      => frogcotheme_sanitize_choice( $in_h['preset'] ?? '', array( 'classic', 'centered', 'topbar_pro', 'custom' ), 'classic' ),
		'cta_label'   => isset( $in_h['cta_label'] ) ? sanitize_text_field( (string) $in_h['cta_label'] ) : $defaults['header']['cta_label'],
		'cta_url'     => isset( $in_h['cta_url'] ) ? esc_url_raw( trim( (string) $in_h['cta_url'] ) ) : '',
		'custom_html' => isset( $in_h['custom_html'] ) ? wp_kses_post( (string) $in_h['custom_html'] ) : '',
		'rows'        => array(),
	);

	foreach ( array( 'top', 'main', 'bottom' ) as $row_key ) {
		$def_r = $defaults['header']['rows'][ $row_key ];
		$in_r  = isset( $in_h['rows'][ $row_key ] ) && is_array( $in_h['rows'][ $row_key ] ) ? $in_h['rows'][ $row_key ] : $def_r;

		$out_h['rows'][ $row_key ] = array(
			'enabled' => ! empty( $in_r['enabled'] ),
			'height'  => frogcotheme_sanitize_int_range( $in_r['height'] ?? $def_r['height'], 28, 160, $def_r['height'] ),
			'bg'      => frogcotheme_sanitize_hex( $in_r['bg'] ?? '', $def_r['bg'] ),
			'color'   => frogcotheme_sanitize_hex( $in_r['color'] ?? '', $def_r['color'] ),
			'border'  => ! empty( $in_r['border'] ),
			'sticky'  => ! empty( $in_r['sticky'] ),
			'slots'   => array(
				'left'   => frogcotheme_sanitize_element_list( $in_r['slots']['left'] ?? array(), $header_allowed ),
				'center' => frogcotheme_sanitize_element_list( $in_r['slots']['center'] ?? array(), $header_allowed ),
				'right'  => frogcotheme_sanitize_element_list( $in_r['slots']['right'] ?? array(), $header_allowed ),
			),
		);
	}

	// Sanitize Body.
	$in_b     = isset( $input['body'] ) && is_array( $input['body'] ) ? $input['body'] : array();
	$sections = array();
	$seen     = array();
	if ( isset( $in_b['home_sections'] ) && is_array( $in_b['home_sections'] ) ) {
		foreach ( $in_b['home_sections'] as $sec ) {
			if ( ! is_array( $sec ) || empty( $sec['id'] ) ) {
				continue;
			}
			$sid = sanitize_key( (string) $sec['id'] );
			if ( in_array( $sid, $body_allowed, true ) && ! in_array( $sid, $seen, true ) ) {
				$sections[] = array(
					'id'      => $sid,
					'enabled' => ! empty( $sec['enabled'] ),
				);
				$seen[]     = $sid;
			}
		}
	}
	foreach ( $body_allowed as $sid ) {
		if ( ! in_array( $sid, $seen, true ) ) {
			$sections[] = array(
				'id'      => $sid,
				'enabled' => 'cta_banner' !== $sid,
			);
		}
	}

	$out_b = array(
		'site_layout'      => frogcotheme_sanitize_choice( $in_b['site_layout'] ?? '', array( 'full', 'boxed', 'framed' ), 'full' ),
		'boxed_bg'         => frogcotheme_sanitize_hex( $in_b['boxed_bg'] ?? '', $defaults['body']['boxed_bg'] ),
		'sidebar_position' => frogcotheme_sanitize_choice( $in_b['sidebar_position'] ?? '', array( 'none', 'right', 'left' ), 'none' ),
		'sidebar_width'    => frogcotheme_sanitize_int_range( $in_b['sidebar_width'] ?? $defaults['body']['sidebar_width'], 220, 440, $defaults['body']['sidebar_width'] ),
		'sidebar_gap'      => frogcotheme_sanitize_int_range( $in_b['sidebar_gap'] ?? $defaults['body']['sidebar_gap'], 16, 72, $defaults['body']['sidebar_gap'] ),
		'main_padding_y'   => frogcotheme_sanitize_int_range( $in_b['main_padding_y'] ?? $defaults['body']['main_padding_y'], 0, 120, $defaults['body']['main_padding_y'] ),
		'show_breadcrumbs' => ! empty( $in_b['show_breadcrumbs'] ),
		'home_sections'    => $sections,
		'hero_title'       => isset( $in_b['hero_title'] ) ? sanitize_text_field( (string) $in_b['hero_title'] ) : $defaults['body']['hero_title'],
		'hero_subtitle'    => isset( $in_b['hero_subtitle'] ) ? sanitize_textarea_field( (string) $in_b['hero_subtitle'] ) : $defaults['body']['hero_subtitle'],
		'hero_cta_text'    => isset( $in_b['hero_cta_text'] ) ? sanitize_text_field( (string) $in_b['hero_cta_text'] ) : $defaults['body']['hero_cta_text'],
		'hero_cta_url'     => isset( $in_b['hero_cta_url'] ) ? esc_url_raw( trim( (string) $in_b['hero_cta_url'] ) ) : '',
		'cta_title'        => isset( $in_b['cta_title'] ) ? sanitize_text_field( (string) $in_b['cta_title'] ) : $defaults['body']['cta_title'],
		'cta_text'         => isset( $in_b['cta_text'] ) ? sanitize_text_field( (string) $in_b['cta_text'] ) : $defaults['body']['cta_text'],
		'cta_url'          => isset( $in_b['cta_url'] ) ? esc_url_raw( trim( (string) $in_b['cta_url'] ) ) : '',
	);

	// Sanitize Footer.
	$in_f  = isset( $input['footer'] ) && is_array( $input['footer'] ) ? $input['footer'] : array();
	$out_f = array(
		'columns'      => frogcotheme_sanitize_int_range( $in_f['columns'] ?? 3, 1, 4, 3 ),
		'bg'           => frogcotheme_sanitize_hex( $in_f['bg'] ?? '', $defaults['footer']['bg'] ),
		'color'        => frogcotheme_sanitize_hex( $in_f['color'] ?? '', $defaults['footer']['color'] ),
		'padding_y'    => frogcotheme_sanitize_int_range( $in_f['padding_y'] ?? $defaults['footer']['padding_y'], 16, 120, $defaults['footer']['padding_y'] ),
		'border_top'   => ! empty( $in_f['border_top'] ),
		'bottom_bg'    => frogcotheme_sanitize_hex( $in_f['bottom_bg'] ?? '', $defaults['footer']['bottom_bg'] ),
		'bottom_color' => frogcotheme_sanitize_hex( $in_f['bottom_color'] ?? '', $defaults['footer']['bottom_color'] ),
		'col_titles'   => array(),
		'col_html'     => array(),
		'slots'        => array(),
	);

	foreach ( array( 'col_1', 'col_2', 'col_3', 'col_4' ) as $ck ) {
		$out_f['col_titles'][ $ck ] = isset( $in_f['col_titles'][ $ck ] ) ? sanitize_text_field( (string) $in_f['col_titles'][ $ck ] ) : '';
		$out_f['col_html'][ $ck ]   = isset( $in_f['col_html'][ $ck ] ) ? wp_kses_post( (string) $in_f['col_html'][ $ck ] ) : '';
		$out_f['slots'][ $ck ]      = frogcotheme_sanitize_element_list( $in_f['slots'][ $ck ] ?? array(), $footer_allowed );
	}
	$out_f['slots']['bottom_left']   = frogcotheme_sanitize_element_list( $in_f['slots']['bottom_left'] ?? array(), $footer_allowed );
	$out_f['slots']['bottom_center'] = frogcotheme_sanitize_element_list( $in_f['slots']['bottom_center'] ?? array(), $footer_allowed );
	$out_f['slots']['bottom_right']  = frogcotheme_sanitize_element_list( $in_f['slots']['bottom_right'] ?? array(), $footer_allowed );

	return array(
		'header' => $out_h,
		'body'   => $out_b,
		'footer' => $out_f,
	);
}

/**
 * Registers WordPress navigation menu locations for the builders.
 */
function frogcotheme_register_builder_menus() {
	register_nav_menus(
		array(
			'primary' => __( 'Menu chính (Header)', 'frogco' ),
			'footer'  => __( 'Menu chân trang (Footer)', 'frogco' ),
		)
	);
}
add_action( 'after_setup_theme', 'frogcotheme_register_builder_menus' );

/**
 * Adds HTML5 layout classes to <body> based on Body Editor configuration.
 *
 * @param array<int,string> $classes Existing classes.
 * @return array<int,string>
 */
function frogcotheme_builder_body_classes( $classes ) {
	$builder = frogcotheme_get_builder_settings();
	$body    = $builder['body'];

	$classes[] = 'ft-layout-' . sanitize_html_class( $body['site_layout'] );
	$classes[] = 'ft-sidebar-' . sanitize_html_class( $body['sidebar_position'] );

	return $classes;
}
add_filter( 'body_class', 'frogcotheme_builder_body_classes' );

/**
 * Hides the WordPress Admin Bar inside the standalone Studio live preview iframe.
 *
 * @param bool $show Whether to show the admin bar.
 * @return bool
 */
function frogcotheme_hide_admin_bar_in_preview( $show ) {
	if ( isset( $_GET['ft_preview'] ) && '1' === $_GET['ft_preview'] && current_user_can( 'manage_options' ) ) {
		return false;
	}
	return $show;
}
add_filter( 'show_admin_bar', 'frogcotheme_hide_admin_bar_in_preview' );

/**
 * Outputs dynamic CSS for Header, Body, and Footer Builders.
 */
function frogcotheme_enqueue_builder_styles() {
	$builder = frogcotheme_get_builder_settings();
	$body    = $builder['body'];
	$footer  = $builder['footer'];

	$css = sprintf(
		':root{'
		. '--ft-sidebar-width:%1$dpx;'
		. '--ft-sidebar-gap:%2$dpx;'
		. '--ft-main-py:%3$dpx;'
		. '--ft-boxed-bg:%4$s;'
		. '--ft-footer-bg:%5$s;'
		. '--ft-footer-color:%6$s;'
		. '--ft-footer-py:%7$dpx;'
		. '--ft-footer-bottom-bg:%8$s;'
		. '--ft-footer-bottom-color:%9$s;'
		. '--ft-footer-cols:%10$d;'
		. '}',
		(int) $body['sidebar_width'],
		(int) $body['sidebar_gap'],
		(int) $body['main_padding_y'],
		esc_attr( $body['boxed_bg'] ),
		esc_attr( $footer['bg'] ),
		esc_attr( $footer['color'] ),
		(int) $footer['padding_y'],
		esc_attr( $footer['bottom_bg'] ),
		esc_attr( $footer['bottom_color'] ),
		(int) $footer['columns']
	);

	// Per-row Header Builder CSS.
	foreach ( array( 'top', 'main', 'bottom' ) as $row_key ) {
		$row = $builder['header']['rows'][ $row_key ];
		$css .= sprintf(
			'.ft-hrow--%1$s{min-height:%2$dpx;background:%3$s;color:%4$s;%5$s%6$s}',
			esc_attr( $row_key ),
			(int) $row['height'],
			esc_attr( $row['bg'] ),
			esc_attr( $row['color'] ),
			! empty( $row['border'] ) ? 'border-bottom:1px solid rgba(17,24,39,0.08);' : 'border-bottom:0;',
			! empty( $row['sticky'] ) ? 'position:sticky;top:0;z-index:50;' : ''
		);
	}

	if ( 'boxed' === $body['site_layout'] ) {
		$css .= 'body.ft-layout-boxed{background:var(--ft-boxed-bg);}body.ft-layout-boxed .wp-site-blocks{max-width:var(--wp--style--global--wide-size,1200px);margin:0 auto;background:var(--wp--preset--color--base);box-shadow:0 12px 40px rgba(17,24,39,0.08);}';
	} elseif ( 'framed' === $body['site_layout'] ) {
		$css .= 'body.ft-layout-framed{background:var(--ft-boxed-bg);padding:24px;}body.ft-layout-framed .wp-site-blocks{max-width:var(--wp--style--global--wide-size,1200px);margin:0 auto;background:var(--wp--preset--color--base);border-radius:var(--ft-radius,6px);overflow:hidden;box-shadow:0 12px 40px rgba(17,24,39,0.08);}@media(max-width:782px){body.ft-layout-framed{padding:0;}}';
	}

	wp_add_inline_style( 'frogcotheme-style', $css );
}
add_action( 'wp_enqueue_scripts', 'frogcotheme_enqueue_builder_styles', 25 );

/**
 * Places the configured widget area alongside the theme's main landmark.
 *
 * @param string $content Rendered block content.
 * @param array  $block   Parsed block.
 * @return string
 */
function frogcotheme_render_main_sidebar( $content, $block ) {
	if ( is_admin() || 'main' !== ( $block['attrs']['tagName'] ?? '' ) || ! is_active_sidebar( 'ft-sidebar-primary' ) ) {
		return $content;
	}

	$classes = preg_split( '/\s+/', $block['attrs']['className'] ?? '' );
	if ( ! in_array( 'ft-site-main', $classes, true ) ) {
		return $content;
	}

	$position = frogcotheme_get_builder_settings()['body']['sidebar_position'];
	if ( ! in_array( $position, array( 'left', 'right' ), true ) ) {
		return $content;
	}

	return '<div class="ft-main-with-sidebar ft-main-with-sidebar--' . esc_attr( $position ) . '">'
		. $content . frogcotheme_sidebar_shortcode( array() ) . '</div>';
}
add_filter( 'render_block_core/group', 'frogcotheme_render_main_sidebar', 10, 2 );

/**
 * Renders a single Header Builder element using semantic HTML5.
 *
 * @param string              $element Element key.
 * @param array<string,mixed> $header  Header builder config.
 * @return string
 */
function frogcotheme_render_header_element( $element, $header ) {
	switch ( $element ) {
		case 'logo':
			return frogcotheme_logo_shortcode();

		case 'nav':
			if ( has_nav_menu( 'primary' ) ) {
				return wp_nav_menu(
					array(
						'theme_location' => 'primary',
						'container'      => 'nav',
						'container_class'=> 'ft-primary-nav',
						'container_aria_label' => __( 'Menu chính', 'frogco' ),
						'menu_class'     => 'ft-nav-list',
						'echo'           => false,
						'depth'          => 3,
					)
				);
			}
			// Fallback to WordPress page list so the header menu is never empty.
			$pages = wp_list_pages(
				array(
					'echo'     => 0,
					'title_li' => '',
					'depth'    => 1,
					'number'   => 6,
				)
			);
			return '' !== $pages
				? '<nav class="ft-primary-nav" aria-label="' . esc_attr__( 'Menu chính', 'frogco' ) . '"><ul class="ft-nav-list">' . $pages . '</ul></nav>'
				: '';

		case 'search':
			return sprintf(
				'<form role="search" method="get" class="ft-header-search" action="%1$s">'
				. '<label class="screen-reader-text" for="ft-hsearch">%2$s</label>'
				. '<input type="search" id="ft-hsearch" class="ft-header-search__input" placeholder="%3$s" value="%4$s" name="s" />'
				. '<button type="submit" class="ft-header-search__btn" aria-label="%2$s">&#128269;</button>'
				. '</form>',
				esc_url( home_url( '/' ) ),
				esc_attr__( 'Tìm kiếm', 'frogco' ),
				esc_attr__( 'Tìm bài viết...', 'frogco' ),
				esc_attr( get_search_query() )
			);

		case 'phone':
			$val = frogcotheme_contact_shortcode( array( 'type' => 'phone' ) );
			return '' !== $val ? '<span class="ft-header-meta">' . $val . '</span>' : '';

		case 'email':
			$val = frogcotheme_contact_shortcode( array( 'type' => 'email' ) );
			return '' !== $val ? '<span class="ft-header-meta">' . $val . '</span>' : '';

		case 'social':
			return frogcotheme_social_shortcode();

		case 'cta':
			$label = trim( (string) ( $header['cta_label'] ?? '' ) );
			$url   = trim( (string) ( $header['cta_url'] ?? '' ) );
			if ( '' === $label ) {
				return '';
			}
			return sprintf(
				'<a class="ft-header-cta wp-element-button" href="%1$s">%2$s</a>',
				esc_url( '' !== $url ? $url : '#' ),
				esc_html( $label )
			);

		case 'topbar_text':
			$text = trim( (string) frogcotheme_get_option( 'topbar_text', '' ) );
			return '' !== $text ? '<span class="ft-header-notice">' . wp_kses_post( $text ) . '</span>' : '';

		case 'html':
			$html = trim( (string) ( $header['custom_html'] ?? '' ) );
			return '' !== $html ? '<div class="ft-header-html">' . wp_kses_post( $html ) . '</div>' : '';
	}

	return '';
}

/**
 * Shortcode: [frogco_builder_header] — Semantic HTML5 3-row Flatsome-style header.
 *
 * @return string
 */
function frogcotheme_render_builder_header() {
	$builder = frogcotheme_get_builder_settings();
	$header  = $builder['header'];

	ob_start();
	echo '<header class="ft-site-header" role="banner">';

	foreach ( array( 'top', 'main', 'bottom' ) as $row_key ) {
		$row = $header['rows'][ $row_key ];
		if ( empty( $row['enabled'] ) ) {
			continue;
		}

		echo '<div class="ft-hrow ft-hrow--' . esc_attr( $row_key ) . '">';
		echo '<div class="ft-container ft-hrow__inner">';

		foreach ( array( 'left', 'center', 'right' ) as $slot ) {
			$items_html = '';
			foreach ( $row['slots'][ $slot ] as $el ) {
				$items_html .= frogcotheme_render_header_element( $el, $header );
			}
			echo '<div class="ft-hslot ft-hslot--' . esc_attr( $slot ) . '">' . $items_html . '</div>'; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- Each element escapes its output.
		}

		echo '</div></div>';
	}

	echo '</header>';
	return (string) ob_get_clean();
}
add_shortcode( 'frogco_builder_header', 'frogcotheme_render_builder_header' );

/**
 * Renders a single Footer Builder element.
 *
 * @param string $element Element key.
 * @param string $col_key Column key.
 * @param array  $footer  Footer config.
 * @return string
 */
function frogcotheme_render_footer_element( $element, $col_key, $footer ) {
	switch ( $element ) {
		case 'logo':
			return frogcotheme_logo_shortcode();
		case 'tagline':
			return frogcotheme_tagline_shortcode();
		case 'contact':
			return frogcotheme_contact_list_shortcode();
		case 'social':
			return frogcotheme_social_shortcode();
		case 'copyright':
			return frogcotheme_copyright_shortcode();
		case 'menu':
			if ( has_nav_menu( 'footer' ) ) {
				return wp_nav_menu(
					array(
						'theme_location'       => 'footer',
						'container'            => 'nav',
						'container_class'      => 'ft-footer-nav',
						'container_aria_label' => __( 'Menu chân trang', 'frogco' ),
						'menu_class'           => 'ft-footer-menu',
						'echo'                 => false,
						'depth'                => 1,
					)
				);
			}
			return '';
		case 'html':
			$html = trim( (string) ( $footer['col_html'][ $col_key ] ?? '' ) );
			return '' !== $html ? '<div class="ft-footer-html">' . wp_kses_post( $html ) . '</div>' : '';
	}

	return '';
}

/**
 * Shortcode: [frogco_builder_footer] — Semantic HTML5 multi-column Flatsome-style footer.
 *
 * @return string
 */
function frogcotheme_render_builder_footer() {
	$builder = frogcotheme_get_builder_settings();
	$footer  = $builder['footer'];
	$cols    = max( 1, min( 4, (int) $footer['columns'] ) );

	$border_css = ! empty( $footer['border_top'] ) ? 'border-top:1px solid rgba(17,24,39,0.08);' : '';

	ob_start();
	echo '<footer class="ft-site-footer" role="contentinfo" style="' . esc_attr( $border_css ) . '">';
	echo '<div class="ft-footer-main"><div class="ft-container ft-fgrid ft-fgrid--' . esc_attr( (string) $cols ) . '">';

	for ( $i = 1; $i <= $cols; $i++ ) {
		$ck    = 'col_' . $i;
		$title = trim( (string) ( $footer['col_titles'][ $ck ] ?? '' ) );
		$items = $footer['slots'][ $ck ] ?? array();

		echo '<div class="ft-fcol">';
		if ( '' !== $title ) {
			echo '<h3 class="ft-fcol__title">' . esc_html( $title ) . '</h3>';
		}
		foreach ( $items as $el ) {
			echo frogcotheme_render_footer_element( $el, $ck, $footer ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- Each element escapes its output.
		}
		echo '</div>';
	}

	echo '</div></div>';

	$bl = $footer['slots']['bottom_left'] ?? array();
	$bc = $footer['slots']['bottom_center'] ?? array();
	$br = $footer['slots']['bottom_right'] ?? array();
	if ( ! empty( $bl ) || ! empty( $bc ) || ! empty( $br ) ) {
		echo '<div class="ft-fbottom"><div class="ft-container ft-fbottom__inner">';
		echo '<div class="ft-fbottom__left">';
		foreach ( $bl as $el ) {
			echo frogcotheme_render_footer_element( $el, 'bottom_left', $footer ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
		}
		echo '</div><div class="ft-fbottom__center">';
		foreach ( $bc as $el ) {
			echo frogcotheme_render_footer_element( $el, 'bottom_center', $footer ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
		}
		echo '</div><div class="ft-fbottom__right">';
		foreach ( $br as $el ) {
			echo frogcotheme_render_footer_element( $el, 'bottom_right', $footer ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
		}
		echo '</div></div></div>';
	}

	echo '</footer>';
	return (string) ob_get_clean();
}
add_shortcode( 'frogco_builder_footer', 'frogcotheme_render_builder_footer' );

/**
 * Shortcode: [frogco_breadcrumbs] — Semantic HTML5 breadcrumb trail.
 *
 * @return string
 */
function frogcotheme_render_breadcrumbs() {
	$builder = frogcotheme_get_builder_settings();
	if ( empty( $builder['body']['show_breadcrumbs'] ) || is_front_page() ) {
		return '';
	}

	$items   = array();
	$items[] = '<li><a href="' . esc_url( home_url( '/' ) ) . '">' . esc_html__( 'Trang chủ', 'frogco' ) . '</a></li>';

	if ( is_singular() ) {
		$items[] = '<li aria-current="page">' . esc_html( get_the_title() ) . '</li>';
	} elseif ( is_archive() ) {
		$items[] = '<li aria-current="page">' . esc_html( wp_strip_all_tags( get_the_archive_title() ) ) . '</li>';
	} elseif ( is_search() ) {
		$items[] = '<li aria-current="page">' . esc_html__( 'Tìm kiếm', 'frogco' ) . '</li>';
	} elseif ( is_404() ) {
		$items[] = '<li aria-current="page">404</li>';
	}

	return '<nav class="ft-breadcrumbs" aria-label="' . esc_attr__( 'Breadcrumb', 'frogco' ) . '"><ol>' . implode( '', $items ) . '</ol></nav>';
}
add_shortcode( 'frogco_breadcrumbs', 'frogcotheme_render_breadcrumbs' );

/**
 * Shortcode: [frogco_home_sections] — Renders ordered Body Editor homepage sections.
 *
 * @return string
 */
function frogcotheme_render_home_sections() {
	$builder = frogcotheme_get_builder_settings();
	$body    = $builder['body'];

	ob_start();
	foreach ( $body['home_sections'] as $section ) {
		if ( empty( $section['enabled'] ) || 'content' === $section['id'] ) {
			continue;
		}
		if ( 'hero' === $section['id'] ) {
			?>
			<section class="ft-section ft-section--hero" aria-label="<?php esc_attr_e( 'Hero', 'frogco' ); ?>">
				<div class="ft-container ft-hero">
					<h1><?php echo esc_html( $body['hero_title'] ); ?></h1>
					<?php if ( '' !== trim( (string) $body['hero_subtitle'] ) ) : ?>
						<p class="ft-hero__subtitle"><?php echo esc_html( $body['hero_subtitle'] ); ?></p>
					<?php endif; ?>
					<?php if ( '' !== trim( (string) $body['hero_cta_text'] ) ) : ?>
						<a class="wp-element-button ft-hero__cta" href="<?php echo esc_url( $body['hero_cta_url'] ? $body['hero_cta_url'] : '#main-content' ); ?>"><?php echo esc_html( $body['hero_cta_text'] ); ?></a>
					<?php endif; ?>
				</div>
			</section>
			<?php
		} elseif ( 'features' === $section['id'] ) {
			?>
			<section class="ft-section ft-section--features" aria-label="<?php esc_attr_e( 'Tính năng nổi bật', 'frogco' ); ?>">
				<div class="ft-container ft-features-grid">
					<article class="ft-feature-card">
						<h2><?php esc_html_e( 'Chuẩn HTML5 & WordPress', 'frogco' ); ?></h2>
						<p><?php esc_html_e( 'Cấu trúc semantic <header>, <main>, <article>, <footer> tối ưu khả năng truy cập và SEO.', 'frogco' ); ?></p>
					</article>
					<article class="ft-feature-card">
						<h2><?php esc_html_e( 'Tùy biến trực quan', 'frogco' ); ?></h2>
						<p><?php esc_html_e( 'Chỉnh sửa bố cục 3 hàng Header, Body và lưới Footer ngay trong trang quản trị.', 'frogco' ); ?></p>
					</article>
					<article class="ft-feature-card">
						<h2><?php esc_html_e( 'Nhẹ & Tốc độ cao', 'frogco' ); ?></h2>
						<p><?php esc_html_e( 'Không kèm thư viện nặng thừa thãi, sẵn sàng triển khai thực tế trên mọi hosting.', 'frogco' ); ?></p>
					</article>
				</div>
			</section>
			<?php
		} elseif ( 'cta_banner' === $section['id'] ) {
			?>
			<section class="ft-section ft-section--cta" aria-label="<?php esc_attr_e( 'Kêu gọi hành động', 'frogco' ); ?>">
				<div class="ft-container ft-cta-banner">
					<h2><?php echo esc_html( $body['cta_title'] ); ?></h2>
					<?php if ( '' !== trim( (string) $body['cta_text'] ) ) : ?>
						<a class="wp-element-button" href="<?php echo esc_url( $body['cta_url'] ? $body['cta_url'] : '#contact' ); ?>"><?php echo esc_html( $body['cta_text'] ); ?></a>
					<?php endif; ?>
				</div>
			</section>
			<?php
		}
	}

	return (string) ob_get_clean();
}
add_shortcode( 'frogco_home_sections', 'frogcotheme_render_home_sections' );

/**
 * AJAX handler: saves Builder settings (Header, Body, Footer) with safe partial merge.
 */
function frogcotheme_ajax_save_builder() {
	check_ajax_referer( 'frogcotheme_admin_nonce', 'nonce' );

	if ( ! current_user_can( 'manage_options' ) ) {
		wp_send_json_error( array( 'message' => __( 'Bạn không có quyền thực hiện thao tác này.', 'frogco' ) ), 403 );
	}

	$raw_json = isset( $_POST['builder'] ) ? (string) wp_unslash( $_POST['builder'] ) : ''; // phpcs:ignore WordPress.Security.ValidatedSanitizedInput.InputNotSanitized -- Sanitized in frogcotheme_sanitize_builder().
	$decoded  = json_decode( $raw_json, true );
	if ( ! is_array( $decoded ) ) {
		wp_send_json_error( array( 'message' => __( 'Dữ liệu Layout Builder không hợp lệ.', 'frogco' ) ), 400 );
	}

	$current = frogcotheme_get_builder_settings();

	// Merge top-level sections safely so Studio saves don't wipe Config tab fields and vice versa.
	$merged = $current;
	foreach ( array( 'header', 'body', 'footer' ) as $sec ) {
		if ( ! isset( $decoded[ $sec ] ) || ! is_array( $decoded[ $sec ] ) ) {
			continue;
		}
		if ( 'header' === $sec ) {
			if ( isset( $decoded['header']['rows'] ) && is_array( $decoded['header']['rows'] ) ) {
				foreach ( array( 'top', 'main', 'bottom' ) as $rk ) {
					if ( isset( $decoded['header']['rows'][ $rk ] ) && is_array( $decoded['header']['rows'][ $rk ] ) ) {
						$merged['header']['rows'][ $rk ] = array_replace( $current['header']['rows'][ $rk ], $decoded['header']['rows'][ $rk ] );
					}
				}
			}
			foreach ( array( 'preset', 'cta_label', 'cta_url', 'custom_html' ) as $hk ) {
				if ( array_key_exists( $hk, $decoded['header'] ) ) {
					$merged['header'][ $hk ] = $decoded['header'][ $hk ];
				}
			}
		} elseif ( 'body' === $sec ) {
			$merged['body'] = array_replace( $current['body'], $decoded['body'] );
		} elseif ( 'footer' === $sec ) {
			foreach ( $decoded['footer'] as $fk => $fv ) {
				if ( in_array( $fk, array( 'col_titles', 'col_html', 'slots' ), true ) && is_array( $fv ) ) {
					$merged['footer'][ $fk ] = array_replace( $current['footer'][ $fk ], $fv );
				} else {
					$merged['footer'][ $fk ] = $fv;
				}
			}
		}
	}

	$sanitized = frogcotheme_sanitize_builder( $merged );
	update_option( FROGCOTHEME_BUILDER_KEY, $sanitized );

	wp_send_json_success(
		array(
			'message' => __( 'Đã lưu cấu hình layout.', 'frogco' ),
			'builder' => $sanitized,
		)
	);
}
add_action( 'wp_ajax_frogcotheme_save_builder', 'frogcotheme_ajax_save_builder' );

/**
 * AJAX handler: renders live Header/Footer HTML from unsaved builder state for instant iframe preview.
 */
function frogcotheme_ajax_preview_builder() {
	check_ajax_referer( 'frogcotheme_admin_nonce', 'nonce' );

	if ( ! current_user_can( 'manage_options' ) ) {
		wp_send_json_error( array( 'message' => __( 'Không có quyền truy cập.', 'frogco' ) ), 403 );
	}

	$raw_json = isset( $_POST['builder'] ) ? (string) wp_unslash( $_POST['builder'] ) : ''; // phpcs:ignore WordPress.Security.ValidatedSanitizedInput.InputNotSanitized
	$decoded  = json_decode( $raw_json, true );
	if ( ! is_array( $decoded ) ) {
		wp_send_json_error( array( 'message' => __( 'Dữ liệu không hợp lệ.', 'frogco' ) ), 400 );
	}

	$current = frogcotheme_get_builder_settings();
	$merged  = $current;
	if ( isset( $decoded['header']['rows'] ) && is_array( $decoded['header']['rows'] ) ) {
		foreach ( array( 'top', 'main', 'bottom' ) as $rk ) {
			if ( isset( $decoded['header']['rows'][ $rk ] ) && is_array( $decoded['header']['rows'][ $rk ] ) ) {
				$merged['header']['rows'][ $rk ] = array_replace( $current['header']['rows'][ $rk ], $decoded['header']['rows'][ $rk ] );
			}
		}
	}
	if ( isset( $decoded['footer'] ) && is_array( $decoded['footer'] ) ) {
		foreach ( array( 'col_titles', 'col_html', 'slots' ) as $fk ) {
			if ( isset( $decoded['footer'][ $fk ] ) && is_array( $decoded['footer'][ $fk ] ) ) {
				$merged['footer'][ $fk ] = array_replace( $current['footer'][ $fk ], $decoded['footer'][ $fk ] );
			}
		}
	}

	$sanitized = frogcotheme_sanitize_builder( $merged );

	// Temporarily override builder settings during preview render via option filter.
	$override = static function () use ( $sanitized ) {
		return $sanitized;
	};
	add_filter( 'pre_option_' . FROGCOTHEME_BUILDER_KEY, $override );

	$header_html = frogcotheme_render_builder_header();
	$footer_html = frogcotheme_render_builder_footer();

	// Build updated row inline styles CSS.
	$row_css = '';
	foreach ( array( 'top', 'main', 'bottom' ) as $row_key ) {
		$row      = $sanitized['header']['rows'][ $row_key ];
		$row_css .= sprintf(
			'.ft-hrow--%1$s{min-height:%2$dpx;background:%3$s;color:%4$s;%5$s%6$s}',
			esc_attr( $row_key ),
			(int) $row['height'],
			esc_attr( $row['bg'] ),
			esc_attr( $row['color'] ),
			! empty( $row['border'] ) ? 'border-bottom:1px solid rgba(17,24,39,0.08);' : 'border-bottom:0;',
			! empty( $row['sticky'] ) ? 'position:sticky;top:0;z-index:50;' : ''
		);
	}

	remove_filter( 'pre_option_' . FROGCOTHEME_BUILDER_KEY, $override );

	wp_send_json_success(
		array(
			'header' => $header_html,
			'footer' => $footer_html,
			'css'    => $row_css,
		)
	);
}
add_action( 'wp_ajax_frogcotheme_preview_builder', 'frogcotheme_ajax_preview_builder' );

/**
 * AJAX handler: resets Builder settings to defaults.
 */
function frogcotheme_ajax_reset_builder() {
	check_ajax_referer( 'frogcotheme_admin_nonce', 'nonce' );

	if ( ! current_user_can( 'manage_options' ) ) {
		wp_send_json_error( array( 'message' => __( 'Bạn không có quyền thực hiện thao tác này.', 'frogco' ) ), 403 );
	}

	$defaults = frogcotheme_get_default_builder();
	update_option( FROGCOTHEME_BUILDER_KEY, $defaults );

	wp_send_json_success(
		array(
			'message' => __( 'Đã khôi phục bố cục mặc định.', 'frogco' ),
			'builder' => $defaults,
		)
	);
}
add_action( 'wp_ajax_frogcotheme_reset_builder', 'frogcotheme_ajax_reset_builder' );
