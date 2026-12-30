<?php
/**
 * Course fields: storage, edit form and saving.
 *
 * @package Zoctech\Core
 */

declare( strict_types = 1 );

namespace Zoctech\Core\Course;

use WP_Post;

/**
 * Stores a course's sections in one post meta object (`_zoc_course_data`, shape from Schema::blank()) and edits them in a
 * "Course page" box with collapsible sections and repeatable rows. No ACF: plain meta box, vanilla JS
 * (assets/course-admin.js) and the Media Library for images.
 *
 * A new course opens filled with the defaults (the theme supplies the PMP sample through
 * `zoctech_core/course_defaults`), so a course is made by editing a copy of the layout.
 */
class Fields {

	/** Post meta key (protected: never listed in the Custom Fields box). */
	public const META = '_zoc_course_data';

	/** Form field name. */
	public const INPUT = 'zoc_course';

	/**
	 * Tags a rich field may hold: bold, italic, links and line breaks. The theme prints rich fields through the same list.
	 */
	public const RICH_TAGS = [
		'strong' => [],
		'b'      => [],
		'em'     => [],
		'i'      => [],
		'br'     => [],
		'a'      => [
			'href'   => true,
			'target' => true,
			'rel'    => true,
		],
	];

	private const NONCE        = 'zoc_course_nonce';
	private const NONCE_ACTION = 'zoc_course_save';

	/**
	 * Register hooks.
	 */
	public function register_hooks(): void {
		add_action( 'init', [ $this, 'register_meta' ] );
		add_action( 'add_meta_boxes_' . PostType::POST_TYPE, [ $this, 'add_meta_box' ] );
		add_action( 'save_post_' . PostType::POST_TYPE, [ $this, 'save' ], 10, 2 );
		add_action( 'admin_enqueue_scripts', [ $this, 'enqueue' ] );
	}

	/**
	 * Register the data meta, readable and writable over REST with the schema's shape.
	 */
	public function register_meta(): void {
		register_post_meta(
			PostType::POST_TYPE,
			self::META,
			[
				'type'              => 'object',
				'single'            => true,
				'default'           => Schema::blank(),
				'sanitize_callback' => [ self::class, 'sanitize' ],
				'auth_callback'     => static fn ( $allowed, $meta_key, $post_id ): bool => current_user_can( 'edit_post', (int) $post_id ),
				'show_in_rest'      => [ 'schema' => Schema::rest_schema() ],
			]
		);
	}

	/**
	 * A course's data: the stored values in the full shape (missing fields empty). Defaults are not merged in, so an
	 * emptied section stays empty (and hidden).
	 *
	 * @param int $post_id Course ID.
	 *
	 * @return array<string, array<string, mixed>>
	 */
	public static function get( int $post_id ): array {
		$stored = get_post_meta( $post_id, self::META, true );

		return self::shape( is_array( $stored ) ? $stored : [] );
	}

	/**
	 * Defaults for a new course.
	 *
	 * @return array<string, array<string, mixed>>
	 */
	public static function defaults(): array {
		/**
		 * Filters the values a new course starts with.
		 *
		 * @param array $defaults Values in the shape of Schema::blank().
		 */
		$defaults = apply_filters( 'zoctech_core/course_defaults', Schema::blank() );

		return self::shape( is_array( $defaults ) ? $defaults : [] );
	}

	/**
	 * Values in the full shape: every section and field present, nothing else.
	 *
	 * @param array<string, mixed> $data Values.
	 *
	 * @return array<string, array<string, mixed>>
	 */
	public static function shape( array $data ): array {
		$data = self::migrate( $data );
		$out  = Schema::blank();

		foreach ( $out as $section => $fields ) {
			foreach ( array_keys( $fields ) as $key ) {
				if ( isset( $data[ $section ][ $key ] ) ) {
					$out[ $section ][ $key ] = $data[ $section ][ $key ];
				}
			}
		}

		return $out;
	}

