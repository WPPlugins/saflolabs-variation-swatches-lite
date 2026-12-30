<?php
/**
 * Admin menu and settings screens for SafloLabs Variation Swatches Lite.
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

if ( ! class_exists( '\SafloLabs\VariationSwatchesLite\Controllers\Admin_Menu_Controller' ) ) {
	/**
	 * Registers clean plugin submenu under WooCommerce without hijacking core admin menus.
	 */
	class Admin_Menu_Controller {

		public const MENU_SLUG    = 'saflovsl-swatches';
		public const COMPARE_SLUG = 'saflovsl-compare';

		public function register( Loader $loader ): void {
			$loader->add_action( 'admin_menu', $this, 'register_menu', 55 );
			$loader->add_action( 'admin_init', $this, 'handle_standalone_settings_save' );
		}

		/**
		 * Register clean plugin menu pages (no colored badges, no core menu hijacking).
		 */
		public function register_menu(): void {
			add_submenu_page(
				'woocommerce',
				__( 'Variation Swatches Settings', 'saflolabs-variation-swatches-lite' ),
				__( 'Variation Swatches', 'saflolabs-variation-swatches-lite' ),
				'manage_woocommerce',
				self::MENU_SLUG,
				array( $this, 'render_settings_page' )
			);

			add_submenu_page(
				'woocommerce',
				__( 'Variation Swatches - Free vs. Pro', 'saflolabs-variation-swatches-lite' ),
				__( 'Swatches Free vs. Pro', 'saflolabs-variation-swatches-lite' ),
				'manage_woocommerce',
				self::COMPARE_SLUG,
				array( $this, 'render_upgrade_page' )
			);
		}

		/**
		 * Save standalone settings submission with sanitized input and transient flash notice.
		 */
		public function handle_standalone_settings_save(): void {
			if ( ! isset( $_POST['saflovsl_standalone_settings_save'] ) ) {
				return;
			}

			if ( ! current_user_can( 'manage_woocommerce' ) ) {
				return;
			}

			check_admin_referer( 'saflovsl_save_settings', 'saflovsl_settings_nonce' );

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
			set_transient( 'saflovsl_saved_notice_' . get_current_user_id(), 1, 30 );

			wp_safe_redirect( admin_url( 'admin.php?page=' . self::MENU_SLUG ) );
			exit;
		}

		/**
		 * Render mobile-responsive Swatches Settings page.
		 */
		public function render_settings_page(): void {
			if ( ! current_user_can( 'manage_woocommerce' ) ) {
				return;
			}

			$notice_key = 'saflovsl_saved_notice_' . get_current_user_id();
			$show_saved = (bool) get_transient( $notice_key );
			if ( $show_saved ) {
				delete_transient( $notice_key );
			}
			?>
			<div class="wrap woocommerce saflovsl-admin-wrap">
				<div class="saflovsl-topbar">
					<div class="saflovsl-topbar__brand">
						<h1 class="saflovsl-topbar__title"><?php esc_html_e( 'SafloLabs Variation Swatches', 'saflolabs-variation-swatches-lite' ); ?></h1>
						<span class="saflovsl-edition-pill">
							<?php
							echo esc_html(
								sprintf(
									/* translators: %s: plugin version */
									__( 'Lite v%s', 'saflolabs-variation-swatches-lite' ),
									SAFLOVSL_VERSION
								)
							);
							?>
						</span>
					</div>
					<div class="saflovsl-topbar__actions">
						<a href="<?php echo esc_url( admin_url( 'admin.php?page=' . self::MENU_SLUG ) ); ?>" class="saflovsl-nav-pill is-active">
							<?php esc_html_e( 'Settings', 'saflolabs-variation-swatches-lite' ); ?>
						</a>
						<a href="<?php echo esc_url( admin_url( 'edit.php?post_type=product&page=product_attributes' ) ); ?>" class="saflovsl-nav-pill">
							<?php esc_html_e( 'Product Attributes', 'saflolabs-variation-swatches-lite' ); ?>
						</a>
						<a href="<?php echo esc_url( admin_url( 'admin.php?page=' . self::COMPARE_SLUG ) ); ?>" class="saflovsl-nav-pill">
							<?php esc_html_e( 'Free vs. Pro', 'saflolabs-variation-swatches-lite' ); ?>
						</a>
					</div>
				</div>

				<?php if ( $show_saved ) : ?>
					<div class="notice notice-success is-dismissible"><p><?php esc_html_e( 'Your swatch settings have been saved.', 'saflolabs-variation-swatches-lite' ); ?></p></div>
				<?php endif; ?>

				<form method="post" action="<?php echo esc_url( admin_url( 'admin.php?page=' . self::MENU_SLUG ) ); ?>" class="saflovsl-settings-form">
					<?php wp_nonce_field( 'saflovsl_save_settings', 'saflovsl_settings_nonce' ); ?>
					<table class="form-table saflovsl-form-table">
						<?php
						View::output(
							'admin/settings-fields',
							array(
								'settings' => Settings_Model::get_all(),
							)
						);
						?>
					</table>
					<p class="submit saflovsl-submit-row">
						<button type="submit" name="saflovsl_standalone_settings_save" value="1" class="button button-primary button-large">
							<?php esc_html_e( 'Save changes', 'saflolabs-variation-swatches-lite' ); ?>
						</button>
					</p>
				</form>
			</div>
			<?php
		}

		/**
		 * Render clean, mobile-responsive Free vs. Pro feature comparison page.
		 */
		public function render_upgrade_page(): void {
			if ( ! current_user_can( 'manage_woocommerce' ) ) {
				return;
			}

			View::output(
				'admin/upgrade-page',
				array(
					'settings_url' => admin_url( 'admin.php?page=' . self::MENU_SLUG ),
					'compare_url'  => admin_url( 'admin.php?page=' . self::COMPARE_SLUG ),
					'upgrade_url'  => saflovsl_upgrade_url( 'compare-page' ),
				)
			);
		}
	}
}