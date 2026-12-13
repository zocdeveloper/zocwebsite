<?php
/**
 * Test the Assets enqueue paths: block-specific assets, Tailwind and the
 * BrowserSync client.
 *
 * @package Zoctech\Theme
 */

declare( strict_types = 1 );

use Zoctech\Theme\Core\Assets;
use Zoctech\Theme\Tests\TestCase;

/**
 * Class AssetsEnqueueTest
 *
 * Every test runs against fresh script/style registries so enqueue state never
 * leaks between tests. BrowserSync tests read a throwaway env file through an
 * Assets subclass, never the developer's real .env.local.
 *
 * @since 1.0.0
 */
class AssetsEnqueueTest extends TestCase {

	/**
	 * Built files written for a test, removed in tear_down().
	 *
	 * @var string[]
	 */
	private array $fixture_files = [];

	/**
	 * Throwaway env file read instead of .env.local.
	 *
	 * @var string
	 */
	private string $env_file = '';

	/**
	 * Registries in place before the test.
	 *
	 * @var array{0: mixed, 1: mixed}
	 */
	private array $saved_registries = [];

	/**
	 * Swap in empty script/style registries and create the env file.
	 */
	public function set_up(): void {
		parent::set_up();

		$this->saved_registries = [ $GLOBALS['wp_scripts'] ?? null, $GLOBALS['wp_styles'] ?? null ];
		$GLOBALS['wp_scripts']  = new WP_Scripts();
		$GLOBALS['wp_styles']   = new WP_Styles();

		$this->env_file = (string) tempnam( sys_get_temp_dir(), 'zoctech-assets-env-' );
	}

	/**
	 * Restore registries and remove fixtures.
	 */
	public function tear_down(): void {
		[ $GLOBALS['wp_scripts'], $GLOBALS['wp_styles'] ] = $this->saved_registries;

		foreach ( $this->fixture_files as $file ) {
			if ( file_exists( $file ) ) {
				unlink( $file );
			}
		}
		$this->fixture_files = [];

		if ( '' !== $this->env_file && file_exists( $this->env_file ) ) {
			unlink( $this->env_file );
		}

		remove_all_filters( 'zoctech_tailwind_enabled' );

		parent::tear_down();
	}

	/**
	 * Navigation markup pulls in the navigation script and style.
	 */
	public function test_navigation_block_enqueues_its_assets(): void {
		$assets = $this->registered_assets();

		$markup = '<nav class="wp-block-navigation"></nav>';
		$result = $assets->enqueue_block_specific_assets( $markup, [ 'blockName' => 'core/navigation' ] );

		$this->assertSame( $markup, $result );
		$this->assertTrue( wp_script_is( 'zoctech-core-navigation', 'enqueued' ) );
		$this->assertTrue( wp_style_is( 'zoctech-core-navigation', 'enqueued' ) );
		$this->assertTrue( wp_script_is( 'zoctech-header-scroll', 'enqueued' ) );
	}

	/**
	 * The footer's link groups (Details blocks) pull in the accordion script; other Details blocks do not.
	 */
	public function test_footer_accordion_enqueues_its_script(): void {
		$assets = $this->registered_assets();

		$assets->enqueue_block_specific_assets(
			'<details></details>',
			[
				'blockName' => 'core/details',
				'attrs'     => [ 'className' => 'other' ],
			] 
		);
		$this->assertFalse( wp_script_is( 'zoctech-footer-accordion', 'enqueued' ) );

		$assets->enqueue_block_specific_assets(
			'<details></details>',
			[
				'blockName' => 'core/details',
				'attrs'     => [ 'className' => 'zoctech-footer-acc' ],
			] 
		);
		$this->assertTrue( wp_script_is( 'zoctech-footer-accordion', 'enqueued' ) );
	}

	/**
	 * About Us, "What you gain with Zoctech": the orbit script loads only for the Zoctech Section with the ab-gain-intro class.
	 */
	public function test_gain_orbit_enqueues_only_for_its_section(): void {
		$assets = $this->registered_assets();

		$assets->enqueue_block_specific_assets(
			'<section></section>',
			[
				'blockName' => 'zoctech/section',
				'attrs'     => [ 'className' => 'ab-map' ],
			]
		);
		$this->assertFalse( wp_script_is( 'zoctech-gain-orbit', 'enqueued' ) );

		$markup = $assets->enqueue_block_specific_assets(
			'<section></section>',
			[
				'blockName' => 'zoctech/section',
				'attrs'     => [ 'className' => 'ab-gain-intro' ],
			]
		);
		$this->assertSame( '<section></section>', $markup );
		$this->assertTrue( wp_script_is( 'zoctech-gain-orbit', 'enqueued' ) );
	}

