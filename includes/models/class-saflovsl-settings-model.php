<?php
/**
 * Settings model for SafloLabs Variation Swatches Lite.
 *
 * @package SafloLabs\VariationSwatchesLite
 */

namespace SafloLabs\VariationSwatchesLite\Models;

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

if ( ! class_exists( '\SafloLabs\VariationSwatchesLite\Models\Settings_Model' ) ) {
	/**
	 * Reads and writes saflovsl_settings option.
	 */
	class Settings_Model {

		public const OPTION_KEY = 'saflovsl_settings';

		/**
		 * Default Lite settings.
		 *
		 * @return array<string, string>
		 */
		public static function defaults(): array {
			return array(
				'enable_on_single'         => 'yes',
				'auto_convert_dropdowns'   => 'yes',
				'auto_detect_color_attr'   => 'yes',
				'auto_fill_color_hex'      => 'yes',
				'swatch_shape'             => 'circle',
				'swatch_size'              => 'medium',
				'tooltip'                  => 'yes',
				'oos_behavior'             => 'crossed',
				'show_selected_label'      => 'yes',
				'enable_deselection'       => 'yes',
				'delete_data_on_uninstall' => 'no',
			);
		}

		public static function seed_defaults(): void {
			$existing = get_option( self::OPTION_KEY, null );
			if ( null === $existing || false === $existing ) {
				add_option( self::OPTION_KEY, self::defaults(), '', false );
			}
		}

		/**
		 * @return array<string, string>
		 */
		public static function get_all(): array {
			$stored = get_option( self::OPTION_KEY, array() );
			if ( ! is_array( $stored ) ) {
				$stored = array();
			}

			return wp_parse_args( $stored, self::defaults() );
		}

		public static function get( string $key, mixed $default = null ): mixed {
			$settings = self::get_all();
			return array_key_exists( $key, $settings ) ? $settings[ $key ] : $default;
		}

		/**
		 * @param array<string, mixed> $settings Raw posted settings.
		 * @return array<string, string>
		 */
		public static function save( array $settings ): array {
			$clean = self::sanitize( $settings );
			update_option( self::OPTION_KEY, $clean, false );
			return $clean;
		}

		/**
		 * @param array<string, mixed> $settings Raw settings.
		 * @return array<string, string>
		 */
		public static function sanitize( array $settings ): array {
			$defaults = self::defaults();
			$current  = self::get_all();
			$clean    = $current;

			$enums = array(
				'enable_on_single'         => array( 'yes', 'no' ),
				'auto_convert_dropdowns'   => array( 'yes', 'no' ),
				'auto_detect_color_attr'   => array( 'yes', 'no' ),
				'auto_fill_color_hex'      => array( 'yes', 'no' ),
				'swatch_shape'             => array( 'circle', 'square' ),
				'swatch_size'              => array( 'small', 'medium', 'large' ),
				'tooltip'                  => array( 'yes', 'no' ),
				'oos_behavior'             => array( 'crossed', 'disabled' ),
				'show_selected_label'      => array( 'yes', 'no' ),
				'enable_deselection'       => array( 'yes', 'no' ),
				'delete_data_on_uninstall' => array( 'yes', 'no' ),
			);

			foreach ( $enums as $key => $allowed ) {
				$fallback      = isset( $current[ $key ] ) && in_array( $current[ $key ], $allowed, true ) ? $current[ $key ] : $defaults[ $key ];
				$value         = isset( $settings[ $key ] ) ? sanitize_key( (string) $settings[ $key ] ) : $fallback;
				$clean[ $key ] = in_array( $value, $allowed, true ) ? $value : $defaults[ $key ];
			}

			return $clean;
		}

		/**
		 * CSS modifier classes derived from Lite settings.
		 */
		public static function get_modifier_classes(): string {
			$settings = self::get_all();

			$shape = in_array( $settings['swatch_shape'], array( 'circle', 'square' ), true ) ? $settings['swatch_shape'] : 'circle';
			$size  = in_array( $settings['swatch_size'], array( 'small', 'medium', 'large' ), true ) ? $settings['swatch_size'] : 'medium';
			$oos   = in_array( $settings['oos_behavior'], array( 'crossed', 'disabled' ), true ) ? $settings['oos_behavior'] : 'crossed';

			$classes = array(
				'saflovsl-shape-' . $shape,
				'saflovsl-size-' . $size,
				'saflovsl-border-thin',
				'saflovsl-selected-ring',
				'saflovsl-oos-' . $oos,
			);

			if ( 'yes' === $settings['tooltip'] ) {
				$classes[] = 'saflovsl-tooltips-on';
			}

			if ( 'yes' === ( $settings['show_selected_label'] ?? 'yes' ) ) {
				$classes[] = 'saflovsl-show-selected-label';
			}

			return implode( ' ', $classes );
		}
	}
}