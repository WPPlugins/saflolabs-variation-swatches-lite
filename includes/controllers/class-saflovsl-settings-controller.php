<?php
/**
 * WooCommerce -> Settings -> Products -> Swatches integration.
 *
 * @package SafloLabs\VariationSwatchesLite
 */

namespace SafloLabs\VariationSwatchesLite\Controllers;

use SafloLabs\VariationSwatchesLite\Loader;
use SafloLabs\VariationSwatchesLite\Models\Settings_Model;
use SafloLabs\VariationSwatchesLite\View;

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

if ( ! class_exists( '\SafloLabs\VariationSwatchesLite\Controllers\Settings_Controller' ) ) {
	/**
	 * Registers native WooCommerce Products -> Swatches section.
	 */
	class Settings_Controller {

		public function register( Loader $loader ): void {
			$loader->add_filter( 'woocommerce_get_sections_products', $this, 'add_section' );
			$loader->add_filter( 'woocommerce_get_settings_products', $this, 'add_settings', 10, 2 );
			$loader->add_action( 'woocommerce_admin_field_saflovsl_swatches_fields', $this, 'output_fields' );
			$loader->add_action( 'woocommerce_update_options_products_saflovsl_swatches', $this, 'save_settings' );
		}

		/**
		 * @param array<string, string> $sections Sections list.
		 * @return array<string, string>
		 */
		public function add_section( array $sections ): array {
			$sections['saflovsl_swatches'] = __( 'Swatches', 'saflolabs-variation-swatches-lite' );
			return $sections;
		}

		/**
		 * @param array<int, array<string, mixed>> $settings Existing fields.
		 * @param string                           $current  Active section.
		 * @return array<int, array<string, mixed>>
		 */
		public function add_settings( array $settings, string $current = '' ): array {
			if ( 'saflovsl_swatches' !== $current ) {
				return $settings;
			}

			return array(
				array(
					'title' => __( 'SafloLabs Variation Swatches Lite', 'saflolabs-variation-swatches-lite' ),
					'type'  => 'title',
					'desc'  => __( 'Configure automatic dropdown conversion, color auto-detection, shapes, sizes, and out-of-stock behavior.', 'saflolabs-variation-swatches-lite' ),
					'id'    => 'saflovsl_swatches_options',
				),
				array(
					'type' => 'saflovsl_swatches_fields',
				),
				array(
					'type' => 'sectionend',
					'id'   => 'saflovsl_swatches_options',
				),
			);
		}

		/**
		 * @param array<string, mixed> $field Field config.
		 */
		public function output_fields( array $field ): void { // phpcs:ignore Generic.CodeAnalysis.UnusedFunctionParameter.Found
			View::output(
				'admin/settings-fields',
				array(
					'settings' => Settings_Model::get_all(),
				)
			);
		}

		/**
		 * Save WooCommerce Swatches tab settings.
		 */
		public function save_settings(): void {
			if ( ! current_user_can( 'manage_woocommerce' ) ) {
				return;
			}

			check_admin_referer( 'woocommerce-settings' );

			$raw_posted = isset( $_POST['saflovsl_settings'] ) && is_array( $_POST['saflovsl_settings'] )
				? array_map( 'sanitize_text_field', wp_unslash( $_POST['saflovsl_settings'] ) )
				: array();

			$checkboxes = array(
				'enable_on_single',
				'auto_convert_dropdowns',
				'auto_detect_color_attr',
				'auto_fill_color_hex',
				'tooltip',
				'show_selected_label',
				'enable_deselection',
				'delete_data_on_uninstall',
			);

			foreach ( $checkboxes as $key ) {
				if ( ! isset( $raw_posted[ $key ] ) ) {
					$raw_posted[ $key ] = 'no';
				}
			}

			Settings_Model::save( $raw_posted );
		}
	}
}