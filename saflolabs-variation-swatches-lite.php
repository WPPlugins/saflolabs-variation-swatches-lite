<?php
/**
 * Plugin Name: SafloLabs Variation Swatches Lite
 * Plugin URI:  https://saflolabs.com/plugins/variation-swatches
 * Description: Replace WooCommerce variation dropdowns with clean, mobile-friendly Color, Image, and Label/Button swatches.
 * Version:     1.0.0
 * Author:      SafloLabs
 * Author URI:  https://saflolabs.com
 * Requires at least: 6.5
 * Requires PHP: 8.1
 * Requires Plugins: woocommerce
 * WC requires at least: 8.2
 * WC tested up to: 11.3.1
 * Text Domain: saflolabs-variation-swatches-lite
 * Domain Path: /languages
 * License:     GPL-2.0-or-later
 * License URI: https://www.gnu.org/licenses/gpl-2.0.html
 *
 * @package SafloLabs\VariationSwatchesLite
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

if ( ! defined( 'SAFLOVSL_VERSION' ) ) {
	define( 'SAFLOVSL_VERSION', '1.0.0' );
}

if ( ! defined( 'SAFLOVSL_FILE' ) ) {
	define( 'SAFLOVSL_FILE', __FILE__ );
}

if ( ! defined( 'SAFLOVSL_DIR' ) ) {
	define( 'SAFLOVSL_DIR', plugin_dir_path( __FILE__ ) );
}

if ( ! defined( 'SAFLOVSL_URL' ) ) {
	define( 'SAFLOVSL_URL', plugin_dir_url( __FILE__ ) );
}

if ( ! defined( 'SAFLOVSL_BASENAME' ) ) {
	define( 'SAFLOVSL_BASENAME', plugin_basename( __FILE__ ) );
}

if ( ! defined( 'SAFLOVSL_SLUG' ) ) {
	define( 'SAFLOVSL_SLUG', 'saflolabs-variation-swatches-lite' );
}

if ( ! defined( 'SAFLOVSL_PRO_URL' ) ) {
	define( 'SAFLOVSL_PRO_URL', 'https://saflolabs.com/plugins/variation-swatches' );
}

require_once SAFLOVSL_DIR . 'includes/class-saflovsl-autoloader.php';
require_once SAFLOVSL_DIR . 'includes/functions-saflovsl.php';

if ( class_exists( '\SafloLabs\VariationSwatchesLite\Autoloader' ) ) {
	\SafloLabs\VariationSwatchesLite\Autoloader::register();
}

register_activation_hook( __FILE__, 'saflovsl_activate_plugin' );

if ( ! function_exists( 'saflovsl_activate_plugin' ) ) {
	/**
	 * Enforce WooCommerce dependency on activation and seed default settings.
	 */
	function saflovsl_activate_plugin(): void {
		if ( ! class_exists( 'WooCommerce' ) ) {
			if ( ! function_exists( 'deactivate_plugins' ) ) {
				require_once ABSPATH . 'wp-admin/includes/plugin.php';
			}
			deactivate_plugins( plugin_basename( __FILE__ ) );
			wp_die(
				esc_html__( 'SafloLabs Variation Swatches Lite requires WooCommerce to be installed and active. Please install and activate WooCommerce first.', 'saflolabs-variation-swatches-lite' ),
				esc_html__( 'Plugin Dependency Required', 'saflolabs-variation-swatches-lite' ),
				array( 'back_link' => true )
			);
		}

		if ( ! class_exists( '\SafloLabs\VariationSwatchesLite\Activator' ) ) {
			require_once SAFLOVSL_DIR . 'includes/class-saflovsl-activator.php';
		}
		\SafloLabs\VariationSwatchesLite\Activator::activate();
	}
}

if ( ! function_exists( 'saflovsl_declare_wc_compatibility' ) ) {
	/**
	 * Declare compatibility with WooCommerce HPOS, Cart & Checkout Blocks, and Product Block Editor.
	 */
	function saflovsl_declare_wc_compatibility(): void {
		if ( ! class_exists( '\Automattic\WooCommerce\Utilities\FeaturesUtil' ) ) {
			return;
		}

		$features = array(
			'custom_order_tables',
			'cart_checkout_blocks',
			'product_block_editor',
			'order_attribution',
			'analytics',
		);

		foreach ( $features as $feature_id ) {
			\Automattic\WooCommerce\Utilities\FeaturesUtil::declare_compatibility( $feature_id, SAFLOVSL_FILE, true );
		}
	}
}
add_action( 'before_woocommerce_init', 'saflovsl_declare_wc_compatibility', 5 );