	/**
	 * Values saved by earlier versions, moved to the current fields: the snapshot's two parallel lists (industry
	 * names, shares) become one row per industry.
	 *
	 * @since 1.2.2
	 *
	 * @param array<string, mixed> $data Values.
	 *
	 * @return array<string, mixed>
	 */
	private static function migrate( array $data ): array {
		$snap = isset( $data['snapshot'] ) && is_array( $data['snapshot'] ) ? $data['snapshot'] : null;

		if ( null !== $snap && empty( $snap['industries'] ) && ! empty( $snap['legend'] ) && is_array( $snap['legend'] ) ) {
			$shares = isset( $snap['shares'] ) && is_array( $snap['shares'] ) ? array_values( $snap['shares'] ) : [];
			$rows   = [];
			foreach ( array_values( $snap['legend'] ) as $i => $name ) {
				$rows[] = [
					'name'  => (string) $name,
					'share' => (string) ( $shares[ $i ] ?? '' ),
				];
			}
			$data['snapshot']['industries'] = $rows;
		}

		return $data;
	}

	/**
	 * Clean submitted values field by field (unknown keys dropped, empty rows dropped).
	 *
	 * @param mixed $data Submitted values.
	 *
	 * @return array<string, array<string, mixed>>
	 */
	public static function sanitize( $data ): array {
		$data = self::migrate( is_array( $data ) ? $data : [] );
		$out  = [];

		foreach ( Schema::sections() as $section => $def ) {
			foreach ( $def['fields'] as $key => $field ) {
				$out[ $section ][ $key ] = self::clean( $field, $data[ $section ][ $key ] ?? null );
			}
		}

		return $out;
	}

	/**
	 * Clean one field.
	 *
	 * @param array<string, mixed> $field Field definition.
	 * @param mixed                $value Submitted value.
	 *
	 * @return string|array<int, mixed>
	 */
	private static function clean( array $field, $value ) {
		switch ( $field['type'] ) {
			case 'list':
				$lines = is_array( $value ) ? $value : preg_split( '/\r\n|\r|\n/', is_string( $value ) ? $value : '' );
				$lines = array_map( static fn ( $line ): string => sanitize_text_field( is_scalar( $line ) ? (string) $line : '' ), (array) $lines );

				return array_values( array_filter( $lines, 'strlen' ) );

			case 'repeater':
				$rows = [];

				foreach ( is_array( $value ) ? $value : [] as $row ) {
					if ( ! is_array( $row ) ) {
						continue;
					}

					$clean = [];

					foreach ( $field['fields'] as $key => $sub ) {
						$clean[ $key ] = self::clean( $sub, $row[ $key ] ?? '' );
					}

					// A row whose only values are select defaults counts as empty.
					$filled = array_filter( $clean, static fn ( $v, $k ): bool => '' !== $v && 'select' !== $field['fields'][ $k ]['type'], ARRAY_FILTER_USE_BOTH );

					if ( [] !== $filled ) {
						$rows[] = $clean;
					}
				}

				return $rows;
		}

		$value = is_scalar( $value ) ? trim( (string) $value ) : '';

		switch ( $field['type'] ) {
			case 'textarea':
				return sanitize_textarea_field( $value );

			case 'rich':
				return self::clean_rich( $value );

			case 'url':
			case 'image':
				return '' === $value ? '' : (string) esc_url_raw( $value );

			case 'select':
				$options = array_keys( $field['options'] ?? [] );

				return in_array( $value, $options, true ) ? $value : (string) ( $options[0] ?? '' );
		}

		return sanitize_text_field( $value );
	}

	/**
	 * Clean a rich field: line breaks become <br>, only RICH_TAGS are kept, links that open a new tab get
	 * rel="noopener", and breaks or spaces at either end are dropped.
	 *
	 * @param string $value Submitted HTML (or plain text with line breaks).
	 */
	public static function clean_rich( string $value ): string {
		$value = (string) preg_replace( '/\r\n|\r|\n/', '<br>', $value );
		$value = wp_kses( $value, self::RICH_TAGS );
		$value = (string) preg_replace( '#<br\s*/?>#i', '<br>', $value );
		$value = (string) preg_replace( '#^(?:\s|&nbsp;|<br>)+|(?:\s|&nbsp;|<br>)+$#', '', $value );

		// A link that opens a new tab gets rel="noopener".
		$tags = new \WP_HTML_Tag_Processor( $value );

		while ( $tags->next_tag( 'a' ) ) {
			if ( '_blank' === $tags->get_attribute( 'target' ) ) {
				$rel = trim( (string) $tags->get_attribute( 'rel' ) );
				$tags->set_attribute( 'rel', str_contains( $rel, 'noopener' ) ? $rel : trim( $rel . ' noopener' ) );
			}
		}

		return $tags->get_updated_html();
	}

