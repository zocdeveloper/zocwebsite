<?php
/**
 * Title: ZOC Category: Cybersecurity
 * Slug: zoctech/zoc-category-cybersecurity
 * Description: The Cybersecurity category page: a photo hero, course cards with level, training, exam and entry facts, an introduction with prerequisites, the Market Insights panels, a corporate strip, three blog cards and the FAQs. Every text is a normal block.
 * Categories: zoctech-pages
 * Keywords: zoc, page, category, courses, cybersecurity, cisa
 * Block Types: core/post-content
 * Viewport Width: 1440
 *
 * @package Zoctech\Theme
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}
?>
<!-- wp:group {"align":"full","className":"zoc-lp zoc-cat","layout":{"type":"default"}} -->
<div class="wp-block-group alignfull zoc-lp zoc-cat"><!-- wp:group {"tagName":"section","className":"zoc-cat__hero","layout":{"type":"default"}} -->
<section class="wp-block-group zoc-cat__hero"><!-- wp:image {"sizeSlug":"full","className":"zoc-cat__bg"} -->
<figure class="wp-block-image size-full zoc-cat__bg"><img src="<?php echo esc_url( get_theme_file_uri( 'assets/images/zoc/pages/hero-cybersecurity.webp' ) ); ?>" alt="<?php esc_attr_e( 'Smiling professional woman in a grey suit working at her desk with a laptop', 'zoctech' ); ?>"/></figure>
<!-- /wp:image -->

<!-- wp:group {"className":"zoc-lp__wrap","layout":{"type":"default"}} -->
<div class="wp-block-group zoc-lp__wrap"><!-- wp:group {"className":"zoc-cat__copy","layout":{"type":"default"}} -->
<div class="wp-block-group zoc-cat__copy"><!-- wp:paragraph {"className":"zoc-lp__eyebrow"} -->
<p class="zoc-lp__eyebrow"><?php esc_html_e( 'Cybersecurity', 'zoctech' ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:heading {"level":1} -->
<h1 class="wp-block-heading"><?php esc_html_e( 'Online Cybersecurity Training & Certification Courses', 'zoctech' ); ?></h1>
<!-- /wp:heading -->

<!-- wp:paragraph {"className":"zoc-lp__lead"} -->
<p class="zoc-lp__lead"><?php esc_html_e( 'Cybersecurity training teaches you to protect systems, manage risk and respond to attacks, and prepares you for a recognized certification. Zoc Learnings offers live online cybersecurity courses in CISA, CISM, CEH, CRISC and ISO 27001, so beginners and experienced professionals in the USA and Canada can find the right fit.', 'zoctech' ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:list {"className":"zoc-lp__ticks"} -->
<ul class="wp-block-list zoc-lp__ticks"><!-- wp:list-item -->
<li><?php esc_html_e( 'Five certification courses covering audit, risk, leadership and ethical hacking', 'zoctech' ); ?></li>
<!-- /wp:list-item -->

<!-- wp:list-item -->
<li><?php esc_html_e( 'Live, instructor-led classes that fit around a full-time job', 'zoctech' ); ?></li>
<!-- /wp:list-item -->

<!-- wp:list-item -->
<li><?php esc_html_e( 'Training and exam fee included together in one course price', 'zoctech' ); ?></li>
<!-- /wp:list-item --></ul>
<!-- /wp:list -->

<!-- wp:buttons {"className":"zoc-lp__btns"} -->
<div class="wp-block-buttons zoc-lp__btns"><!-- wp:button {"className":"btn-icon-arrow"} -->
<div class="wp-block-button btn-icon-arrow"><a class="wp-block-button__link wp-element-button" href="<?php echo esc_url( home_url( '/contact-us/' ) ); ?>"><?php esc_html_e( 'Speak to Advisor', 'zoctech' ); ?></a></div>
<!-- /wp:button -->

<!-- wp:button {"className":"btn-no-icon is-ghost"} -->
<div class="wp-block-button btn-no-icon is-ghost"><a class="wp-block-button__link wp-element-button" href="#zoc-courses"><?php esc_html_e( 'Compare Courses', 'zoctech' ); ?></a></div>
<!-- /wp:button --></div>
<!-- /wp:buttons --></div>
<!-- /wp:group --></div>
<!-- /wp:group --></section>
<!-- /wp:group -->

<!-- wp:group {"tagName":"section","anchor":"zoc-courses","className":"zoc-cat__courses","layout":{"type":"default"}} -->
<section id="zoc-courses" class="wp-block-group zoc-cat__courses"><!-- wp:group {"className":"zoc-lp__wrap","layout":{"type":"default"}} -->
<div class="wp-block-group zoc-lp__wrap"><!-- wp:paragraph {"className":"zoc-lp__eyebrow"} -->
<p class="zoc-lp__eyebrow"><?php esc_html_e( 'Our Courses', 'zoctech' ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:heading -->
<h2 class="wp-block-heading"><?php esc_html_e( 'Explore Our Cybersecurity Courses', 'zoctech' ); ?></h2>
<!-- /wp:heading -->

<!-- wp:paragraph {"className":"zoc-lp__sub"} -->
<p class="zoc-lp__sub"><?php esc_html_e( 'Compare the level, class hours, exam and entry rules, then open the course that matches where you are today.', 'zoctech' ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:group {"className":"zoc-cat__cards","layout":{"type":"default"}} -->
<div class="wp-block-group zoc-cat__cards"><!-- wp:group {"className":"zoc-cat__card","layout":{"type":"default"}} -->
<div class="wp-block-group zoc-cat__card"><!-- wp:group {"className":"zoc-cat__card-top","layout":{"type":"default"}} -->
<div class="wp-block-group zoc-cat__card-top"><!-- wp:heading {"level":3} -->
<h3 class="wp-block-heading"><?php esc_html_e( 'CISA Certification', 'zoctech' ); ?></h3>
<!-- /wp:heading -->

<!-- wp:paragraph {"className":"zoc-cat__level is-experienced"} -->
<p class="zoc-cat__level is-experienced"><?php esc_html_e( 'Experienced', 'zoctech' ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group -->

<!-- wp:paragraph {"className":"zoc-cat__card-text"} -->
<p class="zoc-cat__card-text"><?php esc_html_e( 'For IT auditors and control specialists who check whether systems, data and processes are properly protected.', 'zoctech' ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:list {"className":"zoc-cat__facts"} -->
<ul class="wp-block-list zoc-cat__facts"><!-- wp:list-item -->
<li><?php echo wp_kses_post( __( '<strong>Training</strong> 32 hours, live online', 'zoctech' ) ); ?></li>
<!-- /wp:list-item -->

<!-- wp:list-item -->
<li><?php echo wp_kses_post( __( '<strong>Exam</strong> 150 questions, 4 hours', 'zoctech' ) ); ?></li>
<!-- /wp:list-item -->

<!-- wp:list-item -->
<li><?php echo wp_kses_post( __( '<strong>You need</strong> 5 years in IT audit, control or security', 'zoctech' ) ); ?></li>
<!-- /wp:list-item --></ul>
<!-- /wp:list -->

<!-- wp:buttons {"className":"zoc-lp__btns"} -->
<div class="wp-block-buttons zoc-lp__btns"><!-- wp:button {"className":"btn-icon-arrow"} -->
<div class="wp-block-button btn-icon-arrow"><a class="wp-block-button__link wp-element-button" href="<?php echo esc_url( home_url( '/contact-us/' ) ); ?>"><?php esc_html_e( 'Explore Course', 'zoctech' ); ?></a></div>
<!-- /wp:button --></div>
<!-- /wp:buttons --></div>
<!-- /wp:group -->

<!-- wp:group {"className":"zoc-cat__card","layout":{"type":"default"}} -->
<div class="wp-block-group zoc-cat__card"><!-- wp:group {"className":"zoc-cat__card-top","layout":{"type":"default"}} -->
<div class="wp-block-group zoc-cat__card-top"><!-- wp:heading {"level":3} -->
<h3 class="wp-block-heading"><?php esc_html_e( 'CISM Certification', 'zoctech' ); ?></h3>
<!-- /wp:heading -->

<!-- wp:paragraph {"className":"zoc-cat__level is-experienced"} -->
<p class="zoc-cat__level is-experienced"><?php esc_html_e( 'Experienced', 'zoctech' ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group -->

<!-- wp:paragraph {"className":"zoc-cat__card-text"} -->
<p class="zoc-cat__card-text"><?php esc_html_e( 'Move from hands-on security into leading it: governance, risk, security programs and incident response.', 'zoctech' ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:list {"className":"zoc-cat__facts"} -->
<ul class="wp-block-list zoc-cat__facts"><!-- wp:list-item -->
<li><?php echo wp_kses_post( __( '<strong>Training</strong> 32 hours, live online', 'zoctech' ) ); ?></li>
<!-- /wp:list-item -->

<!-- wp:list-item -->
<li><?php echo wp_kses_post( __( '<strong>Exam</strong> 150 questions, 4 hours', 'zoctech' ) ); ?></li>
<!-- /wp:list-item -->

<!-- wp:list-item -->
<li><?php echo wp_kses_post( __( '<strong>You need</strong> 5 years in information security management', 'zoctech' ) ); ?></li>
<!-- /wp:list-item --></ul>
<!-- /wp:list -->

<!-- wp:buttons {"className":"zoc-lp__btns"} -->
<div class="wp-block-buttons zoc-lp__btns"><!-- wp:button {"className":"btn-icon-arrow"} -->
<div class="wp-block-button btn-icon-arrow"><a class="wp-block-button__link wp-element-button" href="<?php echo esc_url( home_url( '/contact-us/' ) ); ?>"><?php esc_html_e( 'Explore Course', 'zoctech' ); ?></a></div>
<!-- /wp:button --></div>
<!-- /wp:buttons --></div>
<!-- /wp:group -->

<!-- wp:group {"className":"zoc-cat__card","layout":{"type":"default"}} -->
<div class="wp-block-group zoc-cat__card"><!-- wp:group {"className":"zoc-cat__card-top","layout":{"type":"default"}} -->
<div class="wp-block-group zoc-cat__card-top"><!-- wp:heading {"level":3} -->
<h3 class="wp-block-heading"><?php esc_html_e( 'CEH Certification', 'zoctech' ); ?></h3>
<!-- /wp:heading -->

<!-- wp:paragraph {"className":"zoc-cat__level is-intermediate"} -->
<p class="zoc-cat__level is-intermediate"><?php esc_html_e( 'Intermediate', 'zoctech' ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group -->

<!-- wp:paragraph {"className":"zoc-cat__card-text"} -->
<p class="zoc-cat__card-text"><?php esc_html_e( 'Learn how attackers think and work, then use the same methods legally to find and fix weak spots.', 'zoctech' ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:list {"className":"zoc-cat__facts"} -->
<ul class="wp-block-list zoc-cat__facts"><!-- wp:list-item -->
<li><?php echo wp_kses_post( __( '<strong>Training</strong> 40 hours, live online', 'zoctech' ) ); ?></li>
<!-- /wp:list-item -->

<!-- wp:list-item -->
<li><?php echo wp_kses_post( __( '<strong>Exam</strong> 125 questions, 4 hours', 'zoctech' ) ); ?></li>
<!-- /wp:list-item -->

<!-- wp:list-item -->
<li><?php echo wp_kses_post( __( '<strong>You need</strong> Official training or 2 years in IT security', 'zoctech' ) ); ?></li>
<!-- /wp:list-item --></ul>
<!-- /wp:list -->

<!-- wp:buttons {"className":"zoc-lp__btns"} -->
<div class="wp-block-buttons zoc-lp__btns"><!-- wp:button {"className":"btn-icon-arrow"} -->
<div class="wp-block-button btn-icon-arrow"><a class="wp-block-button__link wp-element-button" href="<?php echo esc_url( home_url( '/contact-us/' ) ); ?>"><?php esc_html_e( 'Explore Course', 'zoctech' ); ?></a></div>
<!-- /wp:button --></div>
<!-- /wp:buttons --></div>
<!-- /wp:group -->

<!-- wp:group {"className":"zoc-cat__card","layout":{"type":"default"}} -->
<div class="wp-block-group zoc-cat__card"><!-- wp:group {"className":"zoc-cat__card-top","layout":{"type":"default"}} -->
<div class="wp-block-group zoc-cat__card-top"><!-- wp:heading {"level":3} -->
<h3 class="wp-block-heading"><?php esc_html_e( 'CRISC Certification', 'zoctech' ); ?></h3>
<!-- /wp:heading -->

<!-- wp:paragraph {"className":"zoc-cat__level is-experienced"} -->
<p class="zoc-cat__level is-experienced"><?php esc_html_e( 'Experienced', 'zoctech' ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group -->

<!-- wp:paragraph {"className":"zoc-cat__card-text"} -->
<p class="zoc-cat__card-text"><?php esc_html_e( 'Learn to identify IT risks, judge their business impact and choose controls that keep them in check.', 'zoctech' ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:list {"className":"zoc-cat__facts"} -->
<ul class="wp-block-list zoc-cat__facts"><!-- wp:list-item -->
<li><?php echo wp_kses_post( __( '<strong>Training</strong> 24 hours, live online', 'zoctech' ) ); ?></li>
<!-- /wp:list-item -->

<!-- wp:list-item -->
<li><?php echo wp_kses_post( __( '<strong>Exam</strong> 150 questions, 4 hours', 'zoctech' ) ); ?></li>
<!-- /wp:list-item -->

<!-- wp:list-item -->
<li><?php echo wp_kses_post( __( '<strong>You need</strong> 3 years in IT risk and control', 'zoctech' ) ); ?></li>
<!-- /wp:list-item --></ul>
<!-- /wp:list -->

<!-- wp:buttons {"className":"zoc-lp__btns"} -->
<div class="wp-block-buttons zoc-lp__btns"><!-- wp:button {"className":"btn-icon-arrow"} -->
<div class="wp-block-button btn-icon-arrow"><a class="wp-block-button__link wp-element-button" href="<?php echo esc_url( home_url( '/contact-us/' ) ); ?>"><?php esc_html_e( 'Explore Course', 'zoctech' ); ?></a></div>
<!-- /wp:button --></div>
<!-- /wp:buttons --></div>
<!-- /wp:group -->

<!-- wp:group {"className":"zoc-cat__card","layout":{"type":"default"}} -->
<div class="wp-block-group zoc-cat__card"><!-- wp:group {"className":"zoc-cat__card-top","layout":{"type":"default"}} -->
<div class="wp-block-group zoc-cat__card-top"><!-- wp:heading {"level":3} -->
<h3 class="wp-block-heading"><?php esc_html_e( 'ISO 27001 Certification', 'zoctech' ); ?></h3>
<!-- /wp:heading -->

<!-- wp:paragraph {"className":"zoc-cat__level is-beginner"} -->
<p class="zoc-cat__level is-beginner"><?php esc_html_e( 'Beginner', 'zoctech' ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group -->

<!-- wp:paragraph {"className":"zoc-cat__card-text"} -->
<p class="zoc-cat__card-text"><?php esc_html_e( 'Understand the global standard for managing information security, then build or audit a system based on it.', 'zoctech' ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:list {"className":"zoc-cat__facts"} -->
<ul class="wp-block-list zoc-cat__facts"><!-- wp:list-item -->
<li><?php echo wp_kses_post( __( '<strong>Training</strong> 2 to 5 days, by level', 'zoctech' ) ); ?></li>
<!-- /wp:list-item -->

<!-- wp:list-item -->
<li><?php echo wp_kses_post( __( '<strong>Exam</strong> Multiple choice, 1 to 3 hours by level', 'zoctech' ) ); ?></li>
<!-- /wp:list-item -->

<!-- wp:list-item -->
<li><?php echo wp_kses_post( __( '<strong>You need</strong> No experience at Foundation level', 'zoctech' ) ); ?></li>
<!-- /wp:list-item --></ul>
<!-- /wp:list -->

<!-- wp:buttons {"className":"zoc-lp__btns"} -->
<div class="wp-block-buttons zoc-lp__btns"><!-- wp:button {"className":"btn-icon-arrow"} -->
<div class="wp-block-button btn-icon-arrow"><a class="wp-block-button__link wp-element-button" href="<?php echo esc_url( home_url( '/contact-us/' ) ); ?>"><?php esc_html_e( 'Explore Course', 'zoctech' ); ?></a></div>
<!-- /wp:button --></div>
<!-- /wp:buttons --></div>
<!-- /wp:group -->

<!-- wp:group {"className":"zoc-cat__card is-help","layout":{"type":"default"}} -->
<div class="wp-block-group zoc-cat__card is-help"><!-- wp:heading {"level":3} -->
<h3 class="wp-block-heading"><?php esc_html_e( 'Not Sure Which Course Fits?', 'zoctech' ); ?></h3>
<!-- /wp:heading -->

<!-- wp:paragraph {"className":"zoc-cat__card-text"} -->
<p class="zoc-cat__card-text"><?php esc_html_e( 'Tell us about your role and experience, and an advisor will help you choose.', 'zoctech' ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:list {"className":"zoc-cat__help"} -->
<ul class="wp-block-list zoc-cat__help"><!-- wp:list-item -->
<li><?php esc_html_e( 'Audit and compliance: CISA or ISO 27001', 'zoctech' ); ?></li>
<!-- /wp:list-item -->

<!-- wp:list-item -->
<li><?php esc_html_e( 'Leadership and risk: CISM or CRISC', 'zoctech' ); ?></li>
<!-- /wp:list-item -->

<!-- wp:list-item -->
<li><?php esc_html_e( 'Hands-on security: CEH', 'zoctech' ); ?></li>
<!-- /wp:list-item --></ul>
<!-- /wp:list -->

<!-- wp:buttons {"className":"zoc-lp__btns"} -->
<div class="wp-block-buttons zoc-lp__btns"><!-- wp:button {"className":"btn-icon-arrow is-light"} -->
<div class="wp-block-button btn-icon-arrow is-light"><a class="wp-block-button__link wp-element-button" href="<?php echo esc_url( home_url( '/contact-us/' ) ); ?>"><?php esc_html_e( 'Talk to Advisor', 'zoctech' ); ?></a></div>
<!-- /wp:button --></div>
<!-- /wp:buttons --></div>
<!-- /wp:group --></div>
<!-- /wp:group --></div>
<!-- /wp:group --></section>
<!-- /wp:group -->

<!-- wp:group {"tagName":"section","className":"zoc-cat__about","layout":{"type":"default"}} -->
<section class="wp-block-group zoc-cat__about"><!-- wp:group {"className":"zoc-lp__wrap","layout":{"type":"default"}} -->
<div class="wp-block-group zoc-lp__wrap"><!-- wp:paragraph {"className":"zoc-lp__eyebrow"} -->
<p class="zoc-lp__eyebrow"><?php esc_html_e( 'About the Training', 'zoctech' ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:heading -->
<h2 class="wp-block-heading"><?php esc_html_e( 'What Is Cybersecurity Training?', 'zoctech' ); ?></h2>
<!-- /wp:heading -->

<!-- wp:group {"className":"zoc-cat__text","layout":{"type":"default"}} -->
<div class="wp-block-group zoc-cat__text"><!-- wp:paragraph -->
<p><?php esc_html_e( 'Cybersecurity training is structured learning that shows you how to keep systems, networks and information safe. It covers how attacks happen, how to spot weak points, which controls reduce risk and what to do when something goes wrong. It also covers the business side, such as security policies, audits and legal duties.', 'zoctech' ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:paragraph -->
<p><?php esc_html_e( 'Courses follow recognized credentials such as CISA, CISM, CEH, CRISC and ISO 27001, so the skills carry over to banking, healthcare, government and technology. The training suits IT support staff, network engineers, auditors, risk teams and managers. Beginners can start with ISO 27001 Foundation, while experienced professionals can prepare for CISA, CISM or CRISC.', 'zoctech' ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group -->

<!-- wp:group {"className":"zoc-cat__pre","layout":{"type":"default"}} -->
<div class="wp-block-group zoc-cat__pre"><!-- wp:group {"className":"zoc-cat__pre-list","layout":{"type":"default"}} -->
<div class="wp-block-group zoc-cat__pre-list"><!-- wp:heading {"level":3} -->
<h3 class="wp-block-heading"><?php esc_html_e( 'Prerequisites', 'zoctech' ); ?></h3>
<!-- /wp:heading -->

<!-- wp:list {"className":"zoc-cat__checks"} -->
<ul class="wp-block-list zoc-cat__checks"><!-- wp:list-item -->
<li><?php esc_html_e( 'Basic understanding of computers, networks and IT systems', 'zoctech' ); ?></li>
<!-- /wp:list-item -->

<!-- wp:list-item -->
<li><?php esc_html_e( 'No earlier certification needed for any course listed here', 'zoctech' ); ?></li>
<!-- /wp:list-item -->

<!-- wp:list-item -->
<li><?php esc_html_e( 'Official training or 2 years in IT security to sit the CEH exam', 'zoctech' ); ?></li>
<!-- /wp:list-item -->

<!-- wp:list-item -->
<li><?php esc_html_e( '3 years of related work to be certified in CRISC, 5 for CISA and CISM', 'zoctech' ); ?></li>
<!-- /wp:list-item --></ul>
<!-- /wp:list --></div>
<!-- /wp:group -->

<!-- wp:group {"className":"zoc-cat__side","layout":{"type":"default"}} -->
<div class="wp-block-group zoc-cat__side"><!-- wp:group {"className":"zoc-cat__gov","layout":{"type":"default"}} -->
<div class="wp-block-group zoc-cat__gov"><!-- wp:paragraph -->
<p><?php echo wp_kses_post( __( '<strong>Governing Body</strong><br>For CISA, CISM and CRISC', 'zoctech' ) ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:image {"sizeSlug":"full"} -->
<figure class="wp-block-image size-full"><img src="<?php echo esc_url( get_theme_file_uri( 'assets/images/zoc/pages/logo-isaca.webp' ) ); ?>" alt="<?php esc_attr_e( 'ISACA', 'zoctech' ); ?>"/></figure>
<!-- /wp:image --></div>
<!-- /wp:group -->

<!-- wp:buttons {"className":"zoc-lp__btns"} -->
<div class="wp-block-buttons zoc-lp__btns"><!-- wp:button {"className":"btn-icon-chat"} -->
<div class="wp-block-button btn-icon-chat"><a class="wp-block-button__link wp-element-button" href="<?php echo esc_url( home_url( '/contact-us/' ) ); ?>"><?php esc_html_e( 'Talk to Advisor', 'zoctech' ); ?></a></div>
<!-- /wp:button --></div>
<!-- /wp:buttons --></div>
<!-- /wp:group --></div>
<!-- /wp:group --></div>
<!-- /wp:group --></section>
<!-- /wp:group -->

<!-- wp:group {"tagName":"section","anchor":"market-insights","className":"zoc-page zoc-snap zoc-snap--blocks is-cyber","layout":{"type":"default"}} -->
<section id="market-insights" class="wp-block-group zoc-page zoc-snap zoc-snap--blocks is-cyber"><!-- wp:group {"className":"zoc-snap__card","layout":{"type":"default"}} -->
<div class="wp-block-group zoc-snap__card"><!-- wp:paragraph {"className":"zoc-eyebrow zoc-center"} -->
<p class="zoc-eyebrow zoc-center"><?php esc_html_e( 'Market Insights', 'zoctech' ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:heading {"className":"zoc-h2 zoc-center"} -->
<h2 class="wp-block-heading zoc-h2 zoc-center"><?php esc_html_e( 'Cybersecurity Career Impact Snapshot', 'zoctech' ); ?></h2>
<!-- /wp:heading -->

<!-- wp:paragraph {"className":"zoc-sub zoc-center"} -->
<p class="zoc-sub zoc-center"><?php esc_html_e( 'Strengthen Your Career with Our Cybersecurity Courses', 'zoctech' ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:group {"className":"zoc-snap__row zoc-snap__row--top","layout":{"type":"default"}} -->
<div class="wp-block-group zoc-snap__row zoc-snap__row--top"><!-- wp:group {"className":"zoc-snap__panel zoc-snap__demand","layout":{"type":"default"}} -->
<div class="wp-block-group zoc-snap__panel zoc-snap__demand"><!-- wp:group {"className":"zoc-snap__donut","layout":{"type":"default"}} -->
<div class="wp-block-group zoc-snap__donut"><!-- wp:group {"className":"zoc-snap__donut-in","layout":{"type":"default"}} -->
<div class="wp-block-group zoc-snap__donut-in"><!-- wp:paragraph -->
<p><?php echo wp_kses_post( __( '<strong>22%</strong> in IT Services', 'zoctech' ) ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group --></div>
<!-- /wp:group -->

<!-- wp:group {"className":"zoc-snap__demand-body","layout":{"type":"default"}} -->
<div class="wp-block-group zoc-snap__demand-body"><!-- wp:heading {"level":3,"className":"zoc-snap__head"} -->
<h3 class="wp-block-heading zoc-snap__head"><?php esc_html_e( 'Where US Security Analysts Work', 'zoctech' ); ?></h3>
<!-- /wp:heading -->

<!-- wp:list {"className":"zoc-snap__legend"} -->
<ul class="wp-block-list zoc-snap__legend"><!-- wp:list-item -->
<li><?php echo wp_kses_post( __( 'IT Services <strong>22%</strong>', 'zoctech' ) ); ?></li>
<!-- /wp:list-item -->

<!-- wp:list-item -->
<li><?php echo wp_kses_post( __( 'Finance &amp; Insurance <strong>17%</strong>', 'zoctech' ) ); ?></li>
<!-- /wp:list-item -->

<!-- wp:list-item -->
<li><?php echo wp_kses_post( __( 'Company Head Offices <strong>9%</strong>', 'zoctech' ) ); ?></li>
<!-- /wp:list-item -->

<!-- wp:list-item -->
<li><?php echo wp_kses_post( __( 'Information &amp; Media <strong>9%</strong>', 'zoctech' ) ); ?></li>
<!-- /wp:list-item -->

<!-- wp:list-item -->
<li><?php echo wp_kses_post( __( 'Consulting <strong>6%</strong>', 'zoctech' ) ); ?></li>
<!-- /wp:list-item -->

<!-- wp:list-item -->
<li><?php echo wp_kses_post( __( 'All Other Industries <strong>37%</strong>', 'zoctech' ) ); ?></li>
<!-- /wp:list-item --></ul>
<!-- /wp:list --></div>
<!-- /wp:group --></div>
<!-- /wp:group -->

<!-- wp:group {"className":"zoc-snap__panel zoc-snap__salary","layout":{"type":"default"}} -->
<div class="wp-block-group zoc-snap__panel zoc-snap__salary"><!-- wp:heading {"level":3,"className":"zoc-snap__head"} -->
<h3 class="wp-block-heading zoc-snap__head"><?php esc_html_e( 'Median US Pay by Role', 'zoctech' ); ?></h3>
<!-- /wp:heading -->

<!-- wp:list {"className":"zoc-snap__bars"} -->
<ul class="wp-block-list zoc-snap__bars"><!-- wp:list-item -->
<li><?php echo wp_kses_post( __( '<strong>$62.9K</strong> IT Support', 'zoctech' ) ); ?></li>
<!-- /wp:list-item -->

<!-- wp:list-item -->
<li><?php echo wp_kses_post( __( '<strong>$129.2K</strong> Security Analyst', 'zoctech' ) ); ?></li>
<!-- /wp:list-item -->

<!-- wp:list-item {"className":"is-top"} -->
<li class="is-top"><?php echo wp_kses_post( __( '<strong>$175.1K</strong> IT Manager', 'zoctech' ) ); ?></li>
<!-- /wp:list-item --></ul>
<!-- /wp:list --></div>
<!-- /wp:group --></div>
<!-- /wp:group -->

<!-- wp:list {"className":"zoc-snap__stats"} -->
<ul class="wp-block-list zoc-snap__stats"><!-- wp:list-item {"className":"is-icon-trend"} -->
<li class="is-icon-trend"><?php echo wp_kses_post( __( '<strong>21%</strong> US Security Analyst Job Growth by 2035', 'zoctech' ) ); ?></li>
<!-- /wp:list-item -->

<!-- wp:list-item {"className":"is-icon-briefcase"} -->
<li class="is-icon-briefcase"><?php echo wp_kses_post( __( '<strong>14,100</strong> US Security Analyst Openings a Year', 'zoctech' ) ); ?></li>
<!-- /wp:list-item -->

<!-- wp:list-item {"className":"is-icon-shield"} -->
<li class="is-icon-shield"><?php echo wp_kses_post( __( '<strong>59%</strong> Of Security Teams Report Major Skills Needs', 'zoctech' ) ); ?></li>
<!-- /wp:list-item --></ul>
<!-- /wp:list -->

<!-- wp:group {"className":"zoc-snap__row","layout":{"type":"default"}} -->
<div class="wp-block-group zoc-snap__row"><!-- wp:group {"className":"zoc-snap__panel zoc-snap__trend","layout":{"type":"default"}} -->
<div class="wp-block-group zoc-snap__panel zoc-snap__trend"><!-- wp:heading {"level":3,"className":"zoc-snap__head"} -->
<h3 class="wp-block-heading zoc-snap__head"><?php esc_html_e( 'Cybersecurity Career Path', 'zoctech' ); ?></h3>
<!-- /wp:heading -->

<!-- wp:paragraph {"className":"zoc-snap__trend-sub"} -->
<p class="zoc-snap__trend-sub"><?php esc_html_e( 'Career Progression', 'zoctech' ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:group {"className":"zoc-snap__trend-body","layout":{"type":"default"}} -->
<div class="wp-block-group zoc-snap__trend-body"><!-- wp:group {"className":"zoc-snap__chart","layout":{"type":"default"}} -->
<div class="wp-block-group zoc-snap__chart"><!-- wp:image {"sizeSlug":"full"} -->
<figure class="wp-block-image size-full"><img src="<?php echo esc_url( get_theme_file_uri( 'assets/images/zoc/pages/career-line.svg' ) ); ?>" alt=""/></figure>
<!-- /wp:image -->

<!-- wp:list {"className":"zoc-snap__steps"} -->
<ul class="wp-block-list zoc-snap__steps"><!-- wp:list-item -->
<li><?php esc_html_e( 'IT Support', 'zoctech' ); ?></li>
<!-- /wp:list-item -->

<!-- wp:list-item -->
<li><?php esc_html_e( 'Security Analyst', 'zoctech' ); ?></li>
<!-- /wp:list-item -->

<!-- wp:list-item -->
<li><?php esc_html_e( 'Security Manager', 'zoctech' ); ?></li>
<!-- /wp:list-item -->

<!-- wp:list-item -->
<li><?php esc_html_e( 'CISO', 'zoctech' ); ?></li>
<!-- /wp:list-item --></ul>
<!-- /wp:list --></div>
<!-- /wp:group -->

<!-- wp:group {"className":"zoc-snap__trend-side","layout":{"type":"default"}} -->
<div class="wp-block-group zoc-snap__trend-side"><!-- wp:group {"className":"zoc-snap__fig","layout":{"type":"default"}} -->
<div class="wp-block-group zoc-snap__fig"><!-- wp:paragraph {"className":"zoc-snap__fig-n"} -->
<p class="zoc-snap__fig-n"><?php esc_html_e( '40,600', 'zoctech' ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:paragraph {"className":"zoc-snap__fig-text"} -->
<p class="zoc-snap__fig-text"><?php esc_html_e( 'new security analyst jobs expected in the US by 2035', 'zoctech' ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group -->

<!-- wp:list {"className":"zoc-snap__tags"} -->
<ul class="wp-block-list zoc-snap__tags"><!-- wp:list-item -->
<li><?php esc_html_e( 'CISA', 'zoctech' ); ?></li>
<!-- /wp:list-item -->

<!-- wp:list-item -->
<li><?php esc_html_e( 'CISM', 'zoctech' ); ?></li>
<!-- /wp:list-item -->

<!-- wp:list-item -->
<li><?php esc_html_e( 'CEH', 'zoctech' ); ?></li>
<!-- /wp:list-item -->

<!-- wp:list-item -->
<li><?php esc_html_e( 'CRISC', 'zoctech' ); ?></li>
<!-- /wp:list-item -->

<!-- wp:list-item -->
<li><?php esc_html_e( 'ISO 27001', 'zoctech' ); ?></li>
<!-- /wp:list-item --></ul>
<!-- /wp:list --></div>
<!-- /wp:group --></div>
<!-- /wp:group --></div>
<!-- /wp:group -->

<!-- wp:group {"className":"zoc-snap__panel zoc-snap__roles","layout":{"type":"default"}} -->
<div class="wp-block-group zoc-snap__panel zoc-snap__roles"><!-- wp:heading {"level":3,"className":"zoc-snap__head"} -->
<h3 class="wp-block-heading zoc-snap__head"><?php esc_html_e( 'Top Job Roles', 'zoctech' ); ?></h3>
<!-- /wp:heading -->

<!-- wp:list {"className":"zoc-snap__role-list"} -->
<ul class="wp-block-list zoc-snap__role-list"><!-- wp:list-item -->
<li><?php esc_html_e( 'Information Security Analysts', 'zoctech' ); ?></li>
<!-- /wp:list-item -->

<!-- wp:list-item -->
<li><?php esc_html_e( 'Information Security Managers', 'zoctech' ); ?></li>
<!-- /wp:list-item -->

<!-- wp:list-item -->
<li><?php esc_html_e( 'IT Auditors', 'zoctech' ); ?></li>
<!-- /wp:list-item -->

<!-- wp:list-item -->
<li><?php esc_html_e( 'Ethical Hackers', 'zoctech' ); ?></li>
<!-- /wp:list-item -->

<!-- wp:list-item -->
<li><?php esc_html_e( 'IT Risk Managers', 'zoctech' ); ?></li>
<!-- /wp:list-item -->

<!-- wp:list-item -->
<li><?php esc_html_e( 'GRC Analysts', 'zoctech' ); ?></li>
<!-- /wp:list-item -->

<!-- wp:list-item -->
<li><?php esc_html_e( 'Security Consultants', 'zoctech' ); ?></li>
<!-- /wp:list-item --></ul>
<!-- /wp:list --></div>
<!-- /wp:group --></div>
<!-- /wp:group --></div>
<!-- /wp:group --></section>
<!-- /wp:group -->

<!-- wp:group {"tagName":"section","className":"zoc-cat__corp","layout":{"type":"default"}} -->
<section class="wp-block-group zoc-cat__corp"><!-- wp:group {"className":"zoc-lp__wrap","layout":{"type":"default"}} -->
<div class="wp-block-group zoc-lp__wrap"><!-- wp:group {"className":"zoc-cat__strip","layout":{"type":"default"}} -->
<div class="wp-block-group zoc-cat__strip"><!-- wp:image {"sizeSlug":"full","className":"zoc-cat__faces"} -->
<figure class="wp-block-image size-full zoc-cat__faces"><img src="<?php echo esc_url( get_theme_file_uri( 'assets/images/zoc/v2/hero-leaders.webp' ) ); ?>" alt=""/></figure>
<!-- /wp:image -->

<!-- wp:group {"className":"zoc-cat__strip-text","layout":{"type":"default"}} -->
<div class="wp-block-group zoc-cat__strip-text"><!-- wp:heading -->
<h2 class="wp-block-heading"><?php esc_html_e( 'Corporate Cybersecurity Training', 'zoctech' ); ?></h2>
<!-- /wp:heading -->

<!-- wp:paragraph -->
<p><?php esc_html_e( 'Train your whole team in CISA, CISM, CEH, CRISC or ISO 27001, around your schedule.', 'zoctech' ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group -->

<!-- wp:buttons {"className":"zoc-lp__btns"} -->
<div class="wp-block-buttons zoc-lp__btns"><!-- wp:button {"className":"btn-icon-arrow is-light"} -->
<div class="wp-block-button btn-icon-arrow is-light"><a class="wp-block-button__link wp-element-button" href="<?php echo esc_url( home_url( '/contact-us/' ) ); ?>"><?php esc_html_e( 'Get a Team Quote', 'zoctech' ); ?></a></div>
<!-- /wp:button --></div>
<!-- /wp:buttons --></div>
<!-- /wp:group --></div>
<!-- /wp:group --></section>
<!-- /wp:group -->

<!-- wp:group {"tagName":"section","className":"zoc-cat__blogs","layout":{"type":"default"}} -->
<section class="wp-block-group zoc-cat__blogs"><!-- wp:group {"className":"zoc-lp__wrap","layout":{"type":"default"}} -->
<div class="wp-block-group zoc-lp__wrap"><!-- wp:paragraph {"className":"zoc-lp__eyebrow"} -->
<p class="zoc-lp__eyebrow"><?php esc_html_e( 'Our Blogs', 'zoctech' ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:heading -->
<h2 class="wp-block-heading"><?php esc_html_e( 'Related Cybersecurity Blogs', 'zoctech' ); ?></h2>
<!-- /wp:heading -->

<!-- wp:group {"className":"zoc-cat__blog-grid","layout":{"type":"default"}} -->
<div class="wp-block-group zoc-cat__blog-grid"><!-- wp:group {"className":"zoc-cat__blog","layout":{"type":"default"}} -->
<div class="wp-block-group zoc-cat__blog"><!-- wp:image {"sizeSlug":"full"} -->
<figure class="wp-block-image size-full"><img src="<?php echo esc_url( get_theme_file_uri( 'assets/images/zoc/pages/blog-cyber-1.webp' ) ); ?>" alt="<?php esc_attr_e( 'Two smiling professionals in business suits', 'zoctech' ); ?>"/></figure>
<!-- /wp:image -->

<!-- wp:group {"className":"zoc-cat__blog-text","layout":{"type":"default"}} -->
<div class="wp-block-group zoc-cat__blog-text"><!-- wp:heading {"level":3} -->
<h3 class="wp-block-heading"><a href="https://zoctech.com/blog/best-it-certification-for-cybersecurity-in-2026-complete-guide/"><?php esc_html_e( 'Best IT Certification for Cybersecurity in 2026 (Complete Guide)', 'zoctech' ); ?></a></h3>
<!-- /wp:heading -->

<!-- wp:paragraph {"className":"zoc-cat__more"} -->
<p class="zoc-cat__more"><?php esc_html_e( 'Read More »', 'zoctech' ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group --></div>
<!-- /wp:group -->

<!-- wp:group {"className":"zoc-cat__blog","layout":{"type":"default"}} -->
<div class="wp-block-group zoc-cat__blog"><!-- wp:image {"sizeSlug":"full"} -->
<figure class="wp-block-image size-full"><img src="<?php echo esc_url( get_theme_file_uri( 'assets/images/zoc/pages/blog-cyber-2.webp' ) ); ?>" alt="<?php esc_attr_e( 'Professional in a grey blazer holding out one hand', 'zoctech' ); ?>"/></figure>
<!-- /wp:image -->

<!-- wp:group {"className":"zoc-cat__blog-text","layout":{"type":"default"}} -->
<div class="wp-block-group zoc-cat__blog-text"><!-- wp:heading {"level":3} -->
<h3 class="wp-block-heading"><a href="https://zoctech.com/blog/cisa-vs-cism-key-differences-explained-2026-guide/"><?php esc_html_e( 'CISA vs CISM: Key Differences Explained (2026 Guide)', 'zoctech' ); ?></a></h3>
<!-- /wp:heading -->

<!-- wp:paragraph {"className":"zoc-cat__more"} -->
<p class="zoc-cat__more"><?php esc_html_e( 'Read More »', 'zoctech' ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group --></div>
<!-- /wp:group -->

<!-- wp:group {"className":"zoc-cat__blog","layout":{"type":"default"}} -->
<div class="wp-block-group zoc-cat__blog"><!-- wp:image {"sizeSlug":"full"} -->
<figure class="wp-block-image size-full"><img src="<?php echo esc_url( get_theme_file_uri( 'assets/images/zoc/pages/blog-cyber-3.webp' ) ); ?>" alt="<?php esc_attr_e( 'Red padlock resting on a laptop keyboard', 'zoctech' ); ?>"/></figure>
<!-- /wp:image -->

<!-- wp:group {"className":"zoc-cat__blog-text","layout":{"type":"default"}} -->
<div class="wp-block-group zoc-cat__blog-text"><!-- wp:heading {"level":3} -->
<h3 class="wp-block-heading"><a href="https://zoctech.com/blog/cisa-certification-guide-for-it-security-professionals-in-the-usa-canada/"><?php esc_html_e( 'CISA Certification Guide for IT Security Professionals in the USA and Canada', 'zoctech' ); ?></a></h3>
<!-- /wp:heading -->

<!-- wp:paragraph {"className":"zoc-cat__more"} -->
<p class="zoc-cat__more"><?php esc_html_e( 'Read More »', 'zoctech' ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group --></div>
<!-- /wp:group --></div>
<!-- /wp:group -->

<!-- wp:buttons {"className":"zoc-lp__btns is-center"} -->
<div class="wp-block-buttons zoc-lp__btns is-center"><!-- wp:button {"className":"btn-icon-arrow"} -->
<div class="wp-block-button btn-icon-arrow"><a class="wp-block-button__link wp-element-button" href="<?php echo esc_url( home_url( '/blog/' ) ); ?>"><?php esc_html_e( 'Read More Blogs', 'zoctech' ); ?></a></div>
<!-- /wp:button --></div>
<!-- /wp:buttons --></div>
<!-- /wp:group --></section>
<!-- /wp:group -->

<!-- wp:group {"tagName":"section","anchor":"zoc-faq","className":"zoc-cat__faq","layout":{"type":"default"}} -->
<section id="zoc-faq" class="wp-block-group zoc-cat__faq"><!-- wp:group {"className":"zoc-lp__wrap","layout":{"type":"default"}} -->
<div class="wp-block-group zoc-lp__wrap"><!-- wp:paragraph {"className":"zoc-lp__eyebrow"} -->
<p class="zoc-lp__eyebrow"><?php esc_html_e( 'Frequently Asked Questions (FAQs)', 'zoctech' ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:heading -->
<h2 class="wp-block-heading"><?php esc_html_e( 'Cybersecurity Certification FAQs', 'zoctech' ); ?></h2>
<!-- /wp:heading -->

<!-- wp:group {"className":"zoc-cat__faq-grid","layout":{"type":"default"}} -->
<div class="wp-block-group zoc-cat__faq-grid"><!-- wp:group {"className":"zoc-cat__faq-col","layout":{"type":"default"}} -->
<div class="wp-block-group zoc-cat__faq-col"><!-- wp:details {"showContent":true} -->
<details class="wp-block-details" name="zoc-faq" open><summary><?php esc_html_e( 'What is a cybersecurity certification?', 'zoctech' ); ?></summary><!-- wp:paragraph -->
<p><?php esc_html_e( 'It is a credential that shows you can protect systems, data or networks to a recognized standard. You usually study a set syllabus, pass an exam and, for senior credentials, prove work experience. CISA, CISM, CEH and CRISC are well-known examples, and each one covers a different side of security.', 'zoctech' ); ?></p>
<!-- /wp:paragraph --></details>
<!-- /wp:details -->

<!-- wp:details -->
<details class="wp-block-details" name="zoc-faq"><summary><?php esc_html_e( 'Which cybersecurity certification is best for beginners?', 'zoctech' ); ?></summary><!-- wp:paragraph -->
<p><?php esc_html_e( 'ISO 27001 Foundation is a gentle start because it needs no work experience and explains how organizations manage security. If you already know networks and operating systems and want technical work, CEH is a better match. CISA, CISM and CRISC suit people with several years of experience.', 'zoctech' ); ?></p>
<!-- /wp:paragraph --></details>
<!-- /wp:details -->

<!-- wp:details -->
<details class="wp-block-details" name="zoc-faq"><summary><?php esc_html_e( 'What is the difference between CISA and CISM?', 'zoctech' ); ?></summary><!-- wp:paragraph -->
<p><?php esc_html_e( 'CISA is about auditing. It tests how well you can examine IT systems and report on their controls. CISM is about management. It tests how well you can run a security program, handle risk and lead the response to incidents. Auditors usually choose CISA, and team leaders usually choose CISM.', 'zoctech' ); ?></p>
<!-- /wp:paragraph --></details>
<!-- /wp:details -->

<!-- wp:details -->
<details class="wp-block-details" name="zoc-faq"><summary><?php esc_html_e( 'Can I take the CISA or CISM exam without experience?', 'zoctech' ); ?></summary><!-- wp:paragraph -->
<p><?php esc_html_e( 'Yes. ISACA lets anyone sit the exam first. To receive the certification itself, you need five years of relevant work experience gained within the previous 10 years, and you must apply within five years of passing. Some of the experience can be replaced by approved education or credentials.', 'zoctech' ); ?></p>
<!-- /wp:paragraph --></details>
<!-- /wp:details -->

<!-- wp:details -->
<details class="wp-block-details" name="zoc-faq"><summary><?php esc_html_e( 'Is CEH a good certification for ethical hacking?', 'zoctech' ); ?></summary><!-- wp:paragraph -->
<p><?php esc_html_e( 'CEH is one of the best-known ethical hacking credentials. It covers scanning, web application attacks, malware, cloud security and more across 20 modules. The main exam is multiple choice. If you want to prove hands-on skill as well, there is an optional six-hour practical exam.', 'zoctech' ); ?></p>
<!-- /wp:paragraph --></details>
<!-- /wp:details --></div>
<!-- /wp:group -->

<!-- wp:group {"className":"zoc-cat__faq-col","layout":{"type":"default"}} -->
<div class="wp-block-group zoc-cat__faq-col"><!-- wp:details -->
<details class="wp-block-details" name="zoc-faq"><summary><?php esc_html_e( 'Who should take the CRISC certification?', 'zoctech' ); ?></summary><!-- wp:paragraph -->
<p><?php esc_html_e( 'CRISC is made for people who manage technology risk, such as risk analysts, control specialists, compliance managers and security leads. The exam covers governance, risk assessment, risk response and reporting, and technology and security. You need three years of relevant experience to become certified.', 'zoctech' ); ?></p>
<!-- /wp:paragraph --></details>
<!-- /wp:details -->

<!-- wp:details -->
<details class="wp-block-details" name="zoc-faq"><summary><?php esc_html_e( 'What is ISO 27001 training?', 'zoctech' ); ?></summary><!-- wp:paragraph -->
<p><?php esc_html_e( 'It teaches you how an information security management system works under the ISO/IEC 27001 standard. Foundation level explains the main ideas. Lead Implementer training shows you how to set the system up, and Lead Auditor training shows you how to check that it meets the standard.', 'zoctech' ); ?></p>
<!-- /wp:paragraph --></details>
<!-- /wp:details -->

<!-- wp:details -->
<details class="wp-block-details" name="zoc-faq"><summary><?php esc_html_e( 'Do I need coding skills to work in cybersecurity?', 'zoctech' ); ?></summary><!-- wp:paragraph -->
<p><?php esc_html_e( 'Not for every role. Audit, risk, compliance and security management rely more on analysis, communication and knowledge of controls. Technical roles such as penetration testing are easier if you can read and write simple scripts, so basic Python or Bash is useful for CEH learners.', 'zoctech' ); ?></p>
<!-- /wp:paragraph --></details>
<!-- /wp:details -->

<!-- wp:details -->
<details class="wp-block-details" name="zoc-faq"><summary><?php esc_html_e( 'How long does it take to get a cybersecurity certification?', 'zoctech' ); ?></summary><!-- wp:paragraph -->
<p><?php esc_html_e( 'Course time is usually between two and five days of classes, or 16 to 40 hours. Most people then add several weeks of self-study and practice questions before the exam. For CISA, CISM and CRISC, allow extra time after the exam to have your work experience verified.', 'zoctech' ); ?></p>
<!-- /wp:paragraph --></details>
<!-- /wp:details -->

<!-- wp:details -->
<details class="wp-block-details" name="zoc-faq"><summary><?php esc_html_e( 'Is a cybersecurity certification worth it?', 'zoctech' ); ?></summary><!-- wp:paragraph -->
<p><?php esc_html_e( 'It can be, if it matches the job you want. In a 2026 review of Canadian security job postings, about 30% mentioned CISM and 18% mentioned CRISC. In the USA, security analysts earned a median of $129,180 in May 2025. Experience still matters, so treat a certification as one part of your plan.', 'zoctech' ); ?></p>
<!-- /wp:paragraph --></details>
<!-- /wp:details --></div>
<!-- /wp:group --></div>
<!-- /wp:group --></div>
<!-- /wp:group --></section>
<!-- /wp:group --></div>
<!-- /wp:group -->
