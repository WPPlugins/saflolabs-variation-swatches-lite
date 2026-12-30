<?php
/**
 * Term meta model for SafloLabs Variation Swatches Lite.
 *
 * @package SafloLabs\VariationSwatchesLite
 */

namespace SafloLabs\VariationSwatchesLite\Models;

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

if ( ! class_exists( '\SafloLabs\VariationSwatchesLite\Models\Term_Meta_Model' ) ) {
	/**
	 * Reads/writes saflovsl_color and saflovsl_image term meta with starter 25-color auto-fill.
	 */
	class Term_Meta_Model {

		public const COLOR_KEY = 'saflovsl_color';
		public const IMAGE_KEY = 'saflovsl_image';

		/**
		 * @return array{color: string, image: int, label: string}
		 */
		public static function get_swatch_data( string $attribute, string $value ): array {
			$attribute = saflovsl_normalize_attribute_name( $attribute );
			$data      = array(
				'color' => '',
				'image' => 0,
				'label' => $value,
			);

			if ( taxonomy_exists( $attribute ) ) {
				$term = get_term_by( 'slug', $value, $attribute );
				if ( ! $term || is_wp_error( $term ) ) {
					$term = get_term_by( 'name', $value, $attribute );
				}
				if ( $term && ! is_wp_error( $term ) ) {
					$data['label'] = $term->name;
					$data['color'] = saflovsl_sanitize_hex_color( (string) get_term_meta( $term->term_id, self::COLOR_KEY, true ) );
					$data['image'] = absint( get_term_meta( $term->term_id, self::IMAGE_KEY, true ) );
				}
			}

			if ( $data['image'] > 0 && ! wp_attachment_is_image( $data['image'] ) ) {
				$data['image'] = 0;
			}

			if ( '' === $data['color'] && 'yes' === Settings_Model::get( 'auto_fill_color_hex', 'yes' ) ) {
				$guessed = saflovsl_guess_hex_from_color_name( $data['label'] );
				if ( '' === $guessed ) {
					$guessed = saflovsl_guess_hex_from_color_name( $value );
				}
				if ( '' !== $guessed ) {
					$data['color'] = $guessed;
				}
			}

			return $data;
		}

		/**
		 * @param int                  $term_id Term ID.
		 * @param array<string, mixed> $posted  Sanitized request array.
		 */
		public static function save_term_meta( int $term_id, array $posted ): void {
			$color    = isset( $posted['saflovsl_color'] ) ? saflovsl_sanitize_hex_color( (string) $posted['saflovsl_color'] ) : '';
			$image_id = isset( $posted['saflovsl_image'] ) ? absint( $posted['saflovsl_image'] ) : 0;
			$is_new   = isset( $posted['action'] ) && 'add-tag' === $posted['action'];

			if ( '' === $color && 0 === $image_id && $is_new && 'yes' === Settings_Model::get( 'auto_fill_color_hex', 'yes' ) ) {
				$term = get_term( $term_id );
				if ( $term && ! is_wp_error( $term ) && saflovsl_is_color_like_attribute( $term->taxonomy ) ) {
					$color = saflovsl_guess_hex_from_color_name( $term->name );
				}
			}

			if ( '' !== $color ) {
				update_term_meta( $term_id, self::COLOR_KEY, $color );
			} elseif ( isset( $posted['saflovsl_color'] ) ) {
				delete_term_meta( $term_id, self::COLOR_KEY );
			}

			if ( isset( $posted['saflovsl_image'] ) ) {
				if ( $image_id > 0 && wp_attachment_is_image( $image_id ) ) {
					update_term_meta( $term_id, self::IMAGE_KEY, $image_id );
				} else {
					delete_term_meta( $term_id, self::IMAGE_KEY );
				}
			}
		}

		public static function auto_populate_missing_term_colors(): void {
			if ( 'yes' !== Settings_Model::get( 'auto_fill_color_hex', 'yes' ) || ! function_exists( 'wc_get_attribute_taxonomies' ) ) {
				return;
			}

			foreach ( wc_get_attribute_taxonomies() as $taxonomy_obj ) {
				$taxonomy = wc_attribute_taxonomy_name( $taxonomy_obj->attribute_name );
				$is_color = ( 'color' === $taxonomy_obj->attribute_type ) || saflovsl_is_color_like_attribute( $taxonomy );
				if ( ! $is_color || ! taxonomy_exists( $taxonomy ) ) {
					continue;
				}

				$terms = get_terms(
					array(
						'taxonomy'   => $taxonomy,
						'hide_empty' => false,
					)
				);
				if ( is_wp_error( $terms ) || ! is_array( $terms ) ) {
					continue;
				}

				foreach ( $terms as $term ) {
					$existing = get_term_meta( $term->term_id, self::COLOR_KEY, true );
					if ( is_string( $existing ) && '' !== trim( $existing ) ) {
						continue;
					}
					$guessed = saflovsl_guess_hex_from_color_name( $term->name );
					if ( '' === $guessed ) {
						$guessed = saflovsl_guess_hex_from_color_name( $term->slug );
					}
					if ( '' !== $guessed ) {
						update_term_meta( $term->term_id, self::COLOR_KEY, $guessed );
					}
				}
			}
		}

		public static function get_image_url( int $image_id, string $size = 'thumbnail' ): string {
			if ( $image_id <= 0 || ! wp_attachment_is_image( $image_id ) ) {
				return '';
			}
			$url = wp_get_attachment_image_url( $image_id, $size );
			return is_string( $url ) ? $url : '';
		}
	}
}