	/**
	 * The "Course page" box under the title.
	 */
	public function add_meta_box(): void {
		add_meta_box( 'zoc-course-fields', __( 'Course page', 'zoctech-core' ), [ $this, 'render' ], PostType::POST_TYPE, 'normal', 'high' );
	}

	/**
	 * Print the form: one collapsible fieldset per section.
	 *
	 * @param WP_Post $post The course.
	 */
	public function render( WP_Post $post ): void {
		$data = metadata_exists( 'post', $post->ID, self::META ) ? self::get( $post->ID ) : self::defaults();

		wp_nonce_field( self::NONCE_ACTION, self::NONCE );

		echo '<div class="zoc-cf">';
		echo '<p class="zoc-cf__tools"><button type="button" class="button-link" data-zoc-toggle-all="open">' . esc_html__( 'Expand all', 'zoctech-core' ) . '</button> · <button type="button" class="button-link" data-zoc-toggle-all="close">' . esc_html__( 'Collapse all', 'zoctech-core' ) . '</button></p>';

		$first = true;

		foreach ( Schema::sections() as $section => $def ) {
			echo '<details class="zoc-cf__section"' . ( $first ? ' open' : '' ) . '><summary>' . esc_html( $def['label'] ) . '</summary><div class="zoc-cf__body">';

			if ( ! empty( $def['help'] ) ) {
				echo '<p class="description">' . esc_html( $def['help'] ) . '</p>';
			}

			foreach ( $def['fields'] as $key => $field ) {
				$this->field( $field, self::INPUT . '[' . $section . '][' . $key . ']', $data[ $section ][ $key ] );
			}

			echo '</div></details>';
			$first = false;
		}

		echo '</div>';
	}

	/**
	 * Print one field.
	 *
	 * @param array<string, mixed> $field Field definition.
	 * @param string               $name  Input name.
	 * @param mixed                $value Current value.
	 */
	private function field( array $field, string $name, $value ): void {
		$id = 'zoc-' . md5( $name );

		if ( 'repeater' === $field['type'] ) {
			$this->repeater( $field, $name, is_array( $value ) ? $value : [] );
			return;
		}

		echo '<div class="zoc-cf__field zoc-cf__field--' . esc_attr( $field['type'] ) . '">';
		echo '<label for="' . esc_attr( $id ) . '">' . esc_html( $field['label'] ) . '</label>';
		$this->control( $field, $name, $id, $value );
		echo '</div>';
	}

	/**
	 * Print one input.
	 *
	 * @param array<string, mixed> $field Field definition.
	 * @param string               $name  Input name.
	 * @param string               $id    Input id.
	 * @param mixed                $value Current value.
	 */
	private function control( array $field, string $name, string $id, $value ): void {
		switch ( $field['type'] ) {
			case 'list':
				$text = implode( "\n", is_array( $value ) ? $value : [] );
				printf( '<textarea id="%s" name="%s" rows="%d" class="widefat">%s</textarea>', esc_attr( $id ), esc_attr( $name ), (int) max( 3, min( 10, substr_count( $text, "\n" ) + 2 ) ), esc_textarea( $text ) );
				return;

			case 'textarea':
				printf( '<textarea id="%s" name="%s" rows="3" class="widefat">%s</textarea>', esc_attr( $id ), esc_attr( $name ), esc_textarea( (string) $value ) );
				return;

			case 'rich':
				// The textarea holds the HTML and is what gets saved; course-admin.js puts a small visual editor over it.
				printf( '<textarea id="%s" name="%s" rows="3" class="widefat code" data-zoc-rich>%s</textarea>', esc_attr( $id ), esc_attr( $name ), esc_textarea( (string) $value ) );
				return;

			case 'select':
				printf( '<select id="%s" name="%s">', esc_attr( $id ), esc_attr( $name ) );
				foreach ( $field['options'] ?? [] as $option => $label ) {
					printf( '<option value="%s"%s>%s</option>', esc_attr( (string) $option ), selected( (string) $value, (string) $option, false ), esc_html( (string) $label ) );
				}
				echo '</select>';
				return;

			case 'term':
				$this->term_select( $id, $name, (string) $value );
				return;

			case 'image':
				printf(
					'<span class="zoc-cf__image"><img src="%1$s" alt=""%2$s><input type="text" id="%3$s" name="%4$s" value="%1$s" class="widefat code" placeholder="https://…"><button type="button" class="button" data-zoc-media>%5$s</button></span>',
					esc_url( (string) $value ),
					'' === (string) $value ? ' hidden' : '',
					esc_attr( $id ),
					esc_attr( $name ),
					esc_html__( 'Choose image', 'zoctech-core' )
				);
				return;

			case 'url':
				printf( '<input type="text" id="%s" name="%s" value="%s" class="widefat code" placeholder="/page/ · #enquire · https://…">', esc_attr( $id ), esc_attr( $name ), esc_attr( (string) $value ) );
				return;
		}

		printf( '<input type="text" id="%s" name="%s" value="%s" class="widefat">', esc_attr( $id ), esc_attr( $name ), esc_attr( (string) $value ) );
	}

