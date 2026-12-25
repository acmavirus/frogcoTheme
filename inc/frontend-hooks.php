<?php
/**
 * Applies Frogco options on the front end.
 *
 * @package Frogco
 * @since 1.0.0
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Generates dynamic CSS variables and rules from theme options.
 */
function frogcotheme_enqueue_dynamic_styles() {
	$options = frogcotheme_get_all_options();

	$css = sprintf(
		':root{'
		. '--wp--style--global--content-size:%1$dpx;'
		. '--wp--style--global--wide-size:%2$dpx;'
		. '--ft-radius:%3$dpx;'
		. '--ft-logo-width:%4$dpx;'
		. '--ft-base-font-size:%5$dpx;'
		. '--ft-base-line-height:%6$s;'
		. '--ft-heading-weight:%7$s;'
		. '}'
		. 'body{font-size:var(--ft-base-font-size);line-height:var(--ft-base-line-height);}'
		. 'h1,h2,h3,h4,h5,h6{font-weight:var(--ft-heading-weight);}'
		. '.wp-element-button,.wp-block-button__link{border-radius:var(--ft-radius);}'
		. '.custom-logo{max-width:var(--ft-logo-width);height:auto;}',
		(int) $options['content_width'],
		(int) $options['wide_width'],
		(int) $options['border_radius'],
		(int) $options['logo_width'],
		(int) $options['base_font_size'],
		esc_attr( $options['base_line_height'] ),
		esc_attr( $options['heading_weight'] )
	);

	$defaults = frogcotheme_get_default_options();
	foreach ( array( 'primary', 'primary-dark', 'base', 'contrast', 'surface', 'muted' ) as $slug ) {
		$key   = 'color_' . str_replace( '-', '_', $slug );
		$color = frogcotheme_sanitize_hex( $options[ $key ], $defaults[ $key ] );
		if ( $color !== $defaults[ $key ] ) {
			$css .= sprintf( ':root{--wp--preset--color--%s:%s;}', $slug, $color );
		}
	}

	if ( ! empty( $options['smooth_scroll'] ) ) {
		$css .= '@media(prefers-reduced-motion:no-preference){html{scroll-behavior:smooth;}}';
	}

	if ( ! empty( $options['sticky_header'] ) ) {
		$css .= ':is(header.wp-block-template-part,.wp-block-template-part:has(>.ft-site-header)){position:sticky;top:var(--wp-admin--admin-bar--position-offset,0px);z-index:50;background:var(--wp--preset--color--base);}';
	}

	if ( ! empty( $options['topbar_enable'] ) && '' !== trim( (string) $options['topbar_text'] ) ) {
		$css .= sprintf(
			'.ft-topbar{background:%1$s;color:%2$s;font-size:0.875rem;line-height:1.4;padding:0.5rem 1rem;text-align:center;}'
			. '.ft-topbar a{color:inherit;text-decoration:underline;}',
			esc_attr( $options['topbar_bg'] ),
			esc_attr( $options['topbar_color'] )
		);
	}

	if ( ! empty( $options['back_to_top'] ) ) {
		$css .= '.ft-back-to-top{position:fixed;right:20px;bottom:20px;width:42px;height:42px;border:0;border-radius:var(--ft-radius);background:var(--wp--preset--color--primary);color:var(--wp--preset--color--base);cursor:pointer;display:flex;align-items:center;justify-content:center;opacity:0;visibility:hidden;transform:translateY(8px);transition:opacity .2s ease,transform .2s ease,visibility .2s ease;z-index:60;}'
			. '.ft-back-to-top.is-visible{opacity:1;visibility:visible;transform:translateY(0);}'
			. '.ft-back-to-top:hover{background:var(--wp--preset--color--primary-dark);}';
	}

	$custom_css = trim( (string) $options['custom_css'] );
	if ( '' !== $custom_css ) {
		$css .= "\n" . $custom_css;
	}

	wp_add_inline_style( 'frogcotheme-style', $css );
}
add_action( 'wp_enqueue_scripts', 'frogcotheme_enqueue_dynamic_styles', 20 );

/**
 * Outputs topbar markup when enabled.
 */
function frogcotheme_render_topbar() {
	if ( is_admin() ) {
		return;
	}

	if ( ! frogcotheme_get_option( 'topbar_enable', false ) ) {
		return;
	}

	$text = trim( (string) frogcotheme_get_option( 'topbar_text', '' ) );
	if ( '' === $text ) {
		return;
	}

	echo '<div class="ft-topbar" role="region" aria-label="' . esc_attr__( 'Announcement bar', 'frogco' ) . '">' . wp_kses_post( $text ) . '</div>';
}
add_action( 'wp_body_open', 'frogcotheme_render_topbar' );

