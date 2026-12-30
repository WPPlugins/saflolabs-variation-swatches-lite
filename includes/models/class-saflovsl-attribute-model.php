<?php
/**
 * Attribute swatch type resolution for Lite edition.
 *
 * @package SafloLabs\VariationSwatchesLite
 */

namespace SafloLabs\VariationSwatchesLite\Models;

use WC_Product;

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

if ( ! class_exists( '\SafloLabs\VariationSwatchesLite\Models\Attribute_Model' ) ) {
	/**
	 * Resolves Color, Image, and Label swatch types with zero-config dropdown conversion.
	 */
	class Attribute_Model {

		/**
		 * @return array<string, string>
		 */
		public static function extra_types(): array {
			$types = saflovsl_get_swatch_types();
			unset( $types['select'] );
			return $types;
		}

		public static function get_swatch_type( string $attribute, WC_Product $product ): string {
			$attribute = saflovsl_normalize_attribute_name( $attribute );
			$allowed   = array_keys( saflovsl_get_swatch_types() );

			$global_type = 'select';
			if ( taxonomy_exists( $attribute ) ) {
				$attribute_id = wc_attribute_taxonomy_id_by_name( $attribute );
				if ( $attribute_id ) {
					$attr = wc_get_attribute( $attribute_id );
					if ( $attr && isset( $attr->type ) ) {
						$raw_type = (string) $attr->type;
						if ( in_array( $raw_type, $allowed, true ) ) {
							$global_type = $raw_type;
						} elseif ( 'radio_image' === $raw_type ) {
							$global_type = 'image';
						}
					}
				}
			}

			if ( 'select' !== $global_type ) {
				return $global_type;
			}

			if ( 'yes' === Settings_Model::get( 'auto_detect_color_attr', 'yes' ) ) {
				if ( saflovsl_is_color_like_attribute( $attribute ) || self::attribute_has_color_data( $attribute, $product ) ) {
					return 'color';
				}
			}

			if ( self::attribute_has_image_data( $attribute, $product ) ) {
				return 'image';
			}

			if ( 'yes' === Settings_Model::get( 'auto_convert_dropdowns', 'yes' ) ) {
				return 'label';
			}

			return 'select';
		}

		private static function attribute_has_color_data( string $attribute, WC_Product $product ): bool {
			if ( taxonomy_exists( $attribute ) ) {
				$terms = wc_get_product_terms( $product->get_id(), $attribute, array( 'fields' => 'ids' ) );
				if ( is_array( $terms ) ) {
					foreach ( $terms as $term_id ) {
						$color = get_term_meta( (int) $term_id, Term_Meta_Model::COLOR_KEY, true );
						if ( is_string( $color ) && '' !== trim( $color ) ) {
							return true;
						}
					}
				}
			}
			return false;
		}

		private static function attribute_has_image_data( string $attribute, WC_Product $product ): bool {
			if ( taxonomy_exists( $attribute ) ) {
				$terms = wc_get_product_terms( $product->get_id(), $attribute, array( 'fields' => 'ids' ) );
				if ( is_array( $terms ) ) {
					foreach ( $terms as $term_id ) {
						$img = absint( get_term_meta( (int) $term_id, Term_Meta_Model::IMAGE_KEY, true ) );
						if ( $img > 0 && wp_attachment_is_image( $img ) ) {
							return true;
						}
					}
				}
			}
			return false;
		}

		public static function should_render_swatches( string $attribute, WC_Product $product ): bool {
			return 'select' !== self::get_swatch_type( $attribute, $product );
		}

		/**
		 * @param WC_Product         $product   Product.
		 * @param string             $attribute Attribute name.
		 * @param array<int, string> $options   Unsorted options.
		 * @return array<int, string>
		 */
		public static function get_sorted_options( WC_Product $product, string $attribute, array $options ): array {
			$attribute = saflovsl_normalize_attribute_name( $attribute );
			$options   = array_values( array_unique( array_map( 'strval', $options ) ) );

			if ( taxonomy_exists( $attribute ) ) {
				$terms = wc_get_product_terms( $product->get_id(), $attribute, array( 'fields' => 'all' ) );
				if ( is_array( $terms ) && ! empty( $terms ) ) {
					if ( empty( $options ) ) {
						return wp_list_pluck( $terms, 'slug' );
					}

					$sorted     = array();
					$options_lc = array_map( 'strtolower', $options );
					foreach ( $terms as $term ) {
						$pos = array_search( strtolower( $term->slug ), $options_lc, true );
						if ( false !== $pos ) {
							$sorted[] = $options[ $pos ];
						}
					}
					foreach ( $options as $opt ) {
						if ( ! in_array( $opt, $sorted, true ) ) {
							$sorted[] = $opt;
						}
					}
					return $sorted;
				}
			}

			$product_attributes = $product->get_attributes();
			$slug_attr          = sanitize_title( $attribute );
			$attr_obj           = $product_attributes[ $attribute ] ?? $product_attributes[ $slug_attr ] ?? null;

			if ( $attr_obj instanceof \WC_Product_Attribute && ! $attr_obj->is_taxonomy() ) {
				$defined = array_map( 'strval', $attr_obj->get_options() );
				if ( ! empty( $defined ) ) {
					if ( empty( $options ) ) {
						return $defined;
					}

					$sorted     = array();
					$options_lc = array_map( 'strtolower', array_map( 'trim', $options ) );
					foreach ( $defined as $def_opt ) {
						$pos = array_search( strtolower( trim( $def_opt ) ), $options_lc, true );
						if ( false !== $pos ) {
							$sorted[] = $options[ $pos ];
						}
					}
					foreach ( $options as $opt ) {
						if ( ! in_array( $opt, $sorted, true ) ) {
							$sorted[] = $opt;
						}
					}
					return $sorted;
				}
			}

			return $options;
		}

		public static function get_label( string $attribute, WC_Product $product ): string {
			$attribute = saflovsl_normalize_attribute_name( $attribute );

			if ( taxonomy_exists( $attribute ) ) {
				$tax = get_taxonomy( $attribute );
				if ( $tax && isset( $tax->labels->singular_name ) ) {
					return $tax->labels->singular_name;
				}
			}

			$attributes = $product->get_attributes();
			if ( isset( $attributes[ $attribute ] ) ) {
				return $attributes[ $attribute ]->get_name();
			}

			return wc_attribute_label( $attribute, $product );
		}
	}
}