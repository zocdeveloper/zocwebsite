<?php
/**
 * Theme feature registry.
 *
 * @package Zoctech\Theme\Core
 */

declare( strict_types = 1 );

namespace Zoctech\Theme\Core;

use rtCamp\WPPrimitives\Contracts\Interfaces\Shareable;
use rtCamp\WPPrimitives\Utils\FeatureSelector;

/**
 * Class FeatureRegistry
 *
 * The theme's shared feature-flag registry. Flags are registered into it by
 * each ThemeFeature subclass on construction, so the admin settings page
 * discovers them automatically without a central list.
 *
 * Shared option:      zoctech_features  (one row; value is {flag_key => bool})
 * Override constants: ZOCTECH_FEATURE_{FLAG}
 *
 * @since 1.0.0
 */
final class FeatureRegistry extends FeatureSelector implements Shareable {

	/**
	 * Constructor.
	 */
	public function __construct() {
		parent::__construct( 'zoctech' );
	}
}
