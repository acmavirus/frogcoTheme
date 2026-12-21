<?php
/**
 * FrogcoTheme functions and definitions.
 *
 * @package FrogcoTheme
 * @since 1.0.0
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

require_once get_theme_file_path( 'inc/options.php' );
require_once get_theme_file_path( 'inc/classic-mode.php' );
require_once get_theme_file_path( 'inc/license.php' );
require_once get_theme_file_path( 'inc/updater.php' );
require_once get_theme_file_path( 'inc/frontend-hooks.php' );
require_once get_theme_file_path( 'inc/layout-builder.php' );
require_once get_theme_file_path( 'inc/page-templates.php' );
require_once get_theme_file_path( 'inc/page-editor.php' );

if ( is_admin() ) {
	require_once get_theme_file_path( 'inc/builder-ui.php' );
	require_once get_theme_file_path( 'inc/standalone-editor.php' );
	require_once get_theme_file_path( 'inc/admin-page.php' );
}

if ( ! function_exists( 'frogcotheme_setup' ) ) {
	/**
	 * Sets up theme defaults and registers support for various WordPress features.
	 *
	 * @since 1.0.0
	 */
	function frogcotheme_setup() {
		add_theme_support( 'title-tag' );
		add_theme_support( 'post-thumbnails' );
		add_theme_support( 'responsive-embeds' );
		add_theme_support( 'align-wide' );
		add_theme_support( 'wp-block-styles' );
		add_theme_support(
			'custom-logo',
			array(
				'height'      => 80,
				'width'       => 240,
				'flex-height' => true,
				'flex-width'  => true,
			)
		);
		add_theme_support( 'post-formats', array( 'aside', 'audio', 'chat', 'gallery', 'image', 'link', 'quote', 'status', 'video' ) );
		add_editor_style( 'style.css' );
	}
}
add_action( 'after_setup_theme', 'frogcotheme_setup' );

if ( ! function_exists( 'frogcotheme_enqueue_styles' ) ) {
	/**
	 * Enqueues the theme stylesheet on the front end.
	 *
	 * @since 1.0.0
	 */
	function frogcotheme_enqueue_styles() {
		wp_enqueue_style(
			'frogcotheme-style',
			get_stylesheet_uri(),
			array(),
			wp_get_theme()->get( 'Version' )
		);
	}
}
add_action( 'wp_enqueue_scripts', 'frogcotheme_enqueue_styles' );

if ( ! function_exists( 'frogcotheme_register_pattern_categories' ) ) {
	/**
	 * Registers custom block pattern categories.
	 *
	 * @since 1.0.0
	 */
	function frogcotheme_register_pattern_categories() {
		register_block_pattern_category(
			'frogcotheme',
			array(
				'label'       => __( 'FrogcoTheme', 'frogcotheme' ),
				'description' => __( 'Các pattern giao diện của FrogcoTheme.', 'frogcotheme' ),
			)
		);
	}
}
add_action( 'init', 'frogcotheme_register_pattern_categories' );
