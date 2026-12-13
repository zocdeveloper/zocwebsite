<?php
/**
 * Title: Contact Page
 * Slug: zoctech/contact-page
 * Description: The Contact Us page: the navy-to-gold hero, then a "24×7 Support" header, email and phone cards and the four offices as cards with their flags, beside the sticky Contact Form 7 form ("Contact Us", found by title), then the shared offices map. On phones the form comes right after the header.
 * Categories: zoctech-pages
 * Keywords: zoctech, page, contact, offices, form, support
 * Block Types: core/post-content
 * Viewport Width: 1440
 *
 * @package Zoctech\Theme
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}
?>
<!-- wp:zoctech/section {"className":"ac-hero tp-hero"} -->
<section class="wp-block-zoctech-section alignfull zoctech-section section zoctech-blank ac-hero tp-hero"><!-- wp:group {"className":"zoctech-container ac-hero-text","layout":{"type":"default"}} -->
<div class="wp-block-group zoctech-container ac-hero-text"><!-- wp:paragraph {"className":"ac-crumbs"} -->
<p class="ac-crumbs"><a href="<?php echo esc_url( home_url( '/' ) ); ?>"><?php esc_html_e( 'Home', 'zoctech' ); ?></a> » <?php esc_html_e( 'Contact Us', 'zoctech' ); ?></p>
<!-- /wp:paragraph -->
<!-- wp:heading {"level":1} -->
<h1 class="wp-block-heading"><?php esc_html_e( 'Contact Us', 'zoctech' ); ?></h1>
<!-- /wp:heading -->
<!-- wp:paragraph {"className":"ac-lead"} -->
<p class="ac-lead"><?php esc_html_e( 'We’re Here To Provide Support', 'zoctech' ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group --></section>
<!-- /wp:zoctech/section -->
<!-- wp:zoctech/section {"className":"ct-main"} -->
<section class="wp-block-zoctech-section alignfull zoctech-section section zoctech-blank ct-main"><!-- wp:group {"className":"zoctech-container ct-layout","layout":{"type":"default"}} -->
<div class="wp-block-group zoctech-container ct-layout"><!-- wp:group {"className":"sec-head is-left ct-intro","layout":{"type":"default"}} -->
<div class="wp-block-group sec-head is-left ct-intro"><!-- wp:paragraph {"className":"eyebrow-line left"} -->
<p class="eyebrow-line left"><?php esc_html_e( '24×7 Support', 'zoctech' ); ?></p>
<!-- /wp:paragraph -->
<!-- wp:heading {"className":"title left"} -->
<h2 class="wp-block-heading title left"><?php esc_html_e( 'Talk to a Mentor: Book Your 1:1 Mentoring Session', 'zoctech' ); ?></h2>
<!-- /wp:heading -->
<!-- wp:paragraph {"className":"sub left"} -->
<p class="sub left"><?php esc_html_e( 'Our team is always here to support you. In any case where our experts are busy, we may take a little extra time to respond, but rest assured your request will be addressed as soon as possible.', 'zoctech' ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group -->
<!-- wp:group {"className":"ct-quick","layout":{"type":"default"}} -->
<div class="wp-block-group ct-quick"><!-- wp:group {"className":"ct-quick-item ct-quick-mail","layout":{"type":"default"}} -->
<div class="wp-block-group ct-quick-item ct-quick-mail"><!-- wp:paragraph {"className":"ct-quick-label"} -->
<p class="ct-quick-label"><?php esc_html_e( 'Email us', 'zoctech' ); ?></p>
<!-- /wp:paragraph -->
<!-- wp:paragraph {"className":"ct-quick-value"} -->
<p class="ct-quick-value"><a href="mailto:imetworldwide@gmail.com">imetworldwide@gmail.com</a></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group -->
<!-- wp:group {"className":"ct-quick-item ct-quick-phone","layout":{"type":"default"}} -->
<div class="wp-block-group ct-quick-item ct-quick-phone"><!-- wp:paragraph {"className":"ct-quick-label"} -->
<p class="ct-quick-label"><?php esc_html_e( 'Call us', 'zoctech' ); ?></p>
<!-- /wp:paragraph -->
<!-- wp:paragraph {"className":"ct-quick-value"} -->
<p class="ct-quick-value"><a href="tel:+971523085167">+971 523085167</a></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group --></div>
<!-- /wp:group -->
<!-- wp:group {"className":"ct-offices","layout":{"type":"default"}} -->
<div class="wp-block-group ct-offices"><!-- wp:heading {"level":3,"className":"ct-offices-title"} -->
<h3 class="wp-block-heading ct-offices-title"><?php esc_html_e( 'Our offices', 'zoctech' ); ?></h3>
<!-- /wp:heading -->
<!-- wp:group {"className":"ct-office-grid","layout":{"type":"default"}} -->
<div class="wp-block-group ct-office-grid"><!-- wp:group {"className":"ct-office ct-office-ae","layout":{"type":"default"}} -->
<div class="wp-block-group ct-office ct-office-ae"><!-- wp:heading {"level":4} -->
<h4 class="wp-block-heading"><?php esc_html_e( 'Dubai', 'zoctech' ); ?></h4>
<!-- /wp:heading -->
<!-- wp:paragraph -->
<p><?php esc_html_e( 'Bur Dubai, United Arab Emirates', 'zoctech' ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group -->
<!-- wp:group {"className":"ct-office ct-office-sg","layout":{"type":"default"}} -->
<div class="wp-block-group ct-office ct-office-sg"><!-- wp:heading {"level":4} -->
<h4 class="wp-block-heading"><?php esc_html_e( 'Singapore', 'zoctech' ); ?></h4>
<!-- /wp:heading -->
<!-- wp:paragraph -->
<p><?php esc_html_e( '77 Robinson Rd, Singapore', 'zoctech' ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group -->
<!-- wp:group {"className":"ct-office ct-office-us","layout":{"type":"default"}} -->
<div class="wp-block-group ct-office ct-office-us"><!-- wp:heading {"level":4} -->
<h4 class="wp-block-heading"><?php esc_html_e( 'USA', 'zoctech' ); ?></h4>
<!-- /wp:heading -->
<!-- wp:paragraph -->
<p><?php esc_html_e( 'East Brunswick, New Jersey, USA', 'zoctech' ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group -->
<!-- wp:group {"className":"ct-office ct-office-gb","layout":{"type":"default"}} -->
<div class="wp-block-group ct-office ct-office-gb"><!-- wp:heading {"level":4} -->
<h4 class="wp-block-heading"><?php esc_html_e( 'UK', 'zoctech' ); ?></h4>
<!-- /wp:heading -->
<!-- wp:paragraph -->
<p><?php esc_html_e( 'Fitzrovia, London, United Kingdom', 'zoctech' ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group --></div>
<!-- /wp:group --></div>
<!-- /wp:group -->
<!-- wp:group {"anchor":"contact-form","className":"bl-form ct-form","layout":{"type":"default"}} -->
<div id="contact-form" class="wp-block-group bl-form ct-form"><!-- wp:heading -->
<h2 class="wp-block-heading"><?php esc_html_e( 'Book a 1:1 Mentoring Session', 'zoctech' ); ?></h2>
<!-- /wp:heading -->
<!-- wp:shortcode -->
[contact-form-7 title="Contact Us"]
<!-- /wp:shortcode --></div>
<!-- /wp:group --></div>
<!-- /wp:group --></section>
<!-- /wp:zoctech/section -->

<?php echo Zoctech\Theme\Modules\Patterns\SyncedSections::block( 'offices-map' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- block comment built from an ID or a fixed slug. ?>
