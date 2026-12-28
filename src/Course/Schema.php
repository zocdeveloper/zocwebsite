<?php
/**
 * Course fields schema.
 *
 * @package Zoctech\Core
 */

declare( strict_types = 1 );

namespace Zoctech\Core\Course;

/**
 * Every section of a course page and its fields, in page order. One definition drives the edit form, the sanitiser,
 * the REST schema and the empty shape the theme renders from.
 *
 * Field types:
 * - text, textarea: plain text (a textarea keeps line breaks; used for image descriptions).
 * - rich: a short text with bold, italic, links and line breaks (Fields::RICH_TAGS), edited in a small visual editor.
 * - url: a web address, a site path (/pmp-brochure/) or an anchor (#enquire).
 * - image: an image address, picked from the Media Library.
 * - select: one of `options`.
 * - list: plain text lines, one item per line.
 * - repeater: rows of `fields` (any of the types above except list and repeater).
 */
final class Schema {

	/**
	 * Sections and fields.
	 *
	 * @return array<string, array{label: string, help?: string, fields: array<string, array<string, mixed>>}>
	 */
	public static function sections(): array {
		$icon_title_text = [
			'icon'  => self::f( 'image', __( 'Icon', 'zoctech-core' ) ),
			'title' => self::f( 'text', __( 'Title', 'zoctech-core' ) ),
			'text'  => self::f( 'rich', __( 'Text', 'zoctech-core' ) ),
		];

		$sections = [
			'hero'         => [
				'label'  => __( 'Hero', 'zoctech-core' ),
				'fields' => [
					'title'          => self::f( 'text', __( 'Heading (empty: the course title)', 'zoctech-core' ) ),
					'enrolled'       => self::f( 'text', __( 'Enrolled badge', 'zoctech-core' ) ),
					'rating'         => self::f( 'text', __( 'Rating badge', 'zoctech-core' ) ),
					'lead'           => self::f( 'rich', __( 'Intro line', 'zoctech-core' ) ),
					'checks'         => self::f( 'list', __( 'Ticked points (one per line)', 'zoctech-core' ) ),
					'advisor_label'  => self::f( 'text', __( 'Advisor button label', 'zoctech-core' ) ),
					'brochure_label' => self::f( 'text', __( 'Brochure button label', 'zoctech-core' ) ),
					'brochure_url'   => self::f( 'url', __( 'Brochure link', 'zoctech-core' ) ),
					'team_text'      => self::f( 'text', __( 'Text after the buttons (e.g. Training a team?)', 'zoctech-core' ) ),
					'team_label'     => self::f( 'text', __( 'Link after it (e.g. Request a corporate training quote)', 'zoctech-core' ) ),
					'team_url'       => self::f( 'url', __( 'Where that link goes (empty: the enquiry form)', 'zoctech-core' ) ),
					'leaders'        => self::f( 'text', __( 'Leaders number', 'zoctech-core' ) ),
					'leaders_label'  => self::f( 'text', __( 'Leaders label', 'zoctech-core' ) ),
					'bodies'         => self::f( 'text', __( 'Certification bodies caption', 'zoctech-core' ) ),
					'bodies_image'   => self::f( 'image', __( 'Certification bodies logos', 'zoctech-core' ) ),
					'bodies_alt'     => self::f( 'text', __( 'Logos description (alt text)', 'zoctech-core' ) ),
					'bg'             => self::f( 'image', __( 'Background image', 'zoctech-core' ) ),
				],
			],
			'tabs'         => [
				'label'  => __( 'Tab bar (under the hero)', 'zoctech-core' ),
				'help'   => __( 'Each tab jumps to its section. Empty: the default label. A tab is hidden when its section is empty.', 'zoctech-core' ),
				'fields' => [
					'overview'        => self::f( 'text', __( 'Overview tab (empty: Program Overview)', 'zoctech-core' ) ),
					'eligibility'     => self::f( 'text', __( 'Eligibility tab (empty: Eligibility Criteria)', 'zoctech-core' ) ),
					'curriculum'      => self::f( 'text', __( 'Curriculum tab (empty: Curriculum)', 'zoctech-core' ) ),
					'benefits'        => self::f( 'text', __( 'Benefits tab (empty: Course Benefits)', 'zoctech-core' ) ),
					'market-insights' => self::f( 'text', __( 'Market insights tab (empty: Market Insights)', 'zoctech-core' ) ),
					'course-insights' => self::f( 'text', __( 'Course insights tab (empty: Course Insights)', 'zoctech-core' ) ),
					'testimonials'    => self::f( 'text', __( 'Testimonials tab (empty: Testimonials)', 'zoctech-core' ) ),
					'faq'             => self::f( 'text', __( 'FAQ tab (empty: FAQ)', 'zoctech-core' ) ),
				],
			],
			'overview'     => [
				'label'  => __( 'Overview and enquiry form', 'zoctech-core' ),
				'help'   => __( 'The form’s course list shows every published course.', 'zoctech-core' ),
				'fields' => [
					'eyebrow'         => self::f( 'text', __( 'Eyebrow', 'zoctech-core' ) ),
					'title_highlight' => self::f( 'text', __( 'Heading, blue part', 'zoctech-core' ) ),
					'title_rest'      => self::f( 'text', __( 'Heading, rest', 'zoctech-core' ) ),
					'features'        => self::repeater(
						__( 'Key features', 'zoctech-core' ),
						[
							'icon'  => self::f( 'image', __( 'Icon', 'zoctech-core' ) ),
							'label' => self::f( 'text', __( 'Bold label', 'zoctech-core' ) ),
							'text'  => self::f( 'rich', __( 'Text', 'zoctech-core' ) ),
						]
					),
					'form_title'      => self::f( 'text', __( 'Form heading', 'zoctech-core' ) ),
					'form'            => self::f( 'text', __( 'Contact Form 7 form: its id or shortcode (empty: the form titled “Course Enquiry”)', 'zoctech-core' ) ),
				],
			],
			'fee'          => [
				'label'  => __( 'Training fee and grant', 'zoctech-core' ),
				'help'   => __( 'One card: the fee on blue, the grant ribbon, then the grant panel with its button and ticks. Hidden when the amount is empty.', 'zoctech-core' ),
				'fields' => [
					'title'       => self::f( 'text', __( 'Fee: label above the amount (e.g. PMP® Training Fee)', 'zoctech-core' ) ),
					'currency'    => self::f( 'text', __( 'Fee: currency shown small before the amount (e.g. USD)', 'zoctech-core' ) ),
					'amount'      => self::f( 'text', __( 'Fee: amount (e.g. $350)', 'zoctech-core' ) ),
					'note'        => self::f( 'text', __( 'Fee: note under the amount (e.g. Excludes PMI® exam fee)', 'zoctech-core' ) ),
					'grant_upto'  => self::f( 'text', __( 'Ribbon: first line (e.g. Up to)', 'zoctech-core' ) ),
					'grant_pct'   => self::f( 'text', __( 'Ribbon: percentage (e.g. 15%; empty: no ribbon)', 'zoctech-core' ) ),
					'grant_label' => self::f( 'text', __( 'Ribbon: last line (e.g. Training Grant Available)', 'zoctech-core' ) ),
					'head'        => self::f( 'text', __( 'Grant panel: heading', 'zoctech-core' ) ),
					'text'        => self::f( 'rich', __( 'Grant panel: text', 'zoctech-core' ) ),
					'button'      => self::f( 'text', __( 'Grant panel: button label (empty: no button)', 'zoctech-core' ) ),
					'button_url'  => self::f( 'url', __( 'Grant panel: button link (empty: the enquiry form)', 'zoctech-core' ) ),
					'ticks'       => self::f( 'list', __( 'Grant panel: ticked lines under the button (one per line, up to 3)', 'zoctech-core' ) ),
				],
			],
			'eligibility'  => [
				'label'  => __( 'Eligibility', 'zoctech-core' ),
				'fields' => [
					'eyebrow'   => self::f( 'text', __( 'Eyebrow', 'zoctech-core' ) ),
					'title'     => self::f( 'text', __( 'Heading', 'zoctech-core' ) ),
					'subtitle'  => self::f( 'rich', __( 'Subheading', 'zoctech-core' ) ),
					'items'     => self::repeater( __( 'Requirements (accordion)', 'zoctech-core' ), $icon_title_text ),
					'photo'     => self::f( 'image', __( 'Side image', 'zoctech-core' ) ),
					'photo_alt' => self::f( 'textarea', __( 'Side image description (alt text)', 'zoctech-core' ) ),
				],
			],
			'curriculum'   => [
				'label'  => __( 'Curriculum', 'zoctech-core' ),
				'fields' => [
					'eyebrow'      => self::f( 'text', __( 'Eyebrow', 'zoctech-core' ) ),
					'title'        => self::f( 'text', __( 'Heading', 'zoctech-core' ) ),
					'text'         => self::f( 'rich', __( 'Text', 'zoctech-core' ) ),
					'button_label' => self::f( 'text', __( 'Button label', 'zoctech-core' ) ),
					'brochure_url' => self::f( 'url', __( 'Button link', 'zoctech-core' ) ),
					'terms'        => self::repeater(
						__( 'Terms / modules (accordion)', 'zoctech-core' ),
						[
							'label' => self::f( 'text', __( 'Label (Term 1:)', 'zoctech-core' ) ),
							'title' => self::f( 'text', __( 'Title', 'zoctech-core' ) ),
							'text'  => self::f( 'rich', __( 'Details', 'zoctech-core' ) ),
						]
					),
				],
			],
			'benefits'     => [
				'label'  => __( 'Course benefits', 'zoctech-core' ),
				'help'   => __( 'A blue panel (eyebrow, heading, text, three figures, button) beside a grid of numbered benefits, two per row (one on phones). Eight benefits fill the grid evenly.', 'zoctech-core' ),
				'fields' => [
					'eyebrow'      => self::f( 'text', __( 'Panel: eyebrow (e.g. Course Benefits)', 'zoctech-core' ) ),
					'title'        => self::f( 'text', __( 'Panel: heading', 'zoctech-core' ) ),
					'subtitle'     => self::f( 'rich', __( 'Panel: text under the heading', 'zoctech-core' ) ),
					'stats'        => self::repeater(
						__( 'Panel: figures (up to 3; empty: the career snapshot’s stat tiles)', 'zoctech-core' ),
						[
							'value' => self::f( 'text', __( 'Figure (e.g. 30%)', 'zoctech-core' ) ),
							'label' => self::f( 'text', __( 'Label (e.g. Higher Salary)', 'zoctech-core' ) ),
						]
					),
					'button_label' => self::f( 'text', __( 'Panel: button label (empty: no button)', 'zoctech-core' ) ),
					'button_url'   => self::f( 'url', __( 'Panel: button link (empty: the enquiry form)', 'zoctech-core' ) ),
					'items'        => self::repeater(
						__( 'Benefits (numbered 01, 02… in this order)', 'zoctech-core' ),
						[
							'icon'  => self::f( 'select', __( 'Icon', 'zoctech-core' ), [ 'options' => self::icons() ] ),
							'title' => self::f( 'text', __( 'Title', 'zoctech-core' ) ),
							'text'  => self::f( 'text', __( 'Text', 'zoctech-core' ) ),
						]
					),
				],
			],
			'related'      => [
				'label'  => __( 'Related courses', 'zoctech-core' ),
				'help'   => __( 'A heading with a small label on the right, then a row of course cards (name, one line, “View course”). Five cards fill a row; two per row on phones.', 'zoctech-core' ),
				'fields' => [
					'title'      => self::f( 'text', __( 'Heading (e.g. Explore other Project Management Courses)', 'zoctech-core' ) ),
					'eyebrow'    => self::f( 'text', __( 'Small label on the right (e.g. Related Courses)', 'zoctech-core' ) ),
					'more_label' => self::f( 'text', __( 'Link on each card (empty: View course)', 'zoctech-core' ) ),
					'links'      => self::repeater(
						__( 'Courses', 'zoctech-core' ),
						[
							'label' => self::f( 'text', __( 'Course name', 'zoctech-core' ) ),
							'text'  => self::f( 'text', __( 'One line about it', 'zoctech-core' ) ),
							'url'   => self::f( 'url', __( 'Link to the course', 'zoctech-core' ) ),
						]
					),
				],
			],
			'snapshot'     => [
				'label'  => __( 'Career impact snapshot (Market insights)', 'zoctech-core' ),
				'help'   => __( 'Every chart is drawn from these values, in the order they appear on the page: heading, industry donut, average salary, three stat tiles, career progression, top job roles.', 'zoctech-core' ),
				'fields' => [
					'eyebrow'      => self::f( 'text', __( 'Eyebrow (e.g. Market Insights)', 'zoctech-core' ) ),
					'title'        => self::f( 'text', __( 'Heading', 'zoctech-core' ) ),
					'subtitle'     => self::f( 'text', __( 'Subheading', 'zoctech-core' ) ),
					'demand_title' => self::f( 'text', __( 'Industry chart: heading', 'zoctech-core' ) ),
					'industries'   => self::repeater(
						__( 'Industry chart: industries (up to 5; the donut is drawn from the shares, the first is shown in its middle)', 'zoctech-core' ),
						[
							'name'  => self::f( 'text', __( 'Industry', 'zoctech-core' ) ),
							'share' => self::f( 'text', __( 'Share in % (e.g. 37)', 'zoctech-core' ) ),
						]
					),
					'donut_label'  => self::f( 'text', __( 'Industry chart: text under the % in the middle (empty: from the first industry, e.g. "in IT")', 'zoctech-core' ) ),
					'donut_alt'    => self::f( 'textarea', __( 'Industry chart: description for screen readers (empty: built from the industries)', 'zoctech-core' ) ),
					'salary_title' => self::f( 'text', __( 'Salary chart: heading (empty: Average Salary)', 'zoctech-core' ) ),
					'salary_bars'  => self::repeater(
						__( 'Salary chart: bars (2 to 4, the last one is highlighted in blue)', 'zoctech-core' ),
						[
							'label' => self::f( 'text', __( 'Label (e.g. Certified Professional)', 'zoctech-core' ) ),
							'value' => self::f( 'text', __( 'Amount (e.g. $120 K)', 'zoctech-core' ) ),
						]
					),
					'salary_alt'   => self::f( 'textarea', __( 'Salary chart: description for screen readers (empty: built from the bars)', 'zoctech-core' ) ),
					'stats'        => self::repeater(
						__( 'Stat tiles (3; icons in order: briefcase, dollar, rising line)', 'zoctech-core' ),
						[
							'value' => self::f( 'text', __( 'Figure (e.g. 30%)', 'zoctech-core' ) ),
							'label' => self::f( 'text', __( 'Label (e.g. More Job Opportunities)', 'zoctech-core' ) ),
						]
					),
					'trend_title'  => self::f( 'text', __( 'Career chart: heading', 'zoctech-core' ) ),
					'trend_sub'    => self::f( 'text', __( 'Career chart: subheading (e.g. Career Progression)', 'zoctech-core' ) ),
					'trend_steps'  => self::f( 'list', __( 'Career chart: steps on the line, lowest first (one per line, 2 to 4)', 'zoctech-core' ) ),
					'trend_value'  => self::f( 'text', __( 'Career chart: figure in the box (e.g. 25%)', 'zoctech-core' ) ),
					'trend_text'   => self::f( 'text', __( 'Career chart: text under the figure', 'zoctech-core' ) ),
					'trend_tags'   => self::f( 'list', __( 'Career chart: tags under the box (one per line)', 'zoctech-core' ) ),
					'trend_alt'    => self::f( 'textarea', __( 'Career chart: description for screen readers (empty: built from the steps)', 'zoctech-core' ) ),
					'roles_title'  => self::f( 'text', __( 'Job roles: heading', 'zoctech-core' ) ),
					'roles'        => self::f( 'list', __( 'Job roles: one per line, up to 7', 'zoctech-core' ) ),
				],
			],
			'learn'        => [
				'label'  => __( 'Learn more tabs', 'zoctech-core' ),
				'help'   => __( 'A tab is hidden when its list is empty.', 'zoctech-core' ),
				'fields' => [
					'eyebrow'       => self::f( 'text', __( 'Eyebrow', 'zoctech-core' ) ),
					'title'         => self::f( 'text', __( 'Heading', 'zoctech-core' ) ),
					'subtitle'      => self::f( 'rich', __( 'Subheading', 'zoctech-core' ) ),
					'skills_tab'    => self::f( 'text', __( 'Tab 1 label', 'zoctech-core' ) ),
					'skills_head'   => self::f( 'rich', __( 'Tab 1 heading', 'zoctech-core' ) ),
					'skills'        => self::repeater(
						__( 'Tab 1: skills', 'zoctech-core' ),
						[
							'icon' => self::f( 'image', __( 'Icon', 'zoctech-core' ) ),
							'text' => self::f( 'text', __( 'Skill', 'zoctech-core' ) ),
						]
					),
					'who_tab'       => self::f( 'text', __( 'Tab 2 label', 'zoctech-core' ) ),
					'who_head'      => self::f( 'rich', __( 'Tab 2 heading', 'zoctech-core' ) ),
					'who'           => self::f( 'list', __( 'Tab 2 list (one per line)', 'zoctech-core' ) ),
					'exam_tab'      => self::f( 'text', __( 'Tab 3 label', 'zoctech-core' ) ),
					'exam_head'     => self::f( 'rich', __( 'Tab 3 heading', 'zoctech-core' ) ),
					'exam'          => self::f( 'list', __( 'Tab 3 list (one per line)', 'zoctech-core' ) ),
					'takeaway_tab'  => self::f( 'text', __( 'Tab 4 label', 'zoctech-core' ) ),
					'takeaway_head' => self::f( 'rich', __( 'Tab 4 heading', 'zoctech-core' ) ),
					'takeaway'      => self::f( 'list', __( 'Tab 4 list (one per line)', 'zoctech-core' ) ),
				],
			],
			'testimonials' => [
				'label'  => __( 'Testimonials', 'zoctech-core' ),
				'fields' => [
					'eyebrow'  => self::f( 'text', __( 'Eyebrow', 'zoctech-core' ) ),
					'title'    => self::f( 'text', __( 'Heading', 'zoctech-core' ) ),
					'subtitle' => self::f( 'rich', __( 'Subheading', 'zoctech-core' ) ),
					'items'    => self::repeater(
						__( 'Testimonials', 'zoctech-core' ),
						[
							'quote'    => self::f( 'rich', __( 'Quote', 'zoctech-core' ) ),
							'name'     => self::f( 'text', __( 'Name', 'zoctech-core' ) ),
							'role'     => self::f( 'text', __( 'Role | company | country', 'zoctech-core' ) ),
							'linkedin' => self::f( 'url', __( 'LinkedIn profile', 'zoctech-core' ) ),
						]
					),
					'more_url' => self::f( 'url', __( '“View More” link', 'zoctech-core' ) ),
					'more_label' => self::f( 'text', __( 'Button label (empty: View More)', 'zoctech-core' ) ),
				],
			],
			'about'        => [
				'label'  => __( 'About us', 'zoctech-core' ),
				'help'   => __( 'Heading and text, then a blue box: a ticked list on the left, the highlights and a button on the right.', 'zoctech-core' ),
				'fields' => [
					'eyebrow'          => self::f( 'text', __( 'Eyebrow', 'zoctech-core' ) ),
					'title'            => self::f( 'text', __( 'Heading', 'zoctech-core' ) ),
					'text'             => self::f( 'rich', __( 'Text', 'zoctech-core' ) ),
					'ticks'            => self::f( 'list', __( 'Ticked list (one per line)', 'zoctech-core' ) ),
					'highlights_title' => self::f( 'text', __( 'Highlights heading', 'zoctech-core' ) ),
					'highlights'       => self::f( 'list', __( 'Highlights (one per line)', 'zoctech-core' ) ),
					'button_label'     => self::f( 'text', __( 'Button label', 'zoctech-core' ) ),
					'button_url'       => self::f( 'url', __( 'Button link', 'zoctech-core' ) ),
				],
			],
			'framework'    => [
				'label'  => __( 'Course framework', 'zoctech-core' ),
				'help'   => __( 'A card beside a ring of labelled icons around the figure. Each card below gets an icon and a short label on the ring (a row of pills on phones); choosing one shows its card, and the cards also step on their own.', 'zoctech-core' ),
				'fields' => [
					'eyebrow'    => self::f( 'text', __( 'Eyebrow', 'zoctech-core' ) ),
					'title'      => self::f( 'text', __( 'Heading', 'zoctech-core' ) ),
					'subtitle'   => self::f( 'rich', __( 'Subheading', 'zoctech-core' ) ),
					'stat_value' => self::f( 'text', __( 'Centre figure (e.g. 18+)', 'zoctech-core' ) ),
					'stat_label' => self::f( 'text', __( 'Centre label (e.g. Years of Excellence)', 'zoctech-core' ) ),
					'tag'        => self::f( 'text', __( 'Centre tag (empty: the first word of the course name, e.g. PMP)', 'zoctech-core' ) ),
					'cards'      => self::repeater(
						__( 'Cards', 'zoctech-core' ),
						[
							'icon'   => self::f(
								'select',
								__( 'Icon on the ring', 'zoctech-core' ),
								[
									'options' => self::icons(),
								]
							),
							'node'      => self::f( 'text', __( 'Label on the ring (short, e.g. People)', 'zoctech-core' ) ),
							'title'     => self::f( 'text', __( 'Card heading', 'zoctech-core' ) ),
							'badge'     => self::f( 'text', __( 'Badge (e.g. 42% of Exam)', 'zoctech-core' ) ),
							'text'      => self::f( 'rich', __( 'Card text', 'zoctech-core' ) ),
							'points'    => self::f( 'textarea', __( 'Points (one per line)', 'zoctech-core' ) ),
							'cta_label' => self::f( 'text', __( 'Button label (e.g. Download Full Syllabus)', 'zoctech-core' ) ),
							'cta_url'   => self::f( 'url', __( 'Button link (empty: the enquiry form)', 'zoctech-core' ) ),
						]
					),
				],
			],
			'blogs'        => [
				'label'  => __( 'Latest blogs', 'zoctech-core' ),
				'help'   => __( 'Three cards: the post\'s featured image as the thumbnail, its title, a short excerpt and Read More. Pick a tag below so each course shows its own posts (the PMP page shows posts tagged PMP). With fewer than three tagged posts, only those are shown; with none, posts mentioning the course name, then the latest posts, fill the cards.', 'zoctech-core' ),
				'fields' => [
					'eyebrow'    => self::f( 'text', __( 'Eyebrow', 'zoctech-core' ) ),
					'title'      => self::f( 'text', __( 'Heading (the last word is shown in blue)', 'zoctech-core' ) ),
					'subtitle'   => self::f( 'rich', __( 'Subheading', 'zoctech-core' ) ),
					'source'     => self::f(
						'select',
						__( 'Posts shown', 'zoctech-core' ),
						[
							'options' => [
								'auto'   => __( 'Related posts, picked automatically', 'zoctech-core' ),
								'manual' => __( 'The posts listed below', 'zoctech-core' ),
							],
						]
					),
					'more_label' => self::f( 'text', __( 'Button under the cards (empty: Read More Blogs)', 'zoctech-core' ) ),
					'more_url'   => self::f( 'url', __( 'Button link (empty: the blog page)', 'zoctech-core' ) ),
					'read_label' => self::f( 'text', __( 'Link on each card (empty: Read More)', 'zoctech-core' ) ),
					'topic'      => self::f( 'term', __( 'Blog tag: the cards show the newest posts with this tag or category (add the tag to posts in the post editor). Automatic: posts tagged or mentioning the first word of the course name.', 'zoctech-core' ) ),
					'posts'      => self::repeater(
						__( 'Posts', 'zoctech-core' ),
						[
							'title'   => self::f( 'text', __( 'Title', 'zoctech-core' ) ),
							'url'     => self::f( 'url', __( 'Link', 'zoctech-core' ) ),
							'image'   => self::f( 'image', __( 'Photo (empty: a blue panel with the course name)', 'zoctech-core' ) ),
							'excerpt' => self::f( 'textarea', __( 'Short excerpt (about 25 words)', 'zoctech-core' ) ),
						]
					),
				],
			],
			'faq'          => [
				'label'  => __( 'FAQs', 'zoctech-core' ),
				'fields' => [
					'eyebrow' => self::f( 'text', __( 'Eyebrow', 'zoctech-core' ) ),
					'title'   => self::f( 'text', __( 'Heading', 'zoctech-core' ) ),
					'pills_title' => self::f( 'text', __( 'Title before the links (empty: Other FAQs)', 'zoctech-core' ) ),
					'pills'   => self::repeater(
						__( '“Other FAQs” links', 'zoctech-core' ),
						[
							'label' => self::f( 'text', __( 'Label', 'zoctech-core' ) ),
							'url'   => self::f( 'url', __( 'Link', 'zoctech-core' ) ),
						]
					),
					'items'   => self::repeater(
						__( 'Questions', 'zoctech-core' ),
						[
							'question' => self::f( 'text', __( 'Question', 'zoctech-core' ) ),
							'answer'   => self::f( 'rich', __( 'Answer', 'zoctech-core' ) ),
						]
					),
				],
			],
			'popup'        => [
				'label'  => __( 'Advisor popup', 'zoctech-core' ),
				'help'   => __( 'Opens by itself once per visit: a blue panel beside a short enquiry form (the form alone on phones). Empty fields use wording built from the course name, e.g. “Talk to a PMP Advisor”.', 'zoctech-core' ),
				'fields' => [
					'delay'      => self::f( 'text', __( 'Open after (seconds; empty: 9, 0: never)', 'zoctech-core' ) ),
					'badge'      => self::f( 'text', __( 'Badge (e.g. New PMP batch enrolling)', 'zoctech-core' ) ),
					'title'      => self::f( 'text', __( 'Panel headline', 'zoctech-core' ) ),
					'text'       => self::f( 'text', __( 'Panel text', 'zoctech-core' ) ),
					'ticks'      => self::f( 'list', __( 'Ticks (one per line, four fit best)', 'zoctech-core' ) ),
					'card_tag'   => self::f( 'text', __( 'Card tag (e.g. On your advisor call)', 'zoctech-core' ) ),
					'card_title' => self::f( 'text', __( 'Card heading', 'zoctech-core' ) ),
					'card_list'  => self::f( 'list', __( 'Card list (one per line)', 'zoctech-core' ) ),
					'grant'      => self::f( 'text', __( 'Grant sticker (e.g. 15%; empty: the fee section’s grant)', 'zoctech-core' ) ),
					'stats'      => self::repeater(
						__( 'Figures (three fit best)', 'zoctech-core' ),
						[
							'value' => self::f( 'text', __( 'Figure (e.g. 18+)', 'zoctech-core' ) ),
							'label' => self::f( 'text', __( 'Label (e.g. Years)', 'zoctech-core' ) ),
						]
					),
					'form_title' => self::f( 'text', __( 'Form heading (e.g. Talk to a PMP Advisor)', 'zoctech-core' ) ),
					'form_text'  => self::f( 'text', __( 'Form text', 'zoctech-core' ) ),
					'button'     => self::f( 'text', __( 'Button label (empty: the hero’s advisor button)', 'zoctech-core' ) ),
					'phone'      => self::f( 'text', __( 'Phone number shown (e.g. 1 (289) 768-6373)', 'zoctech-core' ) ),
					'call_label' => self::f( 'text', __( 'Text before the phone link (empty: Prefer to talk?)', 'zoctech-core' ) ),
				],
			],
		];

		/**
		 * Filters the course sections and fields.
		 *
		 * @param array $sections Sections keyed by name.
		 */
		return (array) apply_filters( 'zoctech_core/course_schema', $sections );
	}

