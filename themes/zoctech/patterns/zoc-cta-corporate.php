<?php
/**
 * Title: ZOC CTA – Corporate Training
 * Slug: zoctech/zoc-cta-corporate
 * Description: The team training strip; each page can have its own heading, text and button (pattern overrides). The source of the synced pattern "ZOC CTA – Corporate Training" (Patterns > My patterns), which the theme creates once; edit that one and it changes everywhere it is used. Hidden from the inserter so no unsynced copy is added by mistake.
 * Categories: zoctech-sections
 * Keywords: zoctech, zoc, section, shared, cta, corporate
 * Inserter: no
 * Viewport Width: 1440
 *
 * @package Zoctech\Theme
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}
?>
<!-- wp:group {"align":"full","className":"zoc-lp zoc-cat","layout":{"type":"default"}} -->
<div class="wp-block-group alignfull zoc-lp zoc-cat"><!-- wp:group {"tagName":"section","className":"zoc-cat__corp","layout":{"type":"default"}} -->
<section class="wp-block-group zoc-cat__corp"><!-- wp:group {"className":"zoc-lp__wrap","layout":{"type":"default"}} -->
<div class="wp-block-group zoc-lp__wrap"><!-- wp:group {"className":"zoc-cat__strip","layout":{"type":"default"}} -->
<div class="wp-block-group zoc-cat__strip"><!-- wp:image {"sizeSlug":"full","className":"zoc-cat__faces"} -->
<figure class="wp-block-image size-full zoc-cat__faces"><img src="<?php echo esc_url( get_theme_file_uri( 'assets/images/zoc/v2/hero-leaders.webp' ) ); ?>" alt=""/></figure>
<!-- /wp:image -->

<!-- wp:group {"className":"zoc-cat__strip-text","layout":{"type":"default"}} -->
<div class="wp-block-group zoc-cat__strip-text"><!-- wp:heading {"metadata":{"name":"Heading","bindings":{"__default":{"source":"core/pattern-overrides"}}}} -->
<h2 class="wp-block-heading"><?php esc_html_e( 'Corporate Training', 'zoctech' ); ?></h2>
<!-- /wp:heading -->

<!-- wp:paragraph {"metadata":{"name":"Text","bindings":{"__default":{"source":"core/pattern-overrides"}}}} -->
<p><?php esc_html_e( 'Train your whole team, around your schedule.', 'zoctech' ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group -->

<!-- wp:buttons {"className":"zoc-lp__btns"} -->
<div class="wp-block-buttons zoc-lp__btns"><!-- wp:button {"metadata":{"name":"Button","bindings":{"__default":{"source":"core/pattern-overrides"}}},"className":"btn-icon-arrow is-light"} -->
<div class="wp-block-button btn-icon-arrow is-light"><a class="wp-block-button__link wp-element-button" href="<?php echo esc_url( home_url( '/contact-us/' ) ); ?>"><?php esc_html_e( 'Get a Team Quote', 'zoctech' ); ?></a></div>
<!-- /wp:button --></div>
<!-- /wp:buttons --></div>
<!-- /wp:group --></div>
<!-- /wp:group --></section>
<!-- /wp:group --></div>
<!-- /wp:group -->
