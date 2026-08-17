<?php
add_action( 'woocommerce_after_single_product_summary', 'powercon_render_downloads', 9 );

function powercon_render_nomenclature( $product_id = 0 ) {
	global $product;
	$product_id = $product_id ? $product_id : ( $product ? $product->get_id() : get_the_ID() );
	if ( ! $product_id || ! function_exists( 'rwmb_meta' ) ) {
		return;
	}
	$rows  = rwmb_meta( 'nomenclature_rows', '', $product_id );
	$intro = rwmb_meta( 'nomenclature_intro', '', $product_id );
	if ( empty( $rows ) && empty( $intro ) ) {
		return;
	}
	get_template_part( 'parts/product/nomenclature' );
}

function powercon_render_bfa( $product_id = 0 ) {
	global $product;
	$product_id = $product_id ? $product_id : ( $product ? $product->get_id() : get_the_ID() );
	if ( ! $product_id || ! function_exists( 'rwmb_meta' ) ) {
		return;
	}
	get_template_part( 'parts/product/bfa' );
}

function powercon_render_downloads() {
	global $product;
	if ( ! $product || ! function_exists( 'rwmb_meta' ) ) {
		return;
	}
	get_template_part( 'parts/product/downloads' );
}

// "Under Development" badge next to the product title
add_action( 'woocommerce_single_product_summary', 'powercon_render_dev_badge', 4 );
function powercon_render_dev_badge() {
	global $product;
	if ( ! $product || ! function_exists( 'rwmb_meta' ) ) {
		return;
	}
	if ( rwmb_meta( 'under_development', '', $product->get_id() ) ) {
		echo '<span class="powercon-dev-badge">' . esc_html__( 'Under Development', 'induscity-child' ) . '</span>';
	}
}

add_action( 'woocommerce_after_shop_loop_item_title', 'powercon_render_dev_badge_loop', 4 );
function powercon_render_dev_badge_loop() {
	global $product;
	if ( ! $product || ! function_exists( 'rwmb_meta' ) ) {
		return;
	}
	if ( rwmb_meta( 'under_development', '', $product->get_id() ) ) {
		echo '<span class="powercon-dev-badge powercon-dev-badge--loop">' . esc_html__( 'Under Development', 'induscity-child' ) . '</span>';
	}
}
