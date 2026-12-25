<?php
/**
 * Frogco options schema, defaults, getters, and sanitization.
 *
 * @package Frogco
 * @since 1.0.0
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Option name stored in wp_options.
 */
define( 'FROGCOTHEME_OPTION_KEY', 'frogcotheme_settings' );

/**
 * Option name storing license metadata.
 */
define( 'FROGCOTHEME_LICENSE_KEY', 'frogcotheme_license' );

/**
 * Returns default option values synchronized with theme.json.
 *
 * @return array<string, mixed>
 */
function frogcotheme_get_default_options() {
	return array(
		// Branding.
		'brand_name'             => '',
		'brand_tagline'          => '',
		'logo_id'                => 0,
		'logo_dark_id'           => 0,
		'logo_width'             => 160,
		'favicon_id'             => 0,

		// Colors & Appearance.
		'color_primary'          => '#16A34A',
		'color_primary_dark'     => '#15803D',
		'color_base'             => '#FFFFFF',
		'color_contrast'         => '#111827',
		'color_surface'          => '#F3F4F6',
		'color_muted'            => '#4B5563',
		'border_radius'          => 6,

		// Layout.
		'content_width'          => 720,
		'wide_width'             => 1200,
		'sticky_header'          => false,
		'back_to_top'            => true,
		'smooth_scroll'          => true,

		// Typography.
		'base_font_size'         => 16,
		'base_line_height'       => '1.6',
		'heading_weight'         => '700',

		// Header & Footer.
		'topbar_enable'          => false,
		'topbar_text'            => '',
		'topbar_bg'              => '#111827',
		'topbar_color'           => '#FFFFFF',
		'footer_copyright'       => '© {year} {site_name}. All rights reserved.',
		'footer_show_powered_by' => false,

		// Contact Information.
		'contact_email'          => '',
		'contact_phone'          => '',
		'contact_address'        => '',
		'contact_hours'          => '',

		// Social Links.
		'social_facebook'        => '',
		'social_instagram'       => '',
		'social_youtube'         => '',
		'social_tiktok'          => '',
		'social_x'               => '',
		'social_linkedin'        => '',
		'social_zalo'            => '',

		// SEO & Sharing.
		'og_default_image_id'    => 0,
		'meta_theme_color'       => '#16A34A',
		'enable_meta_tags'       => true,

		// Performance.
		'disable_emojis'         => true,
		'remove_wp_version'      => true,
		'remove_rsd_wlw'         => true,
		'disable_xmlrpc'         => false,
		'lazy_load_iframes'      => true,
		'enable_classic_editor'  => true,
		'enable_classic_widgets' => true,

		// Custom Code.
		'custom_css'             => '',
		'custom_head_code'       => '',
		'custom_footer_code'     => '',
	);
}

/**
 * Returns all theme options merged with defaults.
 *
 * @return array<string, mixed>
 */
function frogcotheme_get_all_options() {
	$saved = get_option( FROGCOTHEME_OPTION_KEY, array() );
	if ( ! is_array( $saved ) ) {
		$saved = array();
	}

	return wp_parse_args( $saved, frogcotheme_get_default_options() );
}

/**
 * Retrieves a single option value.
 *
 * @param string $key     Option key.
 * @param mixed  $default Optional fallback value if key is unknown.
 * @return mixed
 */
function frogcotheme_get_option( $key, $default = null ) {
	$options = frogcotheme_get_all_options();

	if ( array_key_exists( $key, $options ) ) {
		return $options[ $key ];
	}

	return $default;
}

/**
 * Returns license metadata stored in wp_options.
 *
 * @return array{key_masked: string, status: string, activated_at: string}
 */
function frogcotheme_get_license_data() {
	$data = get_option( FROGCOTHEME_LICENSE_KEY, array() );
	if ( ! is_array( $data ) ) {
		$data = array();
	}

	return wp_parse_args(
		$data,
		array(
			'key_masked'   => '',
			'status'       => 'inactive',
			'activated_at' => '',
		)
	);
}

/**
 * Sanitizes a hex color with fallback.
 *
 * @param mixed  $value    Input value.
 * @param string $fallback Default hex color.
 * @return string
 */
function frogcotheme_sanitize_hex( $value, $fallback ) {
	$color = sanitize_hex_color( is_string( $value ) ? $value : '' );
	return $color ? strtoupper( $color ) : $fallback;
}

/**
 * Clamps an integer within min/max bounds.
 *
 * @param mixed $value    Input value.
 * @param int   $min      Minimum allowed.
 * @param int   $max      Maximum allowed.
 * @param int   $fallback Default integer.
 * @return int
 */