	/**
	 * About Us, "Study from anywhere": the map script loads only for the Zoctech Section with the ab-map class (not
	 * ab-map-text and the like).
	 */
	public function test_partner_map_enqueues_only_for_its_section(): void {
		$assets = $this->registered_assets();

		$assets->enqueue_block_specific_assets(
			'<section></section>',
			[
				'blockName' => 'zoctech/section',
				'attrs'     => [ 'className' => 'ab-map-text' ],
			]
		);
		$this->assertFalse( wp_script_is( 'zoctech-partner-map', 'enqueued' ) );

		$assets->enqueue_block_specific_assets(
			'<section></section>',
			[
				'blockName' => 'zoctech/section',
				'attrs'     => [ 'className' => 'ab-map' ],
			]
		);
		$this->assertTrue( wp_script_is( 'zoctech-partner-map', 'enqueued' ) );
	}

	/**
	 * Other blocks, and blocks without a name, enqueue nothing.
	 */
	public function test_other_blocks_enqueue_nothing(): void {
		$assets = $this->registered_assets();

		$this->assertSame( '<p>x</p>', $assets->enqueue_block_specific_assets( '<p>x</p>', [ 'blockName' => 'core/paragraph' ] ) );
		$this->assertSame( 'raw', $assets->enqueue_block_specific_assets( 'raw', [ 'blockName' => null ] ) );
		$this->assertSame( 'raw', $assets->enqueue_block_specific_assets( 'raw', [] ) );

		$this->assertFalse( wp_script_is( 'zoctech-core-navigation', 'enqueued' ) );
		$this->assertFalse( wp_style_is( 'zoctech-core-navigation', 'enqueued' ) );
	}

	/**
	 * The main stylesheet is always enqueued; Tailwind only when enabled.
	 */
	public function test_enqueue_assets_adds_tailwind_only_when_enabled(): void {
		$assets = $this->registered_assets();

		$assets->enqueue_assets();
		$this->assertTrue( wp_style_is( 'zoctech-styles', 'enqueued' ) );
		$this->assertFalse( wp_style_is( 'zoctech-tailwind', 'registered' ) );

		add_filter( 'zoctech_tailwind_enabled', '__return_true' );
		$assets->register_assets();
		$assets->enqueue_assets();

		$this->assertTrue( wp_style_is( 'zoctech-tailwind', 'enqueued' ) );
	}

	/**
	 * With HMR on (no flags set) the client loads from the site host on port 3001.
	 */
	public function test_browser_sync_client_defaults_to_port_3001(): void {
		$this->require_local_environment();

		$this->browser_sync_assets( '' )->enqueue_browser_sync();

		$this->assertSame( $this->expected_client_url( 3001 ), $this->browser_sync_src() );
	}

	/**
	 * BS_PORT moves the client to the configured port.
	 */
	public function test_browser_sync_client_uses_bs_port(): void {
		$this->require_local_environment();

		$this->browser_sync_assets( "ENABLE_HMR=true\nBS_PORT=4123\n" )->enqueue_browser_sync();

		$this->assertSame( $this->expected_client_url( 4123 ), $this->browser_sync_src() );
	}

	/**
	 * Invalid BS_PORT values fall back to 3001 instead of producing a broken URL.
	 *
	 * @dataProvider invalid_ports
	 *
	 * @param string $value BS_PORT value.
	 */
	public function test_browser_sync_client_ignores_invalid_ports( string $value ): void {
		$this->require_local_environment();

		$this->browser_sync_assets( "BS_PORT={$value}\n" )->enqueue_browser_sync();

		$this->assertSame( $this->expected_client_url( 3001 ), $this->browser_sync_src() );
	}

	/**
	 * Invalid BS_PORT values.
	 *
	 * @return array<string, array{0: string}> Cases.
	 */
	public function invalid_ports(): array {
		return [
			'zero'          => [ '0' ],
			'out of range'  => [ '70000' ],
			'not a number'  => [ 'abc' ],
			'trailing junk' => [ '3002abc' ],
		];
	}

	/**
	 * ENABLE_HMR off or DISABLE_BS on keeps the client out.
	 *
	 * @dataProvider client_off_flags
	 *
	 * @param string $env Env file contents.
	 */
	public function test_browser_sync_client_respects_off_flags( string $env ): void {
		$this->browser_sync_assets( $env )->enqueue_browser_sync();

		$this->assertFalse( wp_script_is( 'zoctech-browser-sync', 'enqueued' ) );
	}

	/**
	 * Env contents that keep the BrowserSync client out.
	 *
	 * @return array<string, array{0: string}> Cases.
	 */
	public function client_off_flags(): array {
		return [
			'hmr off'     => [ "ENABLE_HMR=false\n" ],
			'bs disabled' => [ "ENABLE_HMR=true\nDISABLE_BS=yes\n" ],
		];
	}

