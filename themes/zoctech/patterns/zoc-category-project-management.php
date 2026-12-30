<?php
/**
 * Title: ZOC Category: Project Management
 * Slug: zoctech/zoc-category-project-management
 * Description: The Project Management category page: a photo hero, course cards with level, training, exam and entry facts, an introduction with prerequisites, the Market Insights panels, a corporate strip, three blog cards and the FAQs. Every text is a normal block.
 * Categories: zoctech-pages
 * Keywords: zoc, page, category, courses, project management, pmp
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
<figure class="wp-block-image size-full zoc-cat__bg"><img src="<?php echo esc_url( get_theme_file_uri( 'assets/images/zoc/pages/hero-project-management.jpg' ) ); ?>" alt="<?php esc_attr_e( 'Smiling project manager in a red blazer standing in a bright office', 'zoctech' ); ?>"/></figure>
<!-- /wp:image -->

<!-- wp:group {"className":"zoc-lp__wrap","layout":{"type":"default"}} -->
<div class="wp-block-group zoc-lp__wrap"><!-- wp:group {"className":"zoc-cat__copy","layout":{"type":"default"}} -->
<div class="wp-block-group zoc-cat__copy"><!-- wp:paragraph {"className":"zoc-lp__eyebrow"} -->
<p class="zoc-lp__eyebrow"><?php esc_html_e( 'Project & Agile Management', 'zoctech' ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:heading {"level":1} -->
<h1 class="wp-block-heading"><?php esc_html_e( 'Online Project Management Training & Certification Courses', 'zoctech' ); ?></h1>
<!-- /wp:heading -->

<!-- wp:paragraph {"className":"zoc-lp__lead"} -->
<p class="zoc-lp__lead"><?php esc_html_e( 'Project management training teaches you to plan, lead and deliver projects, and prepares you for a recognized certification. Zoc Learnings offers live online courses in PMP, PRINCE2, Agile Scrum Master, SAFe Agilist and ITIL 4 Foundation, so beginners and experienced managers in the USA and Canada can find the right fit.', 'zoctech' ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:list {"className":"zoc-lp__ticks"} -->
<ul class="wp-block-list zoc-lp__ticks"><!-- wp:list-item -->
<li><?php esc_html_e( 'Six certification courses, from first project to enterprise Agile leadership', 'zoctech' ); ?></li>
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
<h2 class="wp-block-heading"><?php esc_html_e( 'Explore Our Project Management Courses', 'zoctech' ); ?></h2>
<!-- /wp:heading -->

<!-- wp:paragraph {"className":"zoc-lp__sub"} -->
<p class="zoc-lp__sub"><?php esc_html_e( 'Compare the level, class hours, exam and entry rules, then open the course that matches where you are today.', 'zoctech' ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:group {"className":"zoc-cat__cards","layout":{"type":"default"}} -->
<div class="wp-block-group zoc-cat__cards"><!-- wp:group {"className":"zoc-cat__card","layout":{"type":"default"}} -->
<div class="wp-block-group zoc-cat__card"><!-- wp:group {"className":"zoc-cat__card-top","layout":{"type":"default"}} -->
<div class="wp-block-group zoc-cat__card-top"><!-- wp:heading {"level":3} -->
<h3 class="wp-block-heading"><?php esc_html_e( 'PMP Certification', 'zoctech' ); ?></h3>
<!-- /wp:heading -->

<!-- wp:paragraph {"className":"zoc-cat__level is-experienced"} -->
<p class="zoc-cat__level is-experienced"><?php esc_html_e( 'Experienced', 'zoctech' ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group -->

<!-- wp:paragraph {"className":"zoc-cat__card-text"} -->
<p class="zoc-cat__card-text"><?php esc_html_e( 'For people who already lead projects and want a widely recognized credential for senior project roles.', 'zoctech' ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:list {"className":"zoc-cat__facts"} -->
<ul class="wp-block-list zoc-cat__facts"><!-- wp:list-item -->
<li><?php echo wp_kses_post( __( '<strong>Training</strong> 35 hours, live online', 'zoctech' ) ); ?></li>
<!-- /wp:list-item -->

<!-- wp:list-item -->
<li><?php echo wp_kses_post( __( '<strong>Exam</strong> 180 questions, 240 minutes', 'zoctech' ) ); ?></li>
<!-- /wp:list-item -->

<!-- wp:list-item -->
<li><?php echo wp_kses_post( __( '<strong>You need</strong> 36 months leading projects with a degree, 60 without', 'zoctech' ) ); ?></li>
<!-- /wp:list-item --></ul>
<!-- /wp:list -->

<!-- wp:buttons {"className":"zoc-lp__btns"} -->
<div class="wp-block-buttons zoc-lp__btns"><!-- wp:button {"className":"btn-icon-arrow"} -->
<div class="wp-block-button btn-icon-arrow"><a class="wp-block-button__link wp-element-button" href="<?php echo esc_url( home_url( '/courses/pmp-certification-training-usa/' ) ); ?>"><?php esc_html_e( 'Explore Course', 'zoctech' ); ?></a></div>
<!-- /wp:button --></div>
<!-- /wp:buttons --></div>
<!-- /wp:group -->

<!-- wp:group {"className":"zoc-cat__card","layout":{"type":"default"}} -->
<div class="wp-block-group zoc-cat__card"><!-- wp:group {"className":"zoc-cat__card-top","layout":{"type":"default"}} -->
<div class="wp-block-group zoc-cat__card-top"><!-- wp:heading {"level":3} -->
<h3 class="wp-block-heading"><?php esc_html_e( 'PRINCE2 Foundation', 'zoctech' ); ?></h3>
<!-- /wp:heading -->

<!-- wp:paragraph {"className":"zoc-cat__level is-beginner"} -->
<p class="zoc-cat__level is-beginner"><?php esc_html_e( 'Beginner', 'zoctech' ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group -->

<!-- wp:paragraph {"className":"zoc-cat__card-text"} -->
<p class="zoc-cat__card-text"><?php esc_html_e( 'Learn a structured way to run any project, from the business case and roles to stages and controls.', 'zoctech' ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:list {"className":"zoc-cat__facts"} -->
<ul class="wp-block-list zoc-cat__facts"><!-- wp:list-item -->
<li><?php echo wp_kses_post( __( '<strong>Training</strong> 24 hours, live online', 'zoctech' ) ); ?></li>
<!-- /wp:list-item -->

<!-- wp:list-item -->
<li><?php echo wp_kses_post( __( '<strong>Exam</strong> 60 questions, 60 minutes', 'zoctech' ) ); ?></li>
<!-- /wp:list-item -->

<!-- wp:list-item -->
<li><?php echo wp_kses_post( __( '<strong>You need</strong> No prerequisites', 'zoctech' ) ); ?></li>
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
<h3 class="wp-block-heading"><?php esc_html_e( 'PRINCE2 Practitioner', 'zoctech' ); ?></h3>
<!-- /wp:heading -->

<!-- wp:paragraph {"className":"zoc-cat__level is-intermediate"} -->
<p class="zoc-cat__level is-intermediate"><?php esc_html_e( 'Intermediate', 'zoctech' ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group -->

<!-- wp:paragraph {"className":"zoc-cat__card-text"} -->
<p class="zoc-cat__card-text"><?php esc_html_e( 'Go beyond the terms and practice tailoring PRINCE2 to real project scenarios, risks and team sizes.', 'zoctech' ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:list {"className":"zoc-cat__facts"} -->
<ul class="wp-block-list zoc-cat__facts"><!-- wp:list-item -->
<li><?php echo wp_kses_post( __( '<strong>Training</strong> 16 hours, live online', 'zoctech' ) ); ?></li>
<!-- /wp:list-item -->

<!-- wp:list-item -->
<li><?php echo wp_kses_post( __( '<strong>Exam</strong> Open book, 150 minutes', 'zoctech' ) ); ?></li>
<!-- /wp:list-item -->

<!-- wp:list-item -->
<li><?php echo wp_kses_post( __( '<strong>You need</strong> PRINCE2 Foundation, PMP or CAPM', 'zoctech' ) ); ?></li>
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
<h3 class="wp-block-heading"><?php esc_html_e( 'Agile Scrum Master', 'zoctech' ); ?></h3>
<!-- /wp:heading -->

<!-- wp:paragraph {"className":"zoc-cat__level is-intermediate"} -->
<p class="zoc-cat__level is-intermediate"><?php esc_html_e( 'Intermediate', 'zoctech' ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group -->

<!-- wp:paragraph {"className":"zoc-cat__card-text"} -->
<p class="zoc-cat__card-text"><?php esc_html_e( 'Run sprints, remove blockers and coach a Scrum team that delivers working results every few weeks.', 'zoctech' ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:list {"className":"zoc-cat__facts"} -->
<ul class="wp-block-list zoc-cat__facts"><!-- wp:list-item -->
<li><?php echo wp_kses_post( __( '<strong>Training</strong> 16 hours, live online', 'zoctech' ) ); ?></li>
<!-- /wp:list-item -->

<!-- wp:list-item -->
<li><?php echo wp_kses_post( __( '<strong>Exam</strong> Scenario-based multiple choice', 'zoctech' ) ); ?></li>
<!-- /wp:list-item -->

<!-- wp:list-item -->
<li><?php echo wp_kses_post( __( '<strong>You need</strong> No prerequisites, basic Agile knowledge helps', 'zoctech' ) ); ?></li>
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
<h3 class="wp-block-heading"><?php esc_html_e( 'SAFe Agilist', 'zoctech' ); ?></h3>
<!-- /wp:heading -->

<!-- wp:paragraph {"className":"zoc-cat__level is-experienced"} -->
<p class="zoc-cat__level is-experienced"><?php esc_html_e( 'Experienced', 'zoctech' ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group -->

<!-- wp:paragraph {"className":"zoc-cat__card-text"} -->
<p class="zoc-cat__card-text"><?php esc_html_e( 'Lead Agile across many teams at once, with shared planning, priorities and a single delivery rhythm.', 'zoctech' ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:list {"className":"zoc-cat__facts"} -->
<ul class="wp-block-list zoc-cat__facts"><!-- wp:list-item -->
<li><?php echo wp_kses_post( __( '<strong>Training</strong> 16 hours, live online', 'zoctech' ) ); ?></li>
<!-- /wp:list-item -->

<!-- wp:list-item -->
<li><?php echo wp_kses_post( __( '<strong>Exam</strong> 45 questions, 90 minutes', 'zoctech' ) ); ?></li>
<!-- /wp:list-item -->

<!-- wp:list-item -->
<li><?php echo wp_kses_post( __( '<strong>You need</strong> No prerequisites, Agile experience helps', 'zoctech' ) ); ?></li>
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
<h3 class="wp-block-heading"><?php esc_html_e( 'ITIL 4 Foundation', 'zoctech' ); ?></h3>
<!-- /wp:heading -->

<!-- wp:paragraph {"className":"zoc-cat__level is-beginner"} -->
<p class="zoc-cat__level is-beginner"><?php esc_html_e( 'Beginner', 'zoctech' ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group -->

<!-- wp:paragraph {"className":"zoc-cat__card-text"} -->
<p class="zoc-cat__card-text"><?php esc_html_e( 'Understand how IT services are planned, delivered and improved, so projects land well.', 'zoctech' ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:list {"className":"zoc-cat__facts"} -->
<ul class="wp-block-list zoc-cat__facts"><!-- wp:list-item -->
<li><?php echo wp_kses_post( __( '<strong>Training</strong> 16 hours, live online', 'zoctech' ) ); ?></li>
<!-- /wp:list-item -->

<!-- wp:list-item -->
<li><?php echo wp_kses_post( __( '<strong>Exam</strong> 40 questions, 60 minutes', 'zoctech' ) ); ?></li>
<!-- /wp:list-item -->

<!-- wp:list-item -->
<li><?php echo wp_kses_post( __( '<strong>You need</strong> No prerequisites', 'zoctech' ) ); ?></li>
<!-- /wp:list-item --></ul>
<!-- /wp:list -->

<!-- wp:buttons {"className":"zoc-lp__btns"} -->
<div class="wp-block-buttons zoc-lp__btns"><!-- wp:button {"className":"btn-icon-arrow"} -->
<div class="wp-block-button btn-icon-arrow"><a class="wp-block-button__link wp-element-button" href="<?php echo esc_url( home_url( '/contact-us/' ) ); ?>"><?php esc_html_e( 'Explore Course', 'zoctech' ); ?></a></div>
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
<h2 class="wp-block-heading"><?php esc_html_e( 'What Is Project Management Training?', 'zoctech' ); ?></h2>
<!-- /wp:heading -->

<!-- wp:group {"className":"zoc-cat__text","layout":{"type":"default"}} -->
<div class="wp-block-group zoc-cat__text"><!-- wp:paragraph -->
<p><?php esc_html_e( 'Project management training is structured learning that shows you how to take a piece of work from idea to finished result, on time and within budget. It covers planning, scheduling, budgeting, risk management and team coordination, along with modern approaches such as Agile and Scrum for projects where requirements keep changing.', 'zoctech' ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:paragraph -->
<p><?php esc_html_e( 'Courses follow recognized approaches such as PMP, PRINCE2, Scrum and SAFe, so the skills carry over to almost any industry. The training suits coordinators, team leads, engineers and IT professionals. Beginners can start at foundation level, while experienced managers can prepare for PMP.', 'zoctech' ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group -->

<!-- wp:group {"className":"zoc-cat__pre","layout":{"type":"default"}} -->
<div class="wp-block-group zoc-cat__pre"><!-- wp:group {"className":"zoc-cat__pre-list","layout":{"type":"default"}} -->
<div class="wp-block-group zoc-cat__pre-list"><!-- wp:heading {"level":3} -->
<h3 class="wp-block-heading"><?php esc_html_e( 'Prerequisites', 'zoctech' ); ?></h3>
<!-- /wp:heading -->

<!-- wp:list {"className":"zoc-cat__checks"} -->
<ul class="wp-block-list zoc-cat__checks"><!-- wp:list-item -->
<li><?php esc_html_e( 'Basic understanding of business or project workflows', 'zoctech' ); ?></li>
<!-- /wp:list-item -->

<!-- wp:list-item -->
<li><?php esc_html_e( 'No earlier certification needed for beginner courses', 'zoctech' ); ?></li>
<!-- /wp:list-item -->

<!-- wp:list-item -->
<li><?php esc_html_e( 'PRINCE2 Foundation, PMP or CAPM for PRINCE2 Practitioner', 'zoctech' ); ?></li>
<!-- /wp:list-item -->

<!-- wp:list-item -->
<li><?php esc_html_e( '36 to 60 months of leading projects for PMP', 'zoctech' ); ?></li>
<!-- /wp:list-item --></ul>
<!-- /wp:list --></div>
<!-- /wp:group -->

<!-- wp:group {"className":"zoc-cat__side","layout":{"type":"default"}} -->
<div class="wp-block-group zoc-cat__side"><!-- wp:group {"className":"zoc-cat__gov","layout":{"type":"default"}} -->
<div class="wp-block-group zoc-cat__gov"><!-- wp:paragraph -->
<p><?php echo wp_kses_post( __( '<strong>Governing Body</strong><br>For PMP certification', 'zoctech' ) ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:image {"sizeSlug":"full"} -->
<figure class="wp-block-image size-full"><img src="<?php echo esc_url( get_theme_file_uri( 'assets/images/zoc/pages/logo-pmi.webp' ) ); ?>" alt="<?php esc_attr_e( 'Project Management Institute', 'zoctech' ); ?>"/></figure>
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

<!-- wp:group {"tagName":"section","anchor":"market-insights","className":"zoc-page zoc-snap zoc-snap--blocks is-pm","layout":{"type":"default"}} -->
<section id="market-insights" class="wp-block-group zoc-page zoc-snap zoc-snap--blocks is-pm"><!-- wp:group {"className":"zoc-snap__card","layout":{"type":"default"}} -->
<div class="wp-block-group zoc-snap__card"><!-- wp:paragraph {"className":"zoc-eyebrow zoc-center"} -->
<p class="zoc-eyebrow zoc-center"><?php esc_html_e( 'Market Insights', 'zoctech' ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:heading {"className":"zoc-h2 zoc-center"} -->
<h2 class="wp-block-heading zoc-h2 zoc-center"><?php esc_html_e( 'Project Management Career Impact Snapshot', 'zoctech' ); ?></h2>
<!-- /wp:heading -->

<!-- wp:paragraph {"className":"zoc-sub zoc-center"} -->
<p class="zoc-sub zoc-center"><?php esc_html_e( 'Boost Your Career with Our Project Management Courses', 'zoctech' ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:group {"className":"zoc-snap__row zoc-snap__row--top","layout":{"type":"default"}} -->
<div class="wp-block-group zoc-snap__row zoc-snap__row--top"><!-- wp:group {"className":"zoc-snap__panel zoc-snap__demand","layout":{"type":"default"}} -->
<div class="wp-block-group zoc-snap__panel zoc-snap__demand"><!-- wp:group {"className":"zoc-snap__donut","layout":{"type":"default"}} -->
<div class="wp-block-group zoc-snap__donut"><!-- wp:group {"className":"zoc-snap__donut-in","layout":{"type":"default"}} -->
<div class="wp-block-group zoc-snap__donut-in"><!-- wp:paragraph -->
<p><?php echo wp_kses_post( __( '<strong>30.5%</strong> in Manufacturing', 'zoctech' ) ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group --></div>
<!-- /wp:group -->

<!-- wp:group {"className":"zoc-snap__demand-body","layout":{"type":"default"}} -->
<div class="wp-block-group zoc-snap__demand-body"><!-- wp:heading {"level":3,"className":"zoc-snap__head"} -->
<h3 class="wp-block-heading zoc-snap__head"><?php esc_html_e( 'Industry & Job Demand', 'zoctech' ); ?></h3>
<!-- /wp:heading -->

<!-- wp:list {"className":"zoc-snap__legend"} -->
<ul class="wp-block-list zoc-snap__legend"><!-- wp:list-item -->
<li><?php echo wp_kses_post( __( 'Manufacturing <strong>30.5%</strong>', 'zoctech' ) ); ?></li>
<!-- /wp:list-item -->

<!-- wp:list-item -->
<li><?php echo wp_kses_post( __( 'IT Services <strong>19.9%</strong>', 'zoctech' ) ); ?></li>
<!-- /wp:list-item -->

<!-- wp:list-item -->
<li><?php echo wp_kses_post( __( 'Professional Services <strong>19.8%</strong>', 'zoctech' ) ); ?></li>
<!-- /wp:list-item -->

<!-- wp:list-item -->
<li><?php echo wp_kses_post( __( 'Construction <strong>15.9%</strong>', 'zoctech' ) ); ?></li>
<!-- /wp:list-item -->

<!-- wp:list-item -->
<li><?php echo wp_kses_post( __( 'Finance &amp; Banking <strong>13.8%</strong>', 'zoctech' ) ); ?></li>
<!-- /wp:list-item --></ul>
<!-- /wp:list --></div>
<!-- /wp:group --></div>
<!-- /wp:group -->

<!-- wp:group {"className":"zoc-snap__panel zoc-snap__salary","layout":{"type":"default"}} -->
<div class="wp-block-group zoc-snap__panel zoc-snap__salary"><!-- wp:heading {"level":3,"className":"zoc-snap__head"} -->
<h3 class="wp-block-heading zoc-snap__head"><?php esc_html_e( 'Project Roles in Canada', 'zoctech' ); ?></h3>
<!-- /wp:heading -->

<!-- wp:list {"className":"zoc-snap__bars"} -->
<ul class="wp-block-list zoc-snap__bars"><!-- wp:list-item -->
<li><?php echo wp_kses_post( __( '<strong>452K</strong> 2025', 'zoctech' ) ); ?></li>
<!-- /wp:list-item -->

<!-- wp:list-item -->
<li><?php echo wp_kses_post( __( '<strong>540K</strong> 2035 (low)', 'zoctech' ) ); ?></li>
<!-- /wp:list-item -->

<!-- wp:list-item {"className":"is-top"} -->
<li class="is-top"><?php echo wp_kses_post( __( '<strong>567K</strong> 2035 (high)', 'zoctech' ) ); ?></li>
<!-- /wp:list-item --></ul>
<!-- /wp:list --></div>
<!-- /wp:group --></div>
<!-- /wp:group -->

<!-- wp:list {"className":"zoc-snap__stats"} -->
<ul class="wp-block-list zoc-snap__stats"><!-- wp:list-item {"className":"is-icon-briefcase"} -->
<li class="is-icon-briefcase"><?php echo wp_kses_post( __( '<strong>17%</strong> Higher Median Pay with PMP', 'zoctech' ) ); ?></li>
<!-- /wp:list-item -->

<!-- wp:list-item {"className":"is-icon-coin"} -->
<li class="is-icon-coin"><?php echo wp_kses_post( __( '<strong>171K</strong> Project Talent Gap in Canada by 2035', 'zoctech' ) ); ?></li>
<!-- /wp:list-item -->

<!-- wp:list-item {"className":"is-icon-trend"} -->
<li class="is-icon-trend"><?php echo wp_kses_post( __( '<strong>25%</strong> Demand Growth in Canada by 2035', 'zoctech' ) ); ?></li>
<!-- /wp:list-item --></ul>
<!-- /wp:list -->

<!-- wp:group {"className":"zoc-snap__row","layout":{"type":"default"}} -->
<div class="wp-block-group zoc-snap__row"><!-- wp:group {"className":"zoc-snap__panel zoc-snap__trend","layout":{"type":"default"}} -->
<div class="wp-block-group zoc-snap__panel zoc-snap__trend"><!-- wp:heading {"level":3,"className":"zoc-snap__head"} -->
<h3 class="wp-block-heading zoc-snap__head"><?php esc_html_e( 'Industry & Job Demand Trends', 'zoctech' ); ?></h3>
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
<li><?php esc_html_e( 'Entry Level', 'zoctech' ); ?></li>
<!-- /wp:list-item -->

<!-- wp:list-item -->
<li><?php esc_html_e( 'Project Manager', 'zoctech' ); ?></li>
<!-- /wp:list-item -->

<!-- wp:list-item -->
<li><?php esc_html_e( 'Program Manager', 'zoctech' ); ?></li>
<!-- /wp:list-item -->

<!-- wp:list-item -->
<li><?php esc_html_e( 'Program Director', 'zoctech' ); ?></li>
<!-- /wp:list-item --></ul>
<!-- /wp:list --></div>
<!-- /wp:group -->

<!-- wp:group {"className":"zoc-snap__trend-side","layout":{"type":"default"}} -->
<div class="wp-block-group zoc-snap__trend-side"><!-- wp:group {"className":"zoc-snap__fig","layout":{"type":"default"}} -->
<div class="wp-block-group zoc-snap__fig"><!-- wp:paragraph {"className":"zoc-snap__fig-n"} -->
<p class="zoc-snap__fig-n"><?php esc_html_e( 'Up to 30M', 'zoctech' ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:paragraph {"className":"zoc-snap__fig-text"} -->
<p class="zoc-snap__fig-text"><?php esc_html_e( 'new project professionals needed globally by 2035', 'zoctech' ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group -->

<!-- wp:list {"className":"zoc-snap__tags"} -->
<ul class="wp-block-list zoc-snap__tags"><!-- wp:list-item -->
<li><?php esc_html_e( 'PMP', 'zoctech' ); ?></li>
<!-- /wp:list-item -->

<!-- wp:list-item -->
<li><?php esc_html_e( 'PRINCE2', 'zoctech' ); ?></li>
<!-- /wp:list-item -->

<!-- wp:list-item -->
<li><?php esc_html_e( 'ITIL', 'zoctech' ); ?></li>
<!-- /wp:list-item -->

<!-- wp:list-item -->
<li><?php esc_html_e( 'Agile', 'zoctech' ); ?></li>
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
<li><?php esc_html_e( 'Project Managers', 'zoctech' ); ?></li>
<!-- /wp:list-item -->

<!-- wp:list-item -->
<li><?php esc_html_e( 'Program Managers', 'zoctech' ); ?></li>
<!-- /wp:list-item -->

<!-- wp:list-item -->
<li><?php esc_html_e( 'IT Project Managers', 'zoctech' ); ?></li>
<!-- /wp:list-item -->

<!-- wp:list-item -->
<li><?php esc_html_e( 'Construction Project Managers', 'zoctech' ); ?></li>
<!-- /wp:list-item -->

<!-- wp:list-item -->
<li><?php esc_html_e( 'PMO Analysts / Leads', 'zoctech' ); ?></li>
<!-- /wp:list-item -->

<!-- wp:list-item -->
<li><?php esc_html_e( 'Project Coordinators', 'zoctech' ); ?></li>
<!-- /wp:list-item -->

<!-- wp:list-item -->
<li><?php esc_html_e( 'Delivery Managers', 'zoctech' ); ?></li>
<!-- /wp:list-item --></ul>
<!-- /wp:list --></div>
<!-- /wp:group --></div>
<!-- /wp:group --></div>
<!-- /wp:group --></section>
<!-- /wp:group -->

<?php
echo Zoctech\Theme\Modules\Patterns\SyncedSections::block( // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- block comment built from an ID, a fixed slug and escaped text.
	'zoc-cta-corporate',
	[
		'Heading' => [ 'content' => esc_html__( 'Corporate Project Management Training', 'zoctech' ) ],
		'Text'    => [ 'content' => esc_html__( 'Train your whole team in PMP, PRINCE2, Agile or ITIL, around your deadlines.', 'zoctech' ) ],
	]
);
?>

<!-- wp:group {"tagName":"section","className":"zoc-cat__blogs","layout":{"type":"default"}} -->
<section class="wp-block-group zoc-cat__blogs"><!-- wp:group {"className":"zoc-lp__wrap","layout":{"type":"default"}} -->
<div class="wp-block-group zoc-lp__wrap"><!-- wp:paragraph {"className":"zoc-lp__eyebrow"} -->
<p class="zoc-lp__eyebrow"><?php esc_html_e( 'Our Blogs', 'zoctech' ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:heading -->
<h2 class="wp-block-heading"><?php esc_html_e( 'Related Project Management Blogs', 'zoctech' ); ?></h2>
<!-- /wp:heading -->

<!-- wp:group {"className":"zoc-cat__blog-grid","layout":{"type":"default"}} -->
<div class="wp-block-group zoc-cat__blog-grid"><!-- wp:group {"className":"zoc-cat__blog","layout":{"type":"default"}} -->
<div class="wp-block-group zoc-cat__blog"><!-- wp:image {"sizeSlug":"full"} -->
<figure class="wp-block-image size-full"><img src="<?php echo esc_url( get_theme_file_uri( 'assets/images/zoc/pages/blog-pmp-guide.webp' ) ); ?>" alt="<?php esc_attr_e( 'Two colleagues planning with sticky notes', 'zoctech' ); ?>"/></figure>
<!-- /wp:image -->

<!-- wp:group {"className":"zoc-cat__blog-text","layout":{"type":"default"}} -->
<div class="wp-block-group zoc-cat__blog-text"><!-- wp:heading {"level":3} -->
<h3 class="wp-block-heading"><a href="<?php echo esc_url( home_url( '/blogs/pmp-certification-guide/' ) ); ?>"><?php esc_html_e( 'PMP Certification Guide: Requirements, New Exam and Study Plan', 'zoctech' ); ?></a></h3>
<!-- /wp:heading -->

<!-- wp:paragraph {"className":"zoc-cat__more"} -->
<p class="zoc-cat__more"><?php esc_html_e( 'Read More »', 'zoctech' ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group --></div>
<!-- /wp:group -->

<!-- wp:group {"className":"zoc-cat__blog","layout":{"type":"default"}} -->
<div class="wp-block-group zoc-cat__blog"><!-- wp:image {"sizeSlug":"full"} -->
<figure class="wp-block-image size-full"><img src="<?php echo esc_url( get_theme_file_uri( 'assets/images/zoc/pages/blog-pm-2.webp' ) ); ?>" alt="<?php esc_attr_e( 'Person facing a wall of software icons', 'zoctech' ); ?>"/></figure>
<!-- /wp:image -->

<!-- wp:group {"className":"zoc-cat__blog-text","layout":{"type":"default"}} -->
<div class="wp-block-group zoc-cat__blog-text"><!-- wp:heading {"level":3} -->
<h3 class="wp-block-heading"><a href="https://zoctech.com/blog/difference-between-scrum-safe/"><?php esc_html_e( 'Difference between Scrum and SAFe', 'zoctech' ); ?></a></h3>
<!-- /wp:heading -->

<!-- wp:paragraph {"className":"zoc-cat__more"} -->
<p class="zoc-cat__more"><?php esc_html_e( 'Read More »', 'zoctech' ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group --></div>
<!-- /wp:group -->

<!-- wp:group {"className":"zoc-cat__blog","layout":{"type":"default"}} -->
<div class="wp-block-group zoc-cat__blog"><!-- wp:image {"sizeSlug":"full"} -->
<figure class="wp-block-image size-full"><img src="<?php echo esc_url( get_theme_file_uri( 'assets/images/zoc/pages/blog-pm-3.webp' ) ); ?>" alt="<?php esc_attr_e( 'Man in a suit holding a tablet', 'zoctech' ); ?>"/></figure>
<!-- /wp:image -->

<!-- wp:group {"className":"zoc-cat__blog-text","layout":{"type":"default"}} -->
<div class="wp-block-group zoc-cat__blog-text"><!-- wp:heading {"level":3} -->
<h3 class="wp-block-heading"><a href="https://zoctech.com/blog/5-top-project-management-certifications/"><?php esc_html_e( 'Top 5 Project Management Certifications Programs', 'zoctech' ); ?></a></h3>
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

<?php echo Zoctech\Theme\Modules\Patterns\SyncedSections::block( 'zoc-faq-project-management' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- block comment built from an ID or a fixed slug. ?></div>
<!-- /wp:group -->
