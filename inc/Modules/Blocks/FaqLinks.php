<?php
/**
 * "Other FAQs" links in the FAQ card.
 *
 * @package Zoctech\Theme
 */

declare( strict_types = 1 );

namespace Zoctech\Theme\Modules\Blocks;

use rtCamp\WPPrimitives\Contracts\Interfaces\Registrable;

/**
 * Class FaqLinks
 *
 * Every FAQ section in the card design (zoctech/faq, except the country pages' cards, `.is-card`) gets an "Other FAQs" row
 * under its heading: links to the FAQs of About Us, the DBA programs and the MBA programs, leaving out the page the
 * visitor is on. Added when the page is rendered, so no page's content changes; src/blocks/global/faq/style.scss
 * draws it.
 *
 * @since 1.1.121
 */
class FaqLinks implements Registrable {

	/**
	 * The other FAQ pages: path => link text.
	 *
	 * @since 1.1.121
	 * @var array<string, string>
	 */
	public const PAGES = [
		'/about-us/'                           => 'About Zoctech',
		'/online-doctorate-business-administration-dba-programs/' => 'DBA General Q&A',
		'/online-masters-mba-degree-programs/' => 'MBA General Q&A',
	];

	/**
	 * Register hooks.
	 *
	 * @since 1.1.121
	 */
	public function register_hooks(): void {
		add_filter( 'render_block_zoctech/faq', [ $this, 'add_links' ] );
	}

	/**
	 * Add the links before the questions.
	 *
	 * @since 1.1.121
	 *
	 * @param string $html The FAQ section's HTML.
	 *
	 * @return string The HTML with the links, or as it was (a country card, or no question list).
	 */
	public function add_links( string $html ): string {
		$section = (string) strstr( $html, '>', true );

		if ( 1 === preg_match( '/class="[^"]*\bis-card\b/', $section ) || str_contains( $html, 'faq-links' ) ) {
			return $html;
		}

		$at = strpos( $html, '<div class="wp-block-group faq-acc' );

		if ( false === $at ) {
			return $html;
		}

		$nav = $this->nav( $this->current_path() );

		return '' === $nav ? $html : substr( $html, 0, $at ) . $nav . substr( $html, $at );
	}

	/**
	 * The links row for a page.
	 *
	 * @since 1.1.121
	 *
	 * @param string $current The path of the page it is on.
	 *
	 * @return string HTML, or '' when no other page is left.
	 */
	public function nav( string $current ): string {
		$current = trailingslashit( $current );
		$links   = '';

		foreach ( self::PAGES as $path => $label ) {
			if ( $path === $current ) {
				continue;
			}

			$links .= '<a href="' . esc_url( home_url( $path . '#faq' ) ) . '">' . esc_html( $label ) . '</a>';
		}

		if ( '' === $links ) {
			return '';
		}

		return '<nav class="faq-links" aria-label="' . esc_attr__( 'Other FAQs', 'zoctech' ) . '"><span class="faq-links-label">' . esc_html__( 'Other FAQs', 'zoctech' ) . '</span>' . $links . '</nav>';
	}

	/**
	 * The path of the page being rendered.
	 *
	 * @since 1.1.121
	 *
	 * @return string Path.
	 */
	private function current_path(): string {
		$uri = isset( $_SERVER['REQUEST_URI'] ) ? (string) $_SERVER['REQUEST_URI'] : '/'; // phpcs:ignore WordPress.Security.ValidatedSanitizedInput -- Only compared with fixed paths.

		return (string) wp_parse_url( $uri, PHP_URL_PATH );
	}
}
