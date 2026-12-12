<?php
/**
 * Public functions for the theme.
 *
 * @package Zoctech\Core
 */

declare( strict_types = 1 );

defined( 'ABSPATH' ) || exit;

if ( ! function_exists( 'zoctech_core_course_data' ) ) {

	/**
	 * A course's page data, keyed by section then field (shape: Zoctech\Core\Course\Schema::blank()).
	 *
	 * @param int $post_id Course ID (0: the current post).
	 *
	 * @return array<string, array<string, mixed>>
	 */
	function zoctech_core_course_data( int $post_id = 0 ): array {
		return Zoctech\Core\Course\Fields::get( $post_id ? $post_id : (int) get_the_ID() );
	}
}
