<?php
/**
 * Storefront swatch radiogroup template.
 *
 * @package SafloLabs\VariationSwatchesLite
 *
 * @var array<string, mixed> $args Template arguments.
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$saflovsl_attribute = (string) ( $args['attribute'] ?? '' );
$saflovsl_type      = (string) ( $args['type'] ?? 'label' );
$saflovsl_label     = (string) ( $args['label'] ?? '' );
$saflovsl_items     = is_array( $args['items'] ?? null ) ? $args['items'] : array();
$saflovsl_modifiers = (string) ( $args['modifiers'] ?? '' );
?>
<div class="saflovsl-swatches-wrap">
	<div
		class="saflovsl-swatches <?php echo esc_attr( $saflovsl_modifiers ); ?> saflovsl-swatches--<?php echo esc_attr( $saflovsl_type ); ?>"
		role="radiogroup"
		aria-label="<?php echo esc_attr( $saflovsl_label ); ?>"
		data-attribute="<?php echo esc_attr( $saflovsl_attribute ); ?>"
		data-type="<?php echo esc_attr( $saflovsl_type ); ?>"
	>
		<?php
		foreach ( $saflovsl_items as $saflovsl_item ) {
			\SafloLabs\VariationSwatchesLite\View::output(
				'frontend/swatch-item',
				array(
					'item' => $saflovsl_item,
					'type' => $saflovsl_type,
				)
			);
		}
		?>
	</div>
</div>