<?php
/**
 * Single swatch button template (Color, Image, or Label).
 *
 * @package SafloLabs\VariationSwatchesLite
 *
 * @var array<string, mixed> $args Template arguments.
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$saflovsl_item      = is_array( $args['item'] ?? null ) ? $args['item'] : array();
$saflovsl_type      = (string) ( $args['type'] ?? 'label' );
$saflovsl_value     = isset( $saflovsl_item['value'] ) ? (string) $saflovsl_item['value'] : '';
$saflovsl_label     = isset( $saflovsl_item['label'] ) ? (string) $saflovsl_item['label'] : $saflovsl_value;
$saflovsl_color     = isset( $saflovsl_item['color'] ) ? (string) $saflovsl_item['color'] : '';
$saflovsl_image_url = isset( $saflovsl_item['image_url'] ) ? (string) $saflovsl_item['image_url'] : '';
$saflovsl_selected  = ! empty( $saflovsl_item['selected'] );

if ( 'color' === $saflovsl_type && '' === $saflovsl_color ) {
	$saflovsl_guessed = '';
	if ( 'yes' === \SafloLabs\VariationSwatchesLite\Models\Settings_Model::get( 'auto_fill_color_hex', 'yes' ) ) {
		$saflovsl_guessed = saflovsl_guess_hex_from_color_name( $saflovsl_label );
		if ( '' === $saflovsl_guessed ) {
			$saflovsl_guessed = saflovsl_guess_hex_from_color_name( $saflovsl_value );
		}
	}
	$saflovsl_color = '' !== $saflovsl_guessed ? $saflovsl_guessed : '#cbd5e1';
}

$saflovsl_classes = array(
	'saflovsl-swatch',
	'saflovsl-swatch--' . sanitize_html_class( $saflovsl_type ),
);
if ( $saflovsl_selected ) {
	$saflovsl_classes[] = 'is-selected';
}
?>
<button
	type="button"
	class="<?php echo esc_attr( implode( ' ', $saflovsl_classes ) ); ?>"
	role="radio"
	aria-checked="<?php echo $saflovsl_selected ? 'true' : 'false'; ?>"
	aria-label="<?php echo esc_attr( $saflovsl_label ); ?>"
	tabindex="<?php echo $saflovsl_selected ? '0' : '-1'; ?>"
	data-value="<?php echo esc_attr( $saflovsl_value ); ?>"
	data-tooltip="<?php echo esc_attr( $saflovsl_label ); ?>"
	<?php if ( '' !== $saflovsl_color ) : ?>
		style="--saflovsl-term-color:<?php echo esc_attr( $saflovsl_color ); ?>;"
	<?php endif; ?>
>
	<?php if ( 'color' === $saflovsl_type ) : ?>
		<span class="saflovsl-swatch__fill" aria-hidden="true" style="background-color:<?php echo esc_attr( $saflovsl_color ); ?>;">
			<span class="saflovsl-swatch__strike"></span>
		</span>
	<?php elseif ( 'image' === $saflovsl_type ) : ?>
		<span class="saflovsl-swatch__image-wrap" aria-hidden="true">
			<?php if ( '' !== $saflovsl_image_url ) : ?>
				<img src="<?php echo esc_url( $saflovsl_image_url ); ?>" alt="<?php echo esc_attr( $saflovsl_label ); ?>" width="64" height="64" loading="lazy" decoding="async" />
			<?php else : ?>
				<span class="saflovsl-swatch__image-fallback"><?php echo esc_html( function_exists( 'mb_substr' ) ? mb_substr( $saflovsl_label, 0, 2 ) : substr( $saflovsl_label, 0, 2 ) ); ?></span>
			<?php endif; ?>
			<span class="saflovsl-swatch__strike"></span>
		</span>
	<?php else : ?>
		<span class="saflovsl-swatch__label">
			<?php echo esc_html( $saflovsl_label ); ?>
			<span class="saflovsl-swatch__strike"></span>
		</span>
	<?php endif; ?>
</button>