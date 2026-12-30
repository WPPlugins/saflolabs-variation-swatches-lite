<?php
/**
 * PSR-4-style autoloader for SafloLabs\VariationSwatchesLite.
 *
 * @package SafloLabs\VariationSwatchesLite
 */

namespace SafloLabs\VariationSwatchesLite;

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

if ( ! class_exists( '\SafloLabs\VariationSwatchesLite\Autoloader' ) ) {
	/**
	 * Maps SafloLabs\VariationSwatchesLite\* classes to includes/ files.
	 */
	class Autoloader {

		public const ROOT_PREFIX = 'SafloLabs\\VariationSwatchesLite\\';

		public static function register(): void {
			spl_autoload_register( array( __CLASS__, 'load' ) );
		}

		public static function load( string $class ): void {
			if ( ! str_starts_with( $class, self::ROOT_PREFIX ) ) {
				return;
			}

			$relative = substr( $class, strlen( self::ROOT_PREFIX ) );
			$relative = str_replace( '\\', '/', $relative );
			$relative = str_replace( '_', '-', strtolower( $relative ) );

			$map = array(
				'plugin'                            => 'includes/class-saflovsl-plugin.php',
				'activator'                         => 'includes/class-saflovsl-activator.php',
				'uninstaller'                       => 'includes/class-saflovsl-uninstaller.php',
				'loader'                            => 'includes/class-saflovsl-loader.php',
				'view'                              => 'includes/class-saflovsl-view.php',
				'models/settings-model'             => 'includes/models/class-saflovsl-settings-model.php',
				'models/attribute-model'            => 'includes/models/class-saflovsl-attribute-model.php',
				'models/term-meta-model'            => 'includes/models/class-saflovsl-term-meta-model.php',
				'controllers/admin-controller'      => 'includes/controllers/class-saflovsl-admin-controller.php',
				'controllers/admin-menu-controller' => 'includes/controllers/class-saflovsl-admin-menu-controller.php',
				'controllers/term-meta-controller'  => 'includes/controllers/class-saflovsl-term-meta-controller.php',
				'controllers/frontend-controller'   => 'includes/controllers/class-saflovsl-frontend-controller.php',
				'controllers/settings-controller'   => 'includes/controllers/class-saflovsl-settings-controller.php',
				'controllers/assets-controller'     => 'includes/controllers/class-saflovsl-assets-controller.php',
			);

			$key = strtolower( $relative );
			if ( isset( $map[ $key ] ) ) {
				$file = SAFLOVSL_DIR . $map[ $key ];
				if ( is_readable( $file ) ) {
					require_once $file;
					return;
				}
			}

			$parts      = explode( '/', $relative );
			$class_slug = array_pop( $parts );
			$sub_dir    = ! empty( $parts ) ? implode( '/', $parts ) . '/' : '';
			$file       = SAFLOVSL_DIR . 'includes/' . $sub_dir . 'class-saflovsl-' . $class_slug . '.php';
			if ( is_readable( $file ) ) {
				require_once $file;
			}
		}
	}
}