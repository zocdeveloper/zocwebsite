<?php
/**
 * Test Menu class.
 *
 * @package Zoctech\Theme
 */

declare( strict_types = 1 );

use Zoctech\Theme\Core\Menu;
use Zoctech\Theme\Tests\TestCase;

/**
 * Class MenuTest
 *
 * @since 1.0.0
 */
class MenuTest extends TestCase {

	/**
	 * Menu instance.
	 *
	 * @var Menu
	 */
	private Menu $instance;

	/**
	 * Setup test.
	 */
	public function set_up(): void {
		parent::set_up();

		$this->instance = new Menu();
	}

	/**
	 * Test class exists.
	 */
	public function test_class_exists(): void {
		$this->assertTrue( class_exists( Menu::class ) );
	}

	/**
	 * Test class implements Registrable.
	 */
	public function test_implements_registrable(): void {
		$this->assertInstanceOf( 'rtCamp\WPPrimitives\Contracts\Interfaces\Registrable', $this->instance );
	}

	/**
	 * Test register_hooks adds actions.
	 */
	public function test_register_hooks(): void {
		$this->instance->register_hooks();

		$this->assertGreaterThan( 0, has_action( 'after_setup_theme', [ $this->instance, 'register_menus' ] ) );
	}

	/**
	 * Test menus are registered.
	 */
	public function test_register_menus(): void {
		$this->instance->register_menus();

		$locations = get_registered_nav_menus();
		$this->assertArrayHasKey( 'primary', $locations );
		$this->assertArrayHasKey( 'footer-main', $locations );
		$this->assertArrayHasKey( 'footer-courses', $locations );
		$this->assertArrayHasKey( 'footer-mba', $locations );
		$this->assertArrayHasKey( 'footer-dba', $locations );
		$this->assertArrayHasKey( 'footer-usa', $locations );
		$this->assertArrayHasKey( 'footer-uk', $locations );
		$this->assertArrayHasKey( 'footer-canada', $locations );
		$this->assertArrayHasKey( 'footer-uae', $locations );
		$this->assertArrayHasKey( 'footer-west-africa', $locations );
		$this->assertArrayHasKey( 'footer-kenya', $locations );
		$this->assertArrayHasKey( 'blog', $locations );
	}
}
