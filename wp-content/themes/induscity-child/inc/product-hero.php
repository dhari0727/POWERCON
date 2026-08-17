<?php
/**
 * Single product page redesign: the theme's standard page-header banner
 * (title + breadcrumb over a background image -- same component every other
 * page on the site uses, overridden in parts/page-headers/page-header.php to
 * show the product's own title and background image) is followed by a plain
 * white detail section with the product image, description and nomenclature.
 * Related products, upsells and the sidebar (search / categories / popular
 * products widgets) are removed.
 *
 * @package induscity-child
 */

// Force full-width layout on single product pages. This drops the shop
// sidebar (product search, categories, popular products) entirely.
add_filter( 'induscity_site_layout', function ( $layout ) {
	if ( function_exists( 'is_product' ) && is_product() ) {
		return 'full-content';
	}
	return $layout;
} );

// Render the product detail section (image + description + nomenclature)
// directly below the theme's standard page-header banner.
add_action( 'induscity_after_header', 'powercon_render_product_hero', 15 );
function powercon_render_product_hero() {
	if ( ! function_exists( 'is_product' ) || ! is_product() ) {
		return;
	}
	// This hook fires from header.php, before the main loop runs, so the
	// global $product (normally set up by WooCommerce on `the_post`) is not
	// populated yet -- load it explicitly from the queried object instead.
	global $product;
	$queried_id = get_queried_object_id();
	if ( ! $queried_id ) {
		return;
	}
	$product = wc_get_product( $queried_id );
	if ( ! $product ) {
		return;
	}
	get_template_part( 'parts/product/hero' );
}

// Tidy the content below the hero: the image/title/desc/nomenclature now live
// in the hero, and related products / upsells / the description tabs are not
// wanted on this catalog -- only Documentation & Downloads belongs below the
// detail section, per the product page spec (image, title, desc,
// nomenclature, downloads -- nothing else).
add_action( 'template_redirect', function () {
	if ( ! function_exists( 'is_product' ) || ! is_product() ) {
		return;
	}
	remove_action( 'woocommerce_after_single_product_summary', 'powercon_render_nomenclature', 8 );
	remove_action( 'woocommerce_after_single_product_summary', 'woocommerce_output_product_data_tabs', 10 );
	remove_action( 'woocommerce_after_single_product_summary', 'woocommerce_upsell_display', 15 );
	remove_action( 'woocommerce_after_single_product_summary', 'woocommerce_output_related_products', 20 );
}, 20 );

/**
 * Background image URL for the product hero.
 *
 * Uses the per-product "Hero Background Image" (Meta Box) when set,
 * otherwise falls back to the default page-header background.
 *
 * @param int $product_id Product ID.
 *
 * @return string Image URL.
 */
function powercon_product_hero_bg_url( $product_id ) {
	$url = '';
	if ( function_exists( 'rwmb_meta' ) ) {
		$bg = rwmb_meta( 'hero_bg_image', '', $product_id );
		if ( is_array( $bg ) ) {
			$url = ! empty( $bg['full_url'] ) ? $bg['full_url'] : ( $bg['url'] ?? '' );
		} elseif ( is_string( $bg ) && $bg ) {
			$url = $bg;
		} elseif ( is_numeric( $bg ) ) {
			$url = wp_get_attachment_image_url( (int) $bg, 'full' );
		}
	}
	if ( $url ) {
		return $url;
	}

	return powercon_product_hero_default_bg();
}

/**
 * Default hero background image (fallback when a product has none set).
 *
 * @return string Image URL.
 */
function powercon_product_hero_default_bg() {
	$default = wp_get_attachment_image_url( 3960, 'full' );
	if ( $default ) {
		return $default;
	}
	return content_url( '/uploads/2026/08/page-header-bg.png' );
}
