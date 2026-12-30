<?php
/**
 * Mobile-responsive Swatches settings fields.
 *
 * @package SafloLabs\VariationSwatchesLite
 *
 * @var array<string, mixed> $args Template arguments.
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$saflovsl_settings = is_array( $args['settings'] ?? null ) ? $args['settings'] : array();
$saflovsl_yesno    = static function ( string $value ): bool {
	return 'yes' === $value;
};

$saflovsl_pro_url     = saflovsl_upgrade_url( 'settings-footer' );
$saflovsl_compare_url = admin_url( 'admin.php?page=' . \SafloLabs\VariationSwatchesLite\Controllers\Admin_Menu_Controller::COMPARE_SLUG );
?>
<tr valign="top">
	<th scope="row" class="titledesc">
		<label for="saflovsl_enable_on_single"><?php esc_html_e( 'Enable on product pages', 'saflolabs-variation-swatches-lite' ); ?></label>
	</th>
	<td class="forminp forminp-checkbox">
		<label for="saflovsl_enable_on_single">
			<input name="saflovsl_settings[enable_on_single]" id="saflovsl_enable_on_single" type="checkbox" value="yes" <?php checked( $saflovsl_yesno( (string) ( $saflovsl_settings['enable_on_single'] ?? 'yes' ) ) ); ?> />
			<?php esc_html_e( 'Replace variation dropdowns with visual swatches on single product pages.', 'saflolabs-variation-swatches-lite' ); ?>
		</label>
	</td>
</tr>
<tr valign="top">
	<th scope="row" class="titledesc">
		<label for="saflovsl_auto_convert_dropdowns"><?php esc_html_e( 'Auto-convert dropdowns', 'saflolabs-variation-swatches-lite' ); ?></label>
	</th>
	<td class="forminp forminp-checkbox">
		<label for="saflovsl_auto_convert_dropdowns">
			<input name="saflovsl_settings[auto_convert_dropdowns]" id="saflovsl_auto_convert_dropdowns" type="checkbox" value="yes" <?php checked( $saflovsl_yesno( (string) ( $saflovsl_settings['auto_convert_dropdowns'] ?? 'yes' ) ) ); ?> />
			<?php esc_html_e( 'Automatically convert standard Select dropdown attributes (Size, Material, etc.) into Label / Button swatches.', 'saflolabs-variation-swatches-lite' ); ?>
		</label>
	</td>
</tr>
<tr valign="top">
	<th scope="row" class="titledesc">
		<label for="saflovsl_auto_detect_color_attr"><?php esc_html_e( 'Smart Color auto-detection', 'saflolabs-variation-swatches-lite' ); ?></label>
	</th>
	<td class="forminp forminp-checkbox">
		<fieldset class="saflovsl-checkbox-stack">
			<label for="saflovsl_auto_detect_color_attr">
				<input name="saflovsl_settings[auto_detect_color_attr]" id="saflovsl_auto_detect_color_attr" type="checkbox" value="yes" <?php checked( $saflovsl_yesno( (string) ( $saflovsl_settings['auto_detect_color_attr'] ?? 'yes' ) ) ); ?> />
				<?php esc_html_e( 'Automatically convert Color / Colour attributes into Color Swatches.', 'saflolabs-variation-swatches-lite' ); ?>
			</label>
			<label for="saflovsl_auto_fill_color_hex">
				<input name="saflovsl_settings[auto_fill_color_hex]" id="saflovsl_auto_fill_color_hex" type="checkbox" value="yes" <?php checked( $saflovsl_yesno( (string) ( $saflovsl_settings['auto_fill_color_hex'] ?? 'yes' ) ) ); ?> />
				<?php esc_html_e( 'Auto-fill 25 starter color names (Black, White, Red, Navy, Blue, Green, etc.) when no hex color is saved yet.', 'saflolabs-variation-swatches-lite' ); ?>
			</label>
		</fieldset>
	</td>
</tr>
<tr valign="top">
	<th scope="row" class="titledesc">
		<label for="saflovsl_swatch_shape"><?php esc_html_e( 'Swatch shape', 'saflolabs-variation-swatches-lite' ); ?></label>
	</th>
	<td class="forminp forminp-select">
		<div class="saflovsl-inline-row">
			<select name="saflovsl_settings[swatch_shape]" id="saflovsl_swatch_shape">
				<option value="circle" <?php selected( (string) ( $saflovsl_settings['swatch_shape'] ?? 'circle' ), 'circle' ); ?>><?php esc_html_e( 'Circle', 'saflolabs-variation-swatches-lite' ); ?></option>
				<option value="square" <?php selected( (string) ( $saflovsl_settings['swatch_shape'] ?? 'circle' ), 'square' ); ?>><?php esc_html_e( 'Square', 'saflolabs-variation-swatches-lite' ); ?></option>
			</select>
		</div>
	</td>
</tr>
<tr valign="top">
	<th scope="row" class="titledesc">
		<label for="saflovsl_swatch_size"><?php esc_html_e( 'Swatch size', 'saflolabs-variation-swatches-lite' ); ?></label>
	</th>
	<td class="forminp forminp-select">
		<div class="saflovsl-inline-row">
			<select name="saflovsl_settings[swatch_size]" id="saflovsl_swatch_size">
				<option value="small" <?php selected( (string) ( $saflovsl_settings['swatch_size'] ?? 'medium' ), 'small' ); ?>><?php esc_html_e( 'Small (30px)', 'saflolabs-variation-swatches-lite' ); ?></option>
				<option value="medium" <?php selected( (string) ( $saflovsl_settings['swatch_size'] ?? 'medium' ), 'medium' ); ?>><?php esc_html_e( 'Medium (38px)', 'saflolabs-variation-swatches-lite' ); ?></option>
				<option value="large" <?php selected( (string) ( $saflovsl_settings['swatch_size'] ?? 'medium' ), 'large' ); ?>><?php esc_html_e( 'Large (48px)', 'saflolabs-variation-swatches-lite' ); ?></option>
			</select>
		</div>
	</td>
</tr>
<tr valign="top">
	<th scope="row" class="titledesc">
		<label for="saflovsl_oos_behavior"><?php esc_html_e( 'Out-of-stock style', 'saflolabs-variation-swatches-lite' ); ?></label>
	</th>
	<td class="forminp forminp-select">
		<div class="saflovsl-inline-row">
			<select name="saflovsl_settings[oos_behavior]" id="saflovsl_oos_behavior">
				<option value="crossed" <?php selected( (string) ( $saflovsl_settings['oos_behavior'] ?? 'crossed' ), 'crossed' ); ?>><?php esc_html_e( 'Red X Cross Mark', 'saflolabs-variation-swatches-lite' ); ?></option>
				<option value="disabled" <?php selected( (string) ( $saflovsl_settings['oos_behavior'] ?? 'crossed' ), 'disabled' ); ?>><?php esc_html_e( 'Faded / Grayed Out', 'saflolabs-variation-swatches-lite' ); ?></option>
			</select>
		</div>
	</td>
</tr>
<tr valign="top">
	<th scope="row" class="titledesc"><?php esc_html_e( 'Interaction & tooltips', 'saflolabs-variation-swatches-lite' ); ?></th>
	<td class="forminp forminp-checkbox">
		<fieldset class="saflovsl-checkbox-stack">
			<label for="saflovsl_tooltip">
				<input name="saflovsl_settings[tooltip]" id="saflovsl_tooltip" type="checkbox" value="yes" <?php checked( $saflovsl_yesno( (string) ( $saflovsl_settings['tooltip'] ?? 'yes' ) ) ); ?> />
				<?php esc_html_e( 'Show hover text tooltips on desktop.', 'saflolabs-variation-swatches-lite' ); ?>
			</label>
			<label for="saflovsl_show_selected_label">
				<input name="saflovsl_settings[show_selected_label]" id="saflovsl_show_selected_label" type="checkbox" value="yes" <?php checked( $saflovsl_yesno( (string) ( $saflovsl_settings['show_selected_label'] ?? 'yes' ) ) ); ?> />
				<?php esc_html_e( 'Display selected attribute name dynamically beside the label (e.g. "Color: Red").', 'saflolabs-variation-swatches-lite' ); ?>
			</label>
			<label for="saflovsl_enable_deselection">
				<input name="saflovsl_settings[enable_deselection]" id="saflovsl_enable_deselection" type="checkbox" value="yes" <?php checked( $saflovsl_yesno( (string) ( $saflovsl_settings['enable_deselection'] ?? 'yes' ) ) ); ?> />
				<?php esc_html_e( 'Allow shoppers to click an active swatch again to deselect it.', 'saflolabs-variation-swatches-lite' ); ?>
			</label>
		</fieldset>
	</td>
</tr>
<tr valign="top">
	<th scope="row" class="titledesc">
		<label for="saflovsl_delete_data_on_uninstall"><?php esc_html_e( 'Uninstall data cleanup', 'saflolabs-variation-swatches-lite' ); ?></label>
	</th>
	<td class="forminp forminp-checkbox">
		<label for="saflovsl_delete_data_on_uninstall">
			<input name="saflovsl_settings[delete_data_on_uninstall]" id="saflovsl_delete_data_on_uninstall" type="checkbox" value="yes" <?php checked( $saflovsl_yesno( (string) ( $saflovsl_settings['delete_data_on_uninstall'] ?? 'no' ) ) ); ?> />
			<?php esc_html_e( 'Remove saved swatch settings and attribute term colors/images when deleting this plugin.', 'saflolabs-variation-swatches-lite' ); ?>
		</label>
	</td>
</tr>

<!-- Interactive Mobile-Responsive Live Storefront Preview -->
<tr valign="top">
	<th scope="row" class="titledesc"><?php esc_html_e( 'Live Storefront Preview', 'saflolabs-variation-swatches-lite' ); ?></th>
	<td class="forminp">
		<div class="saflovsl-preview-card">
			<div class="saflovsl-preview-header">
				<div>
					<p class="saflovsl-preview-title"><?php esc_html_e( 'Storefront Preview', 'saflolabs-variation-swatches-lite' ); ?></p>
					<p class="saflovsl-preview-subtitle"><?php esc_html_e( 'Change settings above or select a swatch to preview how your WooCommerce product page looks.', 'saflolabs-variation-swatches-lite' ); ?></p>
				</div>
				<button type="button" class="button button-secondary" id="saflovsl-preview-toggle-oos">
					<?php esc_html_e( 'Toggle Sold-Out', 'saflolabs-variation-swatches-lite' ); ?>
				</button>
			</div>

			<div class="saflovsl-preview-area" id="saflovsl-live-preview">
				<div class="saflovsl-preview-product">
					<div class="saflovsl-preview-thumb">
						<svg viewBox="0 0 64 64" width="60" height="60" fill="none" xmlns="http://www.w3.org/2000/svg" aria-hidden="true">
							<path id="saflovsl-preview-shirt" d="M22 10L10 18L15 28L20 25V52H44V25L49 28L54 18L42 10C40 14 36 16 32 16C28 16 24 14 22 10Z" fill="#d50032" stroke="#0f172a" stroke-width="2.5" stroke-linejoin="round" />
						</svg>
						<span class="saflovsl-preview-badge" id="saflovsl-preview-badge"><?php esc_html_e( 'In Stock', 'saflolabs-variation-swatches-lite' ); ?></span>
					</div>

					<div class="saflovsl-preview-controls">
						<div class="saflovsl-preview-group">
							<div class="saflovsl-preview-label">
								<strong><?php esc_html_e( 'Color', 'saflolabs-variation-swatches-lite' ); ?>:</strong>
								<span class="saflovsl-preview-selected">Red</span>
							</div>
							<div class="saflovsl-swatches saflovsl-swatches--color" role="radiogroup">
								<button type="button" class="saflovsl-swatch saflovsl-swatch--color is-selected" role="radio" aria-checked="true" data-tooltip="Red" data-preview-color="#d50032" style="--saflovsl-term-color:#d50032;">
									<span class="saflovsl-swatch__fill" style="background-color:#d50032;"><span class="saflovsl-swatch__strike"></span></span>
								</button>
								<button type="button" class="saflovsl-swatch saflovsl-swatch--color" role="radio" aria-checked="false" data-tooltip="Navy" data-preview-color="#1b263b" style="--saflovsl-term-color:#1b263b;">
									<span class="saflovsl-swatch__fill" style="background-color:#1b263b;"><span class="saflovsl-swatch__strike"></span></span>
								</button>
								<button type="button" class="saflovsl-swatch saflovsl-swatch--color" role="radio" aria-checked="false" data-tooltip="Green" data-preview-color="#16a34a" style="--saflovsl-term-color:#16a34a;">
									<span class="saflovsl-swatch__fill" style="background-color:#16a34a;"><span class="saflovsl-swatch__strike"></span></span>
								</button>
								<button type="button" class="saflovsl-swatch saflovsl-swatch--color" role="radio" aria-checked="false" data-tooltip="Gold" data-preview-color="#d4af37" style="--saflovsl-term-color:#d4af37;">
									<span class="saflovsl-swatch__fill" style="background-color:#d4af37;"><span class="saflovsl-swatch__strike"></span></span>
								</button>
								<button type="button" class="saflovsl-swatch saflovsl-swatch--color is-disabled" role="radio" aria-checked="false" aria-disabled="true" data-tooltip="Purple (Sold Out)" data-preview-color="#512d6d" style="--saflovsl-term-color:#512d6d;">
									<span class="saflovsl-swatch__fill" style="background-color:#512d6d;"><span class="saflovsl-swatch__strike"></span></span>
								</button>
							</div>
						</div>

						<div class="saflovsl-preview-group" style="margin-top:12px;">
							<div class="saflovsl-preview-label">
								<strong><?php esc_html_e( 'Size', 'saflolabs-variation-swatches-lite' ); ?>:</strong>
								<span class="saflovsl-preview-selected">M</span>
							</div>
							<div class="saflovsl-swatches saflovsl-swatches--label" role="radiogroup">
								<button type="button" class="saflovsl-swatch saflovsl-swatch--label" role="radio" aria-checked="false" data-tooltip="Small">
									<span class="saflovsl-swatch__label">S<span class="saflovsl-swatch__strike"></span></span>
								</button>
								<button type="button" class="saflovsl-swatch saflovsl-swatch--label is-selected" role="radio" aria-checked="true" data-tooltip="Medium">
									<span class="saflovsl-swatch__label">M<span class="saflovsl-swatch__strike"></span></span>
								</button>
								<button type="button" class="saflovsl-swatch saflovsl-swatch--label" role="radio" aria-checked="false" data-tooltip="Large">
									<span class="saflovsl-swatch__label">L<span class="saflovsl-swatch__strike"></span></span>
								</button>
								<button type="button" class="saflovsl-swatch saflovsl-swatch--label is-disabled" role="radio" aria-checked="false" aria-disabled="true" data-tooltip="XL (Sold Out)">
									<span class="saflovsl-swatch__label">XL<span class="saflovsl-swatch__strike"></span></span>
								</button>
							</div>
						</div>
					</div>
				</div>
			</div>
		</div>
	</td>
</tr>

<!-- Restrained Optional Pro Information Note -->
<tr valign="top">
	<th scope="row" class="titledesc"><?php esc_html_e( 'Optional Pro Add-on', 'saflolabs-variation-swatches-lite' ); ?></th>
	<td class="forminp">
		<div class="saflovsl-info-box">
			<p class="saflovsl-info-box__text">
				<?php esc_html_e( 'Need shop archive swatches, dual-color splits, 360+ apparel colors, automatic variation photo pull, or custom pixel sizing? Explore the optional Pro edition.', 'saflolabs-variation-swatches-lite' ); ?>
			</p>
			<div class="saflovsl-info-box__actions">
				<a href="<?php echo esc_url( $saflovsl_compare_url ); ?>" class="button button-secondary">
					<?php esc_html_e( 'Compare Free vs. Pro', 'saflolabs-variation-swatches-lite' ); ?>
				</a>
				<a href="<?php echo esc_url( $saflovsl_pro_url ); ?>" target="_blank" rel="noopener noreferrer" class="saflovsl-info-link">
					<?php esc_html_e( 'Learn more on SafloLabs', 'saflolabs-variation-swatches-lite' ); ?> &rarr;
				</a>
			</div>
		</div>
	</td>
</tr>