<?php
/**
 * Storefront swatch rendering via WooCommerce dropdown filters.
 *
 * @package SafloLabs\VariationSwatchesLite
 */

namespace SafloLabs\VariationSwatchesLite\Controllers;

use SafloLabs\VariationSwatchesLite\Loader;
use SafloLabs\VariationSwatchesLite\Models\Attribute_Model;
use SafloLabs\VariationSwatchesLite\Models\Settings_Model;
use SafloLabs\VariationSwatchesLite\Models\Term_Meta_Model;
use SafloLabs\VariationSwatchesLite\View;
use WC_Product;

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

if ( ! class_exists( '\SafloLabs\VariationSwatchesLite\Controllers\Frontend_Controller' ) ) {
	/**
	 * Enhances native WooCommerce variation dropdowns without replacing WC variation JS.
	 */
	class Frontend_Controller {

		public function register( Loader $loader ): void {
			$loader->add_filter( 'woocommerce_dropdown_variation_attribute_options_args', $this, 'filter_dropdown_args' );
			$loader->add_filter( 'woocommerce_dropdown_variation_attribute_options_html', $this, 'filter_dropdown_html', 20, 2 );
			$loader->add_filter( 'body_class', $this, 'body_class' );
		}

		/**
		 * @param array<string, mixed> $args Dropdown args.
		 * @return array<string, mixed>
		 */
		public function filter_dropdown_args( array $args ): array {
			if ( 'yes' !== Settings_Model::get( 'enable_on_single', 'yes' ) ) {
				return $args;
			}

			$product   = isset( $args['product'] ) && $args['product'] instanceof WC_Product ? $args['product'] : null;
			$attribute = isset( $args['attribute'] ) ? (string) $args['attribute'] : '';

			if ( $product && '' !== $attribute ) {
				if ( empty( $args['selected'] ) ) {
					$resolved = $this->resolve_default_selected( $product, $attribute );
					if ( '' !== $resolved ) {
						$args['selected'] = $resolved;
					}
				}

				if ( Attribute_Model::should_render_swatches( $attribute, $product ) ) {
					$class         = isset( $args['class'] ) ? (string) $args['class'] : '';
					$args['class'] = trim( $class . ' saflovsl-native-select' );
				}
			}

			return $args;
		}

		/**
		 * @param string               $html Original select markup.
		 * @param array<string, mixed> $args Dropdown args.
		 */
		public function filter_dropdown_html( string $html, array $args ): string {
			if ( 'yes' !== Settings_Model::get( 'enable_on_single', 'yes' ) ) {
				return $html;
			}

			if ( is_admin() && ! wp_doing_ajax() ) {
				return $html;
			}

			$product = isset( $args['product'] ) ? $args['product'] : null;
			if ( ! $product instanceof WC_Product ) {
				return $html;
			}

			$attribute = isset( $args['attribute'] ) ? (string) $args['attribute'] : '';
			if ( '' === $attribute || ! Attribute_Model::should_render_swatches( $attribute, $product ) ) {
				return $html;
			}

			$swatches = $this->build_swatches_html( $args, $product );
			if ( '' === $swatches ) {
				return $html;
			}

			Assets_Controller::enqueue_frontend_assets();

			return '<div class="saflovsl-attribute">' . $html . $swatches . '</div>';
		}

		/**
		 * @param array<int, string> $classes Body classes.
		 * @return array<int, string>
		 */
		public function body_class( array $classes ): array {
			if ( 'yes' === Settings_Model::get( 'enable_on_single', 'yes' ) ) {
				$classes[] = 'saflovsl-enabled';
			}
			return $classes;
		}

		private function resolve_default_selected( WC_Product $product, string $attribute ): string {
			$attr_key = 'attribute_' . sanitize_title( $attribute );
			if ( isset( $_GET[ $attr_key ] ) && is_string( $_GET[ $attr_key ] ) ) { // phpcs:ignore WordPress.Security.NonceVerification.Recommended
				return sanitize_text_field( wp_unslash( $_GET[ $attr_key ] ) ); // phpcs:ignore WordPress.Security.NonceVerification.Recommended
			}

			$default = $product->get_variation_default_attribute( $attribute );
			if ( '' !== (string) $default ) {
				return (string) $default;
			}

			$normalized = saflovsl_normalize_attribute_name( $attribute );
			return (string) $product->get_variation_default_attribute( $normalized );
		}

		/**
		 * @param array<string, mixed> $args    Dropdown args.
		 * @param WC_Product           $product Product.
		 */
		private function build_swatches_html( array $args, WC_Product $product ): string {
			$attribute   = (string) $args['attribute'];
			$raw_options = isset( $args['options'] ) && is_array( $args['options'] ) ? $args['options'] : array();
			$options     = Attribute_Model::get_sorted_options( $product, $attribute, $raw_options );
			$selected    = isset( $args['selected'] ) && false !== $args['selected'] ? (string) $args['selected'] : '';
			if ( '' === $selected ) {
				$selected = $this->resolve_default_selected( $product, $attribute );
			}

			$type          = Attribute_Model::get_swatch_type( $attribute, $product );
			$label         = Attribute_Model::get_label( $attribute, $product );
			$selected_slug = sanitize_title( $selected );
			$items         = array();

			foreach ( $options as $option ) {
				$option      = (string) $option;
				$data        = Term_Meta_Model::get_swatch_data( $attribute, $option );
				$image_url   = ( 'image' === $type ) ? Term_Meta_Model::get_image_url( (int) $data['image'], 'woocommerce_gallery_thumbnail' ) : '';
				$is_selected = ( '' !== $selected ) && (
					0 === strcasecmp( $selected, $option ) ||
					( '' !== $selected_slug && 0 === strcasecmp( $selected_slug, sanitize_title( $option ) ) )
				);

				$items[] = array(
					'value'     => $option,
					'label'     => $data['label'],
					'color'     => $data['color'],
					'image_url' => $image_url,
					'selected'  => $is_selected,
				);
			}

			return View::render(
				'frontend/swatches',
				array(
					'attribute' => $attribute,
					'type'      => $type,
					'label'     => $label,
					'items'     => $items,
					'modifiers' => Settings_Model::get_modifier_classes(),
				)
			);
		}
	}
}