<?php
/**
 * Fired when SafloLabs Variation Swatches Lite is uninstalled.
 *
 * @package SafloLabs\VariationSwatchesLite
 */

if ( ! defined( 'WP_UNINSTALL_PLUGIN' ) ) {
	exit;
}

require_once __DIR__ . '/includes/class-saflovsl-uninstaller.php';

if ( class_exists( '\SafloLabs\VariationSwatchesLite\Uninstaller' ) ) {
	\SafloLabs\VariationSwatchesLite\Uninstaller::run();
}