	/**
	 * The Zoctech block view scripts print in the footer, so their wp-i18n/wp-hooks dependencies leave the head; other
	 * scripts keep their place.
	 */
	public function test_view_scripts_move_to_the_footer(): void {
		// Like the core packages (wp-hooks, wp-i18n): registered for the footer, but printed in the head when a
		// head script depends on them.
		wp_register_script( 'wp-hooks-test', 'https://example.org/hooks.js', [], '1', true );
		wp_register_script( 'zoctech-hero-view-script', 'https://example.org/hero.js', [ 'wp-hooks-test' ], '1', [ 'strategy' => 'defer' ] );
		wp_register_script( 'zoctech-faq-view-script-2', 'https://example.org/faq.js', [], '1', false );
		wp_register_script( 'other-view-script', 'https://example.org/other.js', [], '1', false );

		$scripts = wp_scripts();
		$scripts->all_deps( [ 'zoctech-hero-view-script' ] );
		$this->assertSame( 0, $scripts->groups['wp-hooks-test'], 'Before: the dependency is pulled into the head.' );

		$scripts->groups = [];
		$scripts->to_do  = [];
		( new Assets() )->view_scripts_in_footer();

		$this->assertSame( 1, $scripts->get_data( 'zoctech-hero-view-script', 'group' ) );
		$this->assertSame( 1, $scripts->get_data( 'zoctech-faq-view-script-2', 'group' ) );
		$this->assertFalse( $scripts->get_data( 'other-view-script', 'group' ) );

		$scripts->all_deps( [ 'zoctech-hero-view-script' ] );
		$this->assertSame( 1, $scripts->groups['zoctech-hero-view-script'] );
		$this->assertSame( 1, $scripts->groups['wp-hooks-test'], 'After: the dependency stays in the footer.' );
	}

	/**
	 * Without an override the env file is .env.local in the theme root.
	 */
	public function test_env_file_defaults_to_theme_env_local(): void {
		$method = new ReflectionMethod( Assets::class, 'env_file_path' );
		$method->setAccessible( true );

		$this->assertSame(
			wp_normalize_path( trailingslashit( ZOCTECH_PATH ) . '.env.local' ),
			wp_normalize_path( (string) $method->invoke( new Assets() ) )
		);
	}

	/**
	 * Register the theme's frontend assets against minimal built files.
	 *
	 * AssetLoader only registers a handle when its built file exists, and the
	 * PHP test job runs without a front-end build.
	 *
	 * @return Assets Assets with its handles registered.
	 */
	private function registered_assets(): Assets {
		foreach ( [ 'js/frontend/core-navigation.js', 'js/frontend/footer-accordion.js', 'js/frontend/header-scroll.js', 'js/frontend/gain-orbit.js', 'js/frontend/partner-map.js', 'css/frontend/core-navigation.css', 'css/frontend/styles.css', 'css/frontend/tailwind.css' ] as $relative ) {
			$file = untrailingslashit( ZOCTECH_PATH ) . '/assets/build/' . $relative;

			if ( ! file_exists( $file ) ) {
				wp_mkdir_p( dirname( $file ) );
				file_put_contents( $file, '/* test fixture */' ); // phpcs:ignore WordPress.WP.AlternativeFunctions.file_system_operations_file_put_contents -- Test fixture.
				$this->fixture_files[] = $file;
			}
		}

		$assets = new Assets();
		$assets->register_assets();

		return $assets;
	}

	/**
	 * Assets reading the given env contents instead of .env.local.
	 *
	 * @param string $env Env file contents.
	 *
	 * @return Assets Assets subclass bound to the throwaway env file.
	 */
	private function browser_sync_assets( string $env ): Assets {
		file_put_contents( $this->env_file, $env ); // phpcs:ignore WordPress.WP.AlternativeFunctions.file_system_operations_file_put_contents -- Test fixture.

		return new class( $this->env_file ) extends Assets {

			/**
			 * Env file to read.
			 *
			 * @var string
			 */
			private string $test_env_file;

			/**
			 * Constructor.
			 *
			 * @param string $env_file Throwaway env file.
			 */
			public function __construct( string $env_file ) {
				$this->test_env_file = $env_file;

				parent::__construct();
			}

			/**
			 * {@inheritDoc}
			 */
			protected function env_file_path(): string {
				return $this->test_env_file;
			}
		};
	}

	/**
	 * The client only loads in the local environment type, which wp-env sets.
	 */
	private function require_local_environment(): void {
		if ( 'local' !== wp_get_environment_type() ) {
			$this->markTestSkipped( 'The BrowserSync client only loads in the local environment type.' );
		}
	}

	/**
	 * Client URL expected for the test site on the given port.
	 *
	 * @param int $port BrowserSync port.
	 *
	 * @return string URL.
	 */
	private function expected_client_url( int $port ): string {
		$host = wp_parse_url( home_url(), PHP_URL_HOST );
		$host = $host ? $host : 'localhost';

		return sprintf( '%s://%s:%d/browser-sync/browser-sync-client.js', is_ssl() ? 'https' : 'http', $host, $port );
	}

	/**
	 * Source URL of the enqueued BrowserSync client, or null.
	 *
	 * @return string|null Source URL.
	 */
	private function browser_sync_src(): ?string {
		$this->assertTrue( wp_script_is( 'zoctech-browser-sync', 'enqueued' ) );

		return wp_scripts()->registered['zoctech-browser-sync']->src ?? null;
	}
}
