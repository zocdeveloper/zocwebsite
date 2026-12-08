<?php
/**
 * Title: Photo: Home Doctorate Tab
 * Slug: zoctech/photo-home-doctorate
 * Description: A photo with its labels as text. The source of the synced pattern "Photo: Home Doctorate Tab" (Patterns > My patterns), which the theme creates once; edit that one and it changes on every page. Each page can still swap the photo and the label text (pattern overrides). Hidden from the inserter so no unsynced copy is added by mistake.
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
<!-- wp:group {"className":"tab-photo photo-chips is-pc-home-tab","layout":{"type":"default"}} -->
<div class="wp-block-group tab-photo photo-chips is-pc-home-tab"><!-- wp:image {"metadata":{"name":"Photo","bindings":{"__default":{"source":"core/pattern-overrides"}}},"sizeSlug":"full","linkDestination":"none","className":"pc-photo"} -->
<figure class="wp-block-image size-full pc-photo"><img src="<?php echo esc_url( get_theme_file_uri( "assets/images/zoctech/photo-placeholder.webp" ) ); ?>" alt="<?php echo esc_attr__( 'Online DBA graduate', 'zoctech' ); ?>"/></figure>
<!-- /wp:image -->
<!-- wp:paragraph {"metadata":{"name":"Label 1","bindings":{"__default":{"source":"core/pattern-overrides"}}},"className":"pc-chip pc-1 is-white num-blue"} -->
<p class="pc-chip pc-1 is-white num-blue"><?php echo wp_kses_post( __( '<strong>IEEE</strong>', 'zoctech' ) ); ?></p>
<!-- /wp:paragraph -->
<!-- wp:paragraph {"metadata":{"name":"Label 2","bindings":{"__default":{"source":"core/pattern-overrides"}}},"className":"pc-chip pc-2 is-white num-gold"} -->
<p class="pc-chip pc-2 is-white num-gold"><?php echo wp_kses_post( __( 'Elsevier <strong>Scopus</strong>', 'zoctech' ) ); ?></p>
<!-- /wp:paragraph -->
<!-- wp:paragraph {"metadata":{"name":"Label 3","bindings":{"__default":{"source":"core/pattern-overrides"}}},"className":"pc-chip pc-3 is-white num-blue"} -->
<p class="pc-chip pc-3 is-white num-blue"><?php echo wp_kses_post( __( '<strong>Google</strong> Scholar', 'zoctech' ) ); ?></p>
<!-- /wp:paragraph -->
<!-- wp:paragraph {"metadata":{"name":"Label 4","bindings":{"__default":{"source":"core/pattern-overrides"}}},"className":"pc-chip pc-4 is-cream is-stat"} -->
<p class="pc-chip pc-4 is-cream is-stat"><?php echo wp_kses_post( __( 'Research Visibility <strong>100% ↗</strong>', 'zoctech' ) ); ?></p>
<!-- /wp:paragraph -->
<!-- wp:paragraph {"metadata":{"name":"Label 5","bindings":{"__default":{"source":"core/pattern-overrides"}}},"className":"pc-chip pc-5 is-lavender"} -->
<p class="pc-chip pc-5 is-lavender"><?php echo wp_kses_post( __( '1-1 mentoring session', 'zoctech' ) ); ?></p>
<!-- /wp:paragraph -->
</div>
<!-- /wp:group -->
