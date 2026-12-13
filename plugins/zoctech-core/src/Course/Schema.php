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
 * - text, textarea: plain text (a textarea keeps line breaks).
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
			'text'  => self::f( 'textarea', __( 'Text', 'zoctech-core' ) ),
		];

		$sections = [
			'hero'         => [
				'label'  => __( 'Hero', 'zoctech-core' ),
				'fields' => [
					'title'          => self::f( 'text', __( 'Heading (empty: the course title)', 'zoctech-core' ) ),
					'enrolled'       => self::f( 'text', __( 'Enrolled badge', 'zoctech-core' ) ),
					'rating'         => self::f( 'text', __( 'Rating badge', 'zoctech-core' ) ),
					'lead'           => self::f( 'textarea', __( 'Intro line', 'zoctech-core' ) ),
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
							'text'  => self::f( 'textarea', __( 'Text', 'zoctech-core' ) ),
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
					'text'        => self::f( 'textarea', __( 'Grant text', 'zoctech-core' ) ),
					'button'      => self::f( 'text', __( 'Button label', 'zoctech-core' ) ),
					'bg'          => self::f( 'image', __( 'Card background', 'zoctech-core' ) ),
				],
			],
			'eligibility'  => [
				'label'  => __( 'Eligibility', 'zoctech-core' ),
				'fields' => [
					'eyebrow'   => self::f( 'text', __( 'Eyebrow', 'zoctech-core' ) ),
					'title'     => self::f( 'text', __( 'Heading', 'zoctech-core' ) ),
					'subtitle'  => self::f( 'textarea', __( 'Subheading', 'zoctech-core' ) ),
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
					'text'         => self::f( 'textarea', __( 'Text', 'zoctech-core' ) ),
					'button_label' => self::f( 'text', __( 'Button label', 'zoctech-core' ) ),
					'brochure_url' => self::f( 'url', __( 'Button link', 'zoctech-core' ) ),
					'terms'        => self::repeater(
						__( 'Terms / modules (accordion)', 'zoctech-core' ),
						[
							'label' => self::f( 'text', __( 'Label (Term 1:)', 'zoctech-core' ) ),
							'title' => self::f( 'text', __( 'Title', 'zoctech-core' ) ),
							'text'  => self::f( 'textarea', __( 'Details', 'zoctech-core' ) ),
						]
					),
				],
			],
			'benefits'     => [
				'label'  => __( 'Course benefits (scrolling cards)', 'zoctech-core' ),
				'fields' => [
					'eyebrow'      => self::f( 'text', __( 'Eyebrow', 'zoctech-core' ) ),
					'title'        => self::f( 'text', __( 'Heading', 'zoctech-core' ) ),
					'subtitle'     => self::f( 'textarea', __( 'Subheading', 'zoctech-core' ) ),
					'items'        => self::repeater( __( 'Benefit cards', 'zoctech-core' ), $icon_title_text ),
					'button_label' => self::f( 'text', __( 'Button label', 'zoctech-core' ) ),
				],
			],
			'related'      => [
				'label'  => __( 'Related programs', 'zoctech-core' ),
				'fields' => [
					'eyebrow'  => self::f( 'text', __( 'Eyebrow', 'zoctech-core' ) ),
					'title'    => self::f( 'text', __( 'Heading', 'zoctech-core' ) ),
					'subtitle' => self::f( 'textarea', __( 'Subheading', 'zoctech-core' ) ),
					'links'    => self::repeater(
						__( 'Programs', 'zoctech-core' ),
						[
							'label' => self::f( 'text', __( 'Label', 'zoctech-core' ) ),
							'url'   => self::f( 'url', __( 'Link', 'zoctech-core' ) ),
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
					'salary'       => self::f( 'image', __( 'Salary chart image', 'zoctech-core' ) ),
					'salary_alt'   => self::f( 'textarea', __( 'Salary chart description (alt text)', 'zoctech-core' ) ),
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
					'subtitle'      => self::f( 'textarea', __( 'Subheading', 'zoctech-core' ) ),
					'skills_tab'    => self::f( 'text', __( 'Tab 1 label', 'zoctech-core' ) ),
					'skills_head'   => self::f( 'textarea', __( 'Tab 1 heading', 'zoctech-core' ) ),
					'skills'        => self::repeater(
						__( 'Tab 1: skills', 'zoctech-core' ),
						[
							'icon' => self::f( 'image', __( 'Icon', 'zoctech-core' ) ),
							'text' => self::f( 'text', __( 'Skill', 'zoctech-core' ) ),
						]
					),
					'who_tab'       => self::f( 'text', __( 'Tab 2 label', 'zoctech-core' ) ),
					'who_head'      => self::f( 'textarea', __( 'Tab 2 heading', 'zoctech-core' ) ),
					'who'           => self::f( 'list', __( 'Tab 2 list (one per line)', 'zoctech-core' ) ),
					'exam_tab'      => self::f( 'text', __( 'Tab 3 label', 'zoctech-core' ) ),
					'exam_head'     => self::f( 'textarea', __( 'Tab 3 heading', 'zoctech-core' ) ),
					'exam'          => self::f( 'list', __( 'Tab 3 list (one per line)', 'zoctech-core' ) ),
					'takeaway_tab'  => self::f( 'text', __( 'Tab 4 label', 'zoctech-core' ) ),
					'takeaway_head' => self::f( 'textarea', __( 'Tab 4 heading', 'zoctech-core' ) ),
					'takeaway'      => self::f( 'list', __( 'Tab 4 list (one per line)', 'zoctech-core' ) ),
				],
			],
			'testimonials' => [
				'label'  => __( 'Testimonials', 'zoctech-core' ),
				'fields' => [
					'eyebrow'  => self::f( 'text', __( 'Eyebrow', 'zoctech-core' ) ),
					'title'    => self::f( 'text', __( 'Heading', 'zoctech-core' ) ),
					'subtitle' => self::f( 'textarea', __( 'Subheading', 'zoctech-core' ) ),
					'items'    => self::repeater(
						__( 'Testimonials', 'zoctech-core' ),
						[
							'quote'    => self::f( 'textarea', __( 'Quote', 'zoctech-core' ) ),
							'name'     => self::f( 'text', __( 'Name', 'zoctech-core' ) ),
							'role'     => self::f( 'text', __( 'Role | company | country', 'zoctech-core' ) ),
							'linkedin' => self::f( 'url', __( 'LinkedIn profile', 'zoctech-core' ) ),
						]
					),
					'more_url' => self::f( 'url', __( '“View More” link', 'zoctech-core' ) ),
				],
			],
			'blogs'        => [
				'label'  => __( 'Latest blogs', 'zoctech-core' ),
				'help'   => __( 'With no posts listed, the three latest blog posts are shown.', 'zoctech-core' ),
				'fields' => [
					'eyebrow'  => self::f( 'text', __( 'Eyebrow', 'zoctech-core' ) ),
					'title'    => self::f( 'text', __( 'Heading', 'zoctech-core' ) ),
					'subtitle' => self::f( 'textarea', __( 'Subheading', 'zoctech-core' ) ),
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
							'label' => self::f( 'text', __( 'Label', 'zoctech-core' ) ),
							'url'   => self::f( 'url', __( 'Link', 'zoctech-core' ) ),
						]
					),
					'items'   => self::repeater(
						__( 'Questions', 'zoctech-core' ),
						[
							'question' => self::f( 'text', __( 'Question', 'zoctech-core' ) ),
							'answer'   => self::f( 'textarea', __( 'Answer', 'zoctech-core' ) ),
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