if ( ! function_exists( 'saflovsl_woocommerce_missing_notice' ) ) {
	/**
	 * Admin notice on Plugins screen when WooCommerce is inactive.
	 */
	function saflovsl_woocommerce_missing_notice(): void {
		if ( ! current_user_can( 'install_plugins' ) && ! current_user_can( 'activate_plugins' ) ) {
			return;
		}
		$screen = function_exists( 'get_current_screen' ) ? get_current_screen() : null;
		if ( ! $screen || 'plugins' !== $screen->id ) {
			return;
		}

		$wc_plugin    = 'woocommerce/woocommerce.php';
		$is_installed = file_exists( WP_PLUGIN_DIR . '/' . $wc_plugin );

		if ( $is_installed && current_user_can( 'activate_plugins' ) ) {
			$url   = wp_nonce_url( self_admin_url( 'plugins.php?action=activate&plugin=' . rawurlencode( $wc_plugin ) ), 'activate-plugin_' . $wc_plugin );
			$label = __( 'Activate WooCommerce', 'saflolabs-variation-swatches-lite' );
		} elseif ( current_user_can( 'install_plugins' ) ) {
			$url   = wp_nonce_url( self_admin_url( 'update.php?action=install-plugin&plugin=woocommerce' ), 'install-plugin_woocommerce' );
			$label = __( 'Install WooCommerce', 'saflolabs-variation-swatches-lite' );
		} else {
			$url   = '';
			$label = '';
		}

		echo '<div class="notice notice-error"><p><strong>'
			. esc_html__( 'SafloLabs Variation Swatches Lite requires WooCommerce:', 'saflolabs-variation-swatches-lite' )
			. '</strong> '
			. esc_html__( 'Please install and activate WooCommerce 8.2 or later before using this plugin.', 'saflolabs-variation-swatches-lite' );
		if ( '' !== $url ) {
			echo ' <a href="' . esc_url( $url ) . '" class="button button-primary" style="margin-left:8px;">' . esc_html( $label ) . '</a>';
		}
		echo '</p></div>';
	}
}

if ( ! function_exists( 'saflovsl_pro_active_notice' ) ) {
	/**
	 * Inform admin on Plugins screen when Pro is active alongside Lite.
	 */
	function saflovsl_pro_active_notice(): void {
		if ( ! current_user_can( 'activate_plugins' ) ) {
			return;
		}
		$screen = function_exists( 'get_current_screen' ) ? get_current_screen() : null;
		if ( ! $screen || 'plugins' !== $screen->id ) {
			return;
		}
		echo '<div class="notice notice-info is-dismissible"><p><strong>'
			. esc_html__( 'SafloLabs Variation Swatches Pro is active:', 'saflolabs-variation-swatches-lite' )
			. '</strong> '
			. esc_html__( 'You can safely deactivate and delete SafloLabs Variation Swatches Lite. Your settings and term swatches are preserved.', 'saflolabs-variation-swatches-lite' )
			. '</p></div>';
	}
}

if ( ! function_exists( 'saflovsl_bootstrap' ) ) {
	/**
	 * Bootstrap the Lite edition once WooCommerce is loaded (yielding cleanly if Pro is active).
	 */
	function saflovsl_bootstrap(): void {
		if ( class_exists( '\SafloLabs\VariationSwatches\Plugin' ) ) {
			add_action( 'admin_notices', 'saflovsl_pro_active_notice' );
			return;
		}

		if ( ! class_exists( 'WooCommerce' ) ) {
			add_action( 'admin_notices', 'saflovsl_woocommerce_missing_notice' );
			return;
		}

		\SafloLabs\VariationSwatchesLite\Plugin::instance()->boot();
	}
}
add_action( 'plugins_loaded', 'saflovsl_bootstrap', 20 );