<?php
/**
 * Test ButtonIcons class.
 *
 * @package Zoctech\Theme
 */

declare( strict_types = 1 );

use Zoctech\Theme\Modules\Blocks\ButtonIcons;
use Zoctech\Theme\Tests\TestCase;

/**
 * Class ButtonIconsTest
 *
 * @since 1.1.120
 */
class ButtonIconsTest extends TestCase {

	/**
	 * A rendered button.
	 *
	 * @param string $classes Classes on the button.
	 * @param string $href    Its link.
	 * @param string $text    Its words.
	 *
	 * @return string HTML.
	 */
	private function button( string $classes, string $href, string $text ): string {
		return '<div class="wp-block-button ' . $classes . '"><a class="wp-block-button__link wp-element-button" href="' . $href . '">' . $text . '</a></div>';
	}

	/**
	 * Test the icon follows the button's link and words.
	 */
	public function test_icon_follows_link_and_words(): void {
		$icons = new ButtonIcons();

		$this->assertSame( 'download', $icons->icon( '#advisor-form', 'Download Brochure' ) );
		$this->assertSame( 'download', $icons->icon( '/wp-content/uploads/x.pdf', 'Get it' ) );
		$this->assertSame( 'chat', $icons->icon( '#advisor-form', 'Talk to an Advisor' ) );
		$this->assertSame( 'chat', $icons->icon( '/contact/', 'Contact Us' ) );
		$this->assertSame( 'phone', $icons->icon( 'tel:+971523085167', '+971 523085167' ) );
		$this->assertSame( 'mail', $icons->icon( 'mailto:contact@imetworldwide.com', 'Email us' ) );
		$this->assertSame( 'gift', $icons->icon( '/refer-and-earn/', 'Refer & Earn' ) );
		$this->assertSame( 'external', $icons->icon( 'https://www.linkedin.com/school/imetworldwide/', 'Follow us' ) );
		$this->assertSame( 'arrow', $icons->icon( home_url( '/blog/' ), 'View More' ) );
		$this->assertSame( 'arrow', $icons->icon( '/case-studies/', 'Case Studies' ) );
	}

	/**
	 * Test a button gets its icon class, and one that has its own keeps it.
	 */
	public function test_add_icon_class(): void {
		$icons = new ButtonIcons();

		$this->assertStringContainsString( 'btn-navy btn-md btn-icon-arrow', $icons->add_icon( $this->button( 'btn-navy btn-md', '/blog/', 'View More' ) ) );
		$this->assertStringContainsString( 'btn-icon-chat', $icons->add_icon( $this->button( 'btn-navy', '#advisor-form', 'Talk to an <strong>Advisor</strong>' ) ) );

		foreach ( [ 'btn-icon-download', 'btn-icon-search', 'btn-arrow', 'btn-no-icon' ] as $own ) {
			$html = $this->button( 'btn-white ' . $own, '/x/', 'Go' );

			$this->assertSame( $html, $icons->add_icon( $html ), $own );
		}

		$this->assertSame( '<p>Not a button</p>', $icons->add_icon( '<p>Not a button</p>' ) );
	}

	/**
	 * Test the filter is on the Button block.
	 */
	public function test_hooks_button_block(): void {
		$icons = new ButtonIcons();
		$icons->register_hooks();

		$this->assertSame( 10, has_filter( 'render_block_core/button', [ $icons, 'add_icon' ] ) );
	}
}
