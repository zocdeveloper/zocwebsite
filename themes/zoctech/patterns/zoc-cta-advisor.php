<?php
/**
 * Title: ZOC CTA – Talk to an Advisor
 * Slug: zoctech/zoc-cta-advisor
 * Description: The "Not sure which certification fits your career?" card, shown above the footer on every page. The source of the synced pattern "ZOC CTA – Talk to an Advisor" (Patterns > My patterns), which the theme creates once; edit that one and it changes everywhere it is used. Hidden from the inserter so no unsynced copy is added by mistake.
 * Categories: zoctech-sections
 * Keywords: zoctech, zoc, section, shared, cta, advisor
 * Inserter: no
 * Viewport Width: 1440
 *
 * @package Zoctech\Theme
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}
?>
<!-- wp:group {"tagName":"section","align":"full","className":"zoc-ctaband","layout":{"type":"default"}} -->
<section class="wp-block-group alignfull zoc-ctaband"><!-- wp:group {"className":"zoc-ctaband__card","layout":{"type":"default"}} -->
<div class="wp-block-group zoc-ctaband__card"><!-- wp:group {"className":"zoc-ctaband__copy","layout":{"type":"default"}} -->
<div class="wp-block-group zoc-ctaband__copy"><!-- wp:paragraph {"className":"zoc-ctaband__title"} -->
<p class="zoc-ctaband__title"><?php esc_html_e( 'Not sure which certification fits your career?', 'zoctech' ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:paragraph {"className":"zoc-ctaband__text"} -->
<p class="zoc-ctaband__text"><?php esc_html_e( 'Talk to a ZOC advisor and get a free mentorship session, built around your experience and goals.', 'zoctech' ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group -->

<!-- wp:buttons {"className":"zoc-ctaband__actions"} -->
<div class="wp-block-buttons zoc-ctaband__actions"><!-- wp:button {"className":"btn-no-icon"} -->
<div class="wp-block-button btn-no-icon"><a class="wp-block-button__link wp-element-button" href="<?php echo esc_url( home_url( '/contact-us/' ) ); ?>"><?php esc_html_e( 'Book Free Session', 'zoctech' ); ?></a></div>
<!-- /wp:button -->

<!-- wp:button {"className":"btn-no-icon is-call"} -->
<div class="wp-block-button btn-no-icon is-call"><a class="wp-block-button__link wp-element-button" href="tel:+12897686373"><?php esc_html_e( '1 (289) 768-6373', 'zoctech' ); ?></a></div>
<!-- /wp:button --></div>
<!-- /wp:buttons --></div>
<!-- /wp:group --></section>
<!-- /wp:group -->
