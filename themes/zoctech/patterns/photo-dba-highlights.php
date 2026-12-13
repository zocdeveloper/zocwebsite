<?php
/**
 * Title: Photo: DBA Category Highlights
 * Slug: zoctech/photo-dba-highlights
 * Description: A photo with its labels as text. The source of the synced pattern "Photo: DBA Category Highlights" (Patterns > My patterns), which the theme creates once; edit that one and it changes on every page. Each page can still swap the photo and the label text (pattern overrides). Hidden from the inserter so no unsynced copy is added by mistake.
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
<!-- wp:group {"className":"hl-visual photo-chips is-pc-dba-hl","layout":{"type":"default"}} -->
<div class="wp-block-group hl-visual photo-chips is-pc-dba-hl"><!-- wp:image {"metadata":{"name":"Photo","bindings":{"__default":{"source":"core/pattern-overrides"}}},"sizeSlug":"full","linkDestination":"none","className":"pc-photo"} -->
<figure class="wp-block-image size-full pc-photo"><img src="<?php echo esc_url( get_theme_file_uri( "assets/images/zoctech/photo-placeholder.webp" ) ); ?>" alt="<?php echo esc_attr__( 'DBA graduates', 'zoctech' ); ?>"/></figure>
<!-- /wp:image -->
<!-- wp:paragraph {"metadata":{"name":"Label 1","bindings":{"__default":{"source":"core/pattern-overrides"}}},"className":"pc-chip pc-1 is-green is-pill is-row"} -->
<p class="pc-chip pc-1 is-green is-pill is-row"><?php echo wp_kses_post( __( '<strong>15+</strong> Top Global Specializations', 'zoctech' ) ); ?></p>
<!-- /wp:paragraph -->
<!-- wp:paragraph {"metadata":{"name":"Label 2","bindings":{"__default":{"source":"core/pattern-overrides"}}},"className":"pc-chip pc-2 is-blue has-check"} -->
<p class="pc-chip pc-2 is-blue has-check"><?php echo wp_kses_post( __( 'Promoted to CxO', 'zoctech' ) ); ?></p>
<!-- /wp:paragraph -->
<!-- wp:paragraph {"metadata":{"name":"Label 3","bindings":{"__default":{"source":"core/pattern-overrides"}}},"className":"pc-chip pc-3 is-white"} -->
<p class="pc-chip pc-3 is-white"><?php echo wp_kses_post( __( 'Skill Growth', 'zoctech' ) ); ?></p>
<!-- /wp:paragraph -->
</div>
<!-- /wp:group -->
