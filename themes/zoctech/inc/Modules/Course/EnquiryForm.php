<?php
/**
 * Course enquiry form through Contact Form 7.
 *
 * @package Zoctech\Theme
 */

declare( strict_types = 1 );

namespace Zoctech\Theme\Modules\Course;

use rtCamp\WPPrimitives\Contracts\Interfaces\Registrable;

/**
 * Class EnquiryForm
 *
 * - `[country_code* name default:CA]`: a Contact Form 7 form tag that draws the country-code dropdown
 *   (Countries::select(), flag and dial code; country-code.js shows the names while it is open).
 * - `[phone_number* name placeholder "…"]`: the number beside it, a text field with the phone keypad, 6 to 15 digits.
 *   Not Contact Form 7's [tel], so scripts that add their own country picker to every tel field leave it alone.
 * - The "Course Enquiry" form's `your-course` dropdown lists the published courses, with the page's course selected.
 * - Forms whose markup starts with `<div class="zoc-cf7">` are left without Contact Form 7's automatic <p>/<br>.
 * - Every Contact Form 7 form shows the Cloudflare Turnstile check above its submit button (Contact Form 7 puts it at
 *   the top of the form). It appears once the keys are saved under Contact → Integration.
 *
 * @since 1.1.132
 */
class EnquiryForm implements Registrable {

	/**
	 * Title of the form the course pages use when none is chosen.
	 */
	public const TITLE = 'Course Enquiry';

	/**
	 * The course selected in the dropdown while a course page renders its form.
	 *
	 * @var string
	 */
	private static string $current = '';

	/**
	 * Register hooks.
	 */
	public function register_hooks(): void {
		add_action( 'wpcf7_init', [ $this, 'add_tag' ] );
		add_filter( 'wpcf7_validate_country_code', [ $this, 'validate' ], 10, 2 );
		add_filter( 'wpcf7_validate_country_code*', [ $this, 'validate' ], 10, 2 );
		add_filter( 'wpcf7_validate_phone_number', [ $this, 'validate_phone' ], 10, 2 );
		add_filter( 'wpcf7_validate_phone_number*', [ $this, 'validate_phone' ], 10, 2 );
		add_filter( 'wpcf7_form_tag', [ $this, 'course_options' ] );
		add_filter( 'wpcf7_autop_or_not', [ $this, 'autop' ] );
		add_filter( 'wpcf7_contact_form_properties', [ $this, 'place_captcha' ] );
	}

	/**
	 * Put a `[turnstile]` tag above the submit button of forms that have none. While Turnstile has no keys, Contact
	 * Form 7 prints nothing for the tag. Not in wp-admin, so the form editor shows the form as it was saved.
	 *
	 * @param array<string, mixed> $properties The form's properties.
	 *
	 * @return array<string, mixed>
	 */
	public function place_captcha( $properties ) {
		$form = $properties['form'] ?? '';

		if ( is_admin() || ! is_string( $form ) || str_contains( $form, '[turnstile' ) ) {
			return $properties;
		}

		$placed = preg_replace(
			'/(?:<div class="[^"]*actions[^"]*">\s*)?(?:\[submit\b|<button\b[^>]*\btype="submit")/',
			"[turnstile size:flexible theme:light]\n$0",
			$form,
			1
		);

		if ( is_string( $placed ) ) {
			$properties['form'] = $placed;
		}

		return $properties;
	}

	/**
	 * The course pages' form: the chosen form (id or shortcode), else the one titled "Course Enquiry".
	 *
	 * @param string $chosen  Form id, or a [contact-form-7 …] shortcode, from the course's fields.
	 * @param string $current The page's course, selected in the dropdown.
	 * @param string $css     Class for the form element.
	 *
	 * @return string The form's markup; empty when Contact Form 7 is off or there is no such form.
	 */
	public static function render( string $chosen, string $current, string $css = 'zoc-enquire__form' ): string {
		if ( ! function_exists( 'wpcf7_contact_form' ) ) {
			return '';
		}

		$id = 0;
		if ( preg_match( '/id="?([0-9a-f]+)"?/i', $chosen, $m ) || preg_match( '/^\s*([0-9a-f]+)\s*$/i', $chosen, $m ) ) {
			$form = wpcf7_get_contact_form_by_hash( $m[1] );
			$id   = $form ? $form->id() : (int) $m[1];
		}

		if ( 0 === $id ) {
			$found = get_posts(
				[
					'post_type'   => 'wpcf7_contact_form',
					'title'       => self::TITLE,
					'numberposts' => 1,
					'fields'      => 'ids',
				]
			);
			$id    = (int) ( $found[0] ?? 0 );
		}

		if ( 0 === $id || ! wpcf7_contact_form( $id ) ) {
			return '';
		}

		self::$current = $current;
		$html          = do_shortcode( '[contact-form-7 id="' . $id . '" html_class="' . esc_attr( $css ) . '"]' );
		self::$current = '';

		return $html;
	}

