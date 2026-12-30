<?php
/**
 * Admin controller: WooCommerce attribute type selector & Plugins screen links.
 *
 * @package SafloLabs\VariationSwatchesLite
 */

namespace SafloLabs\VariationSwatchesLite\Controllers;

use SafloLabs\VariationSwatchesLite\Loader;
use SafloLabs\VariationSwatchesLite\Models\Attribute_Model;

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

if ( ! class_exists( '\SafloLabs\VariationSwatchesLite\Controllers\Admin_Controller' ) ) {
	/**
	 * Adds Color/Image/Label types and clean Settings / Docs links on Plugins screen.
	 */
	class Admin_Controller {

		public function register( Loader $loader ): void {
			$loader->add_filter( 'product_attributes_type_selector', $this, 'register_attribute_types' );
			$loader->add_filter( 'plugin_action_links_' . SAFLOVSL_BASENAME, $this, 'plugin_action_links' );
			$loader->add_filter( 'plugin_row_meta', $this, 'plugin_row_meta', 10, 2 );
		}

		/**
		 * @param array<string, string> $types Existing types.
		 * @return array<string, string>
		 */
		public function register_attribute_types( array $types ): array {
			return array_merge( $types, Attribute_Model::extra_types() );
		}

		/**
		 * @param array<int, string> $links Existing links.
		 * @return array<int, string>
		 */
		public function plugin_action_links( array $links ): array {
			if ( current_user_can( 'manage_woocommerce' ) ) {
				$settings = sprintf(
					'<a href="%s">%s</a>',
					esc_url( admin_url( 'admin.php?page=' . Admin_Menu_Controller::MENU_SLUG ) ),
					esc_html__( 'Settings', 'saflolabs-variation-swatches-lite' )
				);
				array_unshift( $links, $settings );
			}

			$links[] = sprintf(
				'<a href="%s" target="_blank" rel="noopener noreferrer">%s</a>',
				esc_url( saflovsl_upgrade_url( 'plugins-action-link' ) ),
				esc_html__( 'Upgrade to Pro', 'saflolabs-variation-swatches-lite' )
			);

			return $links;
		}

		/**
		 * @param array<int|string, string> $links Existing row meta.
		 * @param string                    $file  Current plugin basename.
		 * @return array<int|string, string>
		 */
		public function plugin_row_meta( array $links, string $file ): array {
			if ( $file !== SAFLOVSL_BASENAME ) {
				return $links;
			}

			$links['saflovsl_docs'] = '<a href="https://saflolabs.com/documentation" target="_blank" rel="noopener noreferrer">' . esc_html__( 'Docs', 'saflolabs-variation-swatches-lite' ) . '</a>';
			return $links;
		}
	}
}