/**
 * Outputs theme favicon and basic meta tags in <head>.
 */
function frogcotheme_output_head_meta() {
	$options = frogcotheme_get_all_options();

	// Custom favicon fallback when WP Site Icon is not set.
	$favicon_id = absint( $options['favicon_id'] );
	if ( $favicon_id > 0 && ! has_site_icon() ) {
		$favicon_url = wp_get_attachment_image_url( $favicon_id, 'full' );
		if ( $favicon_url ) {
			echo '<link rel="icon" href="' . esc_url( $favicon_url ) . '" />' . "\n";
		}
	}

	// Browser theme color.
	if ( ! empty( $options['meta_theme_color'] ) ) {
		echo '<meta name="theme-color" content="' . esc_attr( $options['meta_theme_color'] ) . '" />' . "\n";
	}

	// Lightweight OG image fallback when no SEO plugin manages meta tags.
	if ( ! empty( $options['enable_meta_tags'] ) && ! defined( 'WPSEO_VERSION' ) && ! defined( 'RANK_MATH_VERSION' ) ) {
		$og_id = absint( $options['og_default_image_id'] );
		if ( is_singular() && has_post_thumbnail() ) {
			$og_url = get_the_post_thumbnail_url( get_the_ID(), 'large' );
		} elseif ( $og_id > 0 ) {
			$og_url = wp_get_attachment_image_url( $og_id, 'large' );
		} else {
			$og_url = '';
		}

		if ( $og_url ) {
			echo '<meta property="og:image" content="' . esc_url( $og_url ) . '" />' . "\n";
		}
	}

	// Custom head code.
	$head_code = trim( (string) $options['custom_head_code'] );
	if ( '' !== $head_code ) {
		echo $head_code . "\n"; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- Requires unfiltered_html capability on save.
	}
}
add_action( 'wp_head', 'frogcotheme_output_head_meta', 5 );

/**
 * Outputs back-to-top button and custom footer code.
 */
function frogcotheme_output_footer_extras() {
	if ( frogcotheme_get_option( 'back_to_top', true ) ) {
		?>
		<button type="button" class="ft-back-to-top" aria-label="<?php esc_attr_e( 'Back to top', 'frogco' ); ?>">
			<svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
				<path d="M18 15l-6-6-6 6" />
			</svg>
		</button>
		<script>
		(function(){
			var btn=document.querySelector('.ft-back-to-top');
			if(!btn){return;}
			window.addEventListener('scroll',function(){
				if(window.scrollY>320){btn.classList.add('is-visible');}else{btn.classList.remove('is-visible');}
			},{passive:true});
			btn.addEventListener('click',function(){window.scrollTo({top:0,behavior:window.matchMedia('(prefers-reduced-motion: reduce)').matches?'instant':'smooth'});});
		})();
		</script>
		<?php
	}

	$footer_code = trim( (string) frogcotheme_get_option( 'custom_footer_code', '' ) );
	if ( '' !== $footer_code ) {
		echo $footer_code . "\n"; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- Requires unfiltered_html capability on save.
	}
}
add_action( 'wp_footer', 'frogcotheme_output_footer_extras', 20 );

/**
 * Applies performance toggles configured in Frogco Admin.
 */
function frogcotheme_apply_performance_options() {
	$options = frogcotheme_get_all_options();

	if ( ! empty( $options['disable_emojis'] ) ) {
		remove_action( 'wp_head', 'print_emoji_detection_script', 7 );
		remove_action( 'admin_print_scripts', 'print_emoji_detection_script' );
		remove_action( 'wp_print_styles', 'print_emoji_styles' );
		remove_action( 'admin_print_styles', 'print_emoji_styles' );
		remove_action( 'wp_enqueue_scripts', 'wp_enqueue_emoji_styles' );
		remove_action( 'admin_enqueue_scripts', 'wp_enqueue_emoji_styles' );
		remove_filter( 'the_content_feed', 'wp_staticize_emoji' );
		remove_filter( 'comment_text_rss', 'wp_staticize_emoji' );
		remove_filter( 'wp_mail', 'wp_staticize_emoji_for_email' );
	}

	if ( ! empty( $options['remove_wp_version'] ) ) {
		remove_action( 'wp_head', 'wp_generator' );
		add_filter( 'the_generator', '__return_empty_string' );
	}

	if ( ! empty( $options['remove_rsd_wlw'] ) ) {
		remove_action( 'wp_head', 'rsd_link' );
		remove_action( 'wp_head', 'wlwmanifest_link' );
		remove_action( 'wp_head', 'wp_shortlink_wp_head' );
	}

	if ( ! empty( $options['disable_xmlrpc'] ) ) {
		add_filter( 'xmlrpc_enabled', '__return_false' );
	}

	if ( ! empty( $options['lazy_load_iframes'] ) ) {
		add_filter( 'wp_lazy_loading_enabled', static function ( $enabled, $tag_name ) {
			return 'iframe' === $tag_name ? true : $enabled;
		}, 10, 2 );
	}
}
add_action( 'init', 'frogcotheme_apply_performance_options' );

