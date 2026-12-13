<?php
/**
 * Plugin Name:       Zoctech Core
 * Description:       Functionality for the Zoctech site that must outlive the theme: the Courses post type, whose fields hold every section of a course page (hero, overview, fee, eligibility, curriculum, benefits, related programs, career snapshot, learn-more tabs, testimonials, blogs and FAQs). The course page markup and styles live in the Zoctech theme.
 * Version:           1.0.0
 * Requires at least: 6.6
 * Requires PHP:      8.2
 * Text Domain:       zoctech-core
 * License:           GPL-2.0-or-later
 *
 * @package Zoctech\Core
 */

declare( strict_types = 1 );

defined( 'ABSPATH' ) || exit;

define( 'ZOCTECH_CORE_VERSION', '1.0.0' );
define( 'ZOCTECH_CORE_DIR', plugin_dir_path( __FILE__ ) );
define( 'ZOCTECH_CORE_URL', plugin_dir_url( __FILE__ ) );

// PSR-4 for Zoctech\Core\ → src/ (no Composer needed at runtime).
spl_autoload_register(
	static function ( string $class_name ): void {
		$prefix = 'Zoctech\\Core\\';

		if ( ! str_starts_with( $class_name, $prefix ) ) {
			return;
		}

		$file = ZOCTECH_CORE_DIR . 'src/' . str_replace( '\\', '/', substr( $class_name, strlen( $prefix ) ) ) . '.php';

		if ( is_readable( $file ) ) {
			require_once $file;
		}
	}
);

require_once ZOCTECH_CORE_DIR . 'src/functions.php';

( new Zoctech\Core\Course\PostType() )->register_hooks();
( new Zoctech\Core\Course\Fields() )->register_hooks();
( new Zoctech\Core\Course\Duplicate() )->register_hooks();

register_activation_hook(
	__FILE__,
	static function (): void {
		( new Zoctech\Core\Course\PostType() )->register();
		flush_rewrite_rules(); // phpcs:ignore WordPressVIPMinimum.Functions.RestrictedFunctions.flush_rewrite_rules_flush_rewrite_rules -- once, on activation.
	}
);

register_deactivation_hook( __FILE__, 'flush_rewrite_rules' ); // phpcs:ignore WordPressVIPMinimum.Functions.RestrictedFunctions.flush_rewrite_rules_flush_rewrite_rules -- once, on deactivation.