	/**
	 * The same form for the advisor popup: its own field ids (the page has the form twice) and the popup's button.
	 *
	 * @param string $chosen  Form id or shortcode, from the course's fields.
	 * @param string $current The page's course, selected in the dropdown.
	 * @param string $button  Button label.
	 *
	 * @return string The form's markup; empty when Contact Form 7 is off or there is no such form.
	 */
	public static function render_popup( string $chosen, string $current, string $button ): string {
		$html = self::render( $chosen, $current, 'zoc-pop__form' );
		$html = (string) preg_replace( '/\b(id|for)="zoc-(?!pop)/', '$1="zoc-pop-', $html );
		// Contact Form 7 leaves out an id the page already has, so the labels' fields get theirs back.
		$html = (string) preg_replace( '/<(input|select)\b(?![^>]*\sid=)(?=[^>]*\sname="(your-[\w-]+)")/', '<$1 id="zoc-pop-$2"', $html );

		return (string) preg_replace_callback(
			'/<button class="[^"]*\bwpcf7-submit\b[^"]*" type="submit">.*?<\/button>/s',
			static fn (): string => '<button class="zoc-pop__submit wpcf7-submit" type="submit">' . esc_html( $button ) . '</button>',
			$html
		);
	}

	/**
	 * Register `[country_code]` and `[country_code*]`.
	 */
	public function add_tag(): void {
		wpcf7_add_form_tag( [ 'country_code', 'country_code*' ], [ $this, 'tag_html' ], [ 'name-attr' => true ] );
		wpcf7_add_form_tag( [ 'phone_number', 'phone_number*' ], [ $this, 'phone_html' ], [ 'name-attr' => true ] );
	}

	/**
	 * The dropdown for one `[country_code]` tag.
	 *
	 * @param \WPCF7_FormTag $tag The tag.
	 */
	public function tag_html( $tag ): string {
		if ( empty( $tag->name ) ) {
			return '';
		}

		$default = strtoupper( (string) ( $tag->get_option( 'default', '[a-zA-Z]{2}', true ) ?: 'CA' ) );
		$css     = wpcf7_form_controls_class( 'select' );
		$error   = wpcf7_get_validation_error( $tag->name );
		if ( $error ) {
			$css .= ' wpcf7-not-valid';
		}

		return '<span class="wpcf7-form-control-wrap" data-name="' . esc_attr( $tag->name ) . '">'
			. Countries::select( 'zoc-' . $tag->name, $tag->name, $default, $css )
			. $error . '</span>';
	}

	/**
	 * The phone number field for one `[phone_number]` tag.
	 *
	 * @param \WPCF7_FormTag $tag The tag.
	 */
	public function phone_html( $tag ): string {
		if ( empty( $tag->name ) ) {
			return '';
		}

		$error = wpcf7_get_validation_error( $tag->name );
		$css   = wpcf7_form_controls_class( 'text' ) . ( $tag->is_required() ? ' wpcf7-validates-as-required' : '' ) . ( $error ? ' wpcf7-not-valid' : '' );
		$atts  = [
			'type'          => 'text',
			'inputmode'     => 'tel',
			'autocomplete'  => 'tel-national',
			'maxlength'     => '24',
			'name'          => $tag->name,
			'id'            => $tag->get_id_option(),
			'class'         => $css,
			'placeholder'   => $tag->has_option( 'placeholder' ) ? (string) ( $tag->values[0] ?? '' ) : '',
			'aria-required' => $tag->is_required() ? 'true' : 'false',
			'aria-invalid'  => $error ? 'true' : 'false',
			'value'         => '',
		];

		return '<span class="wpcf7-form-control-wrap" data-name="' . esc_attr( $tag->name ) . '">'
			. '<input ' . wpcf7_format_atts( array_filter( $atts, static fn ( $v ): bool => '' !== $v || 'value' === $v ) ) . ' />'
			. $error . '</span>';
	}

