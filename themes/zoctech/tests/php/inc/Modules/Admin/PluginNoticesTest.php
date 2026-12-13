<?php
/**
 * Test PluginNotices class.
 *
 * @package Zoctech\Theme
 */

declare( strict_types = 1 );

use Zoctech\Theme\Modules\Admin\PluginNotices;
use Zoctech\Theme\Tests\TestCase;

/**
 * Class PluginNoticesTest
 *
 * @since 1.1.116
 */
class PluginNoticesTest extends TestCase {

	/**
	 * Test the listed plugin notices are removed from admin_notices.
	 */
	public function test_removes_listed_notices(): void {
		foreach ( PluginNotices::NOTICES as $callback ) {
			add_action( 'admin_notices', $callback );
		}

		( new PluginNotices() )->remove_notices();

		foreach ( PluginNotices::NOTICES as $callback ) {
			$this->assertFalse( has_action( 'admin_notices', $callback ), $callback );
		}
	}

	/**
	 * Test the removal runs on admin_init, after plugins have added their notices.
	 */
	public function test_hooks_admin_init(): void {
		$notices = new PluginNotices();
		$notices->register_hooks();

		$this->assertSame( 10, has_action( 'admin_init', [ $notices, 'remove_notices' ] ) );
	}
}
