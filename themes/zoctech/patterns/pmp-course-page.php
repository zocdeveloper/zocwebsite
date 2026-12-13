<?php
/**
 * Title: PMP Course Page (ZOC Learnings)
 * Slug: zoctech/pmp-course-page
 * Description: The PMP certification training course page in the ZOC Learnings design: hero, overview and enquiry form, training fee and grant, eligibility, curriculum, benefits, related programs, career snapshot, program details, testimonials, blogs and FAQs. For more courses, use Courses in wp-admin (zoctech-core): same layout, filled from fields.
 * Categories: zoctech-pages
 * Keywords: zoc, pmp, course, project management, certification, training
 * Block Types: core/post-content
 * Viewport Width: 1440
 *
 * @package Zoctech\Theme
 */

use Zoctech\Theme\Modules\Course\{CourseSample, CourseSections};

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

// Same markup as a single Course (zoctech/course-page block), from the PMP sample data; each section is a Group block.
// phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- every value is escaped in CourseSections.
echo ( new CourseSections( CourseSample::data() ) )->blocks();