	/**
	 * The empty value of every field: '' for single values, [] for lists and repeaters.
	 *
	 * @return array<string, array<string, string|array<int, mixed>>>
	 */
	public static function blank(): array {
		$blank = [];

		foreach ( self::sections() as $section => $def ) {
			foreach ( $def['fields'] as $key => $field ) {
				$blank[ $section ][ $key ] = self::is_multiple( $field ) ? [] : '';
			}
		}

		return $blank;
	}

	/**
	 * Whether a field holds several values.
	 *
	 * @param array<string, mixed> $field Field definition.
	 */
	public static function is_multiple( array $field ): bool {
		return in_array( $field['type'], [ 'list', 'repeater' ], true );
	}

	/**
	 * JSON schema of the stored object, for register_post_meta's show_in_rest.
	 *
	 * @return array<string, mixed>
	 */
	public static function rest_schema(): array {
		$sections = [];

		foreach ( self::sections() as $section => $def ) {
			$props = [];

			foreach ( $def['fields'] as $key => $field ) {
				$props[ $key ] = self::field_schema( $field );
			}

			$sections[ $section ] = [
				'type'                 => 'object',
				'properties'           => $props,
				'additionalProperties' => false,
			];
		}

		return [
			'type'                 => 'object',
			'properties'           => $sections,
			'additionalProperties' => false,
		];
	}

