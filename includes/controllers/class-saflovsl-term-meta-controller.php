<?php
/**
 * Attribute taxonomy term add/edit fields and swatch preview column.
 *
 * @package SafloLabs\VariationSwatchesLite
 */

namespace SafloLabs\VariationSwatchesLite\Controllers;

use SafloLabs\VariationSwatchesLite\Loader;
use SafloLabs\VariationSwatchesLite\Models\Settings_Model;
use SafloLabs\VariationSwatchesLite\Models\Term_Meta_Model;
use SafloLabs\VariationSwatchesLite\View;

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

if ( ! class_exists( '\SafloLabs\VariationSwatchesLite\Controllers\Term_Meta_Controller' ) ) {
	/**
	 * Adds Color picker and Media Library Image uploader fields to WooCommerce attribute terms.
	 */
	class Term_Meta_Controller {

		public function register( Loader $loader ): void {
			$loader->add_action( 'admin_init', $this, 'hook_attribute_taxonomies' );
			$loader->add_action( 'created_term', $this, 'auto_fill_on_term_created', 20, 3 );
			$loader->add_action( 'woocommerce_attribute_added', $this, 'reseed_colors_on_attribute_change' );
			$loader->add_action( 'woocommerce_attribute_updated', $this, 'reseed_colors_on_attribute_change' );
		}

		public function reseed_colors_on_attribute_change(): void {
			Term_Meta_Model::auto_populate_missing_term_colors();
		}

		public function hook_attribute_taxonomies(): void {
			if ( ! function_exists( 'wc_get_attribute_taxonomies' ) ) {
				return;
			}

			if ( ! wp_doing_ajax() && current_user_can( 'manage_product_terms' ) && SAFLOVSL_VERSION !== get_option( 'saflovsl_color_dict_seeded' ) ) {
				Term_Meta_Model::auto_populate_missing_term_colors();
				update_option( 'saflovsl_color_dict_seeded', SAFLOVSL_VERSION, false );
			}

			foreach ( wc_get_attribute_taxonomies() as $taxonomy_obj ) {
				$taxonomy = wc_attribute_taxonomy_name( $taxonomy_obj->attribute_name );
				add_action( "{$taxonomy}_add_form_fields", array( $this, 'render_add_fields' ) );
				add_action( "{$taxonomy}_edit_form_fields", array( $this, 'render_edit_fields' ), 10, 2 );
				add_action( "created_{$taxonomy}", array( $this, 'save_term' ) );
				add_action( "edited_{$taxonomy}", array( $this, 'save_term' ) );
				add_filter( "manage_edit-{$taxonomy}_columns", array( $this, 'add_term_columns' ) );
				add_filter( "manage_{$taxonomy}_custom_column", array( $this, 'render_term_column' ), 10, 3 );
			}
		}

		public function auto_fill_on_term_created( int $term_id, int $tt_id, string $taxonomy ): void { // phpcs:ignore Generic.CodeAnalysis.UnusedFunctionParameter.Found
			if ( ! str_starts_with( $taxonomy, 'pa_' ) || 'yes' !== Settings_Model::get( 'auto_fill_color_hex', 'yes' ) ) {
				return;
			}

			$existing = get_term_meta( $term_id, Term_Meta_Model::COLOR_KEY, true );
			if ( is_string( $existing ) && '' !== trim( $existing ) ) {
				return;
			}

			if ( 'color' !== $this->get_effective_taxonomy_type( $taxonomy ) && ! saflovsl_is_color_like_attribute( $taxonomy ) ) {
				return;
			}

			$term = get_term( $term_id, $taxonomy );
			if ( ! $term || is_wp_error( $term ) ) {
				return;
			}

			$guessed = saflovsl_guess_hex_from_color_name( $term->name );
			if ( '' === $guessed ) {
				$guessed = saflovsl_guess_hex_from_color_name( $term->slug );
			}
			if ( '' !== $guessed ) {
				update_term_meta( $term_id, Term_Meta_Model::COLOR_KEY, $guessed );
			}
		}

		/**
		 * @param array<string, string> $columns Columns list.
		 * @return array<string, string>
		 */
		public function add_term_columns( array $columns ): array {
			$screen   = function_exists( 'get_current_screen' ) ? get_current_screen() : null;
			$taxonomy = $screen->taxonomy ?? '';
			if ( $taxonomy && ! $this->taxonomy_needs_swatch_fields( $taxonomy ) ) {
				return $columns;
			}

			$new_columns = array();
			foreach ( $columns as $key => $title ) {
				$new_columns[ $key ] = $title;
				if ( 'cb' === $key || ( ! isset( $columns['cb'] ) && 'name' === $key ) ) {
					$new_columns['saflovsl_swatch'] = __( 'Swatch', 'saflolabs-variation-swatches-lite' );
				}
			}
			if ( ! isset( $new_columns['saflovsl_swatch'] ) ) {
				$new_columns['saflovsl_swatch'] = __( 'Swatch', 'saflolabs-variation-swatches-lite' );
			}

			return $new_columns;
		}

		public function render_term_column( string $content, string $column_name, int $term_id ): string {
			if ( 'saflovsl_swatch' !== $column_name ) {
				return $content;
			}

			$image_id = absint( get_term_meta( $term_id, Term_Meta_Model::IMAGE_KEY, true ) );
			$color    = saflovsl_sanitize_hex_color( (string) get_term_meta( $term_id, Term_Meta_Model::COLOR_KEY, true ) );
			$is_auto  = false;

			if ( $image_id > 0 && wp_attachment_is_image( $image_id ) ) {
				$url = wp_get_attachment_image_url( $image_id, 'thumbnail' );
				if ( $url ) {
					return sprintf(
						'<span class="saflovsl-term-swatch saflovsl-term-swatch--image"><img src="%s" alt="" width="28" height="28" /></span>',
						esc_url( $url )
					);
				}
			}

			if ( '' === $color && 'yes' === Settings_Model::get( 'auto_fill_color_hex', 'yes' ) ) {
				$term = get_term( $term_id );
				if ( $term && ! is_wp_error( $term ) && 'color' === $this->get_effective_taxonomy_type( $term->taxonomy ) ) {
					$guessed = saflovsl_guess_hex_from_color_name( $term->name );
					if ( '' === $guessed ) {
						$guessed = saflovsl_guess_hex_from_color_name( $term->slug );
					}
					if ( '' !== $guessed ) {
						$color   = $guessed;
						$is_auto = true;
					}
				}
			}

			if ( '' !== $color ) {
				$badge = $is_auto
					? sprintf(
						'<span class="saflovsl-term-auto-badge" title="%s">%s</span>',
						esc_attr__( 'Auto-detected from starter color dictionary. Edit term to customize.', 'saflolabs-variation-swatches-lite' ),
						esc_html__( 'Auto', 'saflolabs-variation-swatches-lite' )
					)
					: '';
				return sprintf(
					'<span class="saflovsl-term-swatch saflovsl-term-swatch--color" style="background-color:%s;" title="%s"></span>%s',
					esc_attr( $color ),
					esc_attr( $color ),
					$badge
				);
			}

			return '<span style="color:#a7aaad;">&mdash;</span>';
		}

		public function render_add_fields( string $taxonomy ): void {
			if ( ! $this->taxonomy_needs_swatch_fields( $taxonomy ) ) {
				return;
			}

			View::output(
				'admin/term-fields-add',
				array(
					'type'     => $this->get_effective_taxonomy_type( $taxonomy ),
					'color'    => '',
					'image_id' => 0,
				)
			);
		}

		public function render_edit_fields( \WP_Term $term, string $taxonomy ): void {
			if ( ! $this->taxonomy_needs_swatch_fields( $taxonomy ) ) {
				return;
			}

			$type        = $this->get_effective_taxonomy_type( $taxonomy );
			$saved_color = saflovsl_sanitize_hex_color( (string) get_term_meta( $term->term_id, Term_Meta_Model::COLOR_KEY, true ) );
			$image_id    = absint( get_term_meta( $term->term_id, Term_Meta_Model::IMAGE_KEY, true ) );
			$suggest     = ( '' === $saved_color && 'color' === $type && 'yes' === Settings_Model::get( 'auto_fill_color_hex', 'yes' ) )
				? saflovsl_guess_hex_from_color_name( $term->name )
				: '';

			View::output(
				'admin/term-fields-edit',
				array(
					'type'     => $type,
					'color'    => '' !== $saved_color ? $saved_color : $suggest,
					'image_id' => $image_id,
				)
			);
		}

		public function save_term( int $term_id ): void {
			if ( ! isset( $_POST['saflovsl_term_meta_nonce'] ) || ! is_string( $_POST['saflovsl_term_meta_nonce'] ) ) {
				return;
			}

			$nonce = sanitize_text_field( wp_unslash( $_POST['saflovsl_term_meta_nonce'] ) );
			if ( ! wp_verify_nonce( $nonce, 'saflovsl_save_term_meta' ) ) {
				return;
			}

			if ( ! current_user_can( 'edit_term', $term_id ) && ! current_user_can( 'manage_product_terms' ) ) {
				return;
			}

			$clean_post = array();
			if ( isset( $_POST['saflovsl_color'] ) && is_string( $_POST['saflovsl_color'] ) ) {
				$clean_post['saflovsl_color'] = sanitize_text_field( wp_unslash( $_POST['saflovsl_color'] ) );
			}
			if ( isset( $_POST['saflovsl_image'] ) && is_scalar( $_POST['saflovsl_image'] ) ) {
				$clean_post['saflovsl_image'] = absint( wp_unslash( (string) $_POST['saflovsl_image'] ) );
			}
			if ( isset( $_POST['action'] ) && is_string( $_POST['action'] ) ) {
				$clean_post['action'] = sanitize_key( wp_unslash( $_POST['action'] ) );
			}

			Term_Meta_Model::save_term_meta( $term_id, $clean_post );
		}

		private function taxonomy_needs_swatch_fields( string $taxonomy ): bool {
			return in_array( $this->get_effective_taxonomy_type( $taxonomy ), array( 'color', 'image' ), true );
		}

		private function get_effective_taxonomy_type( string $taxonomy ): string {
			$attribute_id = wc_attribute_taxonomy_id_by_name( $taxonomy );
			$raw_type     = 'select';
			if ( $attribute_id ) {
				$attr     = wc_get_attribute( $attribute_id );
				$raw_type = ( $attr && isset( $attr->type ) ) ? (string) $attr->type : 'select';
			}

			if ( 'radio_image' === $raw_type ) {
				return 'image';
			}

			if ( in_array( $raw_type, array( 'color', 'image', 'label' ), true ) ) {
				return $raw_type;
			}

			if ( 'yes' === Settings_Model::get( 'auto_detect_color_attr', 'yes' ) && saflovsl_is_color_like_attribute( $taxonomy ) ) {
				return 'color';
			}

			return 'label';
		}
	}
}