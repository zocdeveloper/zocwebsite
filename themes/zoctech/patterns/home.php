<?php
/**
 * Title: Home (Zoctech)
 * Slug: zoctech/home
 * Description: The Home page: hero with graduate cards, "Why choose Zoctech?" with the advisor form, and the fee and scholarship offer.
 * Categories: zoctech-pages
 * Keywords: zoctech, home, hero, offer
 * Block Types: core/post-content
 * Viewport Width: 1440
 *
 * @package Zoctech\Theme
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}
?>
<!-- wp:zoctech/hero {"className":"is-style-home","anchor":"top"} -->
<section class="wp-block-zoctech-hero alignfull zoctech-section hero is-style-home" id="top"><!-- wp:group {"className":"zoctech-container hero-home","layout":{"type":"default"}} -->
<div class="wp-block-group zoctech-container hero-home"><!-- wp:paragraph {"className":"h-pill"} -->
<p class="h-pill">Your No.1 Platform for Leadership Growth</p>
<!-- /wp:paragraph -->

<!-- wp:heading {"level":1} -->
<h1 class="wp-block-heading">Best Online Doctorate (DBA) &amp;<br>Master's (MBA) Program</h1>
<!-- /wp:heading -->

<!-- wp:paragraph {"className":"hero-lead"} -->
<p class="hero-lead">Online Doctorate (DBA) &amp; Master’s Programs for executives and IT leaders – Pursue a globally recognized online doctorate of business administration (DBA) program or MBA program, tailored for senior IT leaders and CXOs ready to turn their industry experience into thought leadership, boardroom influence, and digital visibility.</p>
<!-- /wp:paragraph -->

<!-- wp:buttons -->
<div class="wp-block-buttons"><!-- wp:button {"className":"btn-navy btn-md btn-icon-download"} -->
<div class="wp-block-button btn-navy btn-md btn-icon-download"><a class="wp-block-button__link wp-element-button" href="#advisor-form">Download Brochure</a></div>
<!-- /wp:button --></div>
<!-- /wp:buttons --></div>
<!-- /wp:group -->

<!-- wp:group {"className":"h-grads","layout":{"type":"default"}} -->
<div class="wp-block-group h-grads"><!-- wp:image {"sizeSlug":"full","linkDestination":"none","className":"h-grad"} -->
<figure class="wp-block-image size-full h-grad"><img src="<?php echo esc_url( get_theme_file_uri( 'assets/images/zoctech/home-grad-5.webp' ) ); ?>" alt="Dr. Olaniyi Olaniyan, Director CyberSecurity"/></figure>
<!-- /wp:image -->

<!-- wp:image {"sizeSlug":"full","linkDestination":"none","className":"h-grad"} -->
<figure class="wp-block-image size-full h-grad"><img src="<?php echo esc_url( get_theme_file_uri( 'assets/images/zoctech/home-grad-6.webp' ) ); ?>" alt="Dr. Rufino Jr, VP CyberSecurity"/></figure>
<!-- /wp:image -->

<!-- wp:image {"sizeSlug":"full","linkDestination":"none","className":"h-grad"} -->
<figure class="wp-block-image size-full h-grad"><img src="<?php echo esc_url( get_theme_file_uri( 'assets/images/zoctech/home-grad-1.webp' ) ); ?>" alt="Dr. Suresh A Shan, Chairman CSI"/></figure>
<!-- /wp:image -->

<!-- wp:image {"sizeSlug":"full","linkDestination":"none","className":"h-grad"} -->
<figure class="wp-block-image size-full h-grad"><img src="<?php echo esc_url( get_theme_file_uri( 'assets/images/zoctech/home-grad-2.webp' ) ); ?>" alt="Dr. Adebola Paveun, Medical Aesthetician"/></figure>
<!-- /wp:image -->

<!-- wp:image {"sizeSlug":"full","linkDestination":"none","className":"h-grad"} -->
<figure class="wp-block-image size-full h-grad"><img src="<?php echo esc_url( get_theme_file_uri( 'assets/images/zoctech/home-grad-3.webp' ) ); ?>" alt="Dr. Caroline Koech, Executive Director"/></figure>
<!-- /wp:image -->

<!-- wp:image {"sizeSlug":"full","linkDestination":"none","className":"h-grad"} -->
<figure class="wp-block-image size-full h-grad"><img src="<?php echo esc_url( get_theme_file_uri( 'assets/images/zoctech/home-grad-4.webp' ) ); ?>" alt="Dr. Thamer Al Qadi, CTO"/></figure>
<!-- /wp:image --></div>
<!-- /wp:group --></section>
<!-- /wp:zoctech/hero -->

<!-- wp:zoctech/highlights {"className":"is-style-home","anchor":"overview"} -->
<section class="wp-block-zoctech-highlights alignfull zoctech-section highlights is-style-home" id="overview"><!-- wp:group {"className":"zoctech-container hl-grid","layout":{"type":"default"}} -->
<div class="wp-block-group zoctech-container hl-grid"><!-- wp:group {"className":"hl-text","layout":{"type":"default"}} -->
<div class="wp-block-group hl-text"><!-- wp:paragraph {"className":"eyebrow-line left"} -->
<p class="eyebrow-line left">Why choose Zoctech?</p>
<!-- /wp:paragraph -->

<!-- wp:heading {"className":"title left"} -->
<h2 class="wp-block-heading title left">Doctorate for Visionaries, Built on Business Realities</h2>
<!-- /wp:heading -->

<!-- wp:paragraph {"className":"hl-lead"} -->
<p class="hl-lead">Online Doctorate (DBA) &amp; Master’s Programs for executives and IT leaders – Pursue a globally recognized online doctorate of business administration (DBA) program or MBA program.</p>
<!-- /wp:paragraph -->

<!-- wp:list {"className":"hl-list hl-pills"} -->
<ul class="wp-block-list hl-list hl-pills"><!-- wp:list-item -->
<li><span class="hl-amount"><sup>Up to</sup><strong>45%</strong></span> Scholarship Available</li>
<!-- /wp:list-item -->

<!-- wp:list-item -->
<li>Internationally Recognized</li>
<!-- /wp:list-item -->

<!-- wp:list-item -->
<li>12-24 Months Course Duration</li>
<!-- /wp:list-item -->

<!-- wp:list-item -->
<li><strong>100%</strong> Online</li>
<!-- /wp:list-item -->

<!-- wp:list-item -->
<li>Cybersecurity | AI | Digital Transformation</li>
<!-- /wp:list-item -->

<!-- wp:list-item -->
<li><strong>1-on-1</strong> Mentoring Session</li>
<!-- /wp:list-item --></ul>
<!-- /wp:list --></div>
<!-- /wp:group -->

<!-- wp:group {"className":"hl-form","layout":{"type":"default"},"anchor":"advisor-form"} -->
<div id="advisor-form" class="wp-block-group hl-form"><!-- wp:heading -->
<h2 class="wp-block-heading">Talk to an Advisor</h2>
<!-- /wp:heading -->

<!-- wp:shortcode -->
[zoctech_advisor_form]
<!-- /wp:shortcode --></div>
<!-- /wp:group --></div>
<!-- /wp:group --></section>
<!-- /wp:zoctech/highlights -->

<?php echo Zoctech\Theme\Modules\Patterns\SyncedSections::block( 'offer-banner' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- block comment built from an ID or a fixed slug. ?>

<!-- wp:zoctech/embassy {"className":"is-style-home is-accred"} -->
<section class="wp-block-zoctech-embassy alignfull zoctech-section section embassy is-style-home is-accred"><!-- wp:group {"className":"zoctech-container","layout":{"type":"default"}} -->
<div class="wp-block-group zoctech-container"><!-- wp:group {"className":"sec-head","layout":{"type":"default"}} -->
<div class="wp-block-group sec-head"><!-- wp:heading {"className":"title"} -->
<h2 class="wp-block-heading title">Accredited Doctoral Programs with Global Recognition</h2>
<!-- /wp:heading --></div>
<!-- /wp:group -->

<!-- wp:group {"className":"emblem-row","layout":{"type":"default"}} -->
<div class="wp-block-group emblem-row"><!-- wp:image {"sizeSlug":"full","linkDestination":"none","className":"emblem"} -->
<figure class="wp-block-image size-full emblem"><img src="<?php echo esc_url( get_theme_file_uri( 'assets/images/zoctech/logo-ministry-education.webp' ) ); ?>" alt="Ministry of Education Accredited Program"/></figure>
<!-- /wp:image -->

<!-- wp:image {"sizeSlug":"full","linkDestination":"none","className":"emblem"} -->
<figure class="wp-block-image size-full emblem"><img src="<?php echo esc_url( get_theme_file_uri( 'assets/images/zoctech/logo-mca.webp' ) ); ?>" alt="Ministry of Corporate Affairs Accredited Program"/></figure>
<!-- /wp:image -->

<!-- wp:image {"sizeSlug":"full","linkDestination":"none","className":"emblem"} -->
<figure class="wp-block-image size-full emblem"><img src="<?php echo esc_url( get_theme_file_uri( 'assets/images/zoctech/logo-wes.webp' ) ); ?>" alt="WES Accredited Program"/></figure>
<!-- /wp:image -->

<!-- wp:image {"sizeSlug":"full","linkDestination":"none","className":"emblem"} -->
<figure class="wp-block-image size-full emblem"><img src="<?php echo esc_url( get_theme_file_uri( 'assets/images/zoctech/logo-mofa.webp' ) ); ?>" alt="Ministry of Foreign Affairs Accredited Program"/></figure>
<!-- /wp:image -->

<!-- wp:image {"sizeSlug":"full","linkDestination":"none","className":"emblem"} -->
<figure class="wp-block-image size-full emblem"><img src="<?php echo esc_url( get_theme_file_uri( 'assets/images/zoctech/logo-singapore.webp' ) ); ?>" alt="Singapore Governing Body"/></figure>
<!-- /wp:image --></div>
<!-- /wp:group -->

</div>
<!-- /wp:group --></section>
<!-- /wp:zoctech/embassy -->

<!-- wp:zoctech/tabs {"className":"is-style-home","anchor":"learn-more"} -->
<section class="wp-block-zoctech-tabs alignfull zoctech-section section tabs is-style-home" id="learn-more"><!-- wp:group {"className":"zoctech-container","layout":{"type":"default"}} -->
<div class="wp-block-group zoctech-container"><!-- wp:group {"className":"sec-head","layout":{"type":"default"}} -->
<div class="wp-block-group sec-head"><!-- wp:paragraph {"className":"eyebrow-line"} -->
<p class="eyebrow-line">Our Programs</p>
<!-- /wp:paragraph -->

<!-- wp:heading {"className":"title"} -->
<h2 class="wp-block-heading title">Learn More About the Programs</h2>
<!-- /wp:heading -->

<!-- wp:paragraph {"className":"sub"} -->
<p class="sub">Online Doctorate (DBA) &amp; Master’s Programs for executives and IT leaders – Pursue a globally recognized online doctorate of business</p>
<!-- /wp:paragraph --></div>
<!-- /wp:group -->

<!-- wp:group {"className":"tab-nav","layout":{"type":"default"}} -->
<div class="wp-block-group tab-nav"><!-- wp:paragraph {"className":"tab-label"} -->
<p class="tab-label">Doctorate</p>
<!-- /wp:paragraph -->

<!-- wp:paragraph {"className":"tab-label"} -->
<p class="tab-label">MBA</p>
<!-- /wp:paragraph -->

<!-- wp:paragraph {"className":"tab-label"} -->
<p class="tab-label">Diploma</p>
<!-- /wp:paragraph --></div>
<!-- /wp:group -->

<!-- wp:group {"className":"tab-panels","layout":{"type":"default"}} -->
<div class="wp-block-group tab-panels"><!-- wp:group {"className":"tab-panel","layout":{"type":"default"}} -->
<div class="wp-block-group tab-panel"><?php echo Zoctech\Theme\Modules\Patterns\SyncedSections::block( 'photo-home-doctorate' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- block comment built from an ID or a fixed slug. ?>

<!-- wp:list -->
<ul class="wp-block-list"><!-- wp:list-item -->
<li><strong><a href="/online-doctorate-digital-transformation-program/">DBA in Digital Transformation</a></strong>Equip yourself to lead large-scale change initiatives that integrate emerging technologies, process automation, and innovation strategies.</li>
<!-- /wp:list-item -->

<!-- wp:list-item -->
<li><strong><a href="/online-doctorate-cybersecurity-certificate-program/">DBA in Cybersecurity</a></strong>Gain strategic mastery over enterprise security frameworks, governance models, and threat intelligence.</li>
<!-- /wp:list-item -->

<!-- wp:list-item -->
<li><strong><a href="/online-doctorate-dba-artificial-intelligence-ml/">DBA in AI/ML</a></strong>Drive AI-driven innovation by combining business leadership with deep AI/ML application knowledge.</li>
<!-- /wp:list-item -->

<!-- wp:list-item -->
<li><strong><a href="/online-doctorate-dba-project-management/">DBA in Project Management</a></strong>Advance beyond operational project delivery to strategic oversight of complex, global initiatives.</li>
<!-- /wp:list-item -->

<!-- wp:list-item -->
<li><strong><a href="/online-doctorate-it-governance-risk-compliance/">DBA in IT Governance</a></strong>A DBA in IT Governance develops expertise in managing IT risks, compliance, and strategic technology leadership effectively.</li>
<!-- /wp:list-item --></ul>
<!-- /wp:list -->

<!-- wp:buttons -->
<div class="wp-block-buttons"><!-- wp:button {"className":"btn-white btn-sm"} -->
<div class="wp-block-button btn-white btn-sm"><a class="wp-block-button__link wp-element-button" href="#advisor-form">Talk to a Doctoral Advisor</a></div>
<!-- /wp:button --></div>
<!-- /wp:buttons --></div>
<!-- /wp:group -->

<!-- wp:group {"className":"tab-panel","layout":{"type":"default"}} -->
<div class="wp-block-group tab-panel"><?php echo Zoctech\Theme\Modules\Patterns\SyncedSections::block( 'photo-home-mba' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- block comment built from an ID or a fixed slug. ?>

<!-- wp:list -->
<ul class="wp-block-list"><!-- wp:list-item -->
<li><strong><a href="/online-masters-mba-cybersecurity-program/">MBA in Cybersecurity</a></strong>Lead enterprises in protecting digital assets with strategic and technical cybersecurity expertise.</li>
<!-- /wp:list-item -->

<!-- wp:list-item -->
<li><strong><a href="/online-masters-mba-project-management-program/">MBA in Project Management</a></strong>Drive project success with advanced leadership and organizational management skills.</li>
<!-- /wp:list-item -->

<!-- wp:list-item -->
<li><strong><a href="/online-masters-mba-degree-data-analytics-program/">MBA in Data Analytics</a></strong>Gain expertise in turning complex data into actionable business insights.</li>
<!-- /wp:list-item -->

<!-- wp:list-item -->
<li><strong><a href="https://imetworldwide.com/blogs/online-mba-supply-chain-management-2025/">MBA in Supply Chain Management</a></strong>Optimize global supply chains to enhance efficiency and innovation.</li>
<!-- /wp:list-item --></ul>
<!-- /wp:list -->

<!-- wp:buttons -->
<div class="wp-block-buttons"><!-- wp:button {"className":"btn-white btn-sm"} -->
<div class="wp-block-button btn-white btn-sm"><a class="wp-block-button__link wp-element-button" href="/online-masters-mba-cybersecurity-program/">Learn More</a></div>
<!-- /wp:button --></div>
<!-- /wp:buttons --></div>
<!-- /wp:group -->

<!-- wp:group {"className":"tab-panel","layout":{"type":"default"}} -->
<div class="wp-block-group tab-panel"><!-- wp:image {"sizeSlug":"full","linkDestination":"none","className":"tab-photo"} -->
<figure class="wp-block-image size-full tab-photo"><img src="<?php echo esc_url( get_theme_file_uri( 'assets/images/zoctech/home-programs-diploma.webp' ) ); ?>" alt="Diploma programme learner"/></figure>
<!-- /wp:image -->

<!-- wp:list -->
<ul class="wp-block-list"><!-- wp:list-item -->
<li><strong>Diploma in Project Management</strong>Build the skills to manage projects efficiently from initiation to completion.</li>
<!-- /wp:list-item -->

<!-- wp:list-item -->
<li><strong>Diploma of Leadership and Management</strong>Develop the mindset and skillset to inspire teams, drive performance, and lead organizational change.</li>
<!-- /wp:list-item -->

<!-- wp:list-item -->
<li><strong>Diploma in Entrepreneurship</strong>Turn ideas into successful business ventures with practical tools in innovation, business planning, funding strategies, and market development.</li>
<!-- /wp:list-item --></ul>
<!-- /wp:list -->

<!-- wp:buttons -->
<div class="wp-block-buttons"><!-- wp:button {"className":"btn-white btn-sm"} -->
<div class="wp-block-button btn-white btn-sm"><a class="wp-block-button__link wp-element-button" href="https://imetworldwide.com/blogs/how-online-diploma-programs-can-boost-your-career-without-quitting-your-job/">Learn More</a></div>
<!-- /wp:button --></div>
<!-- /wp:buttons --></div>
<!-- /wp:group --></div>
<!-- /wp:group --></div>
<!-- /wp:group --></section>
<!-- /wp:zoctech/tabs -->

<!-- wp:zoctech/embassy {"className":"is-style-home is-embassy"} -->
<section class="wp-block-zoctech-embassy alignfull zoctech-section section embassy is-style-home is-embassy"><!-- wp:group {"className":"zoctech-container","layout":{"type":"default"}} -->
<div class="wp-block-group zoctech-container"><!-- wp:group {"className":"sec-head","layout":{"type":"default"}} -->
<div class="wp-block-group sec-head"><!-- wp:paragraph {"className":"eyebrow-line"} -->
<p class="eyebrow-line">Recognized Worldwide</p>
<!-- /wp:paragraph -->

<!-- wp:heading {"className":"title"} -->
<h2 class="wp-block-heading title">Internationally Validated Doctorate<br>Programs With Embassy Affiliations</h2>
<!-- /wp:heading -->

<!-- wp:paragraph {"className":"sub"} -->
<p class="sub">Explore our internationally validated Doctorate in Business Administration (DBA) programs, supported by embassy affiliations to enhance global recognition, academic credibility, and professional growth opportunities worldwide.</p>
<!-- /wp:paragraph --></div>
<!-- /wp:group -->

<!-- wp:group {"className":"emblem-row","layout":{"type":"default"}} -->
<div class="wp-block-group emblem-row"><!-- wp:image {"sizeSlug":"full","linkDestination":"none","className":"emblem"} -->
<figure class="wp-block-image size-full emblem"><img src="<?php echo esc_url( get_theme_file_uri( 'assets/images/zoctech/emb-uae.webp' ) ); ?>" alt="Embassy of UAE"/><figcaption class="wp-element-caption">Embassy of UAE</figcaption></figure>
<!-- /wp:image -->

<!-- wp:image {"sizeSlug":"full","linkDestination":"none","className":"emblem"} -->
<figure class="wp-block-image size-full emblem"><img src="<?php echo esc_url( get_theme_file_uri( 'assets/images/zoctech/emb-bahrain.webp' ) ); ?>" alt="Embassy of Bahrain"/><figcaption class="wp-element-caption">Embassy of Bahrain</figcaption></figure>
<!-- /wp:image -->

<!-- wp:image {"sizeSlug":"full","linkDestination":"none","className":"emblem"} -->
<figure class="wp-block-image size-full emblem"><img src="<?php echo esc_url( get_theme_file_uri( 'assets/images/zoctech/emb-usa.webp' ) ); ?>" alt="Embassy of United States"/><figcaption class="wp-element-caption">Embassy of United States</figcaption></figure>
<!-- /wp:image -->

<!-- wp:image {"sizeSlug":"full","linkDestination":"none","className":"emblem"} -->
<figure class="wp-block-image size-full emblem"><img src="<?php echo esc_url( get_theme_file_uri( 'assets/images/zoctech/emb-qatar.webp' ) ); ?>" alt="Embassy of Qatar"/><figcaption class="wp-element-caption">Embassy of Qatar</figcaption></figure>
<!-- /wp:image -->

<!-- wp:image {"sizeSlug":"full","linkDestination":"none","className":"emblem"} -->
<figure class="wp-block-image size-full emblem"><img src="<?php echo esc_url( get_theme_file_uri( 'assets/images/zoctech/emb-nz.webp' ) ); ?>" alt="Embassy of New Zealand"/><figcaption class="wp-element-caption">Embassy of New Zealand</figcaption></figure>
<!-- /wp:image -->

<!-- wp:image {"sizeSlug":"full","linkDestination":"none","className":"emblem"} -->
<figure class="wp-block-image size-full emblem"><img src="<?php echo esc_url( get_theme_file_uri( 'assets/images/zoctech/emb-singapore.webp' ) ); ?>" alt="Embassy of Singapore"/><figcaption class="wp-element-caption">Embassy of Singapore</figcaption></figure>
<!-- /wp:image --></div>
<!-- /wp:group --></div>
<!-- /wp:group --></section>
<!-- /wp:zoctech/embassy -->

<!-- wp:zoctech/specializations {"className":"is-style-home","anchor":"programs"} -->
<section class="wp-block-zoctech-specializations alignfull zoctech-section section specs is-style-home" id="programs"><!-- wp:group {"className":"zoctech-container sec-head","layout":{"type":"default"}} -->
<div class="wp-block-group zoctech-container sec-head"><!-- wp:paragraph {"className":"eyebrow-line"} -->
<p class="eyebrow-line">Our Programs</p>
<!-- /wp:paragraph -->

<!-- wp:heading {"className":"title"} -->
<h2 class="wp-block-heading title">Top Featured Doctorate (DBA) &amp; Master’s (MBA) Programs</h2>
<!-- /wp:heading -->

<!-- wp:paragraph {"className":"sub"} -->
<p class="sub">Explore our internationally validated Doctorate in Business Administration (DBA) programs, supported by embassy affiliations.</p>
<!-- /wp:paragraph -->

<!-- wp:group {"className":"spec-grid","layout":{"type":"default"}} -->
<div class="wp-block-group spec-grid"><!-- wp:paragraph {"className":"spec-card"} -->
<p class="spec-card"><a href="/online-doctorate-cybersecurity-certificate-program/"><span class="sp-title">Doctorate in CyberSecurity</span><span class="sp-desc">Develop board-level authority in cyber risk, governance, and enterprise security strategy.</span></a></p>
<!-- /wp:paragraph -->
<!-- wp:paragraph {"className":"spec-card"} -->
<p class="spec-card"><a href="/online-masters-mba-cybersecurity-program/"><span class="sp-title">MBA in Cybersecurity</span><span class="sp-desc">Build managerial and business-driven cybersecurity leadership for modern enterprises.</span></a></p>
<!-- /wp:paragraph -->
<!-- wp:paragraph {"className":"spec-card"} -->
<p class="spec-card"><a href="/online-doctorate-digital-transformation-program/"><span class="sp-title">Doctorate in Digital Transformation</span><span class="sp-desc">Lead large-scale digital change by aligning technology, strategy, and organizational impact.</span></a></p>
<!-- /wp:paragraph -->
<!-- wp:paragraph {"className":"spec-card"} -->
<p class="spec-card"><a href="/online-masters-mba-project-management-program/"><span class="sp-title">MBA in Project Management</span><span class="sp-desc">Master structured delivery, stakeholder control, and execution of complex business initiatives.</span></a></p>
<!-- /wp:paragraph -->
<!-- wp:paragraph {"className":"spec-card"} -->
<p class="spec-card"><a href="/online-doctorate-dba-artificial-intelligence-ml/"><span class="sp-title">Doctorate in AI/ML</span><span class="sp-desc">Establish thought leadership in AI strategy, advanced analytics, and intelligent enterprise systems.</span></a></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group -->

<!-- wp:buttons -->
<div class="wp-block-buttons"><!-- wp:button {"className":"btn-navy btn-md"} -->
<div class="wp-block-button btn-navy btn-md"><a class="wp-block-button__link wp-element-button" href="/online-doctorate-business-administration-dba-programs/">View More</a></div>
<!-- /wp:button --></div>
<!-- /wp:buttons --></div>
<!-- /wp:group --></section>
<!-- /wp:zoctech/specializations -->

<!-- wp:zoctech/step-cards {"className":"is-style-home","anchor":"why-zoctech"} -->
<section class="wp-block-zoctech-step-cards alignfull zoctech-section section step-cards is-style-home" id="why-zoctech"><!-- wp:group {"className":"sc-head","layout":{"type":"default"}} -->
<div class="wp-block-group sc-head"><!-- wp:group {"layout":{"type":"default"}} -->
<div class="wp-block-group"><!-- wp:paragraph {"className":"eyebrow-line left"} -->
<p class="eyebrow-line left">Our Programs</p>
<!-- /wp:paragraph -->

<!-- wp:heading {"className":"title left"} -->
<h2 class="wp-block-heading title left">Why Choose Zoctech for Your Online Doctorate(DBA) or Master's(MBA) Program?</h2>
<!-- /wp:heading --></div>
<!-- /wp:group -->

<!-- wp:paragraph {"className":"sub"} -->
<p class="sub">At Zoctech, we don’t award degrees, we shape industry authorities. Our programs are built for senior leaders, entrepreneurs, C-Suite executives, and domain experts who want to convert their experience into thought leadership, boardroom influence, and lasting digital visibility.</p>
<!-- /wp:paragraph --></div>
<!-- /wp:group -->

<!-- wp:group {"className":"zoctech-container","layout":{"type":"default"}} -->
<div class="wp-block-group zoctech-container"><!-- wp:group {"className":"step-grid","layout":{"type":"default"}} -->
<div class="wp-block-group step-grid"><!-- wp:group {"className":"step-card","layout":{"type":"default"}} -->
<div class="wp-block-group step-card"><!-- wp:group {"className":"sc-text","layout":{"type":"default"}} -->
<div class="wp-block-group sc-text"><!-- wp:heading {"level":3} -->
<h3 class="wp-block-heading">Personalized Research Guidance</h3>
<!-- /wp:heading -->

<!-- wp:paragraph -->
<p>Work 1-on-1 with our expert research mentors, and receive dedicated support for publishing in SCOPUS / IEEE journals and boost citations on Google Scholar, ResearchGate, and similar platforms.</p>
<!-- /wp:paragraph --></div>
<!-- /wp:group -->

<?php echo Zoctech\Theme\Modules\Patterns\SyncedSections::block( 'photo-why-1' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- block comment built from an ID or a fixed slug. ?>
</div>
<!-- /wp:group -->

<!-- wp:group {"className":"step-card","layout":{"type":"default"}} -->
<div class="wp-block-group step-card"><!-- wp:group {"className":"sc-text","layout":{"type":"default"}} -->
<div class="wp-block-group sc-text"><!-- wp:heading {"level":3} -->
<h3 class="wp-block-heading">Digital Presence &amp; Brand Visibility</h3>
<!-- /wp:heading -->

<!-- wp:paragraph -->
<p>We help amplify your professional identity through strategic digital branding, optimizing profiles, showcasing research globally, and ensuring recognition across boardrooms, media, and professional networks worldwide.</p>
<!-- /wp:paragraph --></div>
<!-- /wp:group -->

<?php echo Zoctech\Theme\Modules\Patterns\SyncedSections::block( 'photo-why-2' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- block comment built from an ID or a fixed slug. ?>
</div>
<!-- /wp:group -->
<!-- wp:group {"className":"step-card","layout":{"type":"default"}} -->
<div class="wp-block-group step-card"><!-- wp:group {"className":"sc-text","layout":{"type":"default"}} -->
<div class="wp-block-group sc-text"><!-- wp:heading {"level":3} -->
<h3 class="wp-block-heading">Online, Flexible &amp; Affordable Program</h3>
<!-- /wp:heading -->

<!-- wp:paragraph -->
<p>Our 12–24 month online program is designed for working and IT professionals who want to have Dr. Prefix without giving a break in their career.</p>
<!-- /wp:paragraph --></div>
<!-- /wp:group -->

<?php echo Zoctech\Theme\Modules\Patterns\SyncedSections::block( 'photo-why-3' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- block comment built from an ID or a fixed slug. ?>
</div>
<!-- /wp:group -->

<!-- wp:group {"className":"step-card","layout":{"type":"default"}} -->
<div class="wp-block-group step-card"><!-- wp:group {"className":"sc-text","layout":{"type":"default"}} -->
<div class="wp-block-group sc-text"><!-- wp:heading {"level":3} -->
<h3 class="wp-block-heading">EMI &amp; Scholarship options available</h3>
<!-- /wp:heading -->

<!-- wp:paragraph -->
<p>We offer convenient EMI plans and up to 45% scholarship support. This makes your Doctorate or Master’s program affordable without compromising your financial stability, while still gaining a globally recognized qualification.</p>
<!-- /wp:paragraph --></div>
<!-- /wp:group -->

<?php echo Zoctech\Theme\Modules\Patterns\SyncedSections::block( 'photo-why-4' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- block comment built from an ID or a fixed slug. ?>
</div>
<!-- /wp:group -->
</div>
<!-- /wp:group --></div>
<!-- /wp:group --></section>
<!-- /wp:zoctech/step-cards -->

<!-- wp:zoctech/alumni-video {"className":"is-style-home"} -->
<section class="wp-block-zoctech-alumni-video alignfull zoctech-section section alumni is-style-home"><!-- wp:group {"className":"zoctech-container","layout":{"type":"default"}} -->
<div class="wp-block-group zoctech-container"><!-- wp:paragraph {"className":"eyebrow-line"} -->
<p class="eyebrow-line">What Our Clients Say</p>
<!-- /wp:paragraph -->
<!-- wp:heading {"className":"title"} -->
<h2 class="wp-block-heading title">Doctorate of Business Administration (DBA) Alumni Speak</h2>
<!-- /wp:heading -->
<!-- wp:paragraph {"className":"sub"} -->
<p class="sub">Hear real experiences and success stories from our clients through DBA podcasts. Discover how the program transformed their careers and enhanced their leadership journey. Gain valuable insights from professionals who have walked the same path.</p>
<!-- /wp:paragraph -->
<!-- wp:group {"className":"video-gallery","layout":{"type":"default"}} -->
<div class="wp-block-group video-gallery"><!-- wp:image {"sizeSlug":"full","linkDestination":"custom","className":"video-main yt-auto"} -->
<figure class="wp-block-image size-full video-main yt-auto"><a href="https://www.youtube.com/watch?v=Iz36TrS8Aas"><img src="<?php echo esc_url( get_theme_file_uri( "assets/images/zoctech/alumni-convocation.jpg" ) ); ?>" alt="DBA alumni testimonial"/></a><figcaption class="wp-element-caption">Convocation Day: our DBA graduates share their journey</figcaption></figure>
<!-- /wp:image -->
<!-- wp:group {"className":"video-list","layout":{"type":"default"}} -->
<div class="wp-block-group video-list"><!-- wp:image {"sizeSlug":"full","linkDestination":"custom","className":"video-item yt-auto"} -->
<figure class="wp-block-image size-full video-item yt-auto"><a href="https://www.youtube.com/watch?v=si5_oKHCI6g"><img src="<?php echo esc_url( get_theme_file_uri( "assets/images/zoctech/alumni-convocation.jpg" ) ); ?>" alt="Testimonial 1"/></a><figcaption class="wp-element-caption">Convocation Day highlights</figcaption></figure>
<!-- /wp:image -->
<!-- wp:image {"sizeSlug":"full","linkDestination":"custom","className":"video-item yt-auto"} -->
<figure class="wp-block-image size-full video-item yt-auto"><a href="https://www.youtube.com/watch?v=LPXJiGiubQI"><img src="<?php echo esc_url( get_theme_file_uri( "assets/images/zoctech/alumni-convocation.jpg" ) ); ?>" alt="Testimonial 2"/></a><figcaption class="wp-element-caption">Alumni podcast: the doctorate journey</figcaption></figure>
<!-- /wp:image -->
<!-- wp:buttons {"className":"video-more"} -->
<div class="wp-block-buttons video-more"><!-- wp:button {"className":"btn-navy btn-md"} -->
<div class="wp-block-button btn-navy btn-md"><a class="wp-block-button__link wp-element-button" href="https://www.youtube.com/@imetworldwide" target="_blank" rel="noreferrer noopener">View More</a></div>
<!-- /wp:button --></div>
<!-- /wp:buttons --></div>
<!-- /wp:group --></div>
<!-- /wp:group --></div>
<!-- /wp:group --></section>
<!-- /wp:zoctech/alumni-video -->

<!-- wp:zoctech/embassy {"className":"is-style-home is-employers"} -->
<section class="wp-block-zoctech-embassy alignfull zoctech-section section embassy is-style-home is-employers"><!-- wp:group {"className":"zoctech-container","layout":{"type":"default"}} -->
<div class="wp-block-group zoctech-container"><!-- wp:group {"className":"sec-head","layout":{"type":"default"}} -->
<div class="wp-block-group sec-head"><!-- wp:heading {"className":"title"} -->
<h2 class="wp-block-heading title">Our DBA Alumni Lead at Global Powerhouses</h2>
<!-- /wp:heading -->

<!-- wp:paragraph {"className":"sub"} -->
<p class="sub">Graduates of our Doctorate in Business Administration hold leadership positions across Fortune 500 companies, top consulting firms, financial institutions, and technology innovators — driving transformation, shaping strategy, and influencing industries worldwide.</p>
<!-- /wp:paragraph --></div>
<!-- /wp:group -->

<!-- wp:group {"className":"emblem-row","layout":{"type":"default"}} -->
<div class="wp-block-group emblem-row"><!-- wp:image {"sizeSlug":"full","linkDestination":"none","className":"emblem"} -->
<figure class="wp-block-image size-full emblem"><img src="<?php echo esc_url( get_theme_file_uri( 'assets/images/zoctech/home-logo-1.webp' ) ); ?>" alt="Ooredoo logo"/></figure>
<!-- /wp:image -->

<!-- wp:image {"sizeSlug":"full","linkDestination":"none","className":"emblem"} -->
<figure class="wp-block-image size-full emblem"><img src="<?php echo esc_url( get_theme_file_uri( 'assets/images/zoctech/home-logo-2.webp' ) ); ?>" alt="First Abu Dhabi Bank logo"/></figure>
<!-- /wp:image -->

<!-- wp:image {"sizeSlug":"full","linkDestination":"none","className":"emblem"} -->
<figure class="wp-block-image size-full emblem"><img src="<?php echo esc_url( get_theme_file_uri( 'assets/images/zoctech/home-logo-3.webp' ) ); ?>" alt="Cure Medical Centres logo"/></figure>
<!-- /wp:image -->

<!-- wp:image {"sizeSlug":"full","linkDestination":"none","className":"emblem"} -->
<figure class="wp-block-image size-full emblem"><img src="<?php echo esc_url( get_theme_file_uri( 'assets/images/zoctech/home-logo-4.webp' ) ); ?>" alt="Alshaya Group logo"/></figure>
<!-- /wp:image -->

<!-- wp:image {"sizeSlug":"full","linkDestination":"none","className":"emblem"} -->
<figure class="wp-block-image size-full emblem"><img src="<?php echo esc_url( get_theme_file_uri( 'assets/images/zoctech/home-logo-5.webp' ) ); ?>" alt="Nesto logo"/></figure>
<!-- /wp:image -->

<!-- wp:image {"sizeSlug":"full","linkDestination":"none","className":"emblem"} -->
<figure class="wp-block-image size-full emblem"><img src="<?php echo esc_url( get_theme_file_uri( 'assets/images/zoctech/home-logo-6.webp' ) ); ?>" alt="Ceer logo"/></figure>
<!-- /wp:image -->

<!-- wp:image {"sizeSlug":"full","linkDestination":"none","className":"emblem"} -->
<figure class="wp-block-image size-full emblem"><img src="<?php echo esc_url( get_theme_file_uri( 'assets/images/zoctech/home-logo-7.webp' ) ); ?>" alt="Alpha Data logo"/></figure>
<!-- /wp:image -->

<!-- wp:image {"sizeSlug":"full","linkDestination":"none","className":"emblem"} -->
<figure class="wp-block-image size-full emblem"><img src="<?php echo esc_url( get_theme_file_uri( 'assets/images/zoctech/home-logo-8.webp' ) ); ?>" alt="Cognizant logo"/></figure>
<!-- /wp:image -->

<!-- wp:image {"sizeSlug":"full","linkDestination":"none","className":"emblem"} -->
<figure class="wp-block-image size-full emblem"><img src="<?php echo esc_url( get_theme_file_uri( 'assets/images/zoctech/home-logo-9.webp' ) ); ?>" alt="Edelweiss logo"/></figure>
<!-- /wp:image -->

<!-- wp:image {"sizeSlug":"full","linkDestination":"none","className":"emblem"} -->
<figure class="wp-block-image size-full emblem"><img src="<?php echo esc_url( get_theme_file_uri( 'assets/images/zoctech/home-logo-10.webp' ) ); ?>" alt="MAP logo"/></figure>
<!-- /wp:image -->

<!-- wp:image {"sizeSlug":"full","linkDestination":"none","className":"emblem"} -->
<figure class="wp-block-image size-full emblem"><img src="<?php echo esc_url( get_theme_file_uri( 'assets/images/zoctech/home-logo-11.webp' ) ); ?>" alt="AG&amp;P logo"/></figure>
<!-- /wp:image -->

<!-- wp:image {"sizeSlug":"full","linkDestination":"none","className":"emblem"} -->
<figure class="wp-block-image size-full emblem"><img src="<?php echo esc_url( get_theme_file_uri( 'assets/images/zoctech/home-logo-12.webp' ) ); ?>" alt="Dexian logo"/></figure>
<!-- /wp:image --></div>
<!-- /wp:group -->

<!-- wp:group {"className":"emblem-row","layout":{"type":"default"}} -->
<div class="wp-block-group emblem-row"><!-- wp:image {"sizeSlug":"full","linkDestination":"none","className":"emblem"} -->
<figure class="wp-block-image size-full emblem"><img src="<?php echo esc_url( get_theme_file_uri( 'assets/images/zoctech/home-logo-13.webp' ) ); ?>" alt="HP logo"/></figure>
<!-- /wp:image -->

<!-- wp:image {"sizeSlug":"full","linkDestination":"none","className":"emblem"} -->
<figure class="wp-block-image size-full emblem"><img src="<?php echo esc_url( get_theme_file_uri( 'assets/images/zoctech/home-logo-14.webp' ) ); ?>" alt="Katara logo"/></figure>
<!-- /wp:image -->

<!-- wp:image {"sizeSlug":"full","linkDestination":"none","className":"emblem"} -->
<figure class="wp-block-image size-full emblem"><img src="<?php echo esc_url( get_theme_file_uri( 'assets/images/zoctech/home-logo-15.webp' ) ); ?>" alt="Dubai Culture logo"/></figure>
<!-- /wp:image -->

<!-- wp:image {"sizeSlug":"full","linkDestination":"none","className":"emblem"} -->
<figure class="wp-block-image size-full emblem"><img src="<?php echo esc_url( get_theme_file_uri( 'assets/images/zoctech/home-logo-16.webp' ) ); ?>" alt="Western International Group logo"/></figure>
<!-- /wp:image -->

<!-- wp:image {"sizeSlug":"full","linkDestination":"none","className":"emblem"} -->
<figure class="wp-block-image size-full emblem"><img src="<?php echo esc_url( get_theme_file_uri( 'assets/images/zoctech/home-logo-17.webp' ) ); ?>" alt="Adnoc logo"/></figure>
<!-- /wp:image -->

<!-- wp:image {"sizeSlug":"full","linkDestination":"none","className":"emblem"} -->
<figure class="wp-block-image size-full emblem"><img src="<?php echo esc_url( get_theme_file_uri( 'assets/images/zoctech/home-logo-18.webp' ) ); ?>" alt="Global Care logo"/></figure>
<!-- /wp:image -->

<!-- wp:image {"sizeSlug":"full","linkDestination":"none","className":"emblem"} -->
<figure class="wp-block-image size-full emblem"><img src="<?php echo esc_url( get_theme_file_uri( 'assets/images/zoctech/home-logo-19.webp' ) ); ?>" alt="IBM logo"/></figure>
<!-- /wp:image -->

<!-- wp:image {"sizeSlug":"full","linkDestination":"none","className":"emblem"} -->
<figure class="wp-block-image size-full emblem"><img src="<?php echo esc_url( get_theme_file_uri( 'assets/images/zoctech/home-logo-20.webp' ) ); ?>" alt="Ericsson logo"/></figure>
<!-- /wp:image -->

<!-- wp:image {"sizeSlug":"full","linkDestination":"none","className":"emblem"} -->
<figure class="wp-block-image size-full emblem"><img src="<?php echo esc_url( get_theme_file_uri( 'assets/images/zoctech/home-logo-21.webp' ) ); ?>" alt="Deloitte logo"/></figure>
<!-- /wp:image -->

<!-- wp:image {"sizeSlug":"full","linkDestination":"none","className":"emblem"} -->
<figure class="wp-block-image size-full emblem"><img src="<?php echo esc_url( get_theme_file_uri( 'assets/images/zoctech/home-logo-22.webp' ) ); ?>" alt="RIVIAN logo"/></figure>
<!-- /wp:image -->

<!-- wp:image {"sizeSlug":"full","linkDestination":"none","className":"emblem"} -->
<figure class="wp-block-image size-full emblem"><img src="<?php echo esc_url( get_theme_file_uri( 'assets/images/zoctech/home-logo-23.webp' ) ); ?>" alt="ANZ logo"/></figure>
<!-- /wp:image --></div>
<!-- /wp:group --></div>
<!-- /wp:group --></section>
<!-- /wp:zoctech/embassy -->

<!-- wp:zoctech/certificate {"className":"is-style-home"} -->
<section class="wp-block-zoctech-certificate alignfull zoctech-section section cert is-style-home"><!-- wp:group {"className":"zoctech-container cert-wrap","layout":{"type":"default"}} -->
<div class="wp-block-group zoctech-container cert-wrap"><!-- wp:group {"className":"cert-card","layout":{"type":"default"}} -->
<div class="wp-block-group cert-card"><!-- wp:paragraph {"className":"eyebrow-line left"} -->
<p class="eyebrow-line left">Convocation Ceremony</p>
<!-- /wp:paragraph -->
<!-- wp:heading {"className":"title left"} -->
<h2 class="wp-block-heading title left">Doctorate Convocation Ceremony of Zoctech Celebrating Excellence in Professional Development</h2>
<!-- /wp:heading -->

<!-- wp:paragraph {"className":"cert-sub"} -->
<p class="cert-sub">Discover real journeys of transformation from professionals who turned experience into influence. Explore how our Alumni built personal brands, earned global recognition, and unlocked leadership opportunities through research, visibility, and the “Dr.” title.</p>
<!-- /wp:paragraph -->

<!-- wp:buttons -->
<div class="wp-block-buttons"><!-- wp:button {"className":"btn-navy btn-sm"} -->
<div class="wp-block-button btn-navy btn-sm"><a class="wp-block-button__link wp-element-button" href="/convocation-ceremony/">View More</a></div>
<!-- /wp:button --></div>
<!-- /wp:buttons --></div>
<!-- /wp:group -->

<!-- wp:group {"className":"cert-photos","layout":{"type":"default"}} -->
<div class="wp-block-group cert-photos"><!-- wp:image {"sizeSlug":"full","linkDestination":"none","className":"cert-p"} -->
<figure class="wp-block-image size-full cert-p"><img src="<?php echo esc_url( get_theme_file_uri( 'assets/images/zoctech/home-conv-1.webp' ) ); ?>" alt="Doctorate Convocation Ceremony of Zoctech"/></figure>
<!-- /wp:image -->

<!-- wp:image {"sizeSlug":"full","linkDestination":"none","className":"cert-p"} -->
<figure class="wp-block-image size-full cert-p"><img src="<?php echo esc_url( get_theme_file_uri( 'assets/images/zoctech/home-conv-2.webp' ) ); ?>" alt="Doctorate Convocation Ceremony of Zoctech"/></figure>
<!-- /wp:image -->

<!-- wp:image {"sizeSlug":"full","linkDestination":"none","className":"cert-p"} -->
<figure class="wp-block-image size-full cert-p"><img src="<?php echo esc_url( get_theme_file_uri( 'assets/images/zoctech/home-conv-3.webp' ) ); ?>" alt="Doctorate Convocation Ceremony of Zoctech"/></figure>
<!-- /wp:image -->

<!-- wp:image {"sizeSlug":"full","linkDestination":"none","className":"cert-wide"} -->
<figure class="wp-block-image size-full cert-wide"><img src="<?php echo esc_url( get_theme_file_uri( 'assets/images/zoctech/home-convocation.webp' ) ); ?>" alt="Doctorate Convocation Ceremony of Zoctech"/></figure>
<!-- /wp:image --></div>
<!-- /wp:group --></div>
<!-- /wp:group --></section>
<!-- /wp:zoctech/certificate -->

<!-- wp:zoctech/step-cards {"className":"is-style-home is-cases","anchor":"case-studies"} -->
<section class="wp-block-zoctech-step-cards alignfull zoctech-section section step-cards is-style-home is-cases" id="case-studies"><!-- wp:group {"className":"zoctech-container","layout":{"type":"default"}} -->
<div class="wp-block-group zoctech-container"><!-- wp:group {"className":"sec-head","layout":{"type":"default"}} -->
<div class="wp-block-group sec-head"><!-- wp:heading {"className":"title"} -->
<h2 class="wp-block-heading title">Case Studies of Doctorate Alumni</h2>
<!-- /wp:heading --></div>
<!-- /wp:group -->

<!-- wp:group {"className":"step-grid","layout":{"type":"default"}} -->
<div class="wp-block-group step-grid"><!-- wp:group {"className":"step-card","layout":{"type":"default"}} -->
<div class="wp-block-group step-card"><!-- wp:group {"className":"sc-text","layout":{"type":"default"}} -->
<div class="wp-block-group sc-text"><!-- wp:heading {"level":3} -->
<h3 class="wp-block-heading">Dr. Ernesto Rufino Jr.</h3>
<!-- /wp:heading -->

<!-- wp:paragraph -->
<p>Achieving New Heights with the Power of a Doctorate.</p>
<!-- /wp:paragraph -->

<!-- wp:paragraph {"className":"sc-more"} -->
<p class="sc-more"><a href="/success-stories/">Read More</a></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group -->

<!-- wp:image {"sizeSlug":"full","linkDestination":"none","className":"sc-photo"} -->
<figure class="wp-block-image size-full sc-photo"><img src="<?php echo esc_url( get_theme_file_uri( 'assets/images/zoctech/home-case-1.webp' ) ); ?>" alt="Dr. Ernesto Rufino Jr."/></figure>
<!-- /wp:image --></div>
<!-- /wp:group -->

<!-- wp:group {"className":"step-card","layout":{"type":"default"}} -->
<div class="wp-block-group step-card"><!-- wp:group {"className":"sc-text","layout":{"type":"default"}} -->
<div class="wp-block-group sc-text"><!-- wp:heading {"level":3} -->
<h3 class="wp-block-heading">Dr. Christian Senyo Atitsogbu</h3>
<!-- /wp:heading -->

<!-- wp:paragraph -->
<p>Fueled by a Doctorate, Achieving What Once Seemed Impossible.</p>
<!-- /wp:paragraph -->

<!-- wp:paragraph {"className":"sc-more"} -->
<p class="sc-more"><a href="/success-stories/">Read More</a></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group -->

<!-- wp:image {"sizeSlug":"full","linkDestination":"none","className":"sc-photo"} -->
<figure class="wp-block-image size-full sc-photo"><img src="<?php echo esc_url( get_theme_file_uri( 'assets/images/zoctech/home-case-2.webp' ) ); ?>" alt="Dr. Christian Senyo Atitsogbu"/></figure>
<!-- /wp:image --></div>
<!-- /wp:group -->

<!-- wp:group {"className":"step-card","layout":{"type":"default"}} -->
<div class="wp-block-group step-card"><!-- wp:group {"className":"sc-text","layout":{"type":"default"}} -->
<div class="wp-block-group sc-text"><!-- wp:heading {"level":3} -->
<h3 class="wp-block-heading">Dr. Shan Shokanwar</h3>
<!-- /wp:heading -->

<!-- wp:paragraph -->
<p>Achieving New Heights with the Power of a Doctorate.</p>
<!-- /wp:paragraph -->

<!-- wp:paragraph {"className":"sc-more"} -->
<p class="sc-more"><a href="/success-stories/">Read More</a></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group -->

<!-- wp:image {"sizeSlug":"full","linkDestination":"none","className":"sc-photo"} -->
<figure class="wp-block-image size-full sc-photo"><img src="<?php echo esc_url( get_theme_file_uri( 'assets/images/zoctech/home-case-3.webp' ) ); ?>" alt="Dr. Shan Shokanwar"/></figure>
<!-- /wp:image --></div>
<!-- /wp:group -->

<!-- wp:group {"className":"step-card","layout":{"type":"default"}} -->
<div class="wp-block-group step-card"><!-- wp:group {"className":"sc-text","layout":{"type":"default"}} -->
<div class="wp-block-group sc-text"><!-- wp:heading {"level":3} -->
<h3 class="wp-block-heading">Dr. Sona Saha Das</h3>
<!-- /wp:heading -->

<!-- wp:paragraph -->
<p>Achieving New Heights with the Power of a Doctorate.</p>
<!-- /wp:paragraph -->

<!-- wp:paragraph {"className":"sc-more"} -->
<p class="sc-more"><a href="https://imetworldwide.com/wp-content/uploads/2026/02/SONA-Saha-Das-Case-Study_compressed.pdf">Read More</a></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group -->

<!-- wp:image {"sizeSlug":"full","linkDestination":"none","className":"sc-photo"} -->
<figure class="wp-block-image size-full sc-photo"><img src="<?php echo esc_url( get_theme_file_uri( 'assets/images/zoctech/home-case-4.webp' ) ); ?>" alt="Dr. Sona Saha Das"/></figure>
<!-- /wp:image --></div>
<!-- /wp:group --></div>
<!-- /wp:group --></div>
<!-- /wp:group --></section>
<!-- /wp:zoctech/step-cards -->

<!-- wp:zoctech/cta {"className":"is-style-home is-publish"} -->
<section class="wp-block-zoctech-cta alignfull zoctech-section cta-wrap is-style-home is-publish"><!-- wp:group {"className":"zoctech-container","layout":{"type":"default"}} -->
<div class="wp-block-group zoctech-container"><!-- wp:group {"className":"cta","layout":{"type":"default"}} -->
<div class="wp-block-group cta"><!-- wp:image {"sizeSlug":"full","linkDestination":"none","className":"cta-bulb"} -->
<figure class="wp-block-image size-full cta-bulb"><img src="<?php echo esc_url( get_theme_file_uri( 'assets/images/zoctech/home-bulb.webp' ) ); ?>" alt="Light bulb"/></figure>
<!-- /wp:image -->

<!-- wp:group {"className":"cta-text","layout":{"type":"default"}} -->
<div class="wp-block-group cta-text"><!-- wp:heading -->
<h2 class="wp-block-heading">Publish your research paper in International Journals.</h2>
<!-- /wp:heading -->

<!-- wp:paragraph {"className":"cta-sub"} -->
<p class="cta-sub">Get expert guidance to publish your research papers in top international journals.</p>
<!-- /wp:paragraph --></div>
<!-- /wp:group -->

<!-- wp:image {"sizeSlug":"full","linkDestination":"none","className":"cta-photo"} -->
<figure class="wp-block-image size-full cta-photo"><img src="<?php echo esc_url( get_theme_file_uri( 'assets/images/zoctech/home-journals.webp' ) ); ?>" alt="International journals: IEEE, ResearchGate, Elsevier Scopus, Google Scholar, UGC, Web of Science"/></figure>
<!-- /wp:image --></div>
<!-- /wp:group --></div>
<!-- /wp:group --></section>
<!-- /wp:zoctech/cta -->

<!-- wp:zoctech/testimonials {"className":"is-style-home is-stories"} -->
<section class="wp-block-zoctech-testimonials alignfull zoctech-section section testimonials is-style-home is-stories"><!-- wp:group {"className":"zoctech-container testi-head","layout":{"type":"default"}} -->
<div class="wp-block-group zoctech-container testi-head"><!-- wp:paragraph {"className":"eyebrow-line"} -->
<p class="eyebrow-line">Our Programs</p>
<!-- /wp:paragraph -->
<!-- wp:heading {"className":"title"} -->
<h2 class="wp-block-heading title">Our Success Stories</h2>
<!-- /wp:heading -->
<!-- wp:paragraph {"className":"sub"} -->
<p class="sub">Discover real journeys of transformation from professionals who turned experience into influence. Explore how our Alumni built personal brands, earned global recognition, and unlocked leadership opportunities through research, visibility, and the “Dr.” title.</p>
<!-- /wp:paragraph --></div>
<!-- /wp:group -->
<!-- wp:group {"className":"story-grid","layout":{"type":"default"}} -->
<div class="wp-block-group story-grid"><!-- wp:group {"className":"story-card","layout":{"type":"default"}} -->
<div class="wp-block-group story-card"><!-- wp:group {"className":"story-inner","layout":{"type":"default"}} -->
<div class="wp-block-group story-inner"><!-- wp:image {"sizeSlug":"full","linkDestination":"none","className":"story-front"} -->
<figure class="wp-block-image size-full story-front"><img src="<?php echo esc_url( get_theme_file_uri( 'assets/images/zoctech/home-success-1.jpg' ) ); ?>" alt="Dr. Shibin Chulliparambil"/></figure>
<!-- /wp:image -->
<!-- wp:group {"className":"story-back","layout":{"type":"default"}} -->
<div class="wp-block-group story-back"><!-- wp:paragraph {"className":"story-quote"} -->
<p class="story-quote">The Doctorate at Zoctech empowered me to lead with clarity, speak with impact, and influence with purpose.</p>
<!-- /wp:paragraph -->
<!-- wp:group {"className":"story-foot","layout":{"type":"default"}} -->
<div class="wp-block-group story-foot"><!-- wp:paragraph {"className":"story-name"} -->
<p class="story-name">Dr. Shibin Chulliparambil</p>
<!-- /wp:paragraph -->
<!-- wp:group {"className":"story-links","layout":{"type":"default"}} -->
<div class="wp-block-group story-links"><!-- wp:paragraph {"className":"story-linkedin"} -->
<p class="story-linkedin"><a href="https://www.linkedin.com/" target="_blank" rel="noreferrer noopener">LinkedIn</a></p>
<!-- /wp:paragraph -->
<!-- wp:paragraph {"className":"story-more"} -->
<p class="story-more"><a href="/success-stories/">Read More</a></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group --></div>
<!-- /wp:group --></div>
<!-- /wp:group --></div>
<!-- /wp:group --></div>
<!-- /wp:group -->
<!-- wp:group {"className":"story-card","layout":{"type":"default"}} -->
<div class="wp-block-group story-card"><!-- wp:group {"className":"story-inner","layout":{"type":"default"}} -->
<div class="wp-block-group story-inner"><!-- wp:image {"sizeSlug":"full","linkDestination":"none","className":"story-front"} -->
<figure class="wp-block-image size-full story-front"><img src="<?php echo esc_url( get_theme_file_uri( 'assets/images/zoctech/home-success-2.jpg' ) ); ?>" alt="Dr. Abhishek Mathur"/></figure>
<!-- /wp:image -->
<!-- wp:group {"className":"story-back","layout":{"type":"default"}} -->
<div class="wp-block-group story-back"><!-- wp:paragraph {"className":"story-quote"} -->
<p class="story-quote">Doctorate journey with Zoctech was a catalyst for my leadership growth, transforming me into a stronger leader, speaker, and influencer.</p>
<!-- /wp:paragraph -->
<!-- wp:group {"className":"story-foot","layout":{"type":"default"}} -->
<div class="wp-block-group story-foot"><!-- wp:paragraph {"className":"story-name"} -->
<p class="story-name">Dr. Abhishek Mathur</p>
<!-- /wp:paragraph -->
<!-- wp:group {"className":"story-links","layout":{"type":"default"}} -->
<div class="wp-block-group story-links"><!-- wp:paragraph {"className":"story-linkedin"} -->
<p class="story-linkedin"><a href="https://www.linkedin.com/" target="_blank" rel="noreferrer noopener">LinkedIn</a></p>
<!-- /wp:paragraph -->
<!-- wp:paragraph {"className":"story-more"} -->
<p class="story-more"><a href="/success-stories/">Read More</a></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group --></div>
<!-- /wp:group --></div>
<!-- /wp:group --></div>
<!-- /wp:group --></div>
<!-- /wp:group -->
<!-- wp:group {"className":"story-card","layout":{"type":"default"}} -->
<div class="wp-block-group story-card"><!-- wp:group {"className":"story-inner","layout":{"type":"default"}} -->
<div class="wp-block-group story-inner"><!-- wp:image {"sizeSlug":"full","linkDestination":"none","className":"story-front"} -->
<figure class="wp-block-image size-full story-front"><img src="<?php echo esc_url( get_theme_file_uri( 'assets/images/zoctech/home-success-3.jpg' ) ); ?>" alt="Dr. Shijin Prasad"/></figure>
<!-- /wp:image -->
<!-- wp:group {"className":"story-back","layout":{"type":"default"}} -->
<div class="wp-block-group story-back"><!-- wp:paragraph {"className":"story-quote"} -->
<p class="story-quote">My Doctorate journey at Zoctech was transformational, shaping me into a tech leader whose voice and influence create lasting value.</p>
<!-- /wp:paragraph -->
<!-- wp:group {"className":"story-foot","layout":{"type":"default"}} -->
<div class="wp-block-group story-foot"><!-- wp:paragraph {"className":"story-name"} -->
<p class="story-name">Dr. Shijin Prasad</p>
<!-- /wp:paragraph -->
<!-- wp:group {"className":"story-links","layout":{"type":"default"}} -->
<div class="wp-block-group story-links"><!-- wp:paragraph {"className":"story-linkedin"} -->
<p class="story-linkedin"><a href="https://www.linkedin.com/in/shijinprasad/" target="_blank" rel="noreferrer noopener">LinkedIn</a></p>
<!-- /wp:paragraph -->
<!-- wp:paragraph {"className":"story-more"} -->
<p class="story-more"><a href="/success-stories/">Read More</a></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group --></div>
<!-- /wp:group --></div>
<!-- /wp:group --></div>
<!-- /wp:group --></div>
<!-- /wp:group -->
<!-- wp:group {"className":"story-card","layout":{"type":"default"}} -->
<div class="wp-block-group story-card"><!-- wp:group {"className":"story-inner","layout":{"type":"default"}} -->
<div class="wp-block-group story-inner"><!-- wp:image {"sizeSlug":"full","linkDestination":"none","className":"story-front"} -->
<figure class="wp-block-image size-full story-front"><img src="<?php echo esc_url( get_theme_file_uri( 'assets/images/zoctech/home-success-4.jpg' ) ); ?>" alt="Dr. Sona Saha Das"/></figure>
<!-- /wp:image -->
<!-- wp:group {"className":"story-back","layout":{"type":"default"}} -->
<div class="wp-block-group story-back"><!-- wp:paragraph {"className":"story-quote"} -->
<p class="story-quote">Achieving New Heights with the Power of a Doctorate.</p>
<!-- /wp:paragraph -->
<!-- wp:group {"className":"story-foot","layout":{"type":"default"}} -->
<div class="wp-block-group story-foot"><!-- wp:paragraph {"className":"story-name"} -->
<p class="story-name">Dr. Sona Saha Das</p>
<!-- /wp:paragraph -->
<!-- wp:group {"className":"story-links","layout":{"type":"default"}} -->
<div class="wp-block-group story-links"><!-- wp:paragraph {"className":"story-more"} -->
<p class="story-more"><a href="https://imetworldwide.com/wp-content/uploads/2026/02/SONA-Saha-Das-Case-Study_compressed.pdf">Read More</a></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group --></div>
<!-- /wp:group --></div>
<!-- /wp:group --></div>
<!-- /wp:group --></div>
<!-- /wp:group --></div>
<!-- /wp:group --></section>
<!-- /wp:zoctech/testimonials -->

<?php echo Zoctech\Theme\Modules\Patterns\SyncedSections::block( 'offices-map' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- block comment built from an ID or a fixed slug. ?>

<?php echo Zoctech\Theme\Modules\Patterns\SyncedSections::block( 'clients-testimonials' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- block comment built from an ID or a fixed slug. ?>
<!-- wp:zoctech/cta {"align":"full"} -->
<section class="wp-block-zoctech-cta alignfull zoctech-section cta-wrap"><!-- wp:group {"className":"zoctech-container","layout":{"type":"default"}} -->
<div class="wp-block-group zoctech-container"><!-- wp:group {"className":"cta","layout":{"type":"default"}} -->
<div class="wp-block-group cta"><!-- wp:group {"className":"cta-text","layout":{"type":"default"}} -->
<div class="wp-block-group cta-text"><!-- wp:heading -->
<h2 class="wp-block-heading">Step into your next chapter<br>as a <strong>Tech Advisor, CxO, or<br>Boardroom Leader.</strong></h2>
<!-- /wp:heading -->
<!-- wp:paragraph {"className":"cta-sub"} -->
<p class="cta-sub">Discover how the program transformed their careers and enhanced their leadership journey. Gain valuable insights from professionals who have walked the same path.</p>
<!-- /wp:paragraph --></div>
<!-- /wp:group -->
<!-- wp:image {"sizeSlug":"full","linkDestination":"none","className":"cta-photo"} -->
<figure class="wp-block-image size-full cta-photo"><img src="<?php echo esc_url( get_theme_file_uri( 'assets/images/zoctech/cta-graduates.jpg' ) ); ?>" alt="Zoctech DBA graduates at convocation"/></figure>
<!-- /wp:image --></div>
<!-- /wp:group --></div>
<!-- /wp:group --></section>
<!-- /wp:zoctech/cta -->
