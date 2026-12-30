<?php
/**
 * Title: ZOC Offices Map
 * Slug: zoctech/zoc-offices-map
 * Description: The five offices with addresses, local time and a map. The source of the synced pattern "ZOC Offices Map" (Patterns > My patterns), which the theme creates once; edit that one and it changes everywhere it is used. Hidden from the inserter so no unsynced copy is added by mistake.
 * Categories: zoctech-sections
 * Keywords: zoctech, zoc, section, shared, offices, map
 * Inserter: no
 * Viewport Width: 1440
 *
 * @package Zoctech\Theme
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}
?>
<!-- wp:group {"align":"full","className":"zoc-lp zoc-home","layout":{"type":"default"}} -->
<div class="wp-block-group alignfull zoc-lp zoc-home"><!-- wp:group {"tagName":"section","className":"zoc-home__where","layout":{"type":"default"}} -->
<section class="wp-block-group zoc-home__where"><!-- wp:group {"className":"zoc-lp__wrap","layout":{"type":"default"}} -->
<div class="wp-block-group zoc-lp__wrap"><!-- wp:group {"className":"zoc-home__globe","layout":{"type":"default"}} -->
<div class="wp-block-group zoc-home__globe"><!-- wp:group {"className":"zoc-home__info","layout":{"type":"default"}} -->
<div class="wp-block-group zoc-home__info"><!-- wp:paragraph {"className":"zoc-lp__eyebrow"} -->
<p class="zoc-lp__eyebrow"><?php esc_html_e( 'Our Presence', 'zoctech' ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:heading -->
<h2 class="wp-block-heading"><?php esc_html_e( 'Where We Are', 'zoctech' ); ?></h2>
<!-- /wp:heading -->

<!-- wp:paragraph -->
<p><?php esc_html_e( 'Five offices across three continents, all teaching to one standard. Pick an office to see its address and local time.', 'zoctech' ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:group {"className":"zoc-home__offices","layout":{"type":"default"}} -->
<div class="wp-block-group zoc-home__offices"><!-- wp:group {"className":"zoc-home__office is-office-uae","layout":{"type":"default"}} -->
<div class="wp-block-group zoc-home__office is-office-uae"><!-- wp:group {"className":"zoc-home__office-top","layout":{"type":"default"}} -->
<div class="wp-block-group zoc-home__office-top"><!-- wp:image {"sizeSlug":"full","className":"zoc-home__flag"} -->
<figure class="wp-block-image size-full zoc-home__flag"><img src="<?php echo esc_url( get_theme_file_uri( 'assets/images/zoc/flags/dubai.svg' ) ); ?>" alt=""/></figure>
<!-- /wp:image -->

<!-- wp:heading {"level":3} -->
<h3 class="wp-block-heading"><?php esc_html_e( 'Dubai', 'zoctech' ); ?></h3>
<!-- /wp:heading -->

<!-- wp:paragraph {"className":"zoc-home__country"} -->
<p class="zoc-home__country"><?php esc_html_e( 'UAE', 'zoctech' ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group -->

<!-- wp:paragraph {"className":"zoc-home__address"} -->
<p class="zoc-home__address"><?php esc_html_e( '7th Floor, Al Fahidi Heights, Al Musallah Tower, Khalid Bin Al Waleed Road, Bur Dubai, UAE', 'zoctech' ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:paragraph {"className":"zoc-home__mail"} -->
<p class="zoc-home__mail"><a href="mailto:info@zoclearnings.com"><?php esc_html_e( 'info@zoclearnings.com', 'zoctech' ); ?></a></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group -->

<!-- wp:group {"className":"zoc-home__office is-office-usa","layout":{"type":"default"}} -->
<div class="wp-block-group zoc-home__office is-office-usa"><!-- wp:group {"className":"zoc-home__office-top","layout":{"type":"default"}} -->
<div class="wp-block-group zoc-home__office-top"><!-- wp:image {"sizeSlug":"full","className":"zoc-home__flag"} -->
<figure class="wp-block-image size-full zoc-home__flag"><img src="<?php echo esc_url( get_theme_file_uri( 'assets/images/zoc/flags/usa.svg' ) ); ?>" alt=""/></figure>
<!-- /wp:image -->

<!-- wp:heading {"level":3} -->
<h3 class="wp-block-heading"><?php esc_html_e( 'New Jersey', 'zoctech' ); ?></h3>
<!-- /wp:heading -->

<!-- wp:paragraph {"className":"zoc-home__country"} -->
<p class="zoc-home__country"><?php esc_html_e( 'USA', 'zoctech' ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group -->

<!-- wp:paragraph {"className":"zoc-home__address"} -->
<p class="zoc-home__address"><?php esc_html_e( '101 Hampshire Drive, Plainsboro Township, New Jersey 08536, USA', 'zoctech' ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:paragraph {"className":"zoc-home__mail"} -->
<p class="zoc-home__mail"><a href="mailto:info@zoclearnings.com"><?php esc_html_e( 'info@zoclearnings.com', 'zoctech' ); ?></a></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group -->

<!-- wp:group {"className":"zoc-home__office is-office-india","layout":{"type":"default"}} -->
<div class="wp-block-group zoc-home__office is-office-india"><!-- wp:group {"className":"zoc-home__office-top","layout":{"type":"default"}} -->
<div class="wp-block-group zoc-home__office-top"><!-- wp:image {"sizeSlug":"full","className":"zoc-home__flag"} -->
<figure class="wp-block-image size-full zoc-home__flag"><img src="<?php echo esc_url( get_theme_file_uri( 'assets/images/zoc/flags/india.svg' ) ); ?>" alt=""/></figure>
<!-- /wp:image -->

<!-- wp:heading {"level":3} -->
<h3 class="wp-block-heading"><?php esc_html_e( 'Navi Mumbai', 'zoctech' ); ?></h3>
<!-- /wp:heading -->

<!-- wp:paragraph {"className":"zoc-home__country"} -->
<p class="zoc-home__country"><?php esc_html_e( 'India', 'zoctech' ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group -->

<!-- wp:paragraph {"className":"zoc-home__address"} -->
<p class="zoc-home__address"><?php esc_html_e( 'BSEL Tech Park, Opp. Vashi Station, Sector 30A, Vashi, Navi Mumbai 400703, India', 'zoctech' ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:paragraph {"className":"zoc-home__mail"} -->
<p class="zoc-home__mail"><a href="mailto:info@zoclearnings.com"><?php esc_html_e( 'info@zoclearnings.com', 'zoctech' ); ?></a></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group -->

<!-- wp:group {"className":"zoc-home__office is-office-uk","layout":{"type":"default"}} -->
<div class="wp-block-group zoc-home__office is-office-uk"><!-- wp:group {"className":"zoc-home__office-top","layout":{"type":"default"}} -->
<div class="wp-block-group zoc-home__office-top"><!-- wp:image {"sizeSlug":"full","className":"zoc-home__flag"} -->
<figure class="wp-block-image size-full zoc-home__flag"><img src="<?php echo esc_url( get_theme_file_uri( 'assets/images/zoc/flags/uk.svg' ) ); ?>" alt=""/></figure>
<!-- /wp:image -->

<!-- wp:heading {"level":3} -->
<h3 class="wp-block-heading"><?php esc_html_e( 'London', 'zoctech' ); ?></h3>
<!-- /wp:heading -->

<!-- wp:paragraph {"className":"zoc-home__country"} -->
<p class="zoc-home__country"><?php esc_html_e( 'UK', 'zoctech' ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group -->

<!-- wp:paragraph {"className":"zoc-home__address"} -->
<p class="zoc-home__address"><?php esc_html_e( '60 Tottenham Court Rd, Area 1/1, Fitzrovia, London, W1T 2EW, UK', 'zoctech' ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:paragraph {"className":"zoc-home__mail"} -->
<p class="zoc-home__mail"><a href="mailto:info@zoclearnings.com"><?php esc_html_e( 'info@zoclearnings.com', 'zoctech' ); ?></a></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group -->

<!-- wp:group {"className":"zoc-home__office is-office-de","layout":{"type":"default"}} -->
<div class="wp-block-group zoc-home__office is-office-de"><!-- wp:group {"className":"zoc-home__office-top","layout":{"type":"default"}} -->
<div class="wp-block-group zoc-home__office-top"><!-- wp:image {"sizeSlug":"full","className":"zoc-home__flag"} -->
<figure class="wp-block-image size-full zoc-home__flag"><img src="<?php echo esc_url( get_theme_file_uri( 'assets/images/zoc/flags/germany.svg' ) ); ?>" alt=""/></figure>
<!-- /wp:image -->

<!-- wp:heading {"level":3} -->
<h3 class="wp-block-heading"><?php esc_html_e( 'Düsseldorf', 'zoctech' ); ?></h3>
<!-- /wp:heading -->

<!-- wp:paragraph {"className":"zoc-home__country"} -->
<p class="zoc-home__country"><?php esc_html_e( 'Germany', 'zoctech' ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group -->

<!-- wp:paragraph {"className":"zoc-home__address"} -->
<p class="zoc-home__address"><?php esc_html_e( 'Businesscenter Heerdt, Monschauer Str. 12, 40549 Düsseldorf, Germany', 'zoctech' ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:paragraph {"className":"zoc-home__mail"} -->
<p class="zoc-home__mail"><a href="mailto:info@zoclearnings.com"><?php esc_html_e( 'info@zoclearnings.com', 'zoctech' ); ?></a></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group --></div>
<!-- /wp:group --></div>
<!-- /wp:group -->

<!-- wp:group {"className":"zoc-home__map","layout":{"type":"default"}} -->
<div class="wp-block-group zoc-home__map"><!-- wp:image {"sizeSlug":"full"} -->
<figure class="wp-block-image size-full"><img src="<?php echo esc_url( get_theme_file_uri( 'assets/images/zoc/pages/world-map.svg' ) ); ?>" alt="<?php esc_attr_e( 'World map with the ZOC Learnings offices in Dubai, New Jersey, Navi Mumbai, London and Düsseldorf', 'zoctech' ); ?>"/></figure>
<!-- /wp:image --></div>
<!-- /wp:group --></div>
<!-- /wp:group --></div>
<!-- /wp:group --></section>
<!-- /wp:group --></div>
<!-- /wp:group -->
