<?php
/**
 * Course pages (the zoctech-core Courses post type).
 *
 * @package Zoctech\Theme
 */

declare( strict_types = 1 );

namespace Zoctech\Theme\Modules\Course;

use rtCamp\WPPrimitives\Contracts\Interfaces\Registrable;

/**
 * Class CoursePage
 *
 * The theme side of the Courses post type (`zoc_course`, registered by the zoctech-core plugin, which also stores each
 * course's fields):
 *
 * - The `zoctech/course-page` block, placed in templates/single-zoc_course.html, prints the course's sections from its
 *   fields (CourseSections). With the plugin inactive it prints nothing.
 * - A new course starts with the PMP sample (CourseSample) through the plugin's `zoctech_core/course_defaults` filter.
 *
 * @since 1.1.124
 */
class CoursePage implements Registrable {

	/**
	 * The post type (registered by zoctech-core).
	 *
	 * @since 1.1.124
	 * @var string
	 */
	public const POST_TYPE = 'zoc_course';

	/**
	 * The block's name.
	 *
	 * @since 1.1.124
	 * @var string
	 */
	public const BLOCK = 'zoctech/course-page';

	/**
	 * Register hooks.
	 *
	 * @since 1.1.124
	 */
	public function register_hooks(): void {
		add_action( 'init', [ $this, 'register_block' ] );
		add_filter( 'zoctech_core/course_defaults', [ $this, 'defaults' ] );
	}

	/**
	 * Register the server-rendered course block (no editor script: it lives in the template only).
	 *
	 * @since 1.1.124
	 */
	public function register_block(): void {
		register_block_type(
			self::BLOCK,
			[
				'api_version'     => '3',
				'title'           => __( 'Course Page', 'zoctech' ),
				'description'     => __( 'Every section of the current course, from its fields (Courses post type).', 'zoctech' ),
				'category'        => 'theme',
				// On a page (the home page, say), the course to show: its ID. Empty on a course's own page.
				'attributes'      => [
					'course' => [
						'type'    => 'integer',
						'default' => 0,
					],
				],
				'supports'        => [
					'html'     => false,
					'inserter' => false,
				],
				'render_callback' => [ $this, 'render' ],
			]
		);
	}

	/**
	 * Print the current course's page, or the course the block names (`{"course":12702}`, for the home page).
	 *
	 * @since 1.1.124
	 * @since 1.1.127 The `course` attribute.
	 *
	 * @param array<string, mixed> $attributes Block attributes.
	 *
	 * @return string The markup, empty outside a course or without zoctech-core.
	 */
	public function render( array $attributes = [] ): string {
		$post_id = absint( $attributes['course'] ?? 0 );
		$post_id = $post_id && 'publish' === get_post_status( $post_id ) ? $post_id : (int) get_the_ID();

		if ( ! $post_id || self::POST_TYPE !== get_post_type( $post_id ) || ! function_exists( 'zoctech_core_course_data' ) ) {
			return '';
		}

		$title = get_the_title( $post_id );

		$sections = new CourseSections(
			zoctech_core_course_data( $post_id ),
			[
				'title'   => $title,
				'courses' => self::course_names(),
				'current' => $title,
			]
		);

		return $sections->render();
	}

	/**
	 * The values a new course starts with: the PMP sample.
	 *
	 * @since 1.1.124
	 *
	 * @param mixed $defaults Defaults so far.
	 *
	 * @return array<string, array<string, mixed>>
	 */
	public function defaults( $defaults ): array {
		unset( $defaults );

		return CourseSample::data();
	}

	/**
	 * Titles of the published courses, for the enquiry form (the sample list while there are none).
	 *
	 * @return array<int, string>
	 */
	public static function course_names(): array {
		$ids = get_posts(
			[
				'post_type'              => self::POST_TYPE,
				'post_status'            => 'publish',
				'numberposts'            => 50,
				'orderby'                => 'title',
				'order'                  => 'ASC',
				'fields'                 => 'ids',
				'no_found_rows'          => true,
				'update_post_meta_cache' => false,
				'update_post_term_cache' => false,
			]
		);

		// Untitled courses would show as blank options.
		$names = array_values( array_filter( array_map( static fn ( int $id ): string => trim( wp_strip_all_tags( get_the_title( $id ) ) ), $ids ) ) );

		return [] === $names ? CourseSample::course_names() : $names;
	}
}
