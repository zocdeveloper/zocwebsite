<?php
/**
 * Menu registration.
 *
 * @package Zoctech\Theme
 */

declare( strict_types = 1 );

namespace Zoctech\Theme\Core;

use rtCamp\WPPrimitives\Contracts\Interfaces\Registrable;

/**
 * Class Menu
 *
 * @since 1.0.0
 */
class Menu implements Registrable {

	/**
	 * Register hooks.
	 *
	 * @since 1.0.0
	 */
	public function register_hooks(): void {
		add_action( 'after_setup_theme', [ $this, 'register_menus' ] );
	}

	/**
	 * Register navigation menus.
	 *
	 * @since 1.0.0
	 */
	public function register_menus(): void {
		register_nav_menus(
			[
				'primary'            => esc_html__( 'Header menu', 'zoctech' ),
				'footer-main'        => esc_html__( 'Footer: Main Menu', 'zoctech' ),
				'footer-courses'     => esc_html__( 'Footer: Courses', 'zoctech' ),
				'footer-mba'         => esc_html__( 'Footer: Online Master’s (MBA)', 'zoctech' ),
				'footer-dba'         => esc_html__( 'Footer: Online Doctorate (DBA)', 'zoctech' ),
				'footer-usa'         => esc_html__( 'Footer: Doctorate Programs In USA', 'zoctech' ),
				'footer-uk'          => esc_html__( 'Footer: Doctorate Programs In UK', 'zoctech' ),
				'footer-canada'      => esc_html__( 'Footer: Doctorate Programs In Canada', 'zoctech' ),
				'footer-uae'         => esc_html__( 'Footer: Doctorate Programs In UAE', 'zoctech' ),
				'footer-west-africa' => esc_html__( 'Footer: Doctorate Programs In West Africa', 'zoctech' ),
				'footer-kenya'       => esc_html__( 'Footer: Doctorate Programs In Kenya', 'zoctech' ),
				'blog'               => esc_html__( 'Blog: Category bar (single articles)', 'zoctech' ),
			]
		);
	}
}