	/**
	 * A phone number: required when starred; 6 to 15 digits, with spaces, dashes, dots and brackets allowed.
	 *
	 * @param \WPCF7_Validation $result The result so far.
	 * @param \WPCF7_FormTag    $tag    The tag.
	 *
	 * @return \WPCF7_Validation
	 */
	public function validate_phone( $result, $tag ) {
		// phpcs:ignore WordPress.Security.NonceVerification.Missing -- Contact Form 7 checks the submission.
		$value  = isset( $_POST[ $tag->name ] ) ? trim( sanitize_text_field( wp_unslash( $_POST[ $tag->name ] ) ) ) : '';
		$digits = strlen( (string) preg_replace( '/\D/', '', $value ) );

		if ( '' === $value && $tag->is_required() ) {
			$result->invalidate( $tag, wpcf7_get_message( 'invalid_required' ) );
		} elseif ( '' !== $value && ( $digits < 6 || $digits > 15 || preg_match( '/[^\d\s().+\-]/', $value ) ) ) {
			$result->invalidate( $tag, wpcf7_get_message( 'invalid_tel' ) );
		}

		return $result;
	}

	/**
	 * A submitted country code must be one from the list.
	 *
	 * @param \WPCF7_Validation $result The result so far.
	 * @param \WPCF7_FormTag    $tag    The tag.
	 *
	 * @return \WPCF7_Validation
	 */
	public function validate( $result, $tag ) {
		// phpcs:ignore WordPress.Security.NonceVerification.Missing -- Contact Form 7 checks the submission.
		$value = isset( $_POST[ $tag->name ] ) ? trim( sanitize_text_field( wp_unslash( $_POST[ $tag->name ] ) ) ) : '';

		if ( '' === $value && $tag->is_required() ) {
			$result->invalidate( $tag, wpcf7_get_message( 'invalid_required' ) );
		} elseif ( '' !== $value && ! in_array( $value, Countries::dial_codes(), true ) ) {
			$result->invalidate( $tag, __( 'Please choose a country code from the list.', 'zoctech' ) );
		}

		return $result;
	}

	/**
	 * `your-course`: the published courses, first a placeholder, with the page's course selected.
	 *
	 * @param array<string, mixed> $tag The scanned tag (Contact Form 7 passes an array).
	 *
	 * @return array<string, mixed>
	 */
	public function course_options( $tag ) {
		if ( ! is_array( $tag ) || 'your-course' !== ( $tag['name'] ?? '' ) || 'select' !== ( $tag['basetype'] ?? '' ) ) {
			return $tag;
		}

		$courses = CoursePage::course_names();
		if ( '' !== self::$current && ! in_array( self::$current, $courses, true ) ) {
			$courses[] = self::$current;
		}

		// The first value is the placeholder ("Interested Course"), shown as an empty option (first_as_label).
		$values            = array_merge( [ __( 'Interested Course', 'zoctech' ) ], $courses );
		$tag['values']     = $values;
		$tag['raw_values'] = $values;
		$tag['labels']     = $values;
		$options           = array_filter( (array) ( $tag['options'] ?? [] ), static fn ( $o ): bool => ! str_starts_with( (string) $o, 'default:' ) && 'first_as_label' !== $o );
		$options[]         = 'first_as_label';

		$index = array_search( self::$current, $values, true );
		if ( false !== $index ) {
			$options[] = 'default:' . ( (int) $index + 1 );
		}
		$tag['options'] = array_values( $options );

		return $tag;
	}

	/**
	 * No automatic <p>/<br> for forms laid out by the theme (markup starting with `<div class="zoc-cf7">`).
	 *
	 * @param bool $autop Contact Form 7's choice.
	 */
	public function autop( $autop ): bool {
		$form = function_exists( 'wpcf7_get_current_contact_form' ) ? wpcf7_get_current_contact_form() : null;
		if ( $form && str_starts_with( ltrim( (string) $form->prop( 'form' ) ), '<div class="zoc-cf7">' ) ) {
			return false;
		}

		return (bool) $autop;
	}
}