	/**
	 * A dropdown of the site's post tags and categories, each with its number of published posts. The value is
	 * "post_tag:slug" or "category:slug"; empty means automatic (the first word of the course name). A word saved
	 * before this field was a dropdown stays selectable.
	 *
	 * @since 1.2.2
	 *
	 * @param string $id    Input id.
	 * @param string $name  Input name.
	 * @param string $value Current value.
	 */
	private function term_select( string $id, string $name, string $value ): void {
		$groups = [
			'post_tag' => __( 'Tags', 'zoctech-core' ),
			'category' => __( 'Categories', 'zoctech-core' ),
		];

		printf( '<select id="%s" name="%s" class="zoc-cf__term">', esc_attr( $id ), esc_attr( $name ) );
		printf( '<option value="">%s</option>', esc_html__( 'Automatic: posts about the course name (e.g. PMP)', 'zoctech-core' ) );

		$found = '' === $value;
		foreach ( $groups as $taxonomy => $label ) {
			$terms = get_terms(
				[
					'taxonomy'   => $taxonomy,
					'hide_empty' => false,
					'orderby'    => 'name',
				]
			);
			if ( ! is_array( $terms ) || [] === $terms ) {
				continue;
			}

			printf( '<optgroup label="%s">', esc_attr( $label ) );
			foreach ( $terms as $term ) {
				$key    = $taxonomy . ':' . $term->slug;
				$found  = $found || $key === $value;
				$count  = sprintf( /* translators: %d: number of posts. */ _n( '%d post', '%d posts', (int) $term->count, 'zoctech-core' ), (int) $term->count );
				printf( '<option value="%s"%s>%s (%s)</option>', esc_attr( $key ), selected( $value, $key, false ), esc_html( $term->name ), esc_html( $count ) );
			}
			echo '</optgroup>';
		}

		if ( ! $found ) {
			/* translators: %s: a word saved earlier. */
			printf( '<option value="%1$s" selected>%2$s</option>', esc_attr( $value ), esc_html( sprintf( __( 'Posts mentioning "%s"', 'zoctech-core' ), $value ) ) );
		}

		echo '</select>';
	}

	/**
	 * Print a repeater: its rows, a row template and the Add button.
	 *
	 * @param array<string, mixed>             $field Field definition.
	 * @param string                           $name  Input name.
	 * @param array<int, array<string, mixed>> $rows  Current rows.
	 */
	private function repeater( array $field, string $name, array $rows ): void {
		echo '<div class="zoc-cf__repeater" data-zoc-repeater>';
		echo '<p class="zoc-cf__repeater-label">' . esc_html( $field['label'] ) . '</p>';
		echo '<ol class="zoc-cf__rows">';

		foreach ( array_values( $rows ) as $i => $row ) {
			$this->row( $field, $name . '[' . $i . ']', is_array( $row ) ? $row : [] );
		}

		echo '</ol>';

		// The template's names hold __i__, replaced by a unique index when a row is added.
		echo '<template>';
		$this->row( $field, $name . '[__i__]', [] );
		echo '</template>';

		echo '<button type="button" class="button" data-zoc-add>' . esc_html__( '+ Add row', 'zoctech-core' ) . '</button>';
		echo '</div>';
	}

