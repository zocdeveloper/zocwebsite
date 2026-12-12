<?php
/**
 * Duplicate a course.
 *
 * @package Zoctech\Core
 */

declare( strict_types = 1 );

namespace Zoctech\Core\Course;

use WP_Post;

/**
 * A "Duplicate" link in the Courses list: copies the course (title with “(copy)”, excerpt, featured image and every
 * field) into a new draft and opens it, so a new course starts from an existing one.
 */
class Duplicate {

	public const ACTION = 'zoc_duplicate_course';

	/**
	 * Register hooks.
	 */
	public function register_hooks(): void {
		add_filter( 'post_row_actions', [ $this, 'row_action' ], 10, 2 );
		add_action( 'admin_action_' . self::ACTION, [ $this, 'handle' ] );
	}

	/**
	 * Add the Duplicate link to a course row.
	 *
	 * @param array<string, string> $actions Row actions.
	 * @param WP_Post               $post    The row's post.
	 *
	 * @return array<string, string>
	 */
	public function row_action( array $actions, WP_Post $post ): array {
		if ( PostType::POST_TYPE !== $post->post_type || ! current_user_can( 'edit_posts' ) ) {
			return $actions;
		}

		$url = wp_nonce_url( admin_url( 'admin.php?action=' . self::ACTION . '&post=' . $post->ID ), self::ACTION . '_' . $post->ID );

		$actions['zoc_duplicate'] = '<a href="' . esc_url( $url ) . '">' . esc_html__( 'Duplicate', 'zoctech-core' ) . '</a>';

		return $actions;
	}

	/**
	 * Make the copy and open it in the editor.
	 */
	public function handle(): void {
		$source_id = isset( $_GET['post'] ) ? absint( $_GET['post'] ) : 0;

		check_admin_referer( self::ACTION . '_' . $source_id );

		$source = get_post( $source_id );

		if ( ! $source || PostType::POST_TYPE !== $source->post_type || ! current_user_can( 'edit_posts' ) || ! current_user_can( 'read_post', $source_id ) ) {
			wp_die( esc_html__( 'This course cannot be duplicated.', 'zoctech-core' ), '', [ 'response' => 403 ] );
		}

		$copy_id = $this->copy( $source );

		if ( ! $copy_id ) {
			wp_die( esc_html__( 'The copy could not be created.', 'zoctech-core' ) );
		}

		wp_safe_redirect( admin_url( 'post.php?action=edit&post=' . $copy_id ) );
		exit;
	}

	/**
	 * Copy a course into a new draft.
	 *
	 * @param WP_Post $source The course to copy.
	 *
	 * @return int The copy's ID, 0 on failure.
	 */
	public function copy( WP_Post $source ): int {
		$copy_id = wp_insert_post(
			[
				'post_type'    => PostType::POST_TYPE,
				'post_status'  => 'draft',
				/* translators: %s: course title. */
				'post_title'   => sprintf( __( '%s (copy)', 'zoctech-core' ), $source->post_title ),
				'post_excerpt' => $source->post_excerpt,
				'post_author'  => get_current_user_id(),
			],
			true
		);

		if ( is_wp_error( $copy_id ) ) {
			return 0;
		}

		update_post_meta( $copy_id, Fields::META, Fields::get( $source->ID ) );

		$thumbnail = get_post_thumbnail_id( $source );

		if ( $thumbnail ) {
			set_post_thumbnail( $copy_id, $thumbnail );
		}

		return (int) $copy_id;
	}
}
