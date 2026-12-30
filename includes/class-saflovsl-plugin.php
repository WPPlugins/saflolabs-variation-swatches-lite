<?php
/**
 * Main plugin orchestrator for SafloLabs Variation Swatches Lite.
 *
 * @package SafloLabs\VariationSwatchesLite
 */

namespace SafloLabs\VariationSwatchesLite;

use SafloLabs\VariationSwatchesLite\Controllers\Admin_Controller;
use SafloLabs\VariationSwatchesLite\Controllers\Admin_Menu_Controller;
use SafloLabs\VariationSwatchesLite\Controllers\Assets_Controller;
use SafloLabs\VariationSwatchesLite\Controllers\Frontend_Controller;
use SafloLabs\VariationSwatchesLite\Controllers\Settings_Controller;
use SafloLabs\VariationSwatchesLite\Controllers\Term_Meta_Controller;

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

if ( ! class_exists( '\SafloLabs\VariationSwatchesLite\Plugin' ) ) {
	/**
	 * Singleton that registers controllers and WordPress hooks.
	 */
	class Plugin {

		private static ?Plugin $instance = null;
		private Loader $loader;

		public static function instance(): Plugin {
			if ( null === self::$instance ) {
				self::$instance = new self();
			}

			return self::$instance;
		}

		private function __construct() {
			$this->loader = new Loader();
		}

		/**
		 * Register controllers and run hook loader.
		 */
		public function boot(): void {
			$assets     = new Assets_Controller();
			$admin_menu = new Admin_Menu_Controller();
			$admin      = new Admin_Controller();
			$term_meta  = new Term_Meta_Controller();
			$settings   = new Settings_Controller();
			$frontend   = new Frontend_Controller();

			$assets->register( $this->loader );
			$admin_menu->register( $this->loader );
			$admin->register( $this->loader );
			$term_meta->register( $this->loader );
			$settings->register( $this->loader );
			$frontend->register( $this->loader );

			$this->loader->run();

			/**
			 * Fires after SafloLabs Variation Swatches Lite has booted.
			 *
			 * @param Plugin $plugin Plugin instance.
			 */
			do_action( 'saflovsl_booted', $this );
		}
	}
}