/**
 * Shortcode: [frogco_contact type="email|phone|address|hours"]
 *
 * @param array<string,string> $atts Shortcode attributes.
 * @return string
 */
function frogcotheme_contact_shortcode( $atts ) {
	$atts = shortcode_atts(
		array(
			'type' => 'email',
		),
		$atts,
		'frogco_contact'
	);

	$allowed = array(
		'email'   => 'contact_email',
		'phone'   => 'contact_phone',
		'address' => 'contact_address',
		'hours'   => 'contact_hours',
	);

	$type = strtolower( (string) $atts['type'] );
	if ( ! isset( $allowed[ $type ] ) ) {
		return '';
	}

	$value = trim( (string) frogcotheme_get_option( $allowed[ $type ], '' ) );
	if ( '' === $value ) {
		return '';
	}

	if ( 'email' === $type ) {
		return '<a href="mailto:' . esc_attr( antispambot( $value ) ) . '">' . esc_html( antispambot( $value ) ) . '</a>';
	}

	if ( 'phone' === $type ) {
		$tel = preg_replace( '/[^0-9+]/', '', $value );
		return '<a href="tel:' . esc_attr( $tel ) . '">' . esc_html( $value ) . '</a>';
	}

	return esc_html( $value );
}
add_shortcode( 'frogco_contact', 'frogcotheme_contact_shortcode' );

/**
 * Shortcode: [frogco_social]
 *
 * @return string
 */
function frogcotheme_social_shortcode() {
	$links = frogcotheme_get_social_links();
	if ( empty( $links ) ) {
		return '';
	}

	$items = array();
	foreach ( $links as $item ) {
		$items[] = sprintf(
			'<a class="ft-social-link" href="%1$s" target="_blank" rel="noopener noreferrer">%2$s</a>',
			esc_url( $item['url'] ),
			esc_html( $item['label'] )
		);
	}

	return '<nav class="ft-social-links" aria-label="' . esc_attr__( 'Social links', 'frogco' ) . '">' . implode( ' ', $items ) . '</nav>';
}
add_shortcode( 'frogco_social', 'frogcotheme_social_shortcode' );

/**
 * Shortcode: [frogco_copyright]
 *
 * @return string
 */
function frogcotheme_copyright_shortcode() {
	$text = frogcotheme_get_copyright_text();
	if ( '' === $text ) {
		return '';
	}

	$output = wp_kses_post( $text );
	if ( frogcotheme_get_option( 'footer_show_powered_by', false ) ) {
		$output .= ' &middot; ' . esc_html__( 'Powered by Frogco', 'frogco' );
	}

	return '<span class="ft-copyright">' . $output . '</span>';
}
add_shortcode( 'frogco_copyright', 'frogcotheme_copyright_shortcode' );

/**
 * Calculates whether a hex color is perceptually dark.
 *
 * @param string $hex Hex color string (e.g. #0F172A).
 * @return bool
 */
function frogcotheme_is_dark_color( $hex ) {
	$hex = ltrim( trim( $hex ), '#' );
	if ( 3 === strlen( $hex ) ) {
		$hex = $hex[0] . $hex[0] . $hex[1] . $hex[1] . $hex[2] . $hex[2];
	}
	if ( 6 !== strlen( $hex ) || ! ctype_xdigit( $hex ) ) {
		return false;
	}

	$r         = hexdec( substr( $hex, 0, 2 ) );
	$g         = hexdec( substr( $hex, 2, 2 ) );
	$b         = hexdec( substr( $hex, 4, 2 ) );
	$luminance = ( 0.299 * $r + 0.587 * $g + 0.114 * $b ) / 255;

	return $luminance < 0.45;
}

/**
 * Adds ft-is-dark-theme body class when the active background color is dark.
 *
 * Works with both Frogco Admin color_base and Site Editor Dark style variation.
 *
 * @param array<int,string> $classes Existing body classes.
 * @return array<int,string>
 */
