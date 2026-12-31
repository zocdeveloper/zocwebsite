<?php
/**
 * Title: ZOC About Page
 * Slug: zoctech/zoc-about-page
 * Description: The ZOC Learnings About Us page: a photo hero, who we are with the key numbers, vision and mission, four cards for what we offer, and the FAQs. Every text is a normal block.
 * Categories: zoctech-pages
 * Keywords: zoc, page, about, vision, mission, faq
 * Block Types: core/post-content
 * Viewport Width: 1440
 *
 * @package Zoctech\Theme
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}
?>
<!-- wp:group {"align":"full","className":"zoc-lp zoc-cat zoc-about","layout":{"type":"default"}} -->
<div class="wp-block-group alignfull zoc-lp zoc-cat zoc-about"><!-- wp:group {"tagName":"section","className":"zoc-cat__hero","layout":{"type":"default"}} -->
<section class="wp-block-group zoc-cat__hero"><!-- wp:image {"sizeSlug":"full","className":"zoc-cat__bg"} -->
<figure class="wp-block-image size-full zoc-cat__bg"><img src="<?php echo esc_url( get_theme_file_uri( 'assets/images/zoc/pages/hero-about.webp' ) ); ?>" alt="<?php esc_attr_e( 'Team training session around a table with laptops, a shared screen and planning notes', 'zoctech' ); ?>"/></figure>
<!-- /wp:image -->

<!-- wp:group {"className":"zoc-lp__wrap","layout":{"type":"default"}} -->
<div class="wp-block-group zoc-lp__wrap"><!-- wp:group {"className":"zoc-cat__copy","layout":{"type":"default"}} -->
<div class="wp-block-group zoc-cat__copy"><!-- wp:paragraph {"className":"zoc-lp__eyebrow"} -->
<p class="zoc-lp__eyebrow"><?php esc_html_e( 'Live Online IT Training', 'zoctech' ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:heading {"level":1} -->
<h1 class="wp-block-heading"><?php esc_html_e( 'About Zoc Learnings', 'zoctech' ); ?></h1>
<!-- /wp:heading -->

<!-- wp:paragraph {"className":"zoc-lp__lead"} -->
<p class="zoc-lp__lead"><?php esc_html_e( 'Zoc Learnings is one of the largest independent, global IT Training and Certification Course provider companies with a strong presence across Canada, USA, Asia, the Middle East and beyond. With over 18+ years of experience, we continue to build future-ready professionals through practical learning and tailored skill development.', 'zoctech' ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:list {"className":"zoc-lp__ticks"} -->
<ul class="wp-block-list zoc-lp__ticks"><!-- wp:list-item -->
<li><?php esc_html_e( 'Live, instructor-led classes planned around a full-time working week', 'zoctech' ); ?></li>
<!-- /wp:list-item -->

<!-- wp:list-item -->
<li><?php esc_html_e( 'One-to-one mentoring from your first call to exam day', 'zoctech' ); ?></li>
<!-- /wp:list-item -->

<!-- wp:list-item -->
<li><?php esc_html_e( 'Courses for individuals and private training for whole teams', 'zoctech' ); ?></li>
<!-- /wp:list-item --></ul>
<!-- /wp:list -->

<!-- wp:buttons {"className":"zoc-lp__btns"} -->
<div class="wp-block-buttons zoc-lp__btns"><!-- wp:button {"className":"btn-icon-arrow is-light"} -->
<div class="wp-block-button btn-icon-arrow is-light"><a class="wp-block-button__link wp-element-button" href="#zoc-offer"><?php esc_html_e( 'Explore Our Courses', 'zoctech' ); ?></a></div>
<!-- /wp:button -->

<!-- wp:button {"className":"btn-no-icon is-ghost"} -->
<div class="wp-block-button btn-no-icon is-ghost"><a class="wp-block-button__link wp-element-button" href="<?php echo esc_url( home_url( '/contact-us/' ) ); ?>"><?php esc_html_e( 'Let’s Connect', 'zoctech' ); ?></a></div>
<!-- /wp:button --></div>
<!-- /wp:buttons --></div>
<!-- /wp:group --></div>
<!-- /wp:group --></section>
<!-- /wp:group -->

<!-- wp:group {"tagName":"section","className":"zoc-about__who","layout":{"type":"default"}} -->
<section class="wp-block-group zoc-about__who"><!-- wp:group {"className":"zoc-lp__wrap zoc-about__who-grid","layout":{"type":"default"}} -->
<div class="wp-block-group zoc-lp__wrap zoc-about__who-grid"><!-- wp:group {"className":"zoc-about__who-text","layout":{"type":"default"}} -->
<div class="wp-block-group zoc-about__who-text"><!-- wp:paragraph {"className":"zoc-lp__eyebrow"} -->
<p class="zoc-lp__eyebrow"><?php esc_html_e( 'Who We Are', 'zoctech' ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:heading -->
<h2 class="wp-block-heading"><?php esc_html_e( 'Empowering Professionals Beyond Certifications', 'zoctech' ); ?></h2>
<!-- /wp:heading -->

<!-- wp:paragraph -->
<p><?php esc_html_e( 'Passing the exam matters, but it is only part of the job. Our courses also build the judgment you need afterwards, when a project runs late, a control fails an audit or a team is planning its first sprint.', 'zoctech' ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:paragraph -->
<p><?php esc_html_e( 'We teach project managers, auditors, security specialists and IT leaders. Many of them study while working full time, so we keep classes online, set the schedule in advance and tie each exam topic to a situation from real work.', 'zoctech' ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:paragraph -->
<p><?php esc_html_e( 'You leave ready for the exam, and better prepared for the role that comes after it.', 'zoctech' ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group -->

<!-- wp:list {"className":"zoc-about__nums"} -->
<ul class="wp-block-list zoc-about__nums"><!-- wp:list-item -->
<li><strong><?php esc_html_e( '6,000+', 'zoctech' ); ?></strong> <?php esc_html_e( 'Leaders trained', 'zoctech' ); ?></li>
<!-- /wp:list-item -->

<!-- wp:list-item -->
<li><strong><?php esc_html_e( '18+', 'zoctech' ); ?></strong> <?php esc_html_e( 'Years of experience', 'zoctech' ); ?></li>
<!-- /wp:list-item -->

<!-- wp:list-item -->
<li><strong><?php esc_html_e( '15+', 'zoctech' ); ?></strong> <?php esc_html_e( 'Countries with our learners', 'zoctech' ); ?></li>
<!-- /wp:list-item -->

<!-- wp:list-item -->
<li><strong><?php esc_html_e( '329+', 'zoctech' ); ?></strong> <?php esc_html_e( 'Corporates trained', 'zoctech' ); ?></li>
<!-- /wp:list-item -->

<!-- wp:list-item -->
<li><strong><?php esc_html_e( '4.9/5', 'zoctech' ); ?></strong> <?php esc_html_e( 'Learner rating', 'zoctech' ); ?></li>
<!-- /wp:list-item --></ul>
<!-- /wp:list --></div>
<!-- /wp:group --></section>
<!-- /wp:group -->

<!-- wp:group {"tagName":"section","className":"zoc-about__drive","layout":{"type":"default"}} -->
<section class="wp-block-group zoc-about__drive"><!-- wp:group {"className":"zoc-lp__wrap","layout":{"type":"default"}} -->
<div class="wp-block-group zoc-lp__wrap"><!-- wp:paragraph {"className":"zoc-lp__eyebrow"} -->
<p class="zoc-lp__eyebrow"><?php esc_html_e( 'About Us', 'zoctech' ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:heading -->
<h2 class="wp-block-heading"><?php esc_html_e( 'What Drives Zoc Learnings', 'zoctech' ); ?></h2>
<!-- /wp:heading -->

<!-- wp:paragraph {"className":"zoc-lp__sub"} -->
<p class="zoc-lp__sub"><?php esc_html_e( 'We teach two fields, project management and cybersecurity, and keep our attention on doing those well. Before you enroll, an advisor looks at your experience and goals, then suggests the certification that fits where you want to go next.', 'zoctech' ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:group {"className":"zoc-about__vm","layout":{"type":"default"}} -->
<div class="wp-block-group zoc-about__vm"><!-- wp:group {"className":"zoc-about__vm-card is-icon-eye","layout":{"type":"default"}} -->
<div class="wp-block-group zoc-about__vm-card is-icon-eye"><!-- wp:heading {"level":3} -->
<h3 class="wp-block-heading"><?php esc_html_e( 'Our Vision', 'zoctech' ); ?></h3>
<!-- /wp:heading -->

<!-- wp:paragraph -->
<p><?php esc_html_e( 'To empower professionals and organizations worldwide through accessible, practical and innovative learning.', 'zoctech' ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group -->

<!-- wp:group {"className":"zoc-about__vm-card is-icon-target","layout":{"type":"default"}} -->
<div class="wp-block-group zoc-about__vm-card is-icon-target"><!-- wp:heading {"level":3} -->
<h3 class="wp-block-heading"><?php esc_html_e( 'Our Mission', 'zoctech' ); ?></h3>
<!-- /wp:heading -->

<!-- wp:paragraph -->
<p><?php esc_html_e( 'To deliver transformative education that bridges skill gaps, fosters leadership and accelerates career growth through globally recognized certifications.', 'zoctech' ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group --></div>
<!-- /wp:group --></div>
<!-- /wp:group --></section>
<!-- /wp:group -->

<!-- wp:group {"tagName":"section","anchor":"zoc-offer","className":"zoc-about__offer","layout":{"type":"default"}} -->
<section id="zoc-offer" class="wp-block-group zoc-about__offer"><!-- wp:group {"className":"zoc-lp__wrap zoc-about__offer-grid","layout":{"type":"default"}} -->
<div class="wp-block-group zoc-lp__wrap zoc-about__offer-grid"><!-- wp:group {"className":"zoc-about__offer-text","layout":{"type":"default"}} -->
<div class="wp-block-group zoc-about__offer-text"><!-- wp:paragraph {"className":"zoc-lp__eyebrow"} -->
<p class="zoc-lp__eyebrow"><?php esc_html_e( 'What We Offer', 'zoctech' ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:heading -->
<h2 class="wp-block-heading"><?php esc_html_e( 'Training for You or Your Whole Team', 'zoctech' ); ?></h2>
<!-- /wp:heading -->

<!-- wp:paragraph -->
<p><?php esc_html_e( 'Pick a course for your own career or a private program for your company. Every course price covers the training and the exam fee together, so you know the full cost before you start.', 'zoctech' ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:buttons {"className":"zoc-lp__btns"} -->
<div class="wp-block-buttons zoc-lp__btns"><!-- wp:button {"className":"btn-icon-arrow"} -->
<div class="wp-block-button btn-icon-arrow"><a class="wp-block-button__link wp-element-button" href="<?php echo esc_url( home_url( '/contact-us/' ) ); ?>"><?php esc_html_e( 'Talk to Advisor', 'zoctech' ); ?></a></div>
<!-- /wp:button --></div>
<!-- /wp:buttons --></div>
<!-- /wp:group -->

<!-- wp:group {"className":"zoc-about__cards","layout":{"type":"default"}} -->
<div class="wp-block-group zoc-about__cards"><!-- wp:group {"className":"zoc-about__card is-icon-panels","layout":{"type":"default"}} -->
<div class="wp-block-group zoc-about__card is-icon-panels"><!-- wp:heading {"level":3} -->
<h3 class="wp-block-heading"><a href="<?php echo esc_url( home_url( '/category/project-management/' ) ); ?>"><?php esc_html_e( 'Project & Agile Management', 'zoctech' ); ?></a></h3>
<!-- /wp:heading -->

<!-- wp:paragraph {"className":"zoc-about__card-text"} -->
<p class="zoc-about__card-text"><?php esc_html_e( 'PMP, PRINCE2, Agile Scrum Master, SAFe Agilist and ITIL 4 Foundation.', 'zoctech' ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:paragraph {"className":"zoc-about__card-more"} -->
<p class="zoc-about__card-more"><?php esc_html_e( 'Explore Courses', 'zoctech' ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group -->

<!-- wp:group {"className":"zoc-about__card is-icon-shield","layout":{"type":"default"}} -->
<div class="wp-block-group zoc-about__card is-icon-shield"><!-- wp:heading {"level":3} -->
<h3 class="wp-block-heading"><a href="<?php echo esc_url( home_url( '/category/cybersecurity/' ) ); ?>"><?php esc_html_e( 'Cybersecurity', 'zoctech' ); ?></a></h3>
<!-- /wp:heading -->

<!-- wp:paragraph {"className":"zoc-about__card-text"} -->
<p class="zoc-about__card-text"><?php esc_html_e( 'CISA, CISM and CEH, for careers in audit, security management and ethical hacking.', 'zoctech' ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:paragraph {"className":"zoc-about__card-more"} -->
<p class="zoc-about__card-more"><?php esc_html_e( 'Explore Courses', 'zoctech' ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group -->

<!-- wp:group {"className":"zoc-about__card is-icon-users","layout":{"type":"default"}} -->
<div class="wp-block-group zoc-about__card is-icon-users"><!-- wp:heading {"level":3} -->
<h3 class="wp-block-heading"><a href="<?php echo esc_url( home_url( '/contact-us/' ) ); ?>"><?php esc_html_e( 'Corporate Training', 'zoctech' ); ?></a></h3>
<!-- /wp:heading -->

<!-- wp:paragraph {"className":"zoc-about__card-text"} -->
<p class="zoc-about__card-text"><?php esc_html_e( 'Private programs shaped around your team’s goals, skill level and deadlines.', 'zoctech' ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:paragraph {"className":"zoc-about__card-more"} -->
<p class="zoc-about__card-more"><?php esc_html_e( 'Get a Team Quote', 'zoctech' ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group -->

<!-- wp:group {"className":"zoc-about__card is-icon-chat","layout":{"type":"default"}} -->
<div class="wp-block-group zoc-about__card is-icon-chat"><!-- wp:heading {"level":3} -->
<h3 class="wp-block-heading"><a href="<?php echo esc_url( home_url( '/contact-us/' ) ); ?>"><?php esc_html_e( 'Career Mentoring', 'zoctech' ); ?></a></h3>
<!-- /wp:heading -->

<!-- wp:paragraph {"className":"zoc-about__card-text"} -->
<p class="zoc-about__card-text"><?php esc_html_e( 'One-to-one sessions to choose your certification, plan your study and prepare for the exam.', 'zoctech' ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:paragraph {"className":"zoc-about__card-more"} -->
<p class="zoc-about__card-more"><?php esc_html_e( 'Book a Session', 'zoctech' ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group --></div>
<!-- /wp:group --></div>
<!-- /wp:group --></section>
<!-- /wp:group -->

<!-- wp:group {"tagName":"section","anchor":"zoc-faq","className":"zoc-cat__faq","layout":{"type":"default"}} -->
<section id="zoc-faq" class="wp-block-group zoc-cat__faq"><!-- wp:group {"className":"zoc-lp__wrap","layout":{"type":"default"}} -->
<div class="wp-block-group zoc-lp__wrap"><!-- wp:paragraph {"className":"zoc-lp__eyebrow"} -->
<p class="zoc-lp__eyebrow"><?php esc_html_e( 'Frequently Asked Questions (FAQs)', 'zoctech' ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:heading -->
<h2 class="wp-block-heading"><?php esc_html_e( 'Questions About Zoc Learnings', 'zoctech' ); ?></h2>
<!-- /wp:heading -->

<!-- wp:group {"className":"zoc-cat__faq-grid","layout":{"type":"default"}} -->
<div class="wp-block-group zoc-cat__faq-grid"><!-- wp:group {"className":"zoc-cat__faq-col","layout":{"type":"default"}} -->
<div class="wp-block-group zoc-cat__faq-col"><!-- wp:details {"showContent":true} -->
<details class="wp-block-details" name="zoc-faq" open><summary><?php esc_html_e( 'What does Zoc Learnings do?', 'zoctech' ); ?></summary><!-- wp:paragraph -->
<p><?php esc_html_e( 'Zoc Learnings runs live online training that prepares professionals for project management and cybersecurity certifications. You learn with an instructor, practice with mock exams and get one-to-one mentoring until exam day.', 'zoctech' ); ?></p>
<!-- /wp:paragraph --></details>
<!-- /wp:details -->

<!-- wp:details -->
<details class="wp-block-details" name="zoc-faq"><summary><?php esc_html_e( 'How long has Zoc Learnings been in business?', 'zoctech' ); ?></summary><!-- wp:paragraph -->
<p><?php esc_html_e( 'Since 2008. In more than 18 years we have trained over 6,000 leaders, with learners in 15+ countries.', 'zoctech' ); ?></p>
<!-- /wp:paragraph --></details>
<!-- /wp:details -->

<!-- wp:details -->
<details class="wp-block-details" name="zoc-faq"><summary><?php esc_html_e( 'Which certification courses can I take?', 'zoctech' ); ?></summary><!-- wp:paragraph -->
<p><?php esc_html_e( 'In project management: PMP, PRINCE2 Foundation, PRINCE2 Practitioner, Agile Scrum Master, SAFe Agilist and ITIL 4 Foundation. In cybersecurity: CISA, CISM and CEH.', 'zoctech' ); ?></p>
<!-- /wp:paragraph --></details>
<!-- /wp:details -->

<!-- wp:details -->
<details class="wp-block-details" name="zoc-faq"><summary><?php esc_html_e( 'Are the classes live or recorded?', 'zoctech' ); ?></summary><!-- wp:paragraph -->
<p><?php esc_html_e( 'Classes are live, online and led by an instructor, and they run to a fixed schedule. You can ask questions as you go, from anywhere with an internet connection.', 'zoctech' ); ?></p>
<!-- /wp:paragraph --></details>
<!-- /wp:details --></div>
<!-- /wp:group -->

<!-- wp:group {"className":"zoc-cat__faq-col","layout":{"type":"default"}} -->
<div class="wp-block-group zoc-cat__faq-col"><!-- wp:details -->
<details class="wp-block-details" name="zoc-faq"><summary><?php esc_html_e( 'What does the course fee include?', 'zoctech' ); ?></summary><!-- wp:paragraph -->
<p><?php esc_html_e( 'The fee covers both your training and your certification exam. You don’t pay for the exam separately.', 'zoctech' ); ?></p>
<!-- /wp:paragraph --></details>
<!-- /wp:details -->

<!-- wp:details -->
<details class="wp-block-details" name="zoc-faq"><summary><?php esc_html_e( 'Does Zoc Learnings issue the certification itself?', 'zoctech' ); ?></summary><!-- wp:paragraph -->
<p><?php esc_html_e( 'No. We prepare you for the exam. The certification is awarded by the organization that owns it once you pass and meet its requirements, which is why employers recognize it wherever you trained.', 'zoctech' ); ?></p>
<!-- /wp:paragraph --></details>
<!-- /wp:details -->

<!-- wp:details -->
<details class="wp-block-details" name="zoc-faq"><summary><?php esc_html_e( 'Do you train corporate teams?', 'zoctech' ); ?></summary><!-- wp:paragraph -->
<p><?php esc_html_e( 'Yes. We plan private programs around your team’s goals, current skill level and deadlines. Tell us the team size and the certification you have in mind, and we’ll prepare a quote.', 'zoctech' ); ?></p>
<!-- /wp:paragraph --></details>
<!-- /wp:details -->

<!-- wp:details -->
<details class="wp-block-details" name="zoc-faq"><summary><?php esc_html_e( 'How do I get started?', 'zoctech' ); ?></summary><!-- wp:paragraph -->
<p><?php esc_html_e( 'Contact us and tell us about your experience and goals. An advisor will suggest the certification that fits, explain its entry requirements and help you choose a course.', 'zoctech' ); ?></p>
<!-- /wp:paragraph --></details>
<!-- /wp:details --></div>
<!-- /wp:group --></div>
<!-- /wp:group --></div>
<!-- /wp:group --></section>
<!-- /wp:group --></div>
<!-- /wp:group -->
