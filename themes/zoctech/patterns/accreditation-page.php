<?php
/**
 * Title: Accreditation Page
 * Slug: zoctech/accreditation-page
 * Description: "Our Accreditation Framework": a navy-to-gold hero with a strip of the five recognition logos, an introduction, one section per accreditation (WES, MOFA UAE, MCA India, Ministry of Education India, MOFA Qatar: title, logo, description), a "Ready to Get Globally Recognized?" band and a Contact Us card.
 * Categories: zoctech-pages
 * Keywords: zoctech, page, accreditation, recognition, wes, mofa, mca, ministry of education
 * Block Types: core/post-content
 * Viewport Width: 1440
 *
 * @package Zoctech\Theme
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$zoctech_ac_logo = static fn( string $file ): string => esc_url( get_theme_file_uri( 'assets/images/zoctech/' . $file ) );

// One entry per accreditation: title before the gold part, gold part, title after it, logo, logo alt text, description.
$zoctech_ac_items = array(
	array(
		'before' => __( 'World Education Services', 'zoctech' ),
		'gold'   => __( '(WES)', 'zoctech' ),
		'after'  => __( 'Recognition', 'zoctech' ),
		'logo'   => 'logo-wes.webp',
		'alt'    => __( 'World Education Services (WES)', 'zoctech' ),
		'text'   => __( 'World Education Services (WES) evaluates and verifies international academic credentials, ensuring global recognition and equivalency of degrees.', 'zoctech' ),
	),
	array(
		'before' => __( 'Ministry of Foreign Affairs', 'zoctech' ),
		'gold'   => __( '(MOFA)', 'zoctech' ),
		'after'  => __( 'Attestation', 'zoctech' ),
		'logo'   => 'logo-mofa.webp',
		'alt'    => __( 'Ministry of Foreign Affairs, United Arab Emirates', 'zoctech' ),
		'text'   => __( 'MOFA attestation is the official verification of educational and legal documents by a country’s Ministry of Foreign Affairs, confirming their authenticity for use abroad in immigration, employment, or higher education purposes.', 'zoctech' ),
	),
	array(
		'before' => __( 'Ministry of Corporate Affairs', 'zoctech' ),
		'gold'   => __( '(MCA),', 'zoctech' ),
		'after'  => __( 'India', 'zoctech' ),
		'logo'   => 'logo-mca.webp',
		'alt'    => __( 'Ministry of Corporate Affairs, Government of India', 'zoctech' ),
		'text'   => __( 'Zoctech programs comply with MCA India regulations, providing official recognition for corporate and executive roles. This makes your program relevant for leadership and consulting opportunities in India.', 'zoctech' ),
	),
	array(
		'before' => __( 'Ministry of Education', 'zoctech' ),
		'gold'   => __( '(Shiksha Mantralaya)', 'zoctech' ),
		'after'  => __( ', India', 'zoctech' ),
		'logo'   => 'logo-ministry-education.webp',
		'alt'    => __( 'Ministry of Education, India (Shiksha Mantralaya)', 'zoctech' ),
		'text'   => __( 'Our programs are aligned with India’s Ministry of Education standards, ensuring academic legitimacy and recognition within the Indian education system. Your credentials are fully compliant with national educational requirements.', 'zoctech' ),
	),
	array(
		'before' => __( 'Ministry of Foreign Affairs', 'zoctech' ),
		'gold'   => __( 'state of Qatar', 'zoctech' ),
		'after'  => '',
		'logo'   => 'logo-qatar-mofa.jpg',
		'alt'    => __( 'Ministry of Foreign Affairs, State of Qatar', 'zoctech' ),
		'text'   => __( 'Zoctech operates within a Singapore-based academic framework, offering international collaborations, cross-border faculty, and research opportunities. This global approach enhances your learning experience and career prospects worldwide.', 'zoctech' ),
	),
);
?>
<!-- wp:zoctech/section {"className":"ac-hero"} -->
<section class="wp-block-zoctech-section alignfull zoctech-section section zoctech-blank ac-hero"><!-- wp:group {"className":"zoctech-container ac-hero-text","layout":{"type":"default"}} -->
<div class="wp-block-group zoctech-container ac-hero-text"><!-- wp:paragraph {"className":"ac-crumbs"} -->
<p class="ac-crumbs"><a href="<?php echo esc_url( home_url( '/' ) ); ?>"><?php esc_html_e( 'Home', 'zoctech' ); ?></a> » <?php esc_html_e( 'Accreditation', 'zoctech' ); ?></p>
<!-- /wp:paragraph -->
<!-- wp:heading {"level":1} -->
<h1 class="wp-block-heading"><?php esc_html_e( 'Our Accreditation Framework', 'zoctech' ); ?></h1>
<!-- /wp:heading -->
<!-- wp:paragraph {"className":"ac-lead"} -->
<p class="ac-lead"><?php esc_html_e( 'Get clarity on Zoctech’s Accreditations & Global Recognition', 'zoctech' ); ?></p>
<!-- /wp:paragraph -->
<!-- wp:buttons {"className":"ac-hero-cta"} -->
<div class="wp-block-buttons ac-hero-cta"><!-- wp:button {"className":"btn-white btn-md"} -->
<div class="wp-block-button btn-white btn-md"><a class="wp-block-button__link wp-element-button" href="#contact"><?php esc_html_e( 'Speak to Career Advisor', 'zoctech' ); ?></a></div>
<!-- /wp:button --></div>
<!-- /wp:buttons --></div>
<!-- /wp:group -->
<!-- wp:group {"className":"zoctech-container ac-logos","layout":{"type":"default"}} -->
<div class="wp-block-group zoctech-container ac-logos">
<?php foreach ( array( 3, 2, 0, 4, 1 ) as $zoctech_ac_i ) : ?>
<!-- wp:image {"sizeSlug":"full","linkDestination":"none"} -->
<figure class="wp-block-image size-full"><img src="<?php echo $zoctech_ac_logo( $zoctech_ac_items[ $zoctech_ac_i ]['logo'] ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- escaped by the closure. ?>" alt="<?php echo esc_attr( $zoctech_ac_items[ $zoctech_ac_i ]['alt'] ); ?>"/></figure>
<!-- /wp:image -->
<?php endforeach; ?>
</div>
<!-- /wp:group --></section>
<!-- /wp:zoctech/section -->
<!-- wp:zoctech/section {"className":"ac-main"} -->
<section class="wp-block-zoctech-section alignfull zoctech-section section zoctech-blank ac-main"><!-- wp:group {"className":"zoctech-container","layout":{"type":"default"}} -->
<div class="wp-block-group zoctech-container"><!-- wp:group {"className":"ac-intro","layout":{"type":"default"}} -->
<div class="wp-block-group ac-intro"><!-- wp:heading -->
<h2 class="wp-block-heading"><?php esc_html_e( 'Globally Recognized. Credible. Career-Ready.', 'zoctech' ); ?></h2>
<!-- /wp:heading -->
<!-- wp:paragraph -->
<p><?php esc_html_e( 'At Zoctech, we ensure that your Doctorate, MBA, or Diploma journey is backed by strong academic credibility and international validation. Our institutional and documentation framework aligns with globally recognized standards to support career mobility, credential equivalence, and government attestation.', 'zoctech' ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group -->
<?php foreach ( $zoctech_ac_items as $zoctech_ac_item ) : ?>
<!-- wp:group {"className":"ac-item","layout":{"type":"default"}} -->
<div class="wp-block-group ac-item"><!-- wp:heading -->
<h2 class="wp-block-heading"><?php echo esc_html( $zoctech_ac_item['before'] ); ?><br><strong><?php echo esc_html( $zoctech_ac_item['gold'] ); ?></strong><?php echo '' !== $zoctech_ac_item['after'] && ',' !== $zoctech_ac_item['after'][0] ? ' ' : ''; ?><?php echo esc_html( $zoctech_ac_item['after'] ); ?></h2>
<!-- /wp:heading -->
<!-- wp:image {"sizeSlug":"full","linkDestination":"none","className":"ac-item-logo"} -->
<figure class="wp-block-image size-full ac-item-logo"><img src="<?php echo $zoctech_ac_logo( $zoctech_ac_item['logo'] ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- escaped by the closure. ?>" alt="<?php echo esc_attr( $zoctech_ac_item['alt'] ); ?>"/></figure>
<!-- /wp:image -->
<!-- wp:paragraph {"className":"ac-item-text"} -->
<p class="ac-item-text"><?php echo esc_html( $zoctech_ac_item['text'] ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group -->
<?php endforeach; ?>
</div>
<!-- /wp:group --></section>
<!-- /wp:zoctech/section -->
<!-- wp:zoctech/section {"className":"ac-band"} -->
<section class="wp-block-zoctech-section alignfull zoctech-section section zoctech-blank ac-band"><!-- wp:group {"className":"zoctech-container","layout":{"type":"default"}} -->
<div class="wp-block-group zoctech-container"><!-- wp:heading -->
<h2 class="wp-block-heading"><?php esc_html_e( 'Ready to Get Globally Recognized?', 'zoctech' ); ?></h2>
<!-- /wp:heading -->
<!-- wp:paragraph -->
<p><?php esc_html_e( 'Get clarity on Zoctech’s Accreditations & Global Recognition', 'zoctech' ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group --></section>
<!-- /wp:zoctech/section -->
<!-- wp:zoctech/section {"anchor":"contact","className":"ac-contact"} -->
<section id="contact" class="wp-block-zoctech-section alignfull zoctech-section section zoctech-blank ac-contact"><!-- wp:group {"className":"ac-contact-card","layout":{"type":"default"}} -->
<div class="wp-block-group ac-contact-card"><!-- wp:heading -->
<h2 class="wp-block-heading"><?php esc_html_e( 'Contact Us', 'zoctech' ); ?></h2>
<!-- /wp:heading -->
<!-- wp:paragraph -->
<p><?php esc_html_e( 'If you have any questions about our accreditations, you can contact us by:', 'zoctech' ); ?></p>
<!-- /wp:paragraph -->
<!-- wp:group {"className":"ac-contact-links","layout":{"type":"default"}} -->
<div class="wp-block-group ac-contact-links"><!-- wp:paragraph {"className":"ac-mail"} -->
<p class="ac-mail"><a href="mailto:imetworldwide@gmail.com">imetworldwide@gmail.com</a></p>
<!-- /wp:paragraph -->
<!-- wp:paragraph {"className":"ac-web"} -->
<p class="ac-web"><a href="<?php echo esc_url( home_url( '/contact/' ) ); ?>"><?php echo esc_html( preg_replace( '#^https?://#', '', home_url( '/contact/' ) ) ); ?></a></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group --></div>
<!-- /wp:group --></section>
<!-- /wp:zoctech/section -->
