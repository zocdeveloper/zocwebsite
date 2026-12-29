<?php
/**
 * Title: ZOC Contact Page
 * Slug: zoctech/zoc-contact-page
 * Description: The ZOC Learnings Contact Us page: a blue hero, email and phone cards, the five offices with their flags and maps, and the sticky Advisor Form (Contact Form 7, found by title).
 * Categories: zoctech-pages
 * Keywords: zoc, page, contact, offices, form, support
 * Block Types: core/post-content
 * Viewport Width: 1440
 *
 * @package Zoctech\Theme
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}
?>
<!-- wp:group {"align":"full","className":"zoc-contact","layout":{"type":"default"}} -->
<div class="wp-block-group alignfull zoc-contact"><!-- wp:group {"className":"zoc-contact__hero","layout":{"type":"default"}} -->
<div class="wp-block-group zoc-contact__hero"><!-- wp:group {"className":"zoc-contact__wrap","layout":{"type":"default"}} -->
<div class="wp-block-group zoc-contact__wrap"><!-- wp:paragraph {"className":"zoc-contact__crumbs"} -->
<p class="zoc-contact__crumbs"><a href="<?php echo esc_url( home_url( '/' ) ); ?>"><?php esc_html_e( 'Home', 'zoctech' ); ?></a> » <?php esc_html_e( 'Contact Us', 'zoctech' ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:heading {"level":1} -->
<h1 class="wp-block-heading"><?php esc_html_e( 'Contact Us', 'zoctech' ); ?></h1>
<!-- /wp:heading -->

<!-- wp:paragraph {"className":"zoc-contact__lead"} -->
<p class="zoc-contact__lead"><?php esc_html_e( 'We’re Here To Provide Support', 'zoctech' ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group --></div>
<!-- /wp:group -->

<!-- wp:group {"className":"zoc-contact__wrap zoc-contact__main","layout":{"type":"default"}} -->
<div class="wp-block-group zoc-contact__wrap zoc-contact__main"><!-- wp:group {"className":"zoc-contact__info","layout":{"type":"default"}} -->
<div class="wp-block-group zoc-contact__info"><!-- wp:paragraph {"className":"zoc-contact__eyebrow"} -->
<p class="zoc-contact__eyebrow"><?php esc_html_e( '24×7 Support', 'zoctech' ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:heading -->
<h2 class="wp-block-heading"><?php esc_html_e( 'Talk to a Mentor: Book Your 1:1 Mentoring Session', 'zoctech' ); ?></h2>
<!-- /wp:heading -->

<!-- wp:paragraph {"className":"zoc-contact__text"} -->
<p class="zoc-contact__text"><?php esc_html_e( 'Our team is always here to support you. In any case where our experts are busy, we may take a little extra time to respond, but rest assured your request will be addressed as soon as possible.', 'zoctech' ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:group {"className":"zoc-contact__grid","layout":{"type":"default"}} -->
<div class="wp-block-group zoc-contact__grid"><!-- wp:group {"className":"zoc-contact__card zoc-contact__card--mail","layout":{"type":"default"}} -->
<div class="wp-block-group zoc-contact__card zoc-contact__card--mail"><!-- wp:paragraph {"className":"zoc-contact__label"} -->
<p class="zoc-contact__label"><?php esc_html_e( 'Email us', 'zoctech' ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:paragraph {"className":"zoc-contact__value"} -->
<p class="zoc-contact__value"><a href="mailto:info@zoclearnings.com">info@zoclearnings.com</a></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group -->

<!-- wp:group {"className":"zoc-contact__card zoc-contact__card--phone","layout":{"type":"default"}} -->
<div class="wp-block-group zoc-contact__card zoc-contact__card--phone"><!-- wp:paragraph {"className":"zoc-contact__label"} -->
<p class="zoc-contact__label"><?php esc_html_e( 'Call us', 'zoctech' ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:paragraph {"className":"zoc-contact__value"} -->
<p class="zoc-contact__value"><a href="tel:+12897686373">1 (289) 768-6373</a></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group --></div>
<!-- /wp:group -->

<!-- wp:heading {"className":"zoc-contact__offices-title"} -->
<h2 class="wp-block-heading zoc-contact__offices-title"><?php esc_html_e( 'Our offices', 'zoctech' ); ?></h2>
<!-- /wp:heading -->

<!-- wp:group {"className":"zoc-contact__grid","layout":{"type":"default"}} -->
<div class="wp-block-group zoc-contact__grid"><!-- wp:group {"className":"zoc-contact__office","layout":{"type":"default"}} -->
<div class="wp-block-group zoc-contact__office"><!-- wp:group {"className":"zoc-contact__office-top","layout":{"type":"default"}} -->
<div class="wp-block-group zoc-contact__office-top"><!-- wp:image {"sizeSlug":"full","className":"zoc-contact__flag"} -->
<figure class="wp-block-image size-full zoc-contact__flag"><img src="<?php echo esc_url( get_theme_file_uri( 'assets/images/zoc/flags/dubai.svg' ) ); ?>" alt=""/></figure>
<!-- /wp:image -->

<!-- wp:group {"className":"zoc-contact__office-text","layout":{"type":"default"}} -->
<div class="wp-block-group zoc-contact__office-text"><!-- wp:heading {"level":3} -->
<h3 class="wp-block-heading"><?php esc_html_e( 'Dubai', 'zoctech' ); ?></h3>
<!-- /wp:heading -->

<!-- wp:paragraph -->
<p><?php esc_html_e( '7th Floor, Al Fahidi Heights, Al Musallah Tower, Khalid Bin Al Waleed Road, Bur Dubai, Dubai, UAE', 'zoctech' ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group --></div>
<!-- /wp:group -->

<!-- wp:html -->
<iframe title="Map of the Dubai office" loading="lazy" src="https://www.google.com/maps?q=Al+Musalla+Tower,+Khalid+Bin+Al+Waleed+Road,+Bur+Dubai,+Dubai,+UAE&amp;output=embed"></iframe>
<!-- /wp:html --></div>
<!-- /wp:group -->

<!-- wp:group {"className":"zoc-contact__office","layout":{"type":"default"}} -->
<div class="wp-block-group zoc-contact__office"><!-- wp:group {"className":"zoc-contact__office-top","layout":{"type":"default"}} -->
<div class="wp-block-group zoc-contact__office-top"><!-- wp:image {"sizeSlug":"full","className":"zoc-contact__flag"} -->
<figure class="wp-block-image size-full zoc-contact__flag"><img src="<?php echo esc_url( get_theme_file_uri( 'assets/images/zoc/flags/india.svg' ) ); ?>" alt=""/></figure>
<!-- /wp:image -->

<!-- wp:group {"className":"zoc-contact__office-text","layout":{"type":"default"}} -->
<div class="wp-block-group zoc-contact__office-text"><!-- wp:heading {"level":3} -->
<h3 class="wp-block-heading"><?php esc_html_e( 'India', 'zoctech' ); ?></h3>
<!-- /wp:heading -->

<!-- wp:paragraph -->
<p><?php esc_html_e( 'BSEL Tech Park, Opp. Vashi Station, Opp. Inorbit Mall, Sector 30A, Vashi, Navi Mumbai, Maharashtra 400703', 'zoctech' ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group --></div>
<!-- /wp:group -->

<!-- wp:html -->
<iframe title="Map of the India office" loading="lazy" src="https://www.google.com/maps?q=BSEL+Tech+Park,+Sector+30A,+Vashi,+Navi+Mumbai,+Maharashtra+400703,+India&amp;output=embed"></iframe>
<!-- /wp:html --></div>
<!-- /wp:group -->

<!-- wp:group {"className":"zoc-contact__office","layout":{"type":"default"}} -->
<div class="wp-block-group zoc-contact__office"><!-- wp:group {"className":"zoc-contact__office-top","layout":{"type":"default"}} -->
<div class="wp-block-group zoc-contact__office-top"><!-- wp:image {"sizeSlug":"full","className":"zoc-contact__flag"} -->
<figure class="wp-block-image size-full zoc-contact__flag"><img src="<?php echo esc_url( get_theme_file_uri( 'assets/images/zoc/flags/usa.svg' ) ); ?>" alt=""/></figure>
<!-- /wp:image -->

<!-- wp:group {"className":"zoc-contact__office-text","layout":{"type":"default"}} -->
<div class="wp-block-group zoc-contact__office-text"><!-- wp:heading {"level":3} -->
<h3 class="wp-block-heading"><?php esc_html_e( 'USA', 'zoctech' ); ?></h3>
<!-- /wp:heading -->

<!-- wp:paragraph -->
<p><?php esc_html_e( '101 Hampshire Drive, Plainsboro Township, New Jersey 08536, United States', 'zoctech' ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group --></div>
<!-- /wp:group -->

<!-- wp:html -->
<iframe title="Map of the USA office" loading="lazy" src="https://www.google.com/maps?q=101+Hampshire+Drive,+Plainsboro+Township,+NJ+08536,+USA&amp;output=embed"></iframe>
<!-- /wp:html --></div>
<!-- /wp:group -->

<!-- wp:group {"className":"zoc-contact__office","layout":{"type":"default"}} -->
<div class="wp-block-group zoc-contact__office"><!-- wp:group {"className":"zoc-contact__office-top","layout":{"type":"default"}} -->
<div class="wp-block-group zoc-contact__office-top"><!-- wp:image {"sizeSlug":"full","className":"zoc-contact__flag"} -->
<figure class="wp-block-image size-full zoc-contact__flag"><img src="<?php echo esc_url( get_theme_file_uri( 'assets/images/zoc/flags/uk.svg' ) ); ?>" alt=""/></figure>
<!-- /wp:image -->

<!-- wp:group {"className":"zoc-contact__office-text","layout":{"type":"default"}} -->
<div class="wp-block-group zoc-contact__office-text"><!-- wp:heading {"level":3} -->
<h3 class="wp-block-heading"><?php esc_html_e( 'UK', 'zoctech' ); ?></h3>
<!-- /wp:heading -->

<!-- wp:paragraph -->
<p><?php esc_html_e( '60 Tottenham Court Rd, Area 1/1, Fitzrovia, London, W1T 2EW', 'zoctech' ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group --></div>
<!-- /wp:group -->

<!-- wp:html -->
<iframe title="Map of the UK office" loading="lazy" src="https://www.google.com/maps?q=60+Tottenham+Court+Road,+Fitzrovia,+London+W1T+2EW,+UK&amp;output=embed"></iframe>
<!-- /wp:html --></div>
<!-- /wp:group -->

<!-- wp:group {"className":"zoc-contact__office","layout":{"type":"default"}} -->
<div class="wp-block-group zoc-contact__office"><!-- wp:group {"className":"zoc-contact__office-top","layout":{"type":"default"}} -->
<div class="wp-block-group zoc-contact__office-top"><!-- wp:image {"sizeSlug":"full","className":"zoc-contact__flag"} -->
<figure class="wp-block-image size-full zoc-contact__flag"><img src="<?php echo esc_url( get_theme_file_uri( 'assets/images/zoc/flags/germany.svg' ) ); ?>" alt=""/></figure>
<!-- /wp:image -->

<!-- wp:group {"className":"zoc-contact__office-text","layout":{"type":"default"}} -->
<div class="wp-block-group zoc-contact__office-text"><!-- wp:heading {"level":3} -->
<h3 class="wp-block-heading"><?php esc_html_e( 'Germany', 'zoctech' ); ?></h3>
<!-- /wp:heading -->

<!-- wp:paragraph -->
<p><?php esc_html_e( 'Businesscenter Heerdt, Monschauer Str. 12, 40549, Meerbusch, North Rhine-Westphalia, Düsseldorf, Germany', 'zoctech' ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group --></div>
<!-- /wp:group -->

<!-- wp:html -->
<iframe title="Map of the Germany office" loading="lazy" src="https://www.google.com/maps?q=Businesscenter+Heerdt,+Monschauer+Str.+12,+40549+Düsseldorf,+Germany&amp;output=embed"></iframe>
<!-- /wp:html --></div>
<!-- /wp:group --></div>
<!-- /wp:group --></div>
<!-- /wp:group -->

<!-- wp:group {"className":"zoc-contact__form","layout":{"type":"default"}} -->
<div class="wp-block-group zoc-contact__form"><!-- wp:heading -->
<h2 class="wp-block-heading"><?php esc_html_e( 'Book a 1:1 Mentoring Session', 'zoctech' ); ?></h2>
<!-- /wp:heading -->

<!-- wp:shortcode -->
[contact-form-7 title="Advisor Form"]
<!-- /wp:shortcode --></div>
<!-- /wp:group --></div>
<!-- /wp:group --></div>
<!-- /wp:group -->
