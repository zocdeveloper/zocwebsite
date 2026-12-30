<?php
/**
 * Theme assets registration.
 *
 * @package Zoctech\Theme
 */

declare( strict_types = 1 );

namespace Zoctech\Theme\Core;

use rtCamp\WPPrimitives\AssetLoader;
use rtCamp\WPPrimitives\Contracts\Interfaces\Registrable;
use rtCamp\WPPrimitives\Contracts\Interfaces\Shareable;

/**
 * Class Assets
 *
 * The theme's asset loader: extends the framework AssetLoader and registers
 * the theme's own scripts and styles on the relevant hooks. Shared so the
 * component loader registers component assets through the same instance.
 *
 * @since 1.0.0
 */
class Assets extends AssetLoader implements Registrable, Shareable {

	/**
	 * Asset handle prefix, namespacing this theme's handles. Overrides the
	 * framework default; read by AssetLoader::handle().
	 */
	public const HANDLE_PREFIX = 'zoctech-';

	/**
	 * Constructor.
	 */
	public function __construct() {
		parent::__construct(
			ZOCTECH_PATH,
			get_template_directory_uri(),
			'assets/build'
		);
	}

	/**
	 * Whether Tailwind CSS is enabled for this theme.
	 *
	 * Off by default. The scaffold's Tailwind feature flips
	 * ZOCTECH_ENABLE_TAILWIND to true in functions.php when enabled.
	 *
	 * Resolved at enqueue time (not in the constructor) so the
	 * zoctech_tailwind_enabled filter can be added by child themes or
	 * plugins that load after this one.
	 *
	 * To force-enable or disable before the theme loads, define the constant in
	 * wp-config.php or a must-use plugin:
	 *
	 *   define( 'ZOCTECH_ENABLE_TAILWIND', true );
	 *   define( 'ZOCTECH_ENABLE_TAILWIND', false );
	 *
	 * To override at runtime (e.g. from a child theme or plugin):
	 *
	 *   add_filter( 'zoctech_tailwind_enabled', '__return_true' );
	 *   add_filter( 'zoctech_tailwind_enabled', '__return_false' );
	 */
	private function is_tailwind_enabled(): bool {
		return (bool) apply_filters(
			'zoctech_tailwind_enabled',
			ZOCTECH_ENABLE_TAILWIND
		);
	}

	/**
	 * Register hooks.
	 *
	 * @since 1.0.0
	 */
	public function register_hooks(): void {
		add_action( 'wp_enqueue_scripts', [ $this, 'register_assets' ] );
		add_action( 'wp_enqueue_scripts', [ $this, 'enqueue_assets' ] );
		add_action( 'wp_enqueue_scripts', [ $this, 'enqueue_browser_sync' ] );
		add_filter( 'render_block', [ $this, 'enqueue_block_specific_assets' ], 10, 2 );
		add_filter( 'styles_inline_size_limit', [ $this, 'inline_size_limit' ] );
		add_action( 'wp_enqueue_scripts', [ $this, 'view_scripts_in_footer' ], 100 );
	}

	/**
	 * Print the Zoctech blocks' front-end scripts at the end of the page instead of in the head.
	 *
	 * WordPress registers a block's viewScript deferred, in the head. A deferred script doesn't block the first paint,
	 * but its dependencies keep their own strategy and print in the head before it: the scripts import
	 * `@wordpress/i18n`, so `wp-i18n` and `wp-hooks` loaded as two render-blocking requests on every page (mobile
	 * Lighthouse: ~1 s each on the critical path). WordPress never prints a dependency later than the script that needs
	 * it, so moving the view scripts to the footer moves those two with them. The view scripts were deferred, so they
	 * still run after the page is parsed, as before.
	 *
	 * @since 1.1.112
	 *
	 * @action wp_enqueue_scripts
	 */
	public function view_scripts_in_footer(): void {
		$scripts = wp_scripts();

		foreach ( array_keys( $scripts->registered ) as $handle ) {
			if ( preg_match( '/^zoctech-.+-view-script(-\d+)?$/', (string) $handle ) ) {
				$scripts->add_data( $handle, 'group', 1 );
			}
		}
	}

