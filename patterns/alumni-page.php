<?php
/**
 * Title: Alumni Page
 * Slug: zoctech/alumni-page
 * Description: Alumni page: a boxed navy hero (eyebrow, title, laurel stats, Download Brochure) with three graduate cards; then "A Milestone Worth Celebrating" with alumni podcast and story cards (YouTube videos play in place), the Related Programs band, See More and the alumni case studies, beside Follow Us, the sticky advisor form and the page tabs.
 * Categories: zoctech-pages
 * Keywords: zoctech, page, alumni, stories, community, podcast
 * Block Types: core/post-content
 * Viewport Width: 1440
 *
 * @package Zoctech\Theme
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}
?>
<!-- wp:zoctech/section {"anchor":"top","className":"al-hero is-v2"} -->
<section id="top" class="wp-block-zoctech-section alignfull zoctech-section section zoctech-blank al-hero is-v2"><!-- wp:image {"sizeSlug":"full","linkDestination":"none","className":"al-hero-bg"} -->
<figure class="wp-block-image size-full al-hero-bg"><img src="<?php echo esc_url( get_theme_file_uri( 'assets/images/zoctech/home-convocation.webp' ) ); ?>" alt=""/></figure>
<!-- /wp:image -->
<!-- wp:group {"className":"zoctech-container al-hero-grid","layout":{"type":"default"}} -->
<div class="wp-block-group zoctech-container al-hero-grid"><!-- wp:group {"className":"al-hero-text","layout":{"type":"default"}} -->
<div class="wp-block-group al-hero-text"><!-- wp:paragraph {"className":"eyebrow-line left"} -->
<p class="eyebrow-line left"><?php esc_html_e( 'Our Alumni Shaping Global Leadership', 'zoctech' ); ?></p>
<!-- /wp:paragraph -->
<!-- wp:heading {"level":1} -->
<h1 class="wp-block-heading"><?php esc_html_e( 'Driving Leadership Across Global Institutions', 'zoctech' ); ?></h1>
<!-- /wp:heading -->
<!-- wp:group {"className":"al-stats","layout":{"type":"default"}} -->
<div class="wp-block-group al-stats"><!-- wp:paragraph {"className":"al-stat"} -->
<p class="al-stat"><strong>450+</strong> Leaders</p>
<!-- /wp:paragraph -->
<!-- wp:paragraph {"className":"al-stat"} -->
<p class="al-stat"><strong>40+</strong> Countries Represented</p>
<!-- /wp:paragraph -->
<!-- wp:paragraph {"className":"al-stat"} -->
<p class="al-stat"><strong>18+</strong> Years since inception</p>
<!-- /wp:paragraph --></div>
<!-- /wp:group -->
<!-- wp:buttons {"className":"hero-brochure"} -->
<div class="wp-block-buttons hero-brochure"><!-- wp:button {"className":"btn-white btn-lg btn-icon-download"} -->
<div class="wp-block-button btn-white btn-lg btn-icon-download"><a class="wp-block-button__link wp-element-button" href="#advisor-form"><?php esc_html_e( 'Download Brochure', 'zoctech' ); ?></a></div>
<!-- /wp:button --></div>
<!-- /wp:buttons --></div>
<!-- /wp:group -->
<!-- wp:group {"className":"al-grads","layout":{"type":"default"}} -->
<div class="wp-block-group al-grads"><!-- wp:group {"className":"al-grad is-1","layout":{"type":"default"}} -->
<div class="wp-block-group al-grad is-1"><!-- wp:image {"sizeSlug":"full","linkDestination":"none"} -->
<figure class="wp-block-image size-full"><img src="<?php echo esc_url( get_theme_file_uri( 'assets/images/zoctech/al-grad-1.webp' ) ); ?>" alt="Dr. Rufino Jr, Zoctech Doctorate graduate" width="360" height="726"/></figure>
<!-- /wp:image -->
<!-- wp:paragraph {"className":"al-grad-name"} -->
<p class="al-grad-name"><a href="/alumni-speak/"><strong>Dr. Rufino Jr</strong></a></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group -->
<!-- wp:group {"className":"al-grad is-2","layout":{"type":"default"}} -->
<div class="wp-block-group al-grad is-2"><!-- wp:image {"sizeSlug":"full","linkDestination":"none"} -->
<figure class="wp-block-image size-full"><img src="<?php echo esc_url( get_theme_file_uri( 'assets/images/zoctech/al-grad-2.webp' ) ); ?>" alt="Dr. Olaniyi Olaniyan, Zoctech Doctorate graduate" width="360" height="726"/></figure>
<!-- /wp:image -->
<!-- wp:paragraph {"className":"al-grad-name"} -->
<p class="al-grad-name"><a href="/alumni-speak/"><strong>Dr. Olaniyi Olaniyan</strong></a></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group -->
<!-- wp:group {"className":"al-grad is-3","layout":{"type":"default"}} -->
<div class="wp-block-group al-grad is-3"><!-- wp:image {"sizeSlug":"full","linkDestination":"none"} -->
<figure class="wp-block-image size-full"><img src="<?php echo esc_url( get_theme_file_uri( 'assets/images/zoctech/al-grad-3.webp' ) ); ?>" alt="Dr. Caroline Koech, Zoctech Doctorate graduate" width="360" height="726"/></figure>
<!-- /wp:image -->
<!-- wp:paragraph {"className":"al-grad-name"} -->
<p class="al-grad-name"><a href="/alumni-speak/"><strong>Dr. Caroline Koech</strong></a></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group --></div>
<!-- /wp:group --></div>
<!-- /wp:group --></section>
<!-- /wp:zoctech/section -->
<!-- wp:zoctech/section {"anchor":"stories","className":"al-stories is-v2"} -->
<section id="stories" class="wp-block-zoctech-section alignfull zoctech-section section zoctech-blank al-stories is-v2"><!-- wp:group {"className":"zoctech-container al-layout","layout":{"type":"default"}} -->
<div class="wp-block-group zoctech-container al-layout"><!-- wp:group {"className":"al-main","layout":{"type":"default"}} -->
<div class="wp-block-group al-main"><!-- wp:group {"className":"al-intro","layout":{"type":"default"}} -->
<div class="wp-block-group al-intro"><!-- wp:paragraph {"className":"eyebrow-line left"} -->
<p class="eyebrow-line left"><?php esc_html_e( 'Overview', 'zoctech' ); ?></p>
<!-- /wp:paragraph -->
<!-- wp:heading -->
<h2 class="wp-block-heading"><?php esc_html_e( 'A Milestone Worth Celebrating', 'zoctech' ); ?></h2>
<!-- /wp:heading -->
<!-- wp:paragraph -->
<p><?php esc_html_e( 'The Graduation ceremony took place in April 2025 in Prague, Czech Republic. Take a glimpse on how it looked like and maybe we will celebrate next.', 'zoctech' ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group -->
<!-- wp:group {"className":"al-grid","layout":{"type":"default"}} -->
<div class="wp-block-group al-grid"><!-- wp:group {"className":"al-card al-cat-journey","layout":{"type":"default"}} -->
<div class="wp-block-group al-card al-cat-journey"><!-- wp:image {"sizeSlug":"full","linkDestination":"custom","className":"al-thumb yt-auto"} -->
<figure class="wp-block-image size-full al-thumb yt-auto"><a href="https://www.youtube.com/watch?v=Iz36TrS8Aas"><img src="<?php echo esc_url( get_theme_file_uri( 'assets/images/zoctech/alumni-convocation.jpg' ) ); ?>" alt="My Doctorate Journey to Global Visibility, with Dr. Raj Srirambatla"/></a></figure>
<!-- /wp:image -->
<!-- wp:heading {"level":3,"className":"al-card-title"} -->
<h3 class="wp-block-heading al-card-title">My Doctorate Journey to Global Visibility, with Dr. Raj Srirambatla</h3>
<!-- /wp:heading -->
<!-- wp:paragraph {"className":"al-card-text"} -->
<p class="al-card-text">Dr. Raj Srirambatla, Executive Manager at IBM and Global Program Leader in Hybrid Cloud Transformation, shares how the Doctorate repositioned the leader in him.</p>
<!-- /wp:paragraph --></div>
<!-- /wp:group -->
<!-- wp:group {"className":"al-card al-cat-leadership","layout":{"type":"default"}} -->
<div class="wp-block-group al-card al-cat-leadership"><!-- wp:image {"sizeSlug":"full","linkDestination":"custom","className":"al-thumb yt-auto"} -->
<figure class="wp-block-image size-full al-thumb yt-auto"><a href="https://www.youtube.com/watch?v=LPXJiGiubQI"><img src="<?php echo esc_url( get_theme_file_uri( 'assets/images/zoctech/alumni-convocation.jpg' ) ); ?>" alt="Doctorate as My Launchpad, featuring Dr. Irfan Baig"/></a></figure>
<!-- /wp:image -->
<!-- wp:heading {"level":3,"className":"al-card-title"} -->
<h3 class="wp-block-heading al-card-title">Doctorate as My Launchpad, featuring Dr. Irfan Baig</h3>
<!-- /wp:heading -->
<!-- wp:paragraph {"className":"al-card-text"} -->
<p class="al-card-text">Dr. Irfan Baig on redefining leadership in global health tech, and how the Doctorate became the launchpad for his next role.</p>
<!-- /wp:paragraph --></div>
<!-- /wp:group -->
<!-- wp:group {"className":"al-card al-cat-life","layout":{"type":"default"}} -->
<div class="wp-block-group al-card al-cat-life"><!-- wp:image {"sizeSlug":"full","linkDestination":"custom","className":"al-thumb yt-auto"} -->
<figure class="wp-block-image size-full al-thumb yt-auto"><a href="https://www.youtube.com/watch?v=si5_oKHCI6g"><img src="<?php echo esc_url( get_theme_file_uri( 'assets/images/zoctech/alumni-convocation.jpg' ) ); ?>" alt="Video interview podcast with Moutasim Billah"/></a></figure>
<!-- /wp:image -->
<!-- wp:heading {"level":3,"className":"al-card-title"} -->
<h3 class="wp-block-heading al-card-title">In Conversation with Moutasim Billah</h3>
<!-- /wp:heading -->
<!-- wp:paragraph {"className":"al-card-text"} -->
<p class="al-card-text">A video interview podcast hosted by Deepti Kaur: Moutasim Billah on his experience with Zoctech and what came next.</p>
<!-- /wp:paragraph --></div>
<!-- /wp:group --></div>
<!-- /wp:group -->
<!-- wp:group {"className":"ss-programs","layout":{"type":"default"}} -->
<div class="wp-block-group ss-programs"><!-- wp:group {"className":"ss-programs-text","layout":{"type":"default"}} -->
<div class="wp-block-group ss-programs-text"><!-- wp:paragraph {"className":"eyebrow-line left"} -->
<p class="eyebrow-line left"><?php esc_html_e( 'Related Programs', 'zoctech' ); ?></p>
<!-- /wp:paragraph -->
<!-- wp:heading -->
<h2 class="wp-block-heading"><?php esc_html_e( 'Top Featured Doctorate (DBA) & Masters (MBA) Programs', 'zoctech' ); ?></h2>
<!-- /wp:heading --></div>
<!-- /wp:group -->
<!-- wp:group {"className":"ss-programs-links","layout":{"type":"default"}} -->
<div class="wp-block-group ss-programs-links"><!-- wp:paragraph {"className":"ss-program-link"} -->
<p class="ss-program-link"><a href="<?php echo esc_url( home_url( '/online-doctorate-business-administration-dba-programs/' ) ); ?>"><?php esc_html_e( 'Doctorate (DBA) Programs', 'zoctech' ); ?></a></p>
<!-- /wp:paragraph -->
<!-- wp:paragraph {"className":"ss-program-link"} -->
<p class="ss-program-link"><a href="<?php echo esc_url( home_url( '/online-masters-mba-degree-programs/' ) ); ?>"><?php esc_html_e( 'Online MBA Programs', 'zoctech' ); ?></a></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group --></div>
<!-- /wp:group -->
<!-- wp:group {"className":"al-grid","layout":{"type":"default"}} -->
<div class="wp-block-group al-grid"><!-- wp:group {"className":"al-card al-cat-leadership","layout":{"type":"default"}} -->
<div class="wp-block-group al-card al-cat-leadership"><!-- wp:image {"sizeSlug":"full","linkDestination":"custom","className":"al-thumb"} -->
<figure class="wp-block-image size-full al-thumb"><a href="/success-stories/"><img src="<?php echo esc_url( get_theme_file_uri( 'assets/images/zoctech/home-success-1.jpg' ) ); ?>" alt="Dr. Shibin Chulliparambil"/></a></figure>
<!-- /wp:image -->
<!-- wp:heading {"level":3,"className":"al-card-title"} -->
<h3 class="wp-block-heading al-card-title">Leading with Clarity and Purpose: Dr. Shibin Chulliparambil</h3>
<!-- /wp:heading -->
<!-- wp:paragraph {"className":"al-card-text"} -->
<p class="al-card-text">“The Doctorate at Zoctech empowered me to lead with clarity, speak with impact, and influence with purpose.”</p>
<!-- /wp:paragraph --></div>
<!-- /wp:group -->
<!-- wp:group {"className":"al-card al-cat-journey","layout":{"type":"default"}} -->
<div class="wp-block-group al-card al-cat-journey"><!-- wp:image {"sizeSlug":"full","linkDestination":"custom","className":"al-thumb"} -->
<figure class="wp-block-image size-full al-thumb"><a href="/success-stories/"><img src="<?php echo esc_url( get_theme_file_uri( 'assets/images/zoctech/home-success-2.jpg' ) ); ?>" alt="Dr. Abhishek Mathur"/></a></figure>
<!-- /wp:image -->
<!-- wp:heading {"level":3,"className":"al-card-title"} -->
<h3 class="wp-block-heading al-card-title">A Catalyst for Leadership Growth: Dr. Abhishek Mathur</h3>
<!-- /wp:heading -->
<!-- wp:paragraph {"className":"al-card-text"} -->
<p class="al-card-text">“The Doctorate journey with Zoctech was a catalyst for my leadership growth, transforming me into a stronger leader, speaker, and influencer.”</p>
<!-- /wp:paragraph --></div>
<!-- /wp:group -->
<!-- wp:group {"className":"al-card al-cat-life","layout":{"type":"default"}} -->
<div class="wp-block-group al-card al-cat-life"><!-- wp:image {"sizeSlug":"full","linkDestination":"custom","className":"al-thumb"} -->
<figure class="wp-block-image size-full al-thumb"><a href="https://www.linkedin.com/in/shijinprasad/"><img src="<?php echo esc_url( get_theme_file_uri( 'assets/images/zoctech/home-success-3.jpg' ) ); ?>" alt="Dr. Shijin Prasad"/></a></figure>
<!-- /wp:image -->
<!-- wp:heading {"level":3,"className":"al-card-title"} -->
<h3 class="wp-block-heading al-card-title">A Voice That Creates Lasting Value: Dr. Shijin Prasad</h3>
<!-- /wp:heading -->
<!-- wp:paragraph {"className":"al-card-text"} -->
<p class="al-card-text">“My Doctorate journey at Zoctech was transformational, shaping me into a tech leader whose voice and influence create lasting value.”</p>
<!-- /wp:paragraph --></div>
<!-- /wp:group --></div>
<!-- /wp:group -->
<!-- wp:buttons {"className":"al-all"} -->
<div class="wp-block-buttons al-all"><!-- wp:button {"className":"btn-navy btn-md"} -->
<div class="wp-block-button btn-navy btn-md"><a class="wp-block-button__link wp-element-button" href="<?php echo esc_url( home_url( '/success-stories/' ) ); ?>"><?php esc_html_e( 'See More', 'zoctech' ); ?></a></div>
<!-- /wp:button --></div>
<!-- /wp:buttons -->
<!-- wp:group {"className":"ss-cases","layout":{"type":"default"}} -->
<div class="wp-block-group ss-cases"><!-- wp:group {"className":"ss-cases-text","layout":{"type":"default"}} -->
<div class="wp-block-group ss-cases-text"><!-- wp:paragraph {"className":"eyebrow-line left"} -->
<p class="eyebrow-line left"><?php esc_html_e( 'Case Studies of our Alumni', 'zoctech' ); ?></p>
<!-- /wp:paragraph -->
<!-- wp:heading -->
<h2 class="wp-block-heading"><?php esc_html_e( 'Publish your research paper in International Journals', 'zoctech' ); ?></h2>
<!-- /wp:heading -->
<!-- wp:paragraph -->
<p><?php esc_html_e( 'Discover real journeys of transformation from Zoctech alumni who turned their doctoral research into global recognition.', 'zoctech' ); ?></p>
<!-- /wp:paragraph -->
<!-- wp:buttons -->
<div class="wp-block-buttons"><!-- wp:button {"className":"btn-white btn-md"} -->
<div class="wp-block-button btn-white btn-md"><a class="wp-block-button__link wp-element-button" href="<?php echo esc_url( home_url( '/case-studies/' ) ); ?>"><?php esc_html_e( 'View More', 'zoctech' ); ?></a></div>
<!-- /wp:button --></div>
<!-- /wp:buttons --></div>
<!-- /wp:group -->
<?php require get_theme_file_path( 'inc/pattern-parts/alumni-cases.php' ); ?></div>
<!-- /wp:group --></div>
<!-- /wp:group -->
<!-- wp:group {"className":"al-aside","layout":{"type":"default"}} -->
<div class="wp-block-group al-aside"><!-- wp:group {"className":"al-follow","layout":{"type":"default"}} -->
<div class="wp-block-group al-follow"><!-- wp:paragraph -->
<p><?php esc_html_e( 'Follow Us:', 'zoctech' ); ?></p>
<!-- /wp:paragraph -->
<!-- wp:image {"sizeSlug":"full","linkDestination":"custom","className":"al-follow-logo"} -->
<figure class="wp-block-image size-full al-follow-logo"><a href="https://www.linkedin.com/school/imetworldwide/" target="_blank" rel="noreferrer noopener"><img src="<?php echo esc_url( get_theme_file_uri( 'assets/images/zoctech/linkedin-logo.svg' ) ); ?>" alt="Zoctech on LinkedIn"/></a></figure>
<!-- /wp:image --></div>
<!-- /wp:group -->
<!-- wp:group {"anchor":"advisor-form","className":"bl-form","layout":{"type":"default"}} -->
<div id="advisor-form" class="wp-block-group bl-form"><!-- wp:heading {"level":2} -->
<h2 class="wp-block-heading"><?php esc_html_e( 'Talk to an Advisor', 'zoctech' ); ?></h2>
<!-- /wp:heading -->
<!-- wp:shortcode -->
[zoctech_advisor_form]
<!-- /wp:shortcode --></div>
<!-- /wp:group -->
<!-- wp:buttons {"className":"al-tabs"} -->
<div class="wp-block-buttons al-tabs"><!-- wp:button {"className":"al-tab is-accent"} -->
<div class="wp-block-button al-tab is-accent"><a class="wp-block-button__link wp-element-button" href="/accreditation-and-recognition/">Accreditation</a></div>
<!-- /wp:button -->
<!-- wp:button {"className":"al-tab"} -->
<div class="wp-block-button al-tab"><a class="wp-block-button__link wp-element-button" href="/case-studies/">Case Studies</a></div>
<!-- /wp:button -->
<!-- wp:button {"className":"al-tab"} -->
<div class="wp-block-button al-tab"><a class="wp-block-button__link wp-element-button" href="/alumni-speak/" aria-current="page">Alumni Speak</a></div>
<!-- /wp:button -->
<!-- wp:button {"className":"al-tab"} -->
<div class="wp-block-button al-tab"><a class="wp-block-button__link wp-element-button" href="/success-stories/">Success Stories</a></div>
<!-- /wp:button -->
<!-- wp:button {"className":"al-tab"} -->
<div class="wp-block-button al-tab"><a class="wp-block-button__link wp-element-button" href="/convocation-ceremony/">Convocation Ceremony</a></div>
<!-- /wp:button --></div>
<!-- /wp:buttons --></div>
<!-- /wp:group --></div>
<!-- /wp:group --></section>
<!-- /wp:zoctech/section -->
