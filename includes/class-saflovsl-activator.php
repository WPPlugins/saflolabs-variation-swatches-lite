<?php
/**
 * Plugin activation handler.
 *
 * @package SafloLabs\VariationSwatchesLite
 */

namespace SafloLabs\VariationSwatchesLite;

use SafloLabs\VariationSwatchesLite\Models\Settings_Model;

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

if ( ! class_exists( '\SafloLabs\VariationSwatchesLite\Activator' ) ) {
	/**
	 * Seeds default settings on activation.
	 */
	class Activator {

		public static function activate(): void {
			if ( ! class_exists( '\SafloLabs\VariationSwatchesLite\Models\Settings_Model' ) ) {
				require_once SAFLOVSL_DIR . 'includes/models/class-saflovsl-settings-model.php';
			}

			Settings_Model::seed_defaults();
			update_option( 'saflovsl_version', SAFLOVSL_VERSION, false );
		}
	}
}