<?php
/**
 * Uninstall cleanup for SafloLabs Variation Swatches Lite.
 * Preserves settings and term meta unless explicitly opted in,
 * and always preserves data when Pro is installed.
 *
 * @package SafloLabs\VariationSwatchesLite
 */

namespace SafloLabs\VariationSwatchesLite;

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

if ( ! class_exists( '\SafloLabs\VariationSwatchesLite\Uninstaller' ) ) {
	/**
	 * Safely cleans up Lite options without disrupting upgrades to Pro.
	 */
	class Uninstaller {

		public static function run(): void {
			delete_option( 'saflovsl_version' );
			delete_option( 'saflovsl_color_dict_seeded' );

			$pro_file = defined( 'WP_PLUGIN_DIR' ) ? WP_PLUGIN_DIR . '/saflolabs-variation-swatches/saflolabs-variation-swatches.php' : '';
			if ( '' !== $pro_file && file_exists( $pro_file ) ) {
				return;
			}

			$settings = get_option( 'saflovsl_settings', array() );
			if ( ! is_array( $settings ) || 'yes' !== ( $settings['delete_data_on_uninstall'] ?? 'no' ) ) {
				return;
			}

			delete_option( 'saflovsl_settings' );
			delete_metadata( 'term', 0, 'saflovsl_color', '', true );
			delete_metadata( 'term', 0, 'saflovsl_image', '', true );
		}
	}
}