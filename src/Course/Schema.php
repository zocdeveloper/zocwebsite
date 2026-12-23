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
					'leaders'        => self::f( 'text', __( 'Leaders number', 'zoctech-core' ) ),
					'leaders_label'  => self::f( 'text', __( 'Leaders label', 'zoctech-core' ) ),
					'bodies'         => self::f( 'text', __( 'Certification bodies caption', 'zoctech-core' ) ),
					'bodies_image'   => self::f( 'image', __( 'Certification bodies logos', 'zoctech-core' ) ),
					'bodies_alt'     => self::f( 'text', __( 'Logos description (alt text)', 'zoctech-core' ) ),
					'bg'             => self::f( 'image', __( 'Background image', 'zoctech-core' ) ),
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
				],
			],
			'fee'          => [
				'label'  => __( 'Training fee', 'zoctech-core' ),
				'help'   => __( 'Hidden when the amount is empty.', 'zoctech-core' ),
				'fields' => [
					'title'       => self::f( 'text', __( 'Heading', 'zoctech-core' ) ),
					'amount'      => self::f( 'text', __( 'Amount', 'zoctech-core' ) ),
					'note'        => self::f( 'text', __( 'Note under the amount', 'zoctech-core' ) ),
					'grant_upto'  => self::f( 'text', __( 'Ribbon, first line', 'zoctech-core' ) ),
					'grant_pct'   => self::f( 'text', __( 'Ribbon, percentage', 'zoctech-core' ) ),
					'grant_label' => self::f( 'text', __( 'Ribbon, last line', 'zoctech-core' ) ),
					'head'        => self::f( 'text', __( 'Grant heading', 'zoctech-core' ) ),
					'text'        => self::f( 'rich', __( 'Grant text', 'zoctech-core' ) ),
					'button'      => self::f( 'text', __( 'Button label', 'zoctech-core' ) ),
					'bg'          => self::f( 'image', __( 'Card background', 'zoctech-core' ) ),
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
				'label'  => __( 'Course benefits (scrolling cards)', 'zoctech-core' ),
				'fields' => [
					'eyebrow'      => self::f( 'text', __( 'Eyebrow', 'zoctech-core' ) ),
					'title'        => self::f( 'text', __( 'Heading', 'zoctech-core' ) ),
					'subtitle'     => self::f( 'rich', __( 'Subheading', 'zoctech-core' ) ),
					'items'        => self::repeater( __( 'Benefit cards', 'zoctech-core' ), $icon_title_text ),
					'button_label' => self::f( 'text', __( 'Button label', 'zoctech-core' ) ),
				],
			],
			'related'      => [
				'label'  => __( 'Related programs (scrolling cards)', 'zoctech-core' ),
				'fields' => [
					'eyebrow'  => self::f( 'text', __( 'Eyebrow', 'zoctech-core' ) ),
					'title'    => self::f( 'text', __( 'Heading', 'zoctech-core' ) ),
					'subtitle' => self::f( 'rich', __( 'Subheading', 'zoctech-core' ) ),
					'links'    => self::repeater(
						__( 'Programs', 'zoctech-core' ),
						[
							'badge'     => self::f( 'text', __( 'Badge (e.g. DBA)', 'zoctech-core' ) ),
							'label'     => self::f( 'text', __( 'Program name', 'zoctech-core' ) ),
							'image'     => self::f( 'image', __( 'Card photo (square)', 'zoctech-core' ) ),
							'url'       => self::f( 'url', __( 'Know More link', 'zoctech-core' ) ),
							'apply_url' => self::f( 'url', __( 'Apply Now link (empty: the enquiry form)', 'zoctech-core' ) ),
						]
					),
				],
			],
			'snapshot'     => [
				'label'  => __( 'Career impact snapshot', 'zoctech-core' ),
				'fields' => [
					'eyebrow'      => self::f( 'text', __( 'Eyebrow', 'zoctech-core' ) ),
					'title'        => self::f( 'text', __( 'Heading', 'zoctech-core' ) ),
					'subtitle'     => self::f( 'text', __( 'Subheading', 'zoctech-core' ) ),
					'demand_title' => self::f( 'text', __( 'Industry chart heading', 'zoctech-core' ) ),
					'donut'        => self::f( 'image', __( 'Industry chart image', 'zoctech-core' ) ),
					'donut_alt'    => self::f( 'textarea', __( 'Industry chart description (alt text)', 'zoctech-core' ) ),
					'legend'       => self::f( 'list', __( 'Industry legend (one per line, up to 5)', 'zoctech-core' ) ),
					'shares'       => self::f( 'list', __( 'Industry shares in % (one number per line, same order as the legend; draws the chart instead of the image)', 'zoctech-core' ) ),
					'salary'       => self::f( 'image', __( 'Salary chart image', 'zoctech-core' ) ),
					'salary_alt'   => self::f( 'textarea', __( 'Salary chart description (alt text)', 'zoctech-core' ) ),
					'salary_bars'  => self::repeater(
						__( 'Salary bars (draws the chart instead of the image; last bar is highlighted)', 'zoctech-core' ),
						[
							'label' => self::f( 'text', __( 'Label', 'zoctech-core' ) ),
							'value' => self::f( 'text', __( 'Amount (e.g. $120K)', 'zoctech-core' ) ),
						]
					),
					'stats'        => self::repeater(
						__( 'Stats', 'zoctech-core' ),
						[
							'icon'   => self::f( 'image', __( 'Icon', 'zoctech-core' ) ),
							'value'  => self::f( 'text', __( 'Number', 'zoctech-core' ) ),
							'label'  => self::f( 'text', __( 'Label', 'zoctech-core' ) ),
							'colour' => self::f( 'select', __( 'Number colour', 'zoctech-core' ), [ 'options' => self::colours( [ 'green', 'gold', 'purple' ] ) ] ),
						]
					),
					'trend_title'  => self::f( 'text', __( 'Trend chart heading', 'zoctech-core' ) ),
					'trend'        => self::f( 'image', __( 'Trend chart image', 'zoctech-core' ) ),
					'trend_alt'    => self::f( 'textarea', __( 'Trend chart description (alt text)', 'zoctech-core' ) ),
					'roles_title'  => self::f( 'text', __( 'Job roles heading', 'zoctech-core' ) ),
					'roles'        => self::f( 'list', __( 'Top job roles (one per line, up to 7)', 'zoctech-core' ) ),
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
									'options' => [
										'cap'       => __( 'Graduation cap', 'zoctech-core' ),
										'layers'    => __( 'Layers', 'zoctech-core' ),
										'settings'  => __( 'Cog', 'zoctech-core' ),
										'earth'     => __( 'Globe', 'zoctech-core' ),
										'rocket'    => __( 'Rocket', 'zoctech-core' ),
										'chart'     => __( 'Chart', 'zoctech-core' ),
										'mic'       => __( 'Microphone', 'zoctech-core' ),
										'check'     => __( 'Tick', 'zoctech-core' ),
										'coin'      => __( 'Coin', 'zoctech-core' ),
										'megaphone' => __( 'Megaphone', 'zoctech-core' ),
										'people'    => __( 'People', 'zoctech-core' ),
										'target'    => __( 'Target', 'zoctech-core' ),
									],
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
				'help'   => __( 'Automatic: the newest posts tagged or filed under the topic (or the first word of the course name, e.g. PMP), then posts that mention it, then the latest posts.', 'zoctech-core' ),
				'fields' => [
					'eyebrow'  => self::f( 'text', __( 'Eyebrow', 'zoctech-core' ) ),
					'title'    => self::f( 'text', __( 'Heading', 'zoctech-core' ) ),
					'subtitle' => self::f( 'rich', __( 'Subheading', 'zoctech-core' ) ),
					'source'   => self::f(
						'select',
						__( 'Posts shown', 'zoctech-core' ),
						[
							'options' => [
								'auto'   => __( 'Related posts, picked automatically', 'zoctech-core' ),
								'manual' => __( 'The posts listed below', 'zoctech-core' ),
							],
						]
					),
					'topic'    => self::f( 'text', __( 'Topic for automatic posts: a tag, category or word (empty: first word of the course name)', 'zoctech-core' ) ),
					'posts'    => self::repeater(
						__( 'Posts', 'zoctech-core' ),
						[
							'title'  => self::f( 'text', __( 'Title', 'zoctech-core' ) ),
							'url'    => self::f( 'url', __( 'Link', 'zoctech-core' ) ),
							'colour' => self::f( 'select', __( 'Card colour', 'zoctech-core' ), [ 'options' => self::colours( [ 'green', 'purple', 'orange' ] ) ] ),
						]
					),
				],
			],
			'faq'          => [
				'label'  => __( 'FAQs', 'zoctech-core' ),
				'fields' => [
					'eyebrow' => self::f( 'text', __( 'Eyebrow', 'zoctech-core' ) ),
					'title'   => self::f( 'text', __( 'Heading', 'zoctech-core' ) ),
					'pills'   => self::repeater(
						__( '“Other FAQs” links', 'zoctech-core' ),
						[
							'badge'     => self::f( 'text', __( 'Badge (e.g. DBA)', 'zoctech-core' ) ),
							'label'     => self::f( 'text', __( 'Program name', 'zoctech-core' ) ),
							'image'     => self::f( 'image', __( 'Card photo (square)', 'zoctech-core' ) ),
							'url'       => self::f( 'url', __( 'Know More link', 'zoctech-core' ) ),
							'apply_url' => self::f( 'url', __( 'Apply Now link (empty: the enquiry form)', 'zoctech-core' ) ),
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
