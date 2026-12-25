<?php
/**
 * Title: Hero
 * Slug: frogcotheme/hero
 * Categories: frogcotheme, banner
 * Viewport width: 1400
 * Description: Khối tiêu đề chính (Hero) cơ bản cho trang chủ.
 */
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}
?>
<!-- wp:group {"align":"full","style":{"spacing":{"padding":{"top":"var:preset|spacing|70","bottom":"var:preset|spacing|70"}}},"backgroundColor":"surface","layout":{"type":"constrained"}} -->
<div class="wp-block-group alignfull has-surface-background-color has-background" style="padding-top:var(--wp--preset--spacing--70);padding-bottom:var(--wp--preset--spacing--70)">
	<!-- wp:heading {"textAlign":"center","level":1,"fontSize":"xx-large"} -->
	<h1 class="wp-block-heading has-text-align-center has-xx-large-font-size"><?php echo esc_html( get_bloginfo( 'name' ) ); ?></h1>
	<!-- /wp:heading -->

	<?php if ( '' !== trim( get_bloginfo( 'description' ) ) ) : ?>
		<!-- wp:paragraph {"align":"center","textColor":"muted"} -->
		<p class="has-text-align-center has-muted-color has-text-color"><?php echo esc_html( get_bloginfo( 'description' ) ); ?></p>
		<!-- /wp:paragraph -->
	<?php endif; ?>
</div>
<!-- /wp:group -->