function frogcotheme_sanitize_int_range( $value, $min, $max, $fallback ) {
	if ( ! is_numeric( $value ) ) {
		return $fallback;
	}

	$int = (int) $value;
	if ( $int < $min ) {
		return $min;
	}
	if ( $int > $max ) {
		return $max;
	}

	return $int;
}

/**
 * Sanitizes a select value against an allow-list.
 *
 * @param mixed            $value    Input value.
 * @param array<int,string> $allowed  Allowed choices.
 * @param string           $fallback Default value.
 * @return string
 */
function frogcotheme_sanitize_choice( $value, $allowed, $fallback ) {
	$value = is_string( $value ) ? $value : '';
	return in_array( $value, $allowed, true ) ? $value : $fallback;
}

/**
 * Sanitizes the full Frogco options array.
 *
 * @param mixed $input Raw submitted settings.
 * @return array<string, mixed>
 */
function frogcotheme_sanitize_settings( $input ) {
	$defaults = frogcotheme_get_default_options();
	$current  = get_option( FROGCOTHEME_OPTION_KEY, array() );
	if ( ! is_array( $current ) ) {
		$current = array();
	}

	if ( ! is_array( $input ) ) {
		return wp_parse_args( $current, $defaults );
	}

	// WordPress Settings API and AJAX callers pass unslashed values.
	foreach ( array_intersect_key( $input, $defaults ) as $key => $value ) {
		if ( ! is_scalar( $value ) ) {
			$input[ $key ] = $current[ $key ] ?? $defaults[ $key ];
		}
	}

	$output = array();

	// Branding.
	$output['brand_name']    = isset( $input['brand_name'] ) ? sanitize_text_field( $input['brand_name'] ) : $defaults['brand_name'];
	$output['brand_tagline'] = isset( $input['brand_tagline'] ) ? sanitize_text_field( $input['brand_tagline'] ) : $defaults['brand_tagline'];
	$output['logo_id']       = isset( $input['logo_id'] ) ? absint( $input['logo_id'] ) : 0;
	$output['logo_dark_id']  = isset( $input['logo_dark_id'] ) ? absint( $input['logo_dark_id'] ) : 0;
	$output['logo_width']    = frogcotheme_sanitize_int_range( $input['logo_width'] ?? $defaults['logo_width'], 40, 480, $defaults['logo_width'] );
	$output['favicon_id']    = isset( $input['favicon_id'] ) ? absint( $input['favicon_id'] ) : 0;

	// Colors & Appearance.
	$output['color_primary']      = frogcotheme_sanitize_hex( $input['color_primary'] ?? '', $defaults['color_primary'] );
	$output['color_primary_dark'] = frogcotheme_sanitize_hex( $input['color_primary_dark'] ?? '', $defaults['color_primary_dark'] );
	$output['color_base']         = frogcotheme_sanitize_hex( $input['color_base'] ?? '', $defaults['color_base'] );
	$output['color_contrast']     = frogcotheme_sanitize_hex( $input['color_contrast'] ?? '', $defaults['color_contrast'] );
	$output['color_surface']      = frogcotheme_sanitize_hex( $input['color_surface'] ?? '', $defaults['color_surface'] );
	$output['color_muted']        = frogcotheme_sanitize_hex( $input['color_muted'] ?? '', $defaults['color_muted'] );
	$output['border_radius']      = frogcotheme_sanitize_int_range( $input['border_radius'] ?? $defaults['border_radius'], 0, 32, $defaults['border_radius'] );

	// Layout.
	$output['content_width'] = frogcotheme_sanitize_int_range( $input['content_width'] ?? $defaults['content_width'], 560, 1200, $defaults['content_width'] );
	$output['wide_width']    = frogcotheme_sanitize_int_range( $input['wide_width'] ?? $defaults['wide_width'], 960, 1600, $defaults['wide_width'] );
	$output['sticky_header'] = ! empty( $input['sticky_header'] );
	$output['back_to_top']   = ! empty( $input['back_to_top'] );
	$output['smooth_scroll'] = ! empty( $input['smooth_scroll'] );

	// Typography.
	$output['base_font_size']   = frogcotheme_sanitize_int_range( $input['base_font_size'] ?? $defaults['base_font_size'], 13, 22, $defaults['base_font_size'] );
	$output['base_line_height'] = frogcotheme_sanitize_choice( $input['base_line_height'] ?? '', array( '1.4', '1.5', '1.6', '1.7', '1.8' ), $defaults['base_line_height'] );
	$output['heading_weight']   = frogcotheme_sanitize_choice( $input['heading_weight'] ?? '', array( '500', '600', '700', '800' ), $defaults['heading_weight'] );

	// Header & Footer.
	$output['topbar_enable']          = ! empty( $input['topbar_enable'] );
	$output['topbar_text']            = isset( $input['topbar_text'] ) ? wp_kses_post( $input['topbar_text'] ) : '';
	$output['topbar_bg']              = frogcotheme_sanitize_hex( $input['topbar_bg'] ?? '', $defaults['topbar_bg'] );
	$output['topbar_color']           = frogcotheme_sanitize_hex( $input['topbar_color'] ?? '', $defaults['topbar_color'] );
	$output['footer_copyright']       = isset( $input['footer_copyright'] ) ? wp_kses_post( $input['footer_copyright'] ) : $defaults['footer_copyright'];
	$output['footer_show_powered_by'] = ! empty( $input['footer_show_powered_by'] );

	// Contact Information.
	$output['contact_email']   = isset( $input['contact_email'] ) ? sanitize_email( $input['contact_email'] ) : '';
	$output['contact_phone']   = isset( $input['contact_phone'] ) ? sanitize_text_field( $input['contact_phone'] ) : '';
	$output['contact_address'] = isset( $input['contact_address'] ) ? sanitize_text_field( $input['contact_address'] ) : '';
	$output['contact_hours']   = isset( $input['contact_hours'] ) ? sanitize_text_field( $input['contact_hours'] ) : '';

	// Social Links.
	$social_fields = array(
		'social_facebook',
		'social_instagram',
		'social_youtube',
		'social_tiktok',
		'social_x',
		'social_linkedin',
		'social_zalo',
	);
	foreach ( $social_fields as $field ) {
		$output[ $field ] = isset( $input[ $field ] ) ? esc_url_raw( trim( $input[ $field ] ) ) : '';
	}

	// SEO & Sharing.
	$output['og_default_image_id'] = isset( $input['og_default_image_id'] ) ? absint( $input['og_default_image_id'] ) : 0;
	$output['meta_theme_color']    = frogcotheme_sanitize_hex( $input['meta_theme_color'] ?? '', $defaults['meta_theme_color'] );
	$output['enable_meta_tags']    = ! empty( $input['enable_meta_tags'] );

	// Performance.
	$output['disable_emojis']         = ! empty( $input['disable_emojis'] );
	$output['remove_wp_version']      = ! empty( $input['remove_wp_version'] );
	$output['remove_rsd_wlw']         = ! empty( $input['remove_rsd_wlw'] );
	$output['disable_xmlrpc']         = ! empty( $input['disable_xmlrpc'] );
	$output['lazy_load_iframes']      = ! empty( $input['lazy_load_iframes'] );
	$output['enable_classic_editor']  = ! empty( $input['enable_classic_editor'] );
	$output['enable_classic_widgets'] = ! empty( $input['enable_classic_widgets'] );

	// Custom Code (require unfiltered_html for raw scripts; strip tags otherwise).
	$raw_css = isset( $input['custom_css'] ) ? (string) $input['custom_css'] : '';
	$output['custom_css'] = wp_strip_all_tags( $raw_css );

	if ( current_user_can( 'unfiltered_html' ) ) {
		$output['custom_head_code']   = isset( $input['custom_head_code'] ) ? (string) $input['custom_head_code'] : '';
		$output['custom_footer_code'] = isset( $input['custom_footer_code'] ) ? (string) $input['custom_footer_code'] : '';
	} else {
		$output['custom_head_code']   = isset( $current['custom_head_code'] ) ? (string) $current['custom_head_code'] : '';
		$output['custom_footer_code'] = isset( $current['custom_footer_code'] ) ? (string) $current['custom_footer_code'] : '';
	}

	return $output;
}

/**
 * Returns formatted footer copyright string with placeholders resolved.
 *
 * @return string
 */
function frogcotheme_get_copyright_text() {
	$template = (string) frogcotheme_get_option( 'footer_copyright', '' );
	if ( '' === $template ) {
		return '';
	}

	$site_name = (string) frogcotheme_get_option( 'brand_name', '' );
	if ( '' === $site_name ) {
		$site_name = get_bloginfo( 'name' );
	}

	return str_replace(
		array( '{year}', '{site_name}' ),
		array( gmdate( 'Y' ), esc_html( $site_name ) ),
		$template
	);
}

/**
 * Returns the social links map with labels and configured URLs.
 *
 * @return array<string, array{label: string, url: string}>
 */
function frogcotheme_get_social_links() {
	$labels = array(
		'social_facebook'  => 'Facebook',
		'social_instagram' => 'Instagram',
		'social_youtube'   => 'YouTube',
		'social_tiktok'    => 'TikTok',
		'social_x'         => 'X',
		'social_linkedin'  => 'LinkedIn',
		'social_zalo'      => 'Zalo',
	);

	$links = array();
	foreach ( $labels as $key => $label ) {
		$url = (string) frogcotheme_get_option( $key, '' );
		if ( '' !== $url ) {
			$links[ $key ] = array(
				'label' => $label,
				'url'   => $url,
			);
		}
	}

	return $links;
}
