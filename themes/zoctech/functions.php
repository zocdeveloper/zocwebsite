<?php
/**
 * Theme functions and definitions.
 *
 * @link https://developer.wordpress.org/themes/basics/theme-functions/
 *
 * @package Zoctech\Theme
 */

declare( strict_types = 1 );

namespace Zoctech\Theme;

// Exit if accessed directly.
defined( 'ABSPATH' ) || exit;

/**
 * Define theme constants.
 */
function constants(): void {
	if ( ! defined( 'ZOCTECH_VERSION' ) ) {
		define( 'ZOCTECH_VERSION', wp_get_theme()->get( 'Version' ) );
	}

	if ( ! defined( 'ZOCTECH_PATH' ) ) {
		define( 'ZOCTECH_PATH', untrailingslashit( get_template_directory() ) );
	}

	if ( ! defined( 'ZOCTECH_BUILD_URI' ) ) {
		define( 'ZOCTECH_BUILD_URI', untrailingslashit( get_template_directory_uri() ) . '/assets/build' );
	}

	if ( ! defined( 'ZOCTECH_BUILD_DIR' ) ) {
		define( 'ZOCTECH_BUILD_DIR', untrailingslashit( get_template_directory() ) . '/assets/build' );
	}

	if ( ! defined( 'ZOCTECH_ENABLE_TAILWIND' ) ) {
		define( 'ZOCTECH_ENABLE_TAILWIND', false );
	}
}

constants();

// If the autoloader fails, we cannot proceed.
require_once ZOCTECH_PATH . '/inc/Autoloader.php';
if ( ! class_exists( Autoloader::class ) || ! Autoloader::autoload() ) {
	return;
}

// Instantiate the theme.
if ( class_exists( Main::class ) ) {
	Main::get_instance();
}
