<?php
/**
 * An icon on every button.
 *
 * @package Zoctech\Theme
 */

declare( strict_types = 1 );

namespace Zoctech\Theme\Modules\Blocks;

use WP_HTML_Tag_Processor;
use rtCamp\WPPrimitives\Contracts\Interfaces\Registrable;

/**
 * Class ButtonIcons
 *
 * Every Button block (core/button), in pages, patterns, the header and the footer, gets an icon after its text. The icon
 * follows what the button does, read from its link and its words when the page is rendered, so editors don't have to
 * pick one: a download for a brochure or a PDF, a chat bubble for an advisor or the Contact page, a phone for a tel:
 * link, an envelope for a mailto: link, an arrow out of the box for another site, a gift for Refer & Earn, and an arrow
 * for everything else. The icon is a class on the button (`btn-icon-<name>`, drawn by
 * src/css/shared/_button-icons.scss), so a button that already has an icon class keeps its own, and the class
 * `btn-no-icon` (Additional CSS class) turns the icon off.
 *
 * @since 1.1.120
 */
class ButtonIcons implements Registrable {

	/**
	 * Classes that mean the button already has its icon, or wants none.
	 *
	 * @since 1.1.120
	 * @var string[]
	 */
	public const OWN = [ 'btn-arrow', 'btn-no-icon', 'btn-link-plain' ];

	/**
	 * Register hooks.
	 *
	 * @since 1.1.120
	 */
	public function register_hooks(): void {
		add_filter( 'render_block_core/button', [ $this, 'add_icon' ] );
	}

	/**
	 * Add the icon class to a rendered button.
	 *
	 * @since 1.1.120
	 *
	 * @param string $html The button's HTML.
	 *
	 * @return string The HTML, with an icon class on the button when it had none.
	 */
	public function add_icon( string $html ): string {
		$tags = new WP_HTML_Tag_Processor( $html );

		if ( ! $tags->next_tag( [ 'class_name' => 'wp-block-button' ] ) ) {
			return $html;
		}

		$classes = (string) $tags->get_attribute( 'class' );

		if ( 1 === preg_match( '/(?:^|\s)(?:btn-icon-[a-z-]+|' . implode( '|', array_map( 'preg_quote', self::OWN ) ) . ')(?:\s|$)/', $classes ) ) {
			return $html;
		}

		$bookmark = $tags->set_bookmark( 'button' );
		$href     = '';

		if ( $tags->next_tag( [ 'tag_name' => 'a' ] ) ) {
			$href = (string) $tags->get_attribute( 'href' );
		}

		if ( $bookmark ) {
			$tags->seek( 'button' );
		}

		$tags->add_class( 'btn-icon-' . $this->icon( $href, wp_strip_all_tags( $html ) ) );

		return $tags->get_updated_html();
	}

	/**
	 * The icon for a button.
	 *
	 * @since 1.1.120
	 *
	 * @param string $href Its link.
	 * @param string $text Its words.
	 *
	 * @return string Icon name: download, chat, phone, mail, external, gift or arrow.
	 */
	public function icon( string $href, string $text ): string {
		$href = strtolower( trim( $href ) );
		$text = strtolower( $text );

		if ( str_contains( $text, 'download' ) || str_contains( $text, 'brochure' ) || 1 === preg_match( '/\.pdf(?:[?#]|$)/', $href ) ) {
			return 'download';
		}

		if ( str_starts_with( $href, 'tel:' ) || str_contains( $text, 'call us' ) ) {
			return 'phone';
		}

		if ( str_starts_with( $href, 'mailto:' ) ) {
			return 'mail';
		}

		if ( str_contains( $href, 'wa.me' ) || str_contains( $href, 'whatsapp' ) || str_contains( $href, 'advisor-form' ) || str_contains( $href, '/contact' )
			|| str_contains( $text, 'advisor' ) || str_contains( $text, 'contact' ) || str_contains( $text, 'talk to' ) ) {
			return 'chat';
		}

		if ( str_contains( $href, 'refer' ) || str_contains( $text, 'refer' ) ) {
			return 'gift';
		}

		if ( $this->is_external( $href ) ) {
			return 'external';
		}

		return 'arrow';
	}

	/**
	 * Whether a link leaves the site.
	 *
	 * @since 1.1.120
	 *
	 * @param string $href Link.
	 *
	 * @return bool True for another host.
	 */
	private function is_external( string $href ): bool {
		if ( ! str_starts_with( $href, 'http://' ) && ! str_starts_with( $href, 'https://' ) && ! str_starts_with( $href, '//' ) ) {
			return false;
		}

		$host = wp_parse_url( $href, PHP_URL_HOST );
		$home = wp_parse_url( home_url(), PHP_URL_HOST );

		return is_string( $host ) && is_string( $home ) && preg_replace( '/^www\./', '', strtolower( $host ) ) !== preg_replace( '/^www\./', '', strtolower( $home ) );
	}
}
