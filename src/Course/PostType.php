<?php
/**
 * Courses post type.
 *
 * @package Zoctech\Core
 */

declare( strict_types = 1 );

namespace Zoctech\Core\Course;

/**
 * A "Courses" post type: one post per course page (PMP, Prince2, CISA…). The title is the course name, the excerpt its
 * search description, and every section of the page comes from the course's fields (see Schema). The Zoctech theme
 * renders it with its single-zoc_course template at /courses/<slug>/.
 */
class PostType {

	public const POST_TYPE = 'zoc_course';

	/**
	 * Register hooks.
	 */
	public function register_hooks(): void {
		add_action( 'init', [ $this, 'register' ] );
	}

	/**
	 * Register the post type.
	 */
	public function register(): void {
		register_post_type( self::POST_TYPE, $this->args() );
	}

	/**
	 * Post type arguments. No "editor" support: the page is built from the fields, so the classic edit screen shows
	 * only the title, the fields box, the excerpt and the featured image.
	 *
	 * @return array<string, mixed>
	 */
	public function args(): array {
		return [
			'labels'          => [
				'name'               => __( 'Courses', 'zoctech-core' ),
				'singular_name'      => __( 'Course', 'zoctech-core' ),
				'menu_name'          => __( 'Courses', 'zoctech-core' ),
				'add_new'            => __( 'Add course', 'zoctech-core' ),
				'add_new_item'       => __( 'Add course', 'zoctech-core' ),
				'edit_item'          => __( 'Edit course', 'zoctech-core' ),
				'new_item'           => __( 'New course', 'zoctech-core' ),
				'view_item'          => __( 'View course', 'zoctech-core' ),
				'all_items'          => __( 'All courses', 'zoctech-core' ),
				'search_items'       => __( 'Search courses', 'zoctech-core' ),
				'not_found'          => __( 'No courses yet.', 'zoctech-core' ),
				'not_found_in_trash' => __( 'No courses in the trash.', 'zoctech-core' ),
				'item_published'     => __( 'Course published.', 'zoctech-core' ),
				'item_updated'       => __( 'Course updated.', 'zoctech-core' ),
			],
			'description'     => __( 'Course pages (PMP, Prince2, CISA…) built from fields in the ZOC course layout.', 'zoctech-core' ),
			'public'          => true,
			'show_in_rest'    => true,
			'has_archive'     => false,
			'hierarchical'    => false,
			'rewrite'         => [
				'slug'       => 'courses',
				'with_front' => false,
			],
			'menu_icon'       => 'dashicons-welcome-learn-more',
			'menu_position'   => 20,
			'capability_type' => 'post',
			'supports'        => [ 'title', 'excerpt', 'thumbnail', 'revisions', 'custom-fields' ],
		];
	}
}
