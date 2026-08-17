<?php
// Catalog mode: this is a product catalog, not a checkout site. Hide price, cart, ratings, reviews.
add_action( 'wp_loaded', function () {

	// Single product page
	remove_action( 'woocommerce_single_product_summary', 'woocommerce_template_single_price', 10 );
	remove_action( 'woocommerce_single_product_summary', 'woocommerce_template_single_add_to_cart', 30 );
	remove_action( 'woocommerce_single_product_summary', 'woocommerce_template_single_rating', 10 );

	// Shop archive / loop cards
	remove_action( 'woocommerce_after_shop_loop_item_title', 'woocommerce_template_loop_price', 10 );
	remove_action( 'woocommerce_after_shop_loop_item', 'woocommerce_template_loop_add_to_cart', 10 );
} );

// The theme's Induscity_WooCommerce::hooks() runs on template_redirect and re-adds
// woocommerce_template_loop_rating on woocommerce_after_shop_loop_item @15 -- our
// wp_loaded removal above runs before that re-add, so it gets clobbered. Remove it
// again on template_redirect at a later priority so ours wins.
add_action( 'template_redirect', function () {
	remove_action( 'woocommerce_after_shop_loop_item', 'woocommerce_template_loop_rating', 15 );
}, 20 );

// Belt-and-braces: some price/rating markup renders via direct function calls in the
// related-products loop rather than solely through removable hooks. Strip any that slip
// through by filtering the final HTML for price/rating/cart-button markup on product pages.
add_action( 'template_redirect', function () {
	if ( ! function_exists( 'is_product' ) || ! ( is_product() || is_shop() || is_product_category() || is_product_tag() ) ) {
		return;
	}
	ob_start( function ( $html ) {
		$html = preg_replace( '#<p class="price">.*?</p>#is', '', $html );
		$html = preg_replace( '#<span class="price">.*?</span>(?=\s*(<|$))#is', '', $html );
		$html = preg_replace( '#<span class="woocommerce-Price-amount amount">.*?</span>#is', '', $html );
		$html = preg_replace( '#<del[^>]*>.*?</del>#is', '', $html );
		$html = preg_replace( '#<ins[^>]*>\s*</ins>#is', '', $html );
		$html = preg_replace( '#<div class="star-rating"[^>]*>.*?</div>#is', '', $html );
		$html = preg_replace( '#<a[^>]*class="[^"]*add_to_cart_button[^"]*"[^>]*>.*?</a>#is', '', $html );
		return $html;
	} );
}, 1 );

// Strip the Reviews tab entirely -- meaningless without purchases/verified buyers
add_filter( 'woocommerce_product_tabs', function ( $tabs ) {
	unset( $tabs['reviews'] );
	return $tabs;
}, 98 );

// Strip price/offers from structured data (JSON-LD) to avoid Google rich-result warnings for missing price
add_filter( 'woocommerce_structured_data_product', function ( $markup ) {
	unset( $markup['offers'] );
	unset( $markup['aggregateRating'] );
	unset( $markup['review'] );
	return $markup;
} );

// Disable reviews/comments on products entirely
add_filter( 'woocommerce_product_review_form_args', '__return_empty_array' );
add_filter( 'comments_open', function ( $open, $post_id ) {
	if ( get_post_type( $post_id ) === 'product' ) {
		return false;
	}
	return $open;
}, 10, 2 );