	/**
	 * JSON schema of one field.
	 *
	 * @param array<string, mixed> $field Field definition.
	 *
	 * @return array<string, mixed>
	 */
	private static function field_schema( array $field ): array {
		if ( 'list' === $field['type'] ) {
			return [
				'type'  => 'array',
				'items' => [ 'type' => 'string' ],
			];
		}

		if ( 'repeater' === $field['type'] ) {
			$props = [];

			foreach ( $field['fields'] as $key => $sub ) {
				$props[ $key ] = self::field_schema( $sub );
			}

			return [
				'type'  => 'array',
				'items' => [
					'type'                 => 'object',
					'properties'           => $props,
					'additionalProperties' => false,
				],
			];
		}

		return [ 'type' => 'string' ];
	}

	/**
	 * A field definition.
	 *
	 * @param string               $type  Field type.
	 * @param string               $label Label in the edit form.
	 * @param array<string, mixed> $extra More keys (options…).
	 *
	 * @return array<string, mixed>
	 */
	private static function f( string $type, string $label, array $extra = [] ): array {
		return [
			'type'  => $type,
			'label' => $label,
		] + $extra;
	}

	/**
	 * A repeater definition.
	 *
	 * @param string                              $label  Label in the edit form.
	 * @param array<string, array<string, mixed>> $fields Fields of one row.
	 *
	 * @return array<string, mixed>
	 */
	private static function repeater( string $label, array $fields ): array {
		return [
			'type'   => 'repeater',
			'label'  => $label,
			'fields' => $fields,
		];
	}

