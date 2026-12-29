<?php
/**
 * Title: ZOC Home Page
 * Slug: zoctech/zoc-home-page
 * Description: The ZOC Learnings Home page: hero, course cards by field, the four steps to certification, reasons to choose ZOC, client logos, the five offices on a map, and learner reviews. Every text is a normal block; src/js/frontend/zoc-home.js adds the tabs, the moving rows and the map.
 * Categories: zoctech-pages
 * Keywords: zoc, page, home, courses, offices, reviews, clients
 * Block Types: core/post-content
 * Viewport Width: 1440
 *
 * @package Zoctech\Theme
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}
?>
<!-- wp:group {"align":"full","className":"zoc-lp zoc-home","layout":{"type":"default"}} -->
<div class="wp-block-group alignfull zoc-lp zoc-home"><!-- wp:group {"tagName":"section","className":"zoc-home__hero","layout":{"type":"default"}} -->
<section class="wp-block-group zoc-home__hero"><!-- wp:group {"className":"zoc-lp__wrap","layout":{"type":"default"}} -->
<div class="wp-block-group zoc-lp__wrap"><!-- wp:group {"className":"zoc-home__copy","layout":{"type":"default"}} -->
<div class="wp-block-group zoc-home__copy"><!-- wp:paragraph {"className":"zoc-home__rate"} -->
<p class="zoc-home__rate"><?php esc_html_e( '4.9/5 learner rating', 'zoctech' ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:heading {"level":1} -->
<h1 class="wp-block-heading"><?php esc_html_e( 'Online IT Training & Certification Courses for Career Growth', 'zoctech' ); ?></h1>
<!-- /wp:heading -->

<!-- wp:paragraph {"className":"zoc-lp__lead"} -->
<p class="zoc-lp__lead"><?php esc_html_e( 'ZOC Learnings offers online IT training and certification courses in project management and cybersecurity for professionals in the USA and Canada. You learn live with expert instructors, practise with mock exams and get one-on-one mentoring, so you walk into exams like PMP, CISA and CISM prepared and ready to grow your career.', 'zoctech' ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:list {"className":"zoc-lp__ticks"} -->
<ul class="wp-block-list zoc-lp__ticks"><!-- wp:list-item -->
<li><?php esc_html_e( 'Live, instructor-led classes that fit around a full-time job', 'zoctech' ); ?></li>
<!-- /wp:list-item -->

<!-- wp:list-item -->
<li><?php esc_html_e( 'Mock exams and study guides built around the current exam', 'zoctech' ); ?></li>
<!-- /wp:list-item -->

<!-- wp:list-item -->
<li><?php esc_html_e( 'Free mentorship session to choose the right certification first', 'zoctech' ); ?></li>
<!-- /wp:list-item --></ul>
<!-- /wp:list -->

<!-- wp:group {"className":"zoc-home__cta","layout":{"type":"default"}} -->
<div class="wp-block-group zoc-home__cta"><!-- wp:buttons {"className":"zoc-lp__btns"} -->
<div class="wp-block-buttons zoc-lp__btns"><!-- wp:button {"className":"btn-icon-arrow"} -->
<div class="wp-block-button btn-icon-arrow"><a class="wp-block-button__link wp-element-button" href="<?php echo esc_url( home_url( '/contact-us/' ) ); ?>"><?php esc_html_e( 'Enroll Now', 'zoctech' ); ?></a></div>
<!-- /wp:button --></div>
<!-- /wp:buttons -->

<!-- wp:group {"className":"zoc-home__better","layout":{"type":"default"}} -->
<div class="wp-block-group zoc-home__better"><!-- wp:image {"sizeSlug":"full"} -->
<figure class="wp-block-image size-full"><img src="<?php echo esc_url( get_theme_file_uri( 'assets/images/zoc/v2/hero-leaders.webp' ) ); ?>" alt=""/></figure>
<!-- /wp:image -->

<!-- wp:paragraph -->
<p><?php esc_html_e( 'Learn better with', 'zoctech' ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:buttons {"className":"zoc-home__better-btns"} -->
<div class="wp-block-buttons zoc-home__better-btns"><!-- wp:button {"className":"btn-no-icon"} -->
<div class="wp-block-button btn-no-icon"><a class="wp-block-button__link wp-element-button" href="<?php echo esc_url( home_url( '/contact-us/' ) ); ?>"><?php esc_html_e( 'For Corporate', 'zoctech' ); ?></a></div>
<!-- /wp:button -->

<!-- wp:button {"className":"btn-no-icon"} -->
<div class="wp-block-button btn-no-icon"><a class="wp-block-button__link wp-element-button" href="<?php echo esc_url( home_url( '/contact-us/' ) ); ?>"><?php esc_html_e( 'For Individual', 'zoctech' ); ?></a></div>
<!-- /wp:button --></div>
<!-- /wp:buttons --></div>
<!-- /wp:group --></div>
<!-- /wp:group --></div>
<!-- /wp:group -->

<!-- wp:group {"className":"zoc-home__pic","layout":{"type":"default"}} -->
<div class="wp-block-group zoc-home__pic"><!-- wp:group {"className":"zoc-home__fig","layout":{"type":"default"}} -->
<div class="wp-block-group zoc-home__fig"><!-- wp:image {"sizeSlug":"full","className":"zoc-home__arch"} -->
<figure class="wp-block-image size-full zoc-home__arch"><img src="<?php echo esc_url( get_theme_file_uri( 'assets/images/zoc/pages/hero-home.webp' ) ); ?>" alt="<?php esc_attr_e( 'Professional in a brown blazer and glasses holding a tablet', 'zoctech' ); ?>"/></figure>
<!-- /wp:image -->

<!-- wp:paragraph {"className":"zoc-home__stat"} -->
<p class="zoc-home__stat"><?php echo wp_kses_post( __( '<strong>6,000+</strong><br>Leaders trained', 'zoctech' ) ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:paragraph {"className":"zoc-home__tag"} -->
<p class="zoc-home__tag"><?php echo wp_kses_post( __( '<strong>24×7</strong><br>Support', 'zoctech' ) ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group -->

<!-- wp:list {"className":"zoc-home__chips"} -->
<ul class="wp-block-list zoc-home__chips"><!-- wp:list-item -->
<li><a href="#zoc-courses"><?php esc_html_e( 'PMP', 'zoctech' ); ?></a></li>
<!-- /wp:list-item -->

<!-- wp:list-item -->
<li><a href="#zoc-courses"><?php esc_html_e( 'CISA', 'zoctech' ); ?></a></li>
<!-- /wp:list-item -->

<!-- wp:list-item -->
<li><a href="#zoc-courses"><?php esc_html_e( 'CISM', 'zoctech' ); ?></a></li>
<!-- /wp:list-item -->

<!-- wp:list-item -->
<li><a href="#zoc-courses"><?php esc_html_e( 'CEH', 'zoctech' ); ?></a></li>
<!-- /wp:list-item -->

<!-- wp:list-item -->
<li><a href="#zoc-courses"><?php esc_html_e( 'ITIL', 'zoctech' ); ?></a></li>
<!-- /wp:list-item --></ul>
<!-- /wp:list --></div>
<!-- /wp:group --></div>
<!-- /wp:group --></section>
<!-- /wp:group -->

<!-- wp:group {"tagName":"section","anchor":"zoc-courses","className":"zoc-home__courses","layout":{"type":"default"}} -->
<section id="zoc-courses" class="wp-block-group zoc-home__courses"><!-- wp:group {"className":"zoc-lp__wrap","layout":{"type":"default"}} -->
<div class="wp-block-group zoc-lp__wrap"><!-- wp:paragraph {"className":"zoc-lp__eyebrow"} -->
<p class="zoc-lp__eyebrow"><?php esc_html_e( 'Our Courses', 'zoctech' ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:heading -->
<h2 class="wp-block-heading"><?php esc_html_e( 'Wide Range of IT Training Courses', 'zoctech' ); ?></h2>
<!-- /wp:heading -->

<!-- wp:paragraph {"className":"zoc-lp__sub"} -->
<p class="zoc-lp__sub"><?php esc_html_e( 'Pick a field, compare the courses and open the one that fits your next role.', 'zoctech' ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:group {"className":"zoc-home__fields","layout":{"type":"default"}} -->
<div class="wp-block-group zoc-home__fields"><!-- wp:group {"className":"zoc-home__field","layout":{"type":"default"}} -->
<div class="wp-block-group zoc-home__field"><!-- wp:heading {"level":3,"className":"zoc-home__field-name"} -->
<h3 class="wp-block-heading zoc-home__field-name"><?php esc_html_e( 'Project Management', 'zoctech' ); ?></h3>
<!-- /wp:heading -->

<!-- wp:group {"className":"zoc-home__track","layout":{"type":"default"}} -->
<div class="wp-block-group zoc-home__track"><!-- wp:group {"className":"zoc-home__course","layout":{"type":"default"}} -->
<div class="wp-block-group zoc-home__course"><!-- wp:heading {"level":4} -->
<h4 class="wp-block-heading"><?php esc_html_e( 'PMP Certification', 'zoctech' ); ?></h4>
<!-- /wp:heading -->

<!-- wp:paragraph {"className":"zoc-home__course-text"} -->
<p class="zoc-home__course-text"><?php esc_html_e( 'Project Management Professional, for people who lead projects', 'zoctech' ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:list {"className":"zoc-home__facts"} -->
<ul class="wp-block-list zoc-home__facts"><!-- wp:list-item -->
<li><?php esc_html_e( '35 hrs', 'zoctech' ); ?></li>
<!-- /wp:list-item -->

<!-- wp:list-item -->
<li><?php esc_html_e( 'Instructor-led', 'zoctech' ); ?></li>
<!-- /wp:list-item --></ul>
<!-- /wp:list -->

<!-- wp:buttons {"className":"zoc-lp__btns"} -->
<div class="wp-block-buttons zoc-lp__btns"><!-- wp:button {"className":"btn-no-icon"} -->
<div class="wp-block-button btn-no-icon"><a class="wp-block-button__link wp-element-button" href="<?php echo esc_url( home_url( '/courses/pmp-certification-canada/' ) ); ?>"><?php esc_html_e( 'Explore More', 'zoctech' ); ?></a></div>
<!-- /wp:button --></div>
<!-- /wp:buttons --></div>
<!-- /wp:group -->

<!-- wp:group {"className":"zoc-home__course","layout":{"type":"default"}} -->
<div class="wp-block-group zoc-home__course"><!-- wp:heading {"level":4} -->
<h4 class="wp-block-heading"><?php esc_html_e( 'PRINCE2 Foundation', 'zoctech' ); ?></h4>
<!-- /wp:heading -->

<!-- wp:paragraph {"className":"zoc-home__course-text"} -->
<p class="zoc-home__course-text"><?php esc_html_e( 'Structured project management essentials', 'zoctech' ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:list {"className":"zoc-home__facts"} -->
<ul class="wp-block-list zoc-home__facts"><!-- wp:list-item -->
<li><?php esc_html_e( '24 hrs', 'zoctech' ); ?></li>
<!-- /wp:list-item -->

<!-- wp:list-item -->
<li><?php esc_html_e( 'Instructor-led', 'zoctech' ); ?></li>
<!-- /wp:list-item --></ul>
<!-- /wp:list -->

<!-- wp:buttons {"className":"zoc-lp__btns"} -->
<div class="wp-block-buttons zoc-lp__btns"><!-- wp:button {"className":"btn-no-icon"} -->
<div class="wp-block-button btn-no-icon"><a class="wp-block-button__link wp-element-button" href="<?php echo esc_url( home_url( '/contact-us/' ) ); ?>"><?php esc_html_e( 'Explore More', 'zoctech' ); ?></a></div>
<!-- /wp:button --></div>
<!-- /wp:buttons --></div>
<!-- /wp:group -->

<!-- wp:group {"className":"zoc-home__course","layout":{"type":"default"}} -->
<div class="wp-block-group zoc-home__course"><!-- wp:heading {"level":4} -->
<h4 class="wp-block-heading"><?php esc_html_e( 'PRINCE2 Practitioner', 'zoctech' ); ?></h4>
<!-- /wp:heading -->

<!-- wp:paragraph {"className":"zoc-home__course-text"} -->
<p class="zoc-home__course-text"><?php esc_html_e( 'Apply PRINCE2 to real projects', 'zoctech' ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:list {"className":"zoc-home__facts"} -->
<ul class="wp-block-list zoc-home__facts"><!-- wp:list-item -->
<li><?php esc_html_e( '16 hrs', 'zoctech' ); ?></li>
<!-- /wp:list-item -->

<!-- wp:list-item -->
<li><?php esc_html_e( 'Instructor-led', 'zoctech' ); ?></li>
<!-- /wp:list-item --></ul>
<!-- /wp:list -->

<!-- wp:buttons {"className":"zoc-lp__btns"} -->
<div class="wp-block-buttons zoc-lp__btns"><!-- wp:button {"className":"btn-no-icon"} -->
<div class="wp-block-button btn-no-icon"><a class="wp-block-button__link wp-element-button" href="<?php echo esc_url( home_url( '/contact-us/' ) ); ?>"><?php esc_html_e( 'Explore More', 'zoctech' ); ?></a></div>
<!-- /wp:button --></div>
<!-- /wp:buttons --></div>
<!-- /wp:group -->

<!-- wp:group {"className":"zoc-home__course","layout":{"type":"default"}} -->
<div class="wp-block-group zoc-home__course"><!-- wp:heading {"level":4} -->
<h4 class="wp-block-heading"><?php esc_html_e( 'Agile Scrum Master', 'zoctech' ); ?></h4>
<!-- /wp:heading -->

<!-- wp:paragraph {"className":"zoc-home__course-text"} -->
<p class="zoc-home__course-text"><?php esc_html_e( 'Lead agile teams with Scrum', 'zoctech' ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:list {"className":"zoc-home__facts"} -->
<ul class="wp-block-list zoc-home__facts"><!-- wp:list-item -->
<li><?php esc_html_e( '16 hrs', 'zoctech' ); ?></li>
<!-- /wp:list-item -->

<!-- wp:list-item -->
<li><?php esc_html_e( 'Instructor-led', 'zoctech' ); ?></li>
<!-- /wp:list-item --></ul>
<!-- /wp:list -->

<!-- wp:buttons {"className":"zoc-lp__btns"} -->
<div class="wp-block-buttons zoc-lp__btns"><!-- wp:button {"className":"btn-no-icon"} -->
<div class="wp-block-button btn-no-icon"><a class="wp-block-button__link wp-element-button" href="<?php echo esc_url( home_url( '/contact-us/' ) ); ?>"><?php esc_html_e( 'Explore More', 'zoctech' ); ?></a></div>
<!-- /wp:button --></div>
<!-- /wp:buttons --></div>
<!-- /wp:group -->

<!-- wp:group {"className":"zoc-home__course","layout":{"type":"default"}} -->
<div class="wp-block-group zoc-home__course"><!-- wp:heading {"level":4} -->
<h4 class="wp-block-heading"><?php esc_html_e( 'SAFe Agilist', 'zoctech' ); ?></h4>
<!-- /wp:heading -->

<!-- wp:paragraph {"className":"zoc-home__course-text"} -->
<p class="zoc-home__course-text"><?php esc_html_e( 'Scale agile across the enterprise', 'zoctech' ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:list {"className":"zoc-home__facts"} -->
<ul class="wp-block-list zoc-home__facts"><!-- wp:list-item -->
<li><?php esc_html_e( '16 hrs', 'zoctech' ); ?></li>
<!-- /wp:list-item -->

<!-- wp:list-item -->
<li><?php esc_html_e( 'Instructor-led', 'zoctech' ); ?></li>
<!-- /wp:list-item --></ul>
<!-- /wp:list -->

<!-- wp:buttons {"className":"zoc-lp__btns"} -->
<div class="wp-block-buttons zoc-lp__btns"><!-- wp:button {"className":"btn-no-icon"} -->
<div class="wp-block-button btn-no-icon"><a class="wp-block-button__link wp-element-button" href="<?php echo esc_url( home_url( '/contact-us/' ) ); ?>"><?php esc_html_e( 'Explore More', 'zoctech' ); ?></a></div>
<!-- /wp:button --></div>
<!-- /wp:buttons --></div>
<!-- /wp:group -->

<!-- wp:group {"className":"zoc-home__course","layout":{"type":"default"}} -->
<div class="wp-block-group zoc-home__course"><!-- wp:heading {"level":4} -->
<h4 class="wp-block-heading"><?php esc_html_e( 'ITIL v4 Foundation', 'zoctech' ); ?></h4>
<!-- /wp:heading -->

<!-- wp:paragraph {"className":"zoc-home__course-text"} -->
<p class="zoc-home__course-text"><?php esc_html_e( 'IT service management essentials', 'zoctech' ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:list {"className":"zoc-home__facts"} -->
<ul class="wp-block-list zoc-home__facts"><!-- wp:list-item -->
<li><?php esc_html_e( '16 hrs', 'zoctech' ); ?></li>
<!-- /wp:list-item -->

<!-- wp:list-item -->
<li><?php esc_html_e( 'Instructor-led', 'zoctech' ); ?></li>
<!-- /wp:list-item --></ul>
<!-- /wp:list -->

<!-- wp:buttons {"className":"zoc-lp__btns"} -->
<div class="wp-block-buttons zoc-lp__btns"><!-- wp:button {"className":"btn-no-icon"} -->
<div class="wp-block-button btn-no-icon"><a class="wp-block-button__link wp-element-button" href="<?php echo esc_url( home_url( '/contact-us/' ) ); ?>"><?php esc_html_e( 'Explore More', 'zoctech' ); ?></a></div>
<!-- /wp:button --></div>
<!-- /wp:buttons --></div>
<!-- /wp:group -->

<!-- wp:group {"className":"zoc-home__course is-ask","layout":{"type":"default"}} -->
<div class="wp-block-group zoc-home__course is-ask"><!-- wp:heading {"level":4} -->
<h4 class="wp-block-heading"><?php esc_html_e( 'Not sure where to start?', 'zoctech' ); ?></h4>
<!-- /wp:heading -->

<!-- wp:paragraph {"className":"zoc-home__course-text"} -->
<p class="zoc-home__course-text"><?php esc_html_e( 'Tell an advisor about your experience and goals. We’ll suggest the certification that fits.', 'zoctech' ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:list {"className":"zoc-home__facts"} -->
<ul class="wp-block-list zoc-home__facts"><!-- wp:list-item -->
<li><?php esc_html_e( 'Free mentorship session', 'zoctech' ); ?></li>
<!-- /wp:list-item --></ul>
<!-- /wp:list -->

<!-- wp:buttons {"className":"zoc-lp__btns"} -->
<div class="wp-block-buttons zoc-lp__btns"><!-- wp:button {"className":"btn-no-icon is-light"} -->
<div class="wp-block-button btn-no-icon is-light"><a class="wp-block-button__link wp-element-button" href="<?php echo esc_url( home_url( '/contact-us/' ) ); ?>"><?php esc_html_e( 'Speak to Advisor', 'zoctech' ); ?></a></div>
<!-- /wp:button --></div>
<!-- /wp:buttons --></div>
<!-- /wp:group --></div>
<!-- /wp:group --></div>
<!-- /wp:group -->

<!-- wp:group {"className":"zoc-home__field","layout":{"type":"default"}} -->
<div class="wp-block-group zoc-home__field"><!-- wp:heading {"level":3,"className":"zoc-home__field-name"} -->
<h3 class="wp-block-heading zoc-home__field-name"><?php esc_html_e( 'Cybersecurity', 'zoctech' ); ?></h3>
<!-- /wp:heading -->

<!-- wp:group {"className":"zoc-home__track","layout":{"type":"default"}} -->
<div class="wp-block-group zoc-home__track"><!-- wp:group {"className":"zoc-home__course","layout":{"type":"default"}} -->
<div class="wp-block-group zoc-home__course"><!-- wp:heading {"level":4} -->
<h4 class="wp-block-heading"><?php esc_html_e( 'CISA Certification', 'zoctech' ); ?></h4>
<!-- /wp:heading -->

<!-- wp:paragraph {"className":"zoc-home__course-text"} -->
<p class="zoc-home__course-text"><?php esc_html_e( 'Certified Information Systems Auditor, for audit and assurance careers', 'zoctech' ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:list {"className":"zoc-home__facts"} -->
<ul class="wp-block-list zoc-home__facts"><!-- wp:list-item -->
<li><?php esc_html_e( '32 hrs', 'zoctech' ); ?></li>
<!-- /wp:list-item -->

<!-- wp:list-item -->
<li><?php esc_html_e( 'Instructor-led', 'zoctech' ); ?></li>
<!-- /wp:list-item --></ul>
<!-- /wp:list -->

<!-- wp:buttons {"className":"zoc-lp__btns"} -->
<div class="wp-block-buttons zoc-lp__btns"><!-- wp:button {"className":"btn-no-icon"} -->
<div class="wp-block-button btn-no-icon"><a class="wp-block-button__link wp-element-button" href="<?php echo esc_url( home_url( '/contact-us/' ) ); ?>"><?php esc_html_e( 'Explore More', 'zoctech' ); ?></a></div>
<!-- /wp:button --></div>
<!-- /wp:buttons --></div>
<!-- /wp:group -->

<!-- wp:group {"className":"zoc-home__course","layout":{"type":"default"}} -->
<div class="wp-block-group zoc-home__course"><!-- wp:heading {"level":4} -->
<h4 class="wp-block-heading"><?php esc_html_e( 'CISM Certification', 'zoctech' ); ?></h4>
<!-- /wp:heading -->

<!-- wp:paragraph {"className":"zoc-home__course-text"} -->
<p class="zoc-home__course-text"><?php esc_html_e( 'Certified Information Security Manager, for security leaders', 'zoctech' ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:list {"className":"zoc-home__facts"} -->
<ul class="wp-block-list zoc-home__facts"><!-- wp:list-item -->
<li><?php esc_html_e( '32 hrs', 'zoctech' ); ?></li>
<!-- /wp:list-item -->

<!-- wp:list-item -->
<li><?php esc_html_e( 'Instructor-led', 'zoctech' ); ?></li>
<!-- /wp:list-item --></ul>
<!-- /wp:list -->

<!-- wp:buttons {"className":"zoc-lp__btns"} -->
<div class="wp-block-buttons zoc-lp__btns"><!-- wp:button {"className":"btn-no-icon"} -->
<div class="wp-block-button btn-no-icon"><a class="wp-block-button__link wp-element-button" href="<?php echo esc_url( home_url( '/contact-us/' ) ); ?>"><?php esc_html_e( 'Explore More', 'zoctech' ); ?></a></div>
<!-- /wp:button --></div>
<!-- /wp:buttons --></div>
<!-- /wp:group -->

<!-- wp:group {"className":"zoc-home__course","layout":{"type":"default"}} -->
<div class="wp-block-group zoc-home__course"><!-- wp:heading {"level":4} -->
<h4 class="wp-block-heading"><?php esc_html_e( 'CEH Certification', 'zoctech' ); ?></h4>
<!-- /wp:heading -->

<!-- wp:paragraph {"className":"zoc-home__course-text"} -->
<p class="zoc-home__course-text"><?php esc_html_e( 'Certified Ethical Hacker, for hands-on security testing', 'zoctech' ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:list {"className":"zoc-home__facts"} -->
<ul class="wp-block-list zoc-home__facts"><!-- wp:list-item -->
<li><?php esc_html_e( '40 hrs', 'zoctech' ); ?></li>
<!-- /wp:list-item -->

<!-- wp:list-item -->
<li><?php esc_html_e( 'Instructor-led', 'zoctech' ); ?></li>
<!-- /wp:list-item --></ul>
<!-- /wp:list -->

<!-- wp:buttons {"className":"zoc-lp__btns"} -->
<div class="wp-block-buttons zoc-lp__btns"><!-- wp:button {"className":"btn-no-icon"} -->
<div class="wp-block-button btn-no-icon"><a class="wp-block-button__link wp-element-button" href="<?php echo esc_url( home_url( '/contact-us/' ) ); ?>"><?php esc_html_e( 'Explore More', 'zoctech' ); ?></a></div>
<!-- /wp:button --></div>
<!-- /wp:buttons --></div>
<!-- /wp:group -->

<!-- wp:group {"className":"zoc-home__course is-ask","layout":{"type":"default"}} -->
<div class="wp-block-group zoc-home__course is-ask"><!-- wp:heading {"level":4} -->
<h4 class="wp-block-heading"><?php esc_html_e( 'Not sure where to start?', 'zoctech' ); ?></h4>
<!-- /wp:heading -->

<!-- wp:paragraph {"className":"zoc-home__course-text"} -->
<p class="zoc-home__course-text"><?php esc_html_e( 'Tell an advisor about your experience and goals. We’ll suggest the certification that fits.', 'zoctech' ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:list {"className":"zoc-home__facts"} -->
<ul class="wp-block-list zoc-home__facts"><!-- wp:list-item -->
<li><?php esc_html_e( 'Free mentorship session', 'zoctech' ); ?></li>
<!-- /wp:list-item --></ul>
<!-- /wp:list -->

<!-- wp:buttons {"className":"zoc-lp__btns"} -->
<div class="wp-block-buttons zoc-lp__btns"><!-- wp:button {"className":"btn-no-icon is-light"} -->
<div class="wp-block-button btn-no-icon is-light"><a class="wp-block-button__link wp-element-button" href="<?php echo esc_url( home_url( '/contact-us/' ) ); ?>"><?php esc_html_e( 'Speak to Advisor', 'zoctech' ); ?></a></div>
<!-- /wp:button --></div>
<!-- /wp:buttons --></div>
<!-- /wp:group --></div>
<!-- /wp:group --></div>
<!-- /wp:group --></div>
<!-- /wp:group --></div>
<!-- /wp:group --></section>
<!-- /wp:group -->

<!-- wp:group {"tagName":"section","className":"zoc-home__path","layout":{"type":"default"}} -->
<section class="wp-block-group zoc-home__path"><!-- wp:group {"className":"zoc-lp__wrap","layout":{"type":"default"}} -->
<div class="wp-block-group zoc-lp__wrap"><!-- wp:paragraph {"className":"zoc-lp__eyebrow"} -->
<p class="zoc-lp__eyebrow"><?php esc_html_e( 'How It Works', 'zoctech' ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:heading -->
<h2 class="wp-block-heading"><?php esc_html_e( 'Your Path from First Call to Certified', 'zoctech' ); ?></h2>
<!-- /wp:heading -->

<!-- wp:paragraph {"className":"zoc-lp__sub"} -->
<p class="zoc-lp__sub"><?php esc_html_e( 'Four clear steps, with a ZOC advisor and instructor beside you at each one.', 'zoctech' ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:group {"className":"zoc-home__steps","layout":{"type":"default"}} -->
<div class="wp-block-group zoc-home__steps"><!-- wp:group {"className":"zoc-home__step is-icon-talk","layout":{"type":"default"}} -->
<div class="wp-block-group zoc-home__step is-icon-talk"><!-- wp:paragraph {"className":"zoc-home__dot"} -->
<p class="zoc-home__dot"><?php echo wp_kses_post( __( '<strong>1</strong>', 'zoctech' ) ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:group {"className":"zoc-home__step-card","layout":{"type":"default"}} -->
<div class="wp-block-group zoc-home__step-card"><!-- wp:heading {"level":3} -->
<h3 class="wp-block-heading"><?php esc_html_e( 'Talk to an advisor', 'zoctech' ); ?></h3>
<!-- /wp:heading -->

<!-- wp:paragraph -->
<p><?php echo wp_kses_post( __( 'Share your experience and goals. We <strong>map your career</strong>, look at strengths and gaps, and match you to the right certification.', 'zoctech' ) ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group --></div>
<!-- /wp:group -->

<!-- wp:group {"className":"zoc-home__step is-icon-board","layout":{"type":"default"}} -->
<div class="wp-block-group zoc-home__step is-icon-board"><!-- wp:paragraph {"className":"zoc-home__dot"} -->
<p class="zoc-home__dot"><?php echo wp_kses_post( __( '<strong>2</strong>', 'zoctech' ) ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:group {"className":"zoc-home__step-card","layout":{"type":"default"}} -->
<div class="wp-block-group zoc-home__step-card"><!-- wp:heading {"level":3} -->
<h3 class="wp-block-heading"><?php esc_html_e( 'Join live training', 'zoctech' ); ?></h3>
<!-- /wp:heading -->

<!-- wp:paragraph -->
<p><?php echo wp_kses_post( __( 'Learn the exam topics in <strong>instructor-led sessions</strong> that run to a fixed schedule, with real workplace examples.', 'zoctech' ) ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group --></div>
<!-- /wp:group -->

<!-- wp:group {"className":"zoc-home__step is-icon-cap","layout":{"type":"default"}} -->
<div class="wp-block-group zoc-home__step is-icon-cap"><!-- wp:paragraph {"className":"zoc-home__dot"} -->
<p class="zoc-home__dot"><?php echo wp_kses_post( __( '<strong>3</strong>', 'zoctech' ) ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:group {"className":"zoc-home__step-card","layout":{"type":"default"}} -->
<div class="wp-block-group zoc-home__step-card"><!-- wp:heading {"level":3} -->
<h3 class="wp-block-heading"><?php esc_html_e( 'Prepare with a mentor', 'zoctech' ); ?></h3>
<!-- /wp:heading -->

<!-- wp:paragraph -->
<p><?php echo wp_kses_post( __( '<strong>1-on-1 mentoring</strong>, mock exams and help with your application keep you on track until exam day.', 'zoctech' ) ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group --></div>
<!-- /wp:group -->

<!-- wp:group {"className":"zoc-home__step is-icon-award","layout":{"type":"default"}} -->
<div class="wp-block-group zoc-home__step is-icon-award"><!-- wp:paragraph {"className":"zoc-home__dot"} -->
<p class="zoc-home__dot"><?php echo wp_kses_post( __( '<strong>4</strong>', 'zoctech' ) ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:group {"className":"zoc-home__step-card","layout":{"type":"default"}} -->
<div class="wp-block-group zoc-home__step-card"><!-- wp:heading {"level":3} -->
<h3 class="wp-block-heading"><?php esc_html_e( 'Get certified', 'zoctech' ); ?></h3>
<!-- /wp:heading -->

<!-- wp:paragraph -->
<p><?php echo wp_kses_post( __( 'Sit the exam with confidence and add a <strong>globally recognised credential</strong> to your profile.', 'zoctech' ) ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group --></div>
<!-- /wp:group --></div>
<!-- /wp:group -->

<!-- wp:group {"className":"zoc-home__result","layout":{"type":"default"}} -->
<div class="wp-block-group zoc-home__result"><!-- wp:paragraph -->
<p><?php esc_html_e( 'What it adds up to', 'zoctech' ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:list -->
<ul class="wp-block-list"><!-- wp:list-item {"className":"is-icon-chart"} -->
<li class="is-icon-chart"><?php esc_html_e( 'Higher earning potential', 'zoctech' ); ?></li>
<!-- /wp:list-item -->

<!-- wp:list-item {"className":"is-icon-eye"} -->
<li class="is-icon-eye"><?php esc_html_e( 'Boardroom visibility', 'zoctech' ); ?></li>
<!-- /wp:list-item -->

<!-- wp:list-item {"className":"is-icon-bulb"} -->
<li class="is-icon-bulb"><?php esc_html_e( 'Career growth', 'zoctech' ); ?></li>
<!-- /wp:list-item -->

<!-- wp:list-item {"className":"is-icon-award"} -->
<li class="is-icon-award"><?php esc_html_e( 'Professional recognition', 'zoctech' ); ?></li>
<!-- /wp:list-item --></ul>
<!-- /wp:list --></div>
<!-- /wp:group --></div>
<!-- /wp:group --></section>
<!-- /wp:group -->

<!-- wp:group {"tagName":"section","className":"zoc-home__why","layout":{"type":"default"}} -->
<section class="wp-block-group zoc-home__why"><!-- wp:group {"className":"zoc-lp__wrap","layout":{"type":"default"}} -->
<div class="wp-block-group zoc-lp__wrap"><!-- wp:group {"className":"zoc-home__why-text","layout":{"type":"default"}} -->
<div class="wp-block-group zoc-home__why-text"><!-- wp:paragraph {"className":"zoc-lp__eyebrow"} -->
<p class="zoc-lp__eyebrow"><?php esc_html_e( 'Why ZOC Learnings', 'zoctech' ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:heading -->
<h2 class="wp-block-heading"><?php esc_html_e( 'Why Choose ZOC Learnings for Online IT Training?', 'zoctech' ); ?></h2>
<!-- /wp:heading -->

<!-- wp:paragraph -->
<p><?php esc_html_e( 'Since 2008, ZOC Learnings has empowered professionals and corporates through IT training and certification courses in the USA and Canada. Leadership mentoring and focused programs are designed to drive career advancement, organizational growth and lasting success across industries.', 'zoctech' ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:buttons {"className":"zoc-lp__btns"} -->
<div class="wp-block-buttons zoc-lp__btns"><!-- wp:button {"className":"btn-icon-arrow"} -->
<div class="wp-block-button btn-icon-arrow"><a class="wp-block-button__link wp-element-button" href="#zoc-courses"><?php esc_html_e( 'Explore Now', 'zoctech' ); ?></a></div>
<!-- /wp:button --></div>
<!-- /wp:buttons --></div>
<!-- /wp:group -->

<!-- wp:group {"className":"zoc-home__four","layout":{"type":"default"}} -->
<div class="wp-block-group zoc-home__four"><!-- wp:group {"className":"zoc-home__reason is-icon-globe","layout":{"type":"default"}} -->
<div class="wp-block-group zoc-home__reason is-icon-globe"><!-- wp:heading {"level":3} -->
<h3 class="wp-block-heading"><?php esc_html_e( 'Global Recognition', 'zoctech' ); ?></h3>
<!-- /wp:heading -->

<!-- wp:paragraph -->
<p><?php esc_html_e( 'IT training for certifications that employers trust worldwide.', 'zoctech' ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group -->

<!-- wp:group {"className":"zoc-home__reason is-icon-bulb","layout":{"type":"default"}} -->
<div class="wp-block-group zoc-home__reason is-icon-bulb"><!-- wp:heading {"level":3} -->
<h3 class="wp-block-heading"><?php esc_html_e( 'Expert Mentorship', 'zoctech' ); ?></h3>
<!-- /wp:heading -->

<!-- wp:paragraph -->
<p><?php esc_html_e( 'Personalized guidance from industry veterans.', 'zoctech' ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group -->

<!-- wp:group {"className":"zoc-home__reason is-icon-edit","layout":{"type":"default"}} -->
<div class="wp-block-group zoc-home__reason is-icon-edit"><!-- wp:heading {"level":3} -->
<h3 class="wp-block-heading"><?php esc_html_e( 'Customized Corporate Training Program', 'zoctech' ); ?></h3>
<!-- /wp:heading -->

<!-- wp:paragraph -->
<p><?php esc_html_e( 'Customized online IT training courses for every career path.', 'zoctech' ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group -->

<!-- wp:group {"className":"zoc-home__reason is-icon-chart","layout":{"type":"default"}} -->
<div class="wp-block-group zoc-home__reason is-icon-chart"><!-- wp:heading {"level":3} -->
<h3 class="wp-block-heading"><?php esc_html_e( 'Proven Outcomes', 'zoctech' ); ?></h3>
<!-- /wp:heading -->

<!-- wp:paragraph -->
<p><?php esc_html_e( '6,000+ leaders trained to move into higher roles.', 'zoctech' ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group --></div>
<!-- /wp:group --></div>
<!-- /wp:group --></section>
<!-- /wp:group -->

<!-- wp:group {"tagName":"section","className":"zoc-home__clients","layout":{"type":"default"}} -->
<section class="wp-block-group zoc-home__clients"><!-- wp:group {"className":"zoc-lp__wrap","layout":{"type":"default"}} -->
<div class="wp-block-group zoc-lp__wrap"><!-- wp:group {"className":"zoc-home__head","layout":{"type":"default"}} -->
<div class="wp-block-group zoc-home__head"><!-- wp:paragraph {"className":"zoc-lp__eyebrow"} -->
<p class="zoc-lp__eyebrow"><?php esc_html_e( 'Our Clients', 'zoctech' ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:heading -->
<h2 class="wp-block-heading"><?php esc_html_e( 'Trusted IT Training Center for Leading Companies', 'zoctech' ); ?></h2>
<!-- /wp:heading -->

<!-- wp:paragraph {"className":"zoc-lp__sub"} -->
<p class="zoc-lp__sub"><?php esc_html_e( 'We design individual and corporate training around each client’s requirements, in the USA, Canada and globally.', 'zoctech' ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group --></div>
<!-- /wp:group -->

<!-- wp:group {"className":"zoc-home__view","layout":{"type":"default"}} -->
<div class="wp-block-group zoc-home__view"><!-- wp:group {"className":"zoc-home__row is-logos","layout":{"type":"default"}} -->
<div class="wp-block-group zoc-home__row is-logos"><!-- wp:image {"sizeSlug":"full"} -->
<figure class="wp-block-image size-full"><img src="<?php echo esc_url( get_theme_file_uri( 'assets/images/zoc/pages/client-rogers.webp' ) ); ?>" alt="<?php esc_attr_e( 'Rogers', 'zoctech' ); ?>"/></figure>
<!-- /wp:image -->

<!-- wp:image {"sizeSlug":"full"} -->
<figure class="wp-block-image size-full"><img src="<?php echo esc_url( get_theme_file_uri( 'assets/images/zoc/pages/client-tata-teleservices.webp' ) ); ?>" alt="<?php esc_attr_e( 'Tata Teleservices', 'zoctech' ); ?>"/></figure>
<!-- /wp:image -->

<!-- wp:image {"sizeSlug":"full"} -->
<figure class="wp-block-image size-full"><img src="<?php echo esc_url( get_theme_file_uri( 'assets/images/zoc/pages/client-scotiabank.webp' ) ); ?>" alt="<?php esc_attr_e( 'Scotiabank', 'zoctech' ); ?>"/></figure>
<!-- /wp:image -->

<!-- wp:image {"sizeSlug":"full","className":"is-tall"} -->
<figure class="wp-block-image size-full is-tall"><img src="<?php echo esc_url( get_theme_file_uri( 'assets/images/zoc/pages/client-wipro.webp' ) ); ?>" alt="<?php esc_attr_e( 'Wipro', 'zoctech' ); ?>"/></figure>
<!-- /wp:image -->

<!-- wp:image {"sizeSlug":"full"} -->
<figure class="wp-block-image size-full"><img src="<?php echo esc_url( get_theme_file_uri( 'assets/images/zoc/pages/client-kyndryl.webp' ) ); ?>" alt="<?php esc_attr_e( 'Kyndryl', 'zoctech' ); ?>"/></figure>
<!-- /wp:image -->

<!-- wp:image {"sizeSlug":"full"} -->
<figure class="wp-block-image size-full"><img src="<?php echo esc_url( get_theme_file_uri( 'assets/images/zoc/pages/client-the-royal-bank-of-scotland.webp' ) ); ?>" alt="<?php esc_attr_e( 'The Royal Bank of Scotland', 'zoctech' ); ?>"/></figure>
<!-- /wp:image -->

<!-- wp:image {"sizeSlug":"full"} -->
<figure class="wp-block-image size-full"><img src="<?php echo esc_url( get_theme_file_uri( 'assets/images/zoc/pages/client-tcs-connected-it.webp' ) ); ?>" alt="<?php esc_attr_e( 'TCS Connected IT', 'zoctech' ); ?>"/></figure>
<!-- /wp:image -->

<!-- wp:image {"sizeSlug":"full","className":"is-tall"} -->
<figure class="wp-block-image size-full is-tall"><img src="<?php echo esc_url( get_theme_file_uri( 'assets/images/zoc/pages/client-state-bank-of-india.webp' ) ); ?>" alt="<?php esc_attr_e( 'State Bank of India', 'zoctech' ); ?>"/></figure>
<!-- /wp:image -->

<!-- wp:image {"sizeSlug":"full"} -->
<figure class="wp-block-image size-full"><img src="<?php echo esc_url( get_theme_file_uri( 'assets/images/zoc/pages/client-welspun.webp' ) ); ?>" alt="<?php esc_attr_e( 'Welspun', 'zoctech' ); ?>"/></figure>
<!-- /wp:image -->

<!-- wp:image {"sizeSlug":"full"} -->
<figure class="wp-block-image size-full"><img src="<?php echo esc_url( get_theme_file_uri( 'assets/images/zoc/pages/client-il-fs.webp' ) ); ?>" alt="<?php esc_attr_e( 'IL&FS', 'zoctech' ); ?>"/></figure>
<!-- /wp:image -->

<!-- wp:image {"sizeSlug":"full"} -->
<figure class="wp-block-image size-full"><img src="<?php echo esc_url( get_theme_file_uri( 'assets/images/zoc/pages/client-tulip.webp' ) ); ?>" alt="<?php esc_attr_e( 'Tulip', 'zoctech' ); ?>"/></figure>
<!-- /wp:image -->

<!-- wp:image {"sizeSlug":"full"} -->
<figure class="wp-block-image size-full"><img src="<?php echo esc_url( get_theme_file_uri( 'assets/images/zoc/pages/client-kale-consultants.webp' ) ); ?>" alt="<?php esc_attr_e( 'Kale Consultants', 'zoctech' ); ?>"/></figure>
<!-- /wp:image -->

<!-- wp:image {"sizeSlug":"full"} -->
<figure class="wp-block-image size-full"><img src="<?php echo esc_url( get_theme_file_uri( 'assets/images/zoc/pages/client-accel-frontline.webp' ) ); ?>" alt="<?php esc_attr_e( 'Accel Frontline', 'zoctech' ); ?>"/></figure>
<!-- /wp:image -->

<!-- wp:image {"sizeSlug":"full","className":"is-tall"} -->
<figure class="wp-block-image size-full is-tall"><img src="<?php echo esc_url( get_theme_file_uri( 'assets/images/zoc/pages/client-shcil.webp' ) ); ?>" alt="<?php esc_attr_e( 'SHCIL', 'zoctech' ); ?>"/></figure>
<!-- /wp:image -->

<!-- wp:image {"sizeSlug":"full"} -->
<figure class="wp-block-image size-full"><img src="<?php echo esc_url( get_theme_file_uri( 'assets/images/zoc/pages/client-telecom.webp' ) ); ?>" alt="<?php esc_attr_e( 'Telecom', 'zoctech' ); ?>"/></figure>
<!-- /wp:image --></div>
<!-- /wp:group --></div>
<!-- /wp:group --></section>
<!-- /wp:group -->

<!-- wp:group {"tagName":"section","className":"zoc-home__where","layout":{"type":"default"}} -->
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
<!-- /wp:group -->

<!-- wp:group {"tagName":"section","className":"zoc-home__says","layout":{"type":"default"}} -->
<section class="wp-block-group zoc-home__says"><!-- wp:group {"className":"zoc-lp__wrap","layout":{"type":"default"}} -->
<div class="wp-block-group zoc-lp__wrap"><!-- wp:group {"className":"zoc-home__head","layout":{"type":"default"}} -->
<div class="wp-block-group zoc-home__head"><!-- wp:paragraph {"className":"zoc-lp__eyebrow"} -->
<p class="zoc-lp__eyebrow"><?php esc_html_e( 'Testimonials', 'zoctech' ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:heading -->
<h2 class="wp-block-heading"><?php esc_html_e( 'What Our Learners Say', 'zoctech' ); ?></h2>
<!-- /wp:heading -->

<!-- wp:paragraph {"className":"zoc-lp__sub"} -->
<p class="zoc-lp__sub"><?php esc_html_e( 'Read through the experiences of professionals who trained with us.', 'zoctech' ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group --></div>
<!-- /wp:group -->

<!-- wp:group {"className":"zoc-home__view","layout":{"type":"default"}} -->
<div class="wp-block-group zoc-home__view"><!-- wp:group {"className":"zoc-home__row is-reviews","layout":{"type":"default"}} -->
<div class="wp-block-group zoc-home__row is-reviews"><!-- wp:group {"className":"zoc-home__review","layout":{"type":"default"}} -->
<div class="wp-block-group zoc-home__review"><!-- wp:paragraph {"className":"zoc-home__quote"} -->
<p class="zoc-home__quote"><?php esc_html_e( 'Choosing ZOC Learnings for my PMP IT certification program in Canada turned out to be the smartest move for my professional growth.', 'zoctech' ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:group {"className":"zoc-home__who","layout":{"type":"default"}} -->
<div class="wp-block-group zoc-home__who"><!-- wp:paragraph {"className":"zoc-home__avatar"} -->
<p class="zoc-home__avatar"><?php esc_html_e( 'UM', 'zoctech' ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:paragraph -->
<p><?php echo wp_kses_post( __( '<strong>Unal M</strong><br>Project Manager', 'zoctech' ) ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group --></div>
<!-- /wp:group -->

<!-- wp:group {"className":"zoc-home__review","layout":{"type":"default"}} -->
<div class="wp-block-group zoc-home__review"><!-- wp:paragraph {"className":"zoc-home__sample"} -->
<p class="zoc-home__sample"><?php esc_html_e( 'Sample', 'zoctech' ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:paragraph {"className":"zoc-home__quote"} -->
<p class="zoc-home__quote"><?php esc_html_e( 'The live sessions were clear and well paced. Every topic came with a real project example, so the concepts stayed with me long after class.', 'zoctech' ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:group {"className":"zoc-home__who","layout":{"type":"default"}} -->
<div class="wp-block-group zoc-home__who"><!-- wp:paragraph {"className":"zoc-home__avatar"} -->
<p class="zoc-home__avatar"><?php esc_html_e( 'RS', 'zoctech' ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:paragraph -->
<p><?php echo wp_kses_post( __( '<strong>Dr. Raj S.B</strong><br>ZOC Learnings learner', 'zoctech' ) ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group --></div>
<!-- /wp:group -->

<!-- wp:group {"className":"zoc-home__review","layout":{"type":"default"}} -->
<div class="wp-block-group zoc-home__review"><!-- wp:paragraph {"className":"zoc-home__sample"} -->
<p class="zoc-home__sample"><?php esc_html_e( 'Sample', 'zoctech' ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:paragraph {"className":"zoc-home__quote"} -->
<p class="zoc-home__quote"><?php esc_html_e( 'The instructor answered every question and never rushed us. I could follow the PMP material even though I was new to formal project management.', 'zoctech' ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:group {"className":"zoc-home__who","layout":{"type":"default"}} -->
<div class="wp-block-group zoc-home__who"><!-- wp:paragraph {"className":"zoc-home__avatar"} -->
<p class="zoc-home__avatar"><?php esc_html_e( 'KB', 'zoctech' ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:paragraph -->
<p><?php echo wp_kses_post( __( '<strong>Kiran Bhapkar</strong><br>ZOC Learnings learner', 'zoctech' ) ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group --></div>
<!-- /wp:group -->

<!-- wp:group {"className":"zoc-home__review","layout":{"type":"default"}} -->
<div class="wp-block-group zoc-home__review"><!-- wp:paragraph {"className":"zoc-home__sample"} -->
<p class="zoc-home__sample"><?php esc_html_e( 'Sample', 'zoctech' ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:paragraph {"className":"zoc-home__quote"} -->
<p class="zoc-home__quote"><?php esc_html_e( 'The mock exams were the best part. They showed me where I was weak, and I walked into the real exam knowing what to expect.', 'zoctech' ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:group {"className":"zoc-home__who","layout":{"type":"default"}} -->
<div class="wp-block-group zoc-home__who"><!-- wp:paragraph {"className":"zoc-home__avatar"} -->
<p class="zoc-home__avatar"><?php esc_html_e( 'KC', 'zoctech' ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:paragraph -->
<p><?php echo wp_kses_post( __( '<strong>Kishore Chillal</strong><br>ZOC Learnings learner', 'zoctech' ) ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group --></div>
<!-- /wp:group -->

<!-- wp:group {"className":"zoc-home__review","layout":{"type":"default"}} -->
<div class="wp-block-group zoc-home__review"><!-- wp:paragraph {"className":"zoc-home__sample"} -->
<p class="zoc-home__sample"><?php esc_html_e( 'Sample', 'zoctech' ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:paragraph {"className":"zoc-home__quote"} -->
<p class="zoc-home__quote"><?php esc_html_e( 'Support was quick from start to finish. The team helped with my application, my study plan and every doubt I had along the way.', 'zoctech' ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:group {"className":"zoc-home__who","layout":{"type":"default"}} -->
<div class="wp-block-group zoc-home__who"><!-- wp:paragraph {"className":"zoc-home__avatar"} -->
<p class="zoc-home__avatar"><?php esc_html_e( 'KV', 'zoctech' ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:paragraph -->
<p><?php echo wp_kses_post( __( '<strong>Kishore Vazirani</strong><br>ZOC Learnings learner', 'zoctech' ) ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group --></div>
<!-- /wp:group -->

<!-- wp:group {"className":"zoc-home__review","layout":{"type":"default"}} -->
<div class="wp-block-group zoc-home__review"><!-- wp:paragraph {"className":"zoc-home__sample"} -->
<p class="zoc-home__sample"><?php esc_html_e( 'Sample', 'zoctech' ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:paragraph {"className":"zoc-home__quote"} -->
<p class="zoc-home__quote"><?php esc_html_e( 'The study material was well organised and easy to revise from. I went back to the notes and question bank every evening before the exam.', 'zoctech' ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:group {"className":"zoc-home__who","layout":{"type":"default"}} -->
<div class="wp-block-group zoc-home__who"><!-- wp:paragraph {"className":"zoc-home__avatar"} -->
<p class="zoc-home__avatar"><?php esc_html_e( 'NA', 'zoctech' ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:paragraph -->
<p><?php echo wp_kses_post( __( '<strong>Nitin Anand</strong><br>ZOC Learnings learner', 'zoctech' ) ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group --></div>
<!-- /wp:group -->

<!-- wp:group {"className":"zoc-home__review","layout":{"type":"default"}} -->
<div class="wp-block-group zoc-home__review"><!-- wp:paragraph {"className":"zoc-home__sample"} -->
<p class="zoc-home__sample"><?php esc_html_e( 'Sample', 'zoctech' ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:paragraph {"className":"zoc-home__quote"} -->
<p class="zoc-home__quote"><?php esc_html_e( 'I was working full time, so the class timings mattered a lot. The weekend batches and recordings kept me on track.', 'zoctech' ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:group {"className":"zoc-home__who","layout":{"type":"default"}} -->
<div class="wp-block-group zoc-home__who"><!-- wp:paragraph {"className":"zoc-home__avatar"} -->
<p class="zoc-home__avatar"><?php esc_html_e( 'BK', 'zoctech' ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:paragraph -->
<p><?php echo wp_kses_post( __( '<strong>Barira Khan</strong><br>ZOC Learnings learner', 'zoctech' ) ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group --></div>
<!-- /wp:group -->

<!-- wp:group {"className":"zoc-home__review","layout":{"type":"default"}} -->
<div class="wp-block-group zoc-home__review"><!-- wp:paragraph {"className":"zoc-home__sample"} -->
<p class="zoc-home__sample"><?php esc_html_e( 'Sample', 'zoctech' ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:paragraph {"className":"zoc-home__quote"} -->
<p class="zoc-home__quote"><?php esc_html_e( 'I now use what I learned in my daily work, from planning sprints to managing risks. The course gave me the confidence to lead.', 'zoctech' ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:group {"className":"zoc-home__who","layout":{"type":"default"}} -->
<div class="wp-block-group zoc-home__who"><!-- wp:paragraph {"className":"zoc-home__avatar"} -->
<p class="zoc-home__avatar"><?php esc_html_e( 'PP', 'zoctech' ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:paragraph -->
<p><?php echo wp_kses_post( __( '<strong>Parwaz Patel</strong><br>ZOC Learnings learner', 'zoctech' ) ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group --></div>
<!-- /wp:group --></div>
<!-- /wp:group --></div>
<!-- /wp:group --></section>
<!-- /wp:group --></div>
<!-- /wp:group -->