	/**
	 * Print one repeater row.
	 *
	 * @param array<string, mixed> $field Repeater definition.
	 * @param string               $name  Row input name prefix.
	 * @param array<string, mixed> $row   Row values.
	 */
	private function row( array $field, string $name, array $row ): void {
		echo '<li class="zoc-cf__row"><div class="zoc-cf__row-fields">';

		foreach ( $field['fields'] as $key => $sub ) {
			$this->field( $sub, $name . '[' . $key . ']', $row[ $key ] ?? '' );
		}

		echo '</div><div class="zoc-cf__row-tools">';
		echo '<button type="button" class="button-link" data-zoc-move="-1" aria-label="' . esc_attr__( 'Move up', 'zoctech-core' ) . '">↑</button>';
		echo '<button type="button" class="button-link" data-zoc-move="1" aria-label="' . esc_attr__( 'Move down', 'zoctech-core' ) . '">↓</button>';
		echo '<button type="button" class="button-link button-link-delete" data-zoc-remove aria-label="' . esc_attr__( 'Remove row', 'zoctech-core' ) . '">✕</button>';
		echo '</div></li>';
	}

	/**
	 * Save the form (nonce and capability checked).
	 *
	 * @param int     $post_id The course.
	 * @param WP_Post $post    The course.
	 */
	public function save( int $post_id, WP_Post $post ): void {
		unset( $post );

		$nonce = isset( $_POST[ self::NONCE ] ) ? sanitize_text_field( wp_unslash( $_POST[ self::NONCE ] ) ) : '';

		if ( ( defined( 'DOING_AUTOSAVE' ) && DOING_AUTOSAVE ) || wp_is_post_revision( $post_id ) || ! wp_verify_nonce( $nonce, self::NONCE_ACTION ) || ! current_user_can( 'edit_post', $post_id ) ) {
			return;
		}

		// Sanitised field by field in self::sanitize() (also the meta's sanitize_callback).
		$data = isset( $_POST[ self::INPUT ] ) && is_array( $_POST[ self::INPUT ] ) ? wp_unslash( $_POST[ self::INPUT ] ) : []; // phpcs:ignore WordPress.Security.ValidatedSanitizedInput.InputNotSanitized

		update_post_meta( $post_id, self::META, self::sanitize( $data ) );
	}

	/**
	 * Load the form's script and styles on the course edit screen.
	 *
	 * @param string $hook Admin page.
	 */
	public function enqueue( string $hook ): void {
		$screen = get_current_screen();

		if ( ! in_array( $hook, [ 'post.php', 'post-new.php' ], true ) || ! $screen || PostType::POST_TYPE !== $screen->post_type ) {
			return;
		}

		wp_enqueue_media();
		wp_enqueue_style( 'zoc-course-admin', ZOCTECH_CORE_URL . 'assets/course-admin.css', [], ZOCTECH_CORE_VERSION );
		wp_enqueue_script( 'zoc-course-admin', ZOCTECH_CORE_URL . 'assets/course-admin.js', [], ZOCTECH_CORE_VERSION, true );
		wp_localize_script(
			'zoc-course-admin',
			'zocCourseAdmin',
			[
				'mediaTitle'  => __( 'Choose image', 'zoctech-core' ),
				'mediaButton' => __( 'Use this image', 'zoctech-core' ),
				'bold'        => __( 'Bold', 'zoctech-core' ),
				'italic'      => __( 'Italic', 'zoctech-core' ),
				'link'        => __( 'Link', 'zoctech-core' ),
				'unlink'      => __( 'Remove link', 'zoctech-core' ),
				'lineBreak'   => __( 'Line break', 'zoctech-core' ),
				'html'        => __( 'HTML', 'zoctech-core' ),
				'linkPrompt'  => __( 'Link address: https://…, /page/ or #section', 'zoctech-core' ),
			]
		);
	}
}
