<?php
/**
 * Mobile-responsive Free vs. Pro Feature Comparison Page.
 *
 * @package SafloLabs\VariationSwatchesLite
 *
 * @var array<string, mixed> $args Template arguments.
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$saflovsl_settings_url = (string) ( $args['settings_url'] ?? admin_url( 'admin.php?page=' . \SafloLabs\VariationSwatchesLite\Controllers\Admin_Menu_Controller::MENU_SLUG ) );
$saflovsl_compare_url  = (string) ( $args['compare_url'] ?? admin_url( 'admin.php?page=' . \SafloLabs\VariationSwatchesLite\Controllers\Admin_Menu_Controller::COMPARE_SLUG ) );
$saflovsl_upgrade_url  = (string) ( $args['upgrade_url'] ?? saflovsl_upgrade_url( 'compare-page' ) );

$saflovsl_comparison_rows = array(
	array(
		'group' => __( 'Core Swatch Types & Automation', 'saflolabs-variation-swatches-lite' ),
		'items' => array(
			array( __( 'Solid Color, Label / Button & Media Library Image Swatches', 'saflolabs-variation-swatches-lite' ), true, true ),
			array( __( 'Zero-Config Dropdown Auto-Conversion (Global & Custom Attributes)', 'saflolabs-variation-swatches-lite' ), true, true ),
			array( __( 'Starter Color Auto-Fill Dictionary (25 Common Colors)', 'saflolabs-variation-swatches-lite' ), true, true ),
			array( __( 'Full 360+ Apparel & Retail Color Dictionary (Gildan, Bella+Canvas, Heathers)', 'saflolabs-variation-swatches-lite' ), false, true ),
			array( __( 'Dual-Color / Multicolor Diagonal Split Swatches', 'saflolabs-variation-swatches-lite' ), false, true ),
			array( __( 'Radio-Image Swatches (Thumbnail + Caption) & Pattern/Texture Overrides', 'saflolabs-variation-swatches-lite' ), false, true ),
			array( __( 'Automatic Native WooCommerce Variation Main Image Pull', 'saflolabs-variation-swatches-lite' ), false, true ),
		),
	),
	array(
		'group' => __( 'Catalog & Storefront Controls', 'saflolabs-variation-swatches-lite' ),
		'items' => array(
			array( __( 'Cross-Attribute Stock Sync (Red X Cross & Faded Styles) + Click-to-Deselect', 'saflolabs-variation-swatches-lite' ), true, true ),
			array( __( 'Circle & Square Shapes + Small / Medium / Large Preset Sizes', 'saflolabs-variation-swatches-lite' ), true, true ),
			array( __( 'Shop & Category Archive Swatch Previews (Hover / Click Image Swap + "+N More")', 'saflolabs-variation-swatches-lite' ), false, true ),
			array( __( 'Rounded Square, Independent Label Button Shapes & Custom 20px-120px Sizing', 'saflolabs-variation-swatches-lite' ), false, true ),
			array( __( 'Checkmark Icon (Auto-Contrast) & 3D Lift Selected States', 'saflolabs-variation-swatches-lite' ), false, true ),
			array( __( 'Diagonal Slash, Blurred Cross, Hide Unavailable & Auto-Conflict Resolution', 'saflolabs-variation-swatches-lite' ), false, true ),
			array( __( 'Dynamic Low-Stock Hints ("Only 2 left")', 'saflolabs-variation-swatches-lite' ), false, true ),
		),
	),
	array(
		'group' => __( 'Compatibility & Support', 'saflolabs-variation-swatches-lite' ),
		'items' => array(
			array( __( 'WooCommerce HPOS, Cart & Checkout Blocks & ARIA Keyboard Accessibility', 'saflolabs-variation-swatches-lite' ), true, true ),
			array( __( 'Agency White-Label Admin Mode (Agency / Studio Tier)', 'saflolabs-variation-swatches-lite' ), false, true ),
			array( __( 'Priority Email Support & Direct Updates', 'saflolabs-variation-swatches-lite' ), false, true ),
		),
	),
);
?>
<div class="wrap saflovsl-admin-wrap">
	<div class="saflovsl-topbar">
		<div class="saflovsl-topbar__brand">
			<h1 class="saflovsl-topbar__title"><?php esc_html_e( 'SafloLabs Variation Swatches', 'saflolabs-variation-swatches-lite' ); ?></h1>
			<span class="saflovsl-edition-pill"><?php esc_html_e( 'Free vs. Pro', 'saflolabs-variation-swatches-lite' ); ?></span>
		</div>
		<div class="saflovsl-topbar__actions">
			<a href="<?php echo esc_url( $saflovsl_settings_url ); ?>" class="saflovsl-nav-pill">
				<?php esc_html_e( 'Settings', 'saflolabs-variation-swatches-lite' ); ?>
			</a>
			<a href="<?php echo esc_url( admin_url( 'edit.php?post_type=product&page=product_attributes' ) ); ?>" class="saflovsl-nav-pill">
				<?php esc_html_e( 'Product Attributes', 'saflolabs-variation-swatches-lite' ); ?>
			</a>
			<a href="<?php echo esc_url( $saflovsl_compare_url ); ?>" class="saflovsl-nav-pill is-active">
				<?php esc_html_e( 'Free vs. Pro', 'saflolabs-variation-swatches-lite' ); ?>
			</a>
		</div>
	</div>

	<div class="saflovsl-card">
		<div class="saflovsl-card__head">
			<div>
				<h2><?php esc_html_e( 'Free vs. Pro Feature Comparison', 'saflolabs-variation-swatches-lite' ); ?></h2>
				<p><?php esc_html_e( 'Compare the features included in SafloLabs Variation Swatches Lite with the optional Pro edition.', 'saflolabs-variation-swatches-lite' ); ?></p>
			</div>
			<span class="saflovsl-scroll-hint"><?php esc_html_e( 'Swipe table horizontally on mobile', 'saflolabs-variation-swatches-lite' ); ?> &rarr;</span>
		</div>

		<div class="saflovsl-table-scroll">
			<table class="saflovsl-compare-table">
				<thead>
					<tr>
						<th><?php esc_html_e( 'Feature', 'saflolabs-variation-swatches-lite' ); ?></th>
						<th class="is-col-center"><?php esc_html_e( 'Lite (Installed)', 'saflolabs-variation-swatches-lite' ); ?></th>
						<th class="is-col-center is-pro-col"><?php esc_html_e( 'Pro Edition', 'saflolabs-variation-swatches-lite' ); ?></th>
					</tr>
				</thead>
				<tbody>
					<?php foreach ( $saflovsl_comparison_rows as $saflovsl_section ) : ?>
						<tr class="saflovsl-compare-group">
							<td colspan="3"><?php echo esc_html( $saflovsl_section['group'] ); ?></td>
						</tr>
						<?php foreach ( $saflovsl_section['items'] as $saflovsl_row ) : ?>
							<tr>
								<td class="saflovsl-compare-feature"><?php echo esc_html( $saflovsl_row[0] ); ?></td>
								<td class="is-col-center">
									<?php if ( $saflovsl_row[1] ) : ?>
										<span class="saflovsl-check" aria-label="<?php esc_attr_e( 'Included', 'saflolabs-variation-swatches-lite' ); ?>">&#x2713;</span>
									<?php else : ?>
										<span class="saflovsl-dash" aria-label="<?php esc_attr_e( 'Not included', 'saflolabs-variation-swatches-lite' ); ?>">&mdash;</span>
									<?php endif; ?>
								</td>
								<td class="is-col-center is-pro-col">
									<span class="saflovsl-check saflovsl-check--pro" aria-label="<?php esc_attr_e( 'Included in Pro', 'saflolabs-variation-swatches-lite' ); ?>">&#x2713;</span>
								</td>
							</tr>
						<?php endforeach; ?>
					<?php endforeach; ?>
				</tbody>
			</table>
		</div>

		<div class="saflovsl-compare-foot">
			<p><?php esc_html_e( 'Want to learn more about SafloLabs Variation Swatches Pro, pricing tiers, or live demos?', 'saflolabs-variation-swatches-lite' ); ?></p>
			<a href="<?php echo esc_url( $saflovsl_upgrade_url ); ?>" target="_blank" rel="noopener noreferrer" class="button button-primary">
				<?php esc_html_e( 'Visit SafloLabs Variation Swatches Pro', 'saflolabs-variation-swatches-lite' ); ?> &rarr;
			</a>
		</div>
	</div>
</div>