function frogcotheme_body_classes( $classes ) {
	$default  = frogcotheme_get_default_options()['color_base'];
	$bg_color = frogcotheme_sanitize_hex( frogcotheme_get_option( 'color_base', $default ), $default );

	// If Site Editor global styles explicitly override palette base to a dark shade, honor it.
	if ( $default === $bg_color ) {
		$palette = wp_get_global_settings( array( 'color', 'palette' ) );
		foreach ( array( 'custom', 'theme' ) as $origin ) {
			foreach ( $palette[ $origin ] ?? array() as $item ) {
				if ( isset( $item['slug'], $item['color'] ) && 'base' === $item['slug'] ) {
					$bg_color = (string) $item['color'];
					break 2;
				}
			}
		}
	}

	if ( frogcotheme_is_dark_color( $bg_color ) ) {
		$classes[] = 'ft-is-dark-theme';
	}

	return $classes;
}
add_filter( 'body_class', 'frogcotheme_body_classes' );

/**
 * Shortcode: [frogco_tagline]
 *
 * @return string
 */
function frogcotheme_tagline_shortcode() {
	$tagline = trim( (string) frogcotheme_get_option( 'brand_tagline', '' ) );
	if ( '' === $tagline ) {
		$tagline = get_bloginfo( 'description' );
	}
	if ( '' === $tagline ) {
		return '';
	}

	return '<p class="ft-tagline">' . esc_html( $tagline ) . '</p>';
}
add_shortcode( 'frogco_tagline', 'frogcotheme_tagline_shortcode' );

/**
 * Shortcode: [frogco_contact_list]
 *
 * Renders only non-empty contact items so the footer never shows blank rows.
 *
 * @return string
 */
function frogcotheme_contact_list_shortcode() {
	$rows = array(
		'phone'   => __( 'Điện thoại', 'frogco' ),
		'email'   => __( 'Email', 'frogco' ),
		'address' => __( 'Địa chỉ', 'frogco' ),
		'hours'   => __( 'Giờ làm việc', 'frogco' ),
	);

	$items = array();
	foreach ( $rows as $type => $label ) {
		$html = frogcotheme_contact_shortcode( array( 'type' => $type ) );
		if ( '' !== $html ) {
			$items[] = sprintf(
				'<li><span class="ft-contact-list__label">%1$s:</span> %2$s</li>',
				esc_html( $label ),
				$html
			);
		}
	}

	if ( empty( $items ) ) {
		return '';
	}

	return '<ul class="ft-contact-list">' . implode( '', $items ) . '</ul>';
}
add_shortcode( 'frogco_contact_list', 'frogcotheme_contact_list_shortcode' );

/**
 * Shortcode: [frogco_logo]
 *
 * Supports automatic switching between light and dark logos via logo_dark_id.
 *
 * @return string
 */
function frogcotheme_logo_shortcode() {
	$logo_id      = absint( frogcotheme_get_option( 'logo_id', 0 ) );
	$logo_dark_id = absint( frogcotheme_get_option( 'logo_dark_id', 0 ) );
	$width        = (int) frogcotheme_get_option( 'logo_width', 160 );
	$name         = trim( (string) frogcotheme_get_option( 'brand_name', '' ) );
	if ( '' === $name ) {
		$name = get_bloginfo( 'name' );
	}

	$style = 'max-width:' . $width . 'px;height:auto;';
	$imgs  = '';

	if ( $logo_id > 0 && $logo_dark_id > 0 ) {
		$imgs .= wp_get_attachment_image(
			$logo_id,
			'full',
			false,
			array(
				'class' => 'custom-logo ft-brand-logo ft-brand-logo--light',
				'style' => $style,
				'alt'   => $name,
			)
		);
		$imgs .= wp_get_attachment_image(
			$logo_dark_id,
			'full',
			false,
			array(
				'class' => 'custom-logo ft-brand-logo ft-brand-logo--dark',
				'style' => $style,
				'alt'   => $name,
			)
		);
	} elseif ( $logo_id > 0 ) {
		$imgs .= wp_get_attachment_image(
			$logo_id,
			'full',
			false,
			array(
				'class' => 'custom-logo ft-brand-logo',
				'style' => $style,
				'alt'   => $name,
			)
		);
	} elseif ( $logo_dark_id > 0 ) {
		$imgs .= wp_get_attachment_image(
			$logo_dark_id,
			'full',
			false,
			array(
				'class' => 'custom-logo ft-brand-logo',
				'style' => $style,
				'alt'   => $name,
			)
		);
	}

	if ( '' !== $imgs ) {
		return '<a class="ft-logo-link" href="' . esc_url( home_url( '/' ) ) . '">' . $imgs . '</a>';
	}

	return '<a class="ft-logo-text" href="' . esc_url( home_url( '/' ) ) . '">' . esc_html( $name ) . '</a>';
}
add_shortcode( 'frogco_logo', 'frogcotheme_logo_shortcode' );
