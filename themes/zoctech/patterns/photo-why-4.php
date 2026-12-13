<?php
/**
 * Title: Photo: Why Choose 4 (Mentoring)
 * Slug: zoctech/photo-why-4
 * Description: A photo with its labels as text. The source of the synced pattern "Photo: Why Choose 4 (Mentoring)" (Patterns > My patterns), which the theme creates once; edit that one and it changes on every page. Each page can still swap the photo and the label text (pattern overrides). Hidden from the inserter so no unsynced copy is added by mistake.
 * Categories: zoctech-sections
 * Keywords: zoctech, section, shared, photo
 * Inserter: no
 * Viewport Width: 1440
 *
 * @package Zoctech\Theme
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}
?>
<!-- wp:group {"className":"sc-photo photo-chips is-pc-why-4","layout":{"type":"default"}} -->
<div class="wp-block-group sc-photo photo-chips is-pc-why-4"><!-- wp:image {"metadata":{"name":"Photo","bindings":{"__default":{"source":"core/pattern-overrides"}}},"sizeSlug":"full","linkDestination":"none","className":"pc-photo"} -->
<figure class="wp-block-image size-full pc-photo"><img src="<?php echo esc_url( get_theme_file_uri( "assets/images/zoctech/photo-placeholder.webp" ) ); ?>" alt="<?php echo esc_attr__( 'Professional in a mentoring session', 'zoctech' ); ?>"/></figure>
<!-- /wp:image -->
<!-- wp:paragraph {"metadata":{"name":"Label 1","bindings":{"__default":{"source":"core/pattern-overrides"}}},"className":"pc-chip pc-1 is-white num-blue"} -->
<p class="pc-chip pc-1 is-white num-blue"><?php echo wp_kses_post( __( '<strong>IEEE</strong>', 'zoctech' ) ); ?></p>
<!-- /wp:paragraph -->
<!-- wp:paragraph {"metadata":{"name":"Label 2","bindings":{"__default":{"source":"core/pattern-overrides"}}},"className":"pc-chip pc-2 is-white num-pink"} -->
<p class="pc-chip pc-2 is-white num-pink"><?php echo wp_kses_post( __( '<strong>1-1</strong> mentoring session', 'zoctech' ) ); ?></p>
<!-- /wp:paragraph -->
<!-- wp:paragraph {"metadata":{"name":"Label 3","bindings":{"__default":{"source":"core/pattern-overrides"}}},"className":"pc-chip pc-3 is-pink"} -->
<p class="pc-chip pc-3 is-pink"><?php echo wp_kses_post( __( 'Embassy-Approved Certificate', 'zoctech' ) ); ?></p>
<!-- /wp:paragraph -->
</div>
<!-- /wp:group -->
