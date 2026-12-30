<?php
/**
 * Procedural helper functions for SafloLabs Variation Swatches Lite.
 *
 * @package SafloLabs\VariationSwatchesLite
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

if ( ! function_exists( 'saflovsl_upgrade_url' ) ) {
	/**
	 * Build a UTM-tagged URL to the SafloLabs Variation Swatches Pro page.
	 *
	 * @param string $medium Placement identifier.
	 * @return string
	 */
	function saflovsl_upgrade_url( string $medium = 'settings' ): string {
		return add_query_arg(
			array(
				'utm_source'   => 'wporg-free',
				'utm_medium'   => sanitize_key( $medium ),
				'utm_campaign' => 'variation-swatches-pro',
			),
			SAFLOVSL_PRO_URL
		);
	}
}

if ( ! function_exists( 'saflovsl_sanitize_hex_color' ) ) {
	/**
	 * Sanitize a hex color or convert rgb(r,g,b) to hex.
	 *
	 * @param string $color Raw color input.
	 * @return string
	 */
	function saflovsl_sanitize_hex_color( string $color ): string {
		$color = trim( $color );
		if ( '' === $color ) {
			return '';
		}

		if ( preg_match( '/^rgba?\(\s*(\d{1,3})\s*,\s*(\d{1,3})\s*,\s*(\d{1,3})/i', $color, $m ) ) {
			$r     = max( 0, min( 255, (int) $m[1] ) );
			$g     = max( 0, min( 255, (int) $m[2] ) );
			$b     = max( 0, min( 255, (int) $m[3] ) );
			$color = sprintf( '#%02x%02x%02x', $r, $g, $b );
		}

		if ( '#' !== $color[0] && preg_match( '/^[0-9a-fA-F]{3}([0-9a-fA-F]{3})?$/', $color ) ) {
			$color = '#' . $color;
		}

		$sanitized = sanitize_hex_color( $color );
		return is_string( $sanitized ) ? strtolower( $sanitized ) : '';
	}
}

if ( ! function_exists( 'saflovsl_starter_color_dictionary' ) ) {
	/**
	 * Starter dictionary of 25 common colors included in the Lite edition.
	 *
	 * @return array<string, string>
	 */
	function saflovsl_starter_color_dictionary(): array {
		$map = array(
			'black'     => '#000000',
			'white'     => '#ffffff',
			'red'       => '#d50032',
			'blue'      => '#2563eb',
			'navy'      => '#1b263b',
			'green'     => '#16a34a',
			'yellow'    => '#f5c400',
			'orange'    => '#f96302',
			'purple'    => '#512d6d',
			'pink'      => '#ec4899',
			'gray'      => '#6b7280',
			'grey'      => '#6b7280',
			'charcoal'  => '#464a4e',
			'brown'     => '#654321',
			'beige'     => '#e8dec8',
			'cream'     => '#f9f3e3',
			'ivory'     => '#fbf8f1',
			'gold'      => '#d4af37',
			'silver'    => '#c0c0c0',
			'teal'      => '#008080',
			'cyan'      => '#06b6d4',
			'turquoise' => '#0095b6',
			'maroon'    => '#631d28',
			'olive'     => '#556b2f',
			'coral'     => '#ff7f50',
			'lavender'  => '#c084fc',
		);

		return (array) apply_filters( 'saflovsl_starter_color_dictionary', $map );
	}
}

if ( ! function_exists( 'saflovsl_guess_hex_from_color_name' ) ) {
	/**
	 * Match a term name or slug against the Lite starter color dictionary.
	 *
	 * @param string $name Term label or slug.
	 * @return string
	 */
	function saflovsl_guess_hex_from_color_name( string $name ): string {
		$clean = strtolower( trim( str_replace( array( '-', '_', '/' ), ' ', $name ) ) );
		$clean = preg_replace( '/\s+/', ' ', $clean ) ?: '';
		if ( '' === $clean ) {
			return '';
		}

		$direct = saflovsl_sanitize_hex_color( $clean );
		if ( '' !== $direct ) {
			return $direct;
		}

		$dict = saflovsl_starter_color_dictionary();
		if ( isset( $dict[ $clean ] ) ) {
			return $dict[ $clean ];
		}

		$words = explode( ' ', $clean );
		foreach ( array_reverse( $words ) as $word ) {
			if ( isset( $dict[ $word ] ) ) {
				return $dict[ $word ];
			}
		}

		return '';
	}
}

if ( ! function_exists( 'saflovsl_normalize_attribute_name' ) ) {
	/**
	 * Strip WooCommerce's attribute_ prefix.
	 */
	function saflovsl_normalize_attribute_name( string $attribute ): string {
		return preg_replace( '/^attribute_/', '', $attribute ) ?: $attribute;
	}
}

if ( ! function_exists( 'saflovsl_is_color_like_attribute' ) ) {
	/**
	 * Detect whether an attribute represents a color attribute.
	 */
	function saflovsl_is_color_like_attribute( string $attribute ): bool {
		$normalized = strtolower( saflovsl_normalize_attribute_name( $attribute ) );
		$slug       = sanitize_title( str_replace( 'pa_', '', $normalized ) );

		$keywords = (array) apply_filters(
			'saflovsl_color_attribute_keywords',
			array( 'color', 'colors', 'colour', 'colours', 'farbe', 'couleur', 'colore', 'cor', 'shade' )
		);

		$tokens = array_filter( explode( '-', $slug ) );
		foreach ( $keywords as $kw ) {
			$kw = sanitize_title( (string) $kw );
			if ( '' === $kw ) {
				continue;
			}
			if ( $slug === $kw || in_array( $kw, $tokens, true ) ) {
				return true;
			}
			if ( strlen( $kw ) >= 4 && str_contains( $slug, $kw ) ) {
				return true;
			}
		}

		return false;
	}
}

if ( ! function_exists( 'saflovsl_get_swatch_types' ) ) {
	/**
	 * Supported swatch types in the Lite edition.
	 *
	 * @return array<string, string>
	 */
	function saflovsl_get_swatch_types(): array {
		return array(
			'select' => __( 'Select (dropdown)', 'saflolabs-variation-swatches-lite' ),
			'color'  => __( 'Color', 'saflolabs-variation-swatches-lite' ),
			'image'  => __( 'Image', 'saflolabs-variation-swatches-lite' ),
			'label'  => __( 'Label / Button', 'saflolabs-variation-swatches-lite' ),
		);
	}
}