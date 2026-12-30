<?php
/**
 * Conditional storefront and admin asset enqueuing with filemtime() cache-busting.
 *
 * @package SafloLabs\VariationSwatchesLite
 */

namespace SafloLabs\VariationSwatchesLite\Controllers;

use SafloLabs\VariationSwatchesLite\Loader;
use SafloLabs\VariationSwatchesLite\Models\Settings_Model;

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

if ( ! class_exists( '\SafloLabs\VariationSwatchesLite\Controllers\Assets_Controller' ) ) {
	/**
	 * Loads CSS and JS strictly on relevant WooCommerce and plugin admin screens.
	 */
	class Assets_Controller {

		private static bool $frontend_enqueued = false;

		public function register( Loader $loader ): void {
			$loader->add_action( 'wp_enqueue_scripts', $this, 'enqueue_frontend', 25 );
			$loader->add_action( 'admin_enqueue_scripts', $this, 'enqueue_admin' );
		}

		public static function asset_version( string $relative_path ): string {
			$file = SAFLOVSL_DIR . ltrim( $relative_path, '/' );
			return is_readable( $file ) ? (string) filemtime( $file ) : SAFLOVSL_VERSION;
		}

		public static function enqueue_frontend_assets(): void {
			if ( self::$frontend_enqueued ) {
				return;
			}
			self::$frontend_enqueued = true;

			$settings = Settings_Model::get_all();

			wp_enqueue_style(
				'saflovsl-frontend',
				SAFLOVSL_URL . 'assets/css/saflovsl-frontend.css',
				array(),
				self::asset_version( 'assets/css/saflovsl-frontend.css' )
			);

			wp_enqueue_script(
				'saflovsl-frontend',
				SAFLOVSL_URL . 'assets/js/saflovsl-frontend.js',
				array( 'jquery' ),
				self::asset_version( 'assets/js/saflovsl-frontend.js' ),
				true
			);

			wp_localize_script(
				'saflovsl-frontend',
				'saflovsl_front_vars',
				array(
					'oosBehavior'       => in_array( $settings['oos_behavior'], array( 'crossed', 'disabled' ), true ) ? $settings['oos_behavior'] : 'crossed',
					'showSelectedLabel' => $settings['show_selected_label'] ?? 'yes',
					'enableDeselection' => $settings['enable_deselection'] ?? 'yes',
				)
			);
		}

		public function enqueue_frontend(): void {
			if ( 'yes' !== Settings_Model::get( 'enable_on_single', 'yes' ) ) {
				return;
			}

			$is_wc_page = ( function_exists( 'is_product' ) && is_product() )
				|| ( function_exists( 'is_woocommerce' ) && is_woocommerce() );

			if ( ! $is_wc_page ) {
				return;
			}

			self::enqueue_frontend_assets();
		}

		public function enqueue_admin( string $hook_suffix ): void { // phpcs:ignore Generic.CodeAnalysis.UnusedFunctionParameter.Found
			$screen = function_exists( 'get_current_screen' ) ? get_current_screen() : null;
			if ( ! $screen ) {
				return;
			}

			$is_term_screen  = in_array( $screen->base, array( 'edit-tags', 'term' ), true )
				&& isset( $screen->taxonomy )
				&& function_exists( 'taxonomy_is_product_attribute' )
				&& taxonomy_is_product_attribute( $screen->taxonomy );
			$is_wc_settings  = 'woocommerce_page_wc-settings' === $screen->id
				&& isset( $_GET['section'] ) && is_string( $_GET['section'] ) // phpcs:ignore WordPress.Security.NonceVerification.Recommended
				&& 'saflovsl_swatches' === sanitize_key( wp_unslash( $_GET['section'] ) ); // phpcs:ignore WordPress.Security.NonceVerification.Recommended
			$is_plugin_page  = str_ends_with( $screen->id, '_page_' . Admin_Menu_Controller::MENU_SLUG );
			$is_compare_page = str_ends_with( $screen->id, '_page_' . Admin_Menu_Controller::COMPARE_SLUG );

			$is_settings = $is_wc_settings || $is_plugin_page;
			if ( ! $is_term_screen && ! $is_settings && ! $is_compare_page ) {
				return;
			}

			if ( $is_term_screen ) {
				wp_enqueue_style( 'wp-color-picker' );
				wp_enqueue_media();
			}

			if ( $is_settings ) {
				wp_enqueue_style(
					'saflovsl-frontend',
					SAFLOVSL_URL . 'assets/css/saflovsl-frontend.css',
					array(),
					self::asset_version( 'assets/css/saflovsl-frontend.css' )
				);
			}

			wp_enqueue_style(
				'saflovsl-admin',
				SAFLOVSL_URL . 'assets/css/saflovsl-admin.css',
				$is_settings ? array( 'saflovsl-frontend' ) : ( $is_term_screen ? array( 'wp-color-picker' ) : array() ),
				self::asset_version( 'assets/css/saflovsl-admin.css' )
			);

			if ( $is_settings ) {
				wp_enqueue_script(
					'saflovsl-settings',
					SAFLOVSL_URL . 'assets/js/saflovsl-settings.js',
					array( 'jquery' ),
					self::asset_version( 'assets/js/saflovsl-settings.js' ),
					true
				);
			}

			if ( $is_term_screen ) {
				wp_enqueue_script(
					'saflovsl-admin',
					SAFLOVSL_URL . 'assets/js/saflovsl-admin.js',
					array( 'jquery', 'wp-color-picker' ),
					self::asset_version( 'assets/js/saflovsl-admin.js' ),
					true
				);

				wp_localize_script(
					'saflovsl-admin',
					'saflovsl_admin_vars',
					array(
						'chooseImage'     => __( 'Choose swatch image', 'saflolabs-variation-swatches-lite' ),
						'useImage'        => __( 'Use image', 'saflolabs-variation-swatches-lite' ),
						'colorDictionary' => 'yes' === Settings_Model::get( 'auto_fill_color_hex', 'yes' ) ? saflovsl_starter_color_dictionary() : array(),
					)
				);
			}
		}
	}
}