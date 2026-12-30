<?php
/**
 * Title: ZOC Footer CTA
 * Slug: zoctech/zoc-footer-cta
 * Description: Places the shared section "ZOC CTA – Talk to an Advisor" in the footer: a template part cannot look up its ID itself.
 * Categories: zoctech-sections
 * Keywords: zoctech, zoc, section, shared, cta
 * Inserter: no
 * Viewport Width: 1440
 *
 * @package Zoctech\Theme
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}
?>
<?php echo Zoctech\Theme\Modules\Patterns\SyncedSections::block( 'zoc-cta-advisor' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- block comment built from an ID or a fixed slug. ?>
