<?php
/**
 * Edit-term fields matching WordPress taxonomy table rows.
 *
 * @package SafloLabs\VariationSwatchesLite
 *
 * @var array<string, mixed> $args Template arguments.
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$saflovsl_type     = (string) ( $args['type'] ?? 'color' );
$saflovsl_color    = (string) ( $args['color'] ?? '' );
$saflovsl_image_id = absint( $args['image_id'] ?? 0 );

wp_nonce_field( 'saflovsl_save_term_meta', 'saflovsl_term_meta_nonce' );

if ( 'color' === $saflovsl_type ) :
	?>
	<tr class="form-field term-saflovsl-color-wrap">
		<th scope="row"><label for="saflovsl_color"><?php esc_html_e( 'Swatch Color', 'saflolabs-variation-swatches-lite' ); ?></label></th>
		<td>
			<input name="saflovsl_color" id="saflovsl_color" type="text" value="<?php echo esc_attr( $saflovsl_color ); ?>" class="saflovsl-color-picker" data-default-color="" />
			<p class="description"><?php esc_html_e( 'Shown as a solid color swatch on the storefront.', 'saflolabs-variation-swatches-lite' ); ?></p>
		</td>
	</tr>
	<?php
elseif ( 'image' === $saflovsl_type ) :
	$saflovsl_preview = $saflovsl_image_id ? wp_get_attachment_image( $saflovsl_image_id, 'thumbnail', false, array( 'class' => 'saflovsl-image-preview__img' ) ) : '';
	?>
	<tr class="form-field term-saflovsl-image-wrap">
		<th scope="row"><label for="saflovsl_image"><?php esc_html_e( 'Swatch Image', 'saflolabs-variation-swatches-lite' ); ?></label></th>
		<td>
			<div class="saflovsl-image-field">
				<div class="saflovsl-image-preview<?php echo $saflovsl_preview ? ' has-image' : ''; ?>">
					<?php echo $saflovsl_preview ? wp_kses_post( $saflovsl_preview ) : ''; ?>
				</div>
				<input type="hidden" name="saflovsl_image" id="saflovsl_image" class="saflovsl-image-id" value="<?php echo esc_attr( (string) $saflovsl_image_id ); ?>" />
				<button type="button" class="button saflovsl-upload-image"><?php esc_html_e( 'Upload / Select image', 'saflolabs-variation-swatches-lite' ); ?></button>
				<button type="button" class="button-link saflovsl-remove-image"<?php echo $saflovsl_image_id ? '' : ' hidden'; ?>><?php esc_html_e( 'Remove image', 'saflolabs-variation-swatches-lite' ); ?></button>
			</div>
			<p class="description"><?php esc_html_e( 'Square thumbnail recommended.', 'saflolabs-variation-swatches-lite' ); ?></p>
		</td>
	</tr>
	<?php
endif;