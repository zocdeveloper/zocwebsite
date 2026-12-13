<?php
/**
 * Test FaqLinks class.
 *
 * @package Zoctech\Theme
 */

declare( strict_types = 1 );

use Zoctech\Theme\Modules\Blocks\FaqLinks;
use Zoctech\Theme\Tests\TestCase;

/**
 * Class FaqLinksTest
 *
 * @since 1.1.121
 */
class FaqLinksTest extends TestCase {

	/**
	 * A rendered FAQ section.
	 *
	 * @param string $classes Classes on the section.
	 *
	 * @return string HTML.
	 */
	private function faq( string $classes = '' ): string {
		return '<section class="wp-block-zoctech-faq alignfull zoctech-section section faq ' . $classes . '" id="faq"><div class="wp-block-group sec-head"><h2>FAQs</h2></div><div class="wp-block-group faq-acc"><details><summary>Q</summary><p>A</p></details></div></section>';
	}

	/**
	 * Test the links sit before the questions and leave out the page they are on.
	 */
	public function test_links_before_questions_without_current_page(): void {
		$links = new FaqLinks();
		$html  = $links->add_links( $this->faq( 'is-style-compact' ) );

		$this->assertStringContainsString( 'class="faq-links"', $html );
		$this->assertLessThan( strpos( $html, 'faq-acc' ), strpos( $html, 'faq-links' ) );

		$nav = $links->nav( '/about-us/' );
		$this->assertStringNotContainsString( 'About Zoctech', $nav );
		$this->assertStringContainsString( 'DBA General Q&amp;A', $nav );
		$this->assertStringContainsString( '/online-masters-mba-degree-programs/#faq', $nav );
		$this->assertStringContainsString( 'About Zoctech', $links->nav( '/' ) );
	}

	/**
	 * Test the country cards keep their own design, and the links are never added twice.
	 */
	public function test_skips_cards_and_repeats(): void {
		$links = new FaqLinks();
		$card  = $this->faq( 'is-card is-peek' );

		$this->assertSame( $card, $links->add_links( $card ) );

		$once = $links->add_links( $this->faq() );
		$this->assertSame( $once, $links->add_links( $once ) );
	}
}
