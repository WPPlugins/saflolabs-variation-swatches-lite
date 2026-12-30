<?php
/**
 * Safe template view renderer without extract().
 *
 * @package SafloLabs\VariationSwatchesLite
 */

namespace SafloLabs\VariationSwatchesLite;

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

if ( ! class_exists( '\SafloLabs\VariationSwatchesLite\View' ) ) {
	/**
	 * Renders PHP templates from includes/views passing explicit $args.
	 */
	class View {

		/**
		 * @param string               $template Relative path under includes/views (no .php).
		 * @param array<string, mixed> $args     Template arguments accessible via $args.
		 */
		public static function render( string $template, array $args = array() ): string {
			$path = self::resolve_path( $template );
			if ( '' === $path ) {
				return '';
			}

			ob_start();
			self::include_template( $path, $args );
			return (string) ob_get_clean();
		}

		/**
		 * @param string               $template Relative path under includes/views (no .php).
		 * @param array<string, mixed> $args     Template arguments accessible via $args.
		 */
		public static function output( string $template, array $args = array() ): void {
			$path = self::resolve_path( $template );
			if ( '' === $path ) {
				return;
			}

			self::include_template( $path, $args );
		}

		private static function resolve_path( string $template ): string {
			$clean = ltrim( str_replace( '\\', '/', $template ), '/' );
			if ( '' === $clean || str_contains( $clean, '..' ) || ! preg_match( '/^[a-z0-9\/_-]+$/i', $clean ) ) {
				return '';
			}
			$path = SAFLOVSL_DIR . 'includes/views/' . $clean . '.php';
			return is_readable( $path ) ? $path : '';
		}

		/**
		 * @param string               $saflovsl_template_path Readable template path.
		 * @param array<string, mixed> $args                   Template arguments.
		 */
		private static function include_template( string $saflovsl_template_path, array $args ): void {
			include $saflovsl_template_path;
		}
	}
}