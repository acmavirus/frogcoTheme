<?php
/**
 * Loads the Frogco theme stylesheet.
 *
 * @package Frogco
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Loads shared theme styles on the front end.
 */
function frogco_enqueue_styles() {
	wp_enqueue_style( 'frogco', get_stylesheet_uri(), array(), wp_get_theme()->get( 'Version' ) );
}
add_action( 'wp_enqueue_scripts', 'frogco_enqueue_styles' );

/**
 * Registers the Frogco pattern category.
 */
function frogco_register_pattern_category() {
	register_block_pattern_category( 'frogco', array( 'label' => __( 'Frogco', 'frogco' ) ) );
}
add_action( 'init', 'frogco_register_pattern_category' );
