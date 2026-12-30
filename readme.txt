=== SafloLabs Variation Swatches Lite ===
Contributors: saflolabs
Tags: woocommerce, variation swatches, color swatches, product attributes, image swatches
Requires at least: 6.5
Tested up to: 7.2
Requires PHP: 8.1
WC requires at least: 8.2
WC tested up to: 11.3.1
Stable tag: 1.0.0
License: GPLv2 or later
License URI: https://www.gnu.org/licenses/gpl-2.0.html

Replace WooCommerce variation dropdowns with responsive Color, Image, and Label/Button swatches. Zero-config auto-conversion and HPOS ready.

== Description ==

**SafloLabs Variation Swatches Lite** transforms default WooCommerce variation `<select>` dropdowns into clean, mobile-friendly visual swatches without replacing WooCommerce's native variation JavaScript.

Keep compatibility with your theme, pricing plugins, quick-view modals, and variation galleries while giving shoppers a faster way to pick colors, sizes, and styles on desktop and mobile devices.

= Lite Edition Features =

* **Color, Image & Label/Button Swatches:** Convert global WooCommerce attributes and custom product attributes into visual selectors.
* **Zero-Config Dropdown Auto-Conversion:** Automatically converts standard dropdown attributes (such as Size or Material) into clean Label / Button pills out of the box.
* **Smart Color Auto-Detection & 25-Color Starter Dictionary:** Automatically detects Color / Colour attributes and auto-fills 25 common color names (Black, White, Red, Navy, Blue, Green, Gray, Gold, and more).
* **Media Library Image Swatches:** Upload swatch thumbnails per attribute term with an instant preview column in WP Admin.
* **Clean Styling Controls:** Choose Circle or Square shapes, Small (30px), Medium (38px), or Large (48px) preset sizes, Outer Halo Ring active state, hover text tooltips, and dynamic selected-value labels.
* **Cross-Attribute Stock Sync:** Automatically fades or marks unavailable combinations with a Red X Cross Mark and supports click-to-deselect.
* **Live Storefront Preview:** Preview swatch settings live in a mobile-responsive preview inside Settings.
* **Mobile-First & Accessible:** Touch-friendly 44px mobile tap targets, semantic `radiogroup`/`radio` ARIA roles, and full keyboard navigation.
* **Modern WooCommerce Ready:** Compatible with WooCommerce High-Performance Order Storage (HPOS) and Cart & Checkout Blocks.

= Optional Pro Edition =

An optional paid edition, [SafloLabs Variation Swatches Pro](https://saflolabs.com/plugins/variation-swatches), adds shop archive swatches with thumbnail swapping, dual-color split swatches, radio-image swatches, 360+ apparel colors, automatic variation image pull, custom pixel sizing, additional out-of-stock styles, and agency white-label options.

== Installation ==

1. Ensure WooCommerce 8.2 or later is installed and active.
2. Upload the `saflolabs-variation-swatches-lite` folder to `/wp-content/plugins/`, or install directly from **Plugins -> Add New**.
3. Activate **SafloLabs Variation Swatches Lite**.
4. Configure your swatch defaults under **WooCommerce -> Variation Swatches** (or **WooCommerce -> Settings -> Products -> Swatches**).
5. Manage attribute colors and thumbnails under **Products -> Attributes**.

== Frequently Asked Questions ==

= Will this plugin break my theme's variation gallery or dynamic pricing? =
No. SafloLabs Variation Swatches Lite keeps WooCommerce's native `<select>` element in the DOM and triggers standard `change` and `check_variations` events so themes and gallery plugins continue working normally.

= Are my settings preserved if I uninstall or upgrade to Pro? =
Yes. By default, uninstalling Lite keeps your saved settings (`saflovsl_settings`) and term swatches (`saflovsl_color`, `saflovsl_image`) intact unless you opt in to uninstall cleanup in Settings.

= Is it compatible with WooCommerce HPOS and Cart/Checkout Blocks? =
Yes. Compatibility with `custom_order_tables`, `cart_checkout_blocks`, and `product_block_editor` is declared via `before_woocommerce_init`.

== Screenshots ==

1. Zero-config Variation Swatches settings page with shape, size, smart color auto-detection, out-of-stock cross marks, and tooltip controls.
2. Interactive Live Storefront Preview inside Settings showing color swatches, size pills, hover tooltips, and sold-out indicators on running shoe colorways.
3. Product Color attribute management with color picker, Media Library image swatch uploads, auto-detected starter color badges, and swatch previews.
4. Clean WooCommerce single product page featuring visual Color and Size swatches, active outer halo ring, hover tooltips, and cross-attribute stock sync.

== Changelog ==

= 1.0.0 =
* Initial WordPress.org release with Color, Image, and Label/Button swatches, zero-config auto-conversion, 25-color starter dictionary, cross-attribute stock sync, mobile-responsive admin preview, and WooCommerce HPOS compatibility.