	/**
	 * The built-in line icons a card can show (drawn by the theme, so no image to upload).
	 *
	 * @since 1.2.2
	 *
	 * @return array<string, string>
	 */
	private static function icons(): array {
		return [
			'cap'       => __( 'Graduation cap', 'zoctech-core' ),
			'target'    => __( 'Target', 'zoctech-core' ),
			'wrench'    => __( 'Wrench', 'zoctech-core' ),
			'earth'     => __( 'Globe', 'zoctech-core' ),
			'handshake' => __( 'Handshake', 'zoctech-core' ),
			'dollar'    => __( 'Dollar badge', 'zoctech-core' ),
			'rocket'    => __( 'Rocket', 'zoctech-core' ),
			'repeat'    => __( 'Arrows (repeat)', 'zoctech-core' ),
			'clipboard' => __( 'Clipboard with tick', 'zoctech-core' ),
			'layers'    => __( 'Layers', 'zoctech-core' ),
			'settings'  => __( 'Cog', 'zoctech-core' ),
			'chart'     => __( 'Chart', 'zoctech-core' ),
			'mic'       => __( 'Microphone', 'zoctech-core' ),
			'check'     => __( 'Tick', 'zoctech-core' ),
			'coin'      => __( 'Coin', 'zoctech-core' ),
			'megaphone' => __( 'Megaphone', 'zoctech-core' ),
			'people'    => __( 'People', 'zoctech-core' ),
		];
	}

	/**
	 * Colour options: value => label.
	 *
	 * @param array<int, string> $names Colour names (also the theme's modifier classes).
	 *
	 * @return array<string, string>
	 */
	private static function colours( array $names ): array {
		return array_combine( $names, array_map( 'ucfirst', $names ) );
	}
}
