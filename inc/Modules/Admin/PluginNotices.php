<?php
/**
 * Plugin notices the team doesn't need to see.
 *
 * @package Zoctech\Theme
 */

declare( strict_types = 1 );

namespace Zoctech\Theme\Modules\Admin;

use rtCamp\WPPrimitives\Contracts\Interfaces\Registrable;

/**
 * Class PluginNotices
 *
 * Removes the purchase-code reminder that JP Students Result Management System Premium shows on every wp-admin screen
 * ("Thanks for using JP Students Result Management System Premium! First activate your copy ... Activate now"). Only
 * the notice goes: the plugin, its results and its License page (Results > License) work as before, and the plugin's
 * files stay untouched, so this survives plugin updates.
 *
 * @since 1.1.116
 */
class PluginNotices implements Registrable {

	/**
	 * The plugin's admin_notices callbacks to remove.
	 *
	 * @since 1.1.116
	 * @var string[]
	 */
	public const NOTICES = [
		'jsrmsp_license_activation_notice',
	];

	/**
	 * Register hooks.
	 *
	 * @since 1.1.116
	 */
	public function register_hooks(): void {
		// Plugins add their notices while loading, before the theme; admin_init runs after both.
		add_action( 'admin_init', [ $this, 'remove_notices' ] );
	}

	/**
	 * Remove the listed notices.
	 *
	 * @since 1.1.116
	 */
	public function remove_notices(): void {
		foreach ( self::NOTICES as $callback ) {
			remove_action( 'admin_notices', $callback );
		}
	}
}