	/**
	 * Inline budget for block stylesheets, in bytes.
	 *
	 * WordPress prints a block's stylesheet inline in the page (instead of a separate render-blocking request) while the
	 * page's total stays under this budget; its default, 20 KB, is used up by the small core block styles, so every
	 * Zoctech block stylesheet (2–21 KB each with core Navigation, ~100–140 KB on a program page) was a separate request in the head. Mobile
	 * Lighthouse showed ~12 of them on the critical path. Since 1.1.94 the shared section styles are four small parts
	 * (~55 KB together) plus the page's own page-*.css (PageStyles), and the budget fits them too: at 160 KB the heaviest
	 * pages (Home, the program pages, ~250 KB of CSS) still linked 2–3 of them; at 260 KB everything is inline and mobile
	 * LCP measured ~0.1–0.2 s better on local, for ~5–8 KB more gzipped HTML.
	 *
	 * @since 1.1.93
	 */
	public const INLINE_STYLES_LIMIT = 260000;

	/**
	 * Raise the inline style budget (never lower one set elsewhere).
	 *
	 * @since 1.1.93
	 *
	 * @param int $limit Budget in bytes.
	 *
	 * @return int Budget in bytes.
	 *
	 * @filter styles_inline_size_limit
	 */
	public function inline_size_limit( int $limit ): int {
		return max( $limit, self::INLINE_STYLES_LIMIT );
	}

	/**
	 * Register assets.
	 *
	 * @since 1.0.0
	 *
	 * @action wp_enqueue_scripts
	 */
	public function register_assets(): void {
		$this->register_script( $this->handle( 'core-navigation' ), 'js/frontend/core-navigation' );
		$this->register_style( $this->handle( 'core-navigation' ), 'css/frontend/core-navigation' );
		// Small (currently empty): with a path WordPress inlines it instead of a render-blocking request.
		wp_style_add_data( $this->handle( 'core-navigation' ), 'path', ZOCTECH_PATH . '/assets/build/css/frontend/core-navigation.css' );
		$this->register_script( $this->handle( 'footer-accordion' ), 'js/frontend/footer-accordion' );
		$this->register_script( $this->handle( 'header-scroll' ), 'js/frontend/header-scroll' );
		$this->register_script( $this->handle( 'announcement-strip' ), 'js/frontend/announcement-strip' );
		$this->register_script( $this->handle( 'gain-orbit' ), 'js/frontend/gain-orbit' );
		$this->register_script( $this->handle( 'course-framework' ), 'js/frontend/course-framework' );
		$this->register_script( $this->handle( 'course-popup' ), 'js/frontend/course-popup' );
		$this->register_script( $this->handle( 'course-tabs' ), 'js/frontend/course-tabs' );
		$this->register_script( $this->handle( 'country-code' ), 'js/frontend/country-code' );
		$this->register_script( $this->handle( 'partner-map' ), 'js/frontend/partner-map' );
		$this->register_script( $this->handle( 'zoc-home' ), 'js/frontend/zoc-home' );
		$this->register_style( $this->handle( 'styles' ), 'css/frontend/styles' );

		if ( $this->is_tailwind_enabled() ) {
			$this->register_style( $this->handle( 'tailwind' ), 'css/frontend/tailwind' );
		}
	}

	/**
	 * Enqueue block specific assets.
	 *
	 * @param string               $markup Markup of the block.
	 * @param array<string, mixed> $block  Array with block information.
	 *
	 * @return string Updated markup.
	 *
	 * @since 1.0.0
	 *
	 * @action render_block
	 */
	public function enqueue_block_specific_assets( string $markup, array $block ): string {
		if ( ! empty( $block['blockName'] ) && 'core/navigation' === $block['blockName'] ) {
			wp_enqueue_script( $this->handle( 'core-navigation' ) );
			wp_enqueue_style( $this->handle( 'core-navigation' ) );
			wp_enqueue_script( $this->handle( 'header-scroll' ) );
		}

		// The footer's link groups are Details blocks that collapse on phones.
		$is_footer_acc = 'core/details' === ( $block['blockName'] ?? '' ) && str_contains( (string) ( $block['attrs']['className'] ?? '' ), 'zoctech-footer-acc' );
		if ( $is_footer_acc || ( 'core/html' === ( $block['blockName'] ?? '' ) && str_contains( $markup, 'zoctech-footer-acc' ) ) ) {
			wp_enqueue_script( $this->handle( 'footer-accordion' ) );
		}

		// The announcement strip above the header (parts/promo-bar.html): rotating messages, pause and close.
		if ( 'core/html' === ( $block['blockName'] ?? '' ) && str_contains( $markup, 'zoc-ann__list' ) ) {
			wp_enqueue_script( $this->handle( 'announcement-strip' ) );
		}

		// About Us, "What you gain with Zoctech": the interactive orbit (an Zoctech Section with the ab-gain-intro class).
		if ( ! empty( $block['blockName'] ) && 'zoctech/section' === $block['blockName'] && str_contains( (string) ( $block['attrs']['className'] ?? '' ), 'ab-gain-intro' ) ) {
			wp_enqueue_script( $this->handle( 'gain-orbit' ) );
		}

		// Course pages, "What is the … Framework?": the ring of icons (the course block, or the pattern's Group).
		if ( ! empty( $block['blockName'] ) && str_contains( $markup, 'data-zoc-fw' ) && in_array( $block['blockName'], [ 'zoctech/course-page', 'core/group' ], true ) ) {
			wp_enqueue_script( $this->handle( 'course-framework' ) );
		}

		// Course pages: the sticky tab bar marks the section being read (the course block, or the pattern's Group).
		if ( ! empty( $block['blockName'] ) && str_contains( $markup, 'zoc-tabs__list' ) && in_array( $block['blockName'], [ 'zoctech/course-page', 'core/group' ], true ) ) {
			wp_enqueue_script( $this->handle( 'course-tabs' ) );
		}

		// Phone fields with a country-code dropdown (the course block's enquiry form).
		if ( ! empty( $block['blockName'] ) && str_contains( $markup, 'tel-country-code' ) && in_array( $block['blockName'], [ 'zoctech/course-page', 'core/group' ], true ) ) {
			wp_enqueue_script( $this->handle( 'country-code' ) );
		}

		// Course pages: the advisor popup (the course block, or the pattern's Group).
		if ( ! empty( $block['blockName'] ) && str_contains( $markup, 'data-zoc-pop' ) && in_array( $block['blockName'], [ 'zoctech/course-page', 'core/group' ], true ) ) {
			wp_enqueue_script( $this->handle( 'course-popup' ) );
		}

		// The ZOC Home page: course tabs, moving rows and the office map (the pattern's outer Group).
		if ( 'core/group' === ( $block['blockName'] ?? '' ) && in_array( 'zoc-home', explode( ' ', (string) ( $block['attrs']['className'] ?? '' ) ), true ) ) {
			wp_enqueue_script( $this->handle( 'zoc-home' ) );
		}

		// About Us, "Study from anywhere": the interactive partner-centre map (an Zoctech Section with the ab-map class).
		if ( ! empty( $block['blockName'] ) && 'zoctech/section' === $block['blockName'] && in_array( 'ab-map', explode( ' ', (string) ( $block['attrs']['className'] ?? '' ) ), true ) ) {
			wp_enqueue_script( $this->handle( 'partner-map' ) );
		}

		return $markup;
	}

	/**
	 * Enqueue JS and CSS in frontend.
	 *
	 * @since 1.0.0
	 *
	 * @action wp_enqueue_scripts
	 */
	public function enqueue_assets(): void {
		wp_enqueue_style( $this->handle( 'styles' ) );

		if ( $this->is_tailwind_enabled() ) {
			wp_enqueue_style( $this->handle( 'tailwind' ) );
		}
	}

	/**
	 * Enqueue the BrowserSync client script for local live reload.
	 *
	 * Only runs in the `local` environment and when not disabled via DISABLE_BS
	 * in .env.local. The client URL is derived from the site URL and the
	 * BrowserSync port (BS_PORT in .env.local, default 3001), or taken verbatim
	 * from the ZOCTECH_BROWSER_SYNC_URL constant when defined (for
	 * custom ports or remote/proxied setups).
	 *
	 * @since 1.0.0
	 *
	 * @action wp_enqueue_scripts
	 */
	public function enqueue_browser_sync(): void {
		if ( 'local' !== wp_get_environment_type() || ! $this->is_hmr_enabled() || $this->is_browser_sync_disabled() ) {
			return;
		}

		if ( defined( 'ZOCTECH_BROWSER_SYNC_URL' ) ) {
			$bs_url = ZOCTECH_BROWSER_SYNC_URL;
		} else {
			$scheme = is_ssl() ? 'https' : 'http';
			$host   = wp_parse_url( home_url(), PHP_URL_HOST );
			$host   = $host ? $host : 'localhost';
			$port   = $this->get_browser_sync_port();
			$bs_url = "{$scheme}://{$host}:{$port}/browser-sync/browser-sync-client.js";
		}

		wp_enqueue_script( $this->handle( 'browser-sync' ), $bs_url, [], ZOCTECH_VERSION, true );
	}

	/**
	 * Read the BrowserSync port from .env.local (BS_PORT), defaulting to 3001.
	 *
	 * Keeps the enqueued client URL in sync with the port webpack/BrowserSync
	 * actually bind to, which is read from the same .env.local on the build side.
	 * Falls back to the default when BS_PORT is absent or not a valid TCP port
	 * (1–65535).
	 *
	 * THIS METHOD IS INTENDED FOR LOCAL DEVELOPMENT ENVIRONMENTS ONLY.
	 *
	 * @return int BrowserSync port.
	 */
	private function get_browser_sync_port(): int {
		$default = 3001;
		$value   = $this->get_env_value( 'BS_PORT' );

		if ( null !== $value && preg_match( '/^\d+$/', $value ) ) {
			$port = (int) $value;

			if ( $port >= 1 && $port <= 65535 ) {
				return $port;
			}
		}

		return $default;
	}

	/**
	 * Whether HMR (BrowserSync live reload) is enabled via ENABLE_HMR in .env.local.
	 *
	 * Master switch for both sides: webpack only starts the BrowserSync server,
	 * and PHP only enqueues its client, when this is on. Defaults ON when the key
	 * is absent. Off values are `0`, `false`, `no`, and `off` (case-insensitive).
	 * DISABLE_BS still works as a finer client-only override. Toggle it from
	 * `npm run init` (manage mode) or by editing .env.local directly.
	 *
	 * THIS METHOD IS INTENDED FOR LOCAL DEVELOPMENT ENVIRONMENTS ONLY.
	 *
	 * @return bool True when HMR is enabled.
	 */
	private function is_hmr_enabled(): bool {
		$value = $this->get_env_value( 'ENABLE_HMR' );

		if ( null === $value ) {
			return true;
		}

		return ! in_array( strtolower( $value ), [ '0', 'false', 'no', 'off' ], true );
	}

	/**
	 * Whether BrowserSync is disabled via DISABLE_BS in .env.local.
	 *
	 * Disabling prevents PHP from enqueuing the BrowserSync client script. The
	 * BrowserSync server still starts (webpack still runs it), but the browser
	 * won't connect to it. Truthy values are `1`, `true`, `yes`, and `on`
	 * (case-insensitive); anything else (or an absent key) keeps it enabled.
	 *
	 * THIS METHOD IS INTENDED FOR LOCAL DEVELOPMENT ENVIRONMENTS ONLY.
	 *
	 * @return bool True when BrowserSync should be disabled.
	 */
	private function is_browser_sync_disabled(): bool {
		$value = $this->get_env_value( 'DISABLE_BS' );

		if ( null === $value ) {
			return false;
		}

		return in_array( strtolower( $value ), [ '1', 'true', 'yes', 'on' ], true );
	}

	/**
	 * Read a single key's value from .env.local.
	 *
	 * Returns the trimmed value (without surrounding single/double quotes) for
	 * the given key, or null when the file is unreadable or the key is absent.
	 *
	 * THIS METHOD IS INTENDED FOR LOCAL DEVELOPMENT ENVIRONMENTS ONLY.
	 *
	 * @param string $key Environment variable name to read.
	 *
	 * @return string|null The value, or null when not found.
	 */
	private function get_env_value( string $key ): ?string {
		$env_file = $this->env_file_path();

		if ( ! is_readable( $env_file ) ) {
			return null;
		}

		// phpcs:ignore WordPressVIPMinimum.Performance.FetchingRemoteData.FileGetContentsUnknown -- Local dev only; reading a small project file, not remote.
		$contents = file_get_contents( $env_file );

		if ( false === $contents ) {
			return null;
		}

		if ( preg_match( '/^\s*' . preg_quote( $key, '/' ) . '\s*=\s*(.*)$/m', $contents, $matches ) ) {
			return trim( $matches[1], " \t\"'" );
		}

		return null;
	}

	/**
	 * Absolute path to the .env.local file read for local-dev flags.
	 *
	 * Isolated into its own method so tests can point the env lookup at a
	 * throwaway temp file (via a subclass) instead of touching the developer's
	 * real .env.local.
	 *
	 * @return string Absolute path to .env.local in the theme root.
	 */
	protected function env_file_path(): string {
		return $this->base_dir . '.env.local';
	}
}
