<?php
/**
 * Built-in Classic Editor and Classic Widgets integration.
 *
 * Enabled by default in FrogcoTheme and toggleable under
 * FrogcoTheme -> SEO & Tối ưu.
 *
 * @package FrogcoTheme
 * @since 1.3.2
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Enables Classic Editor and/or Classic Widgets based on theme options.
 */
function frogcotheme_apply_classic_mode() {
	if ( frogcotheme_get_option( 'enable_classic_editor', true ) ) {
		add_filter( 'use_block_editor_for_post', '__return_false', 100 );
		add_filter( 'use_block_editor_for_post_type', '__return_false', 100 );
	}

	if ( frogcotheme_get_option( 'enable_classic_widgets', true ) ) {
		add_filter( 'gutenberg_use_widgets_block_editor', '__return_false', 100 );
		add_filter( 'use_widgets_block_editor', '__return_false', 100 );
	}
}
add_action( 'init', 'frogcotheme_apply_classic_mode', 1 );

/**
 * Registers classic widget areas so Appearance -> Widgets is always ready.
 */
function frogcotheme_register_classic_sidebars() {
	register_sidebar(
		array(
			'name'          => __( 'Sidebar chính', 'frogcotheme' ),
			'id'            => 'ft-sidebar-primary',
			'description'   => __( 'Khu vực widget hiển thị ở cột bên cạnh nội dung chính.', 'frogcotheme' ),
			'before_widget' => '<section id="%1$s" class="widget ft-widget %2$s">',
			'after_widget'  => '</section>',
			'before_title'  => '<h3 class="widget-title ft-widget__title">',
			'after_title'   => '</h3>',
		)
	);

	register_sidebar(
		array(
			'name'          => __( 'Widget chân trang', 'frogcotheme' ),
			'id'            => 'ft-sidebar-footer',
			'description'   => __( 'Khu vực widget phụ dành cho phần chân trang.', 'frogcotheme' ),
			'before_widget' => '<section id="%1$s" class="widget ft-widget %2$s">',
			'after_widget'  => '</section>',
			'before_title'  => '<h3 class="widget-title ft-widget__title">',
			'after_title'   => '</h3>',
		)
	);
}
add_action( 'widgets_init', 'frogcotheme_register_classic_sidebars' );

/**
 * Shortcode: [frogco_sidebar id="ft-sidebar-primary"]
 *
 * @param array<string,string> $atts Shortcode attributes.
 * @return string
 */
function frogcotheme_sidebar_shortcode( $atts ) {
	$atts = shortcode_atts(
		array(
			'id' => 'ft-sidebar-primary',
		),
		$atts,
		'frogco_sidebar'
	);

	$id = sanitize_key( (string) $atts['id'] );
	if ( ! is_active_sidebar( $id ) ) {
		return '';
	}

	ob_start();
	echo '<aside class="ft-sidebar-widgets" role="complementary">';
	dynamic_sidebar( $id );
	echo '</aside>';
	return (string) ob_get_clean();
}
add_shortcode( 'frogco_sidebar', 'frogcotheme_sidebar_shortcode' );
