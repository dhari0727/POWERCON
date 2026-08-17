<?php
/**
 * Product catalog (shop / category / tag archive) redesign: full-width
 * layout (drops the search / categories / popular-products sidebar per
 * project direction), a hero background image on the page-header banner
 * matching the single-product treatment, and a modern toolbar (result
 * count + sort control) above the product grid.
 *
 * @package induscity-child
 */

// Force full-width layout on catalog archives. This drops the shop
// sidebar (product search, categories, popular products) entirely.
add_filter( 'induscity_site_layout', function ( $layout ) {
	if ( induscity_is_catalog() ) {
		return 'full-content';
	}
	return $layout;
} );

add_filter( 'woocommerce_product_loop_start', 'powercon_catalog_grid_open', 20 );
function powercon_catalog_grid_open( $html ) {
	if ( ! induscity_is_catalog() ) {
		return $html;
	}
	return '<ul class="products powercon-product-grid">';
}

// The parent theme injects Bootstrap "col-md-3 col-4" classes onto every
// product <li> (Induscity_WooCommerce::product_class(), hooked on the
// `post_class` filter, priority 30) so the loop grid works with its own
// float-based CSS. Our catalog grid uses CSS Grid instead, and those
// float/width classes fight it. wc_get_product_class() applies `post_class`
// *and then* `woocommerce_post_class` as a final pass -- strip the classes
// there, since anything done on `post_class` alone runs too early.
function powercon_strip_bootstrap_col_classes( $classes ) {
	if ( ! induscity_is_catalog() ) {
		return $classes;
	}
	// Some classes arrive as a single array item containing multiple
	// space-separated tokens (e.g. "col-sm-6 col-xs-12"), not one token per
	// item -- split every item back out before filtering, or a col-* token
	// bundled alongside another survives untouched.
	$tokens = array();
	foreach ( $classes as $class ) {
		foreach ( preg_split( '/\s+/', trim( $class ) ) as $token ) {
			if ( $token !== '' ) {
				$tokens[] = $token;
			}
		}
	}
	return array_values( array_filter( $tokens, function ( $class ) {
		return ! preg_match( '/^col-(xs|sm|md|lg)?-?\d+$/', $class );
	} ) );
}
add_filter( 'post_class', 'powercon_strip_bootstrap_col_classes', 40 );
add_filter( 'woocommerce_post_class', 'powercon_strip_bootstrap_col_classes', 40 );

// Compact search bar + filter icon in place of the parent theme's bulky
// result-count / sort-dropdown toolbar (hidden via CSS on catalog pages,
// see .shop-toolbar rules in powercon.css). Search re-uses WooCommerce's
// own product search form; the funnel icon toggles the (still fully
// functional) native sort <select>, kept off-screen until opened.
add_action( 'woocommerce_before_shop_loop', 'powercon_render_compact_toolbar', 5 );
function powercon_render_compact_toolbar() {
	if ( ! induscity_is_catalog() ) {
		return;
	}
	?>
	<div class="powercon-catalog-toolbar" id="powercon-catalog-toolbar">
		<?php get_product_search_form(); ?>
		<button type="button" class="powercon-filter-toggle" aria-label="<?php esc_attr_e( 'Sort products', 'induscity-child' ); ?>" aria-expanded="false">
			<i class="fa fa-sliders" aria-hidden="true"></i>
		</button>
		<div class="powercon-sort-panel">
			<?php woocommerce_catalog_ordering(); ?>
		</div>
	</div>
	<script>
	(function () {
		var toolbar = document.getElementById( 'powercon-catalog-toolbar' );
		if ( ! toolbar ) {
			return;
		}
		var toggle = toolbar.querySelector( '.powercon-filter-toggle' );
		var panel  = toolbar.querySelector( '.powercon-sort-panel' );
		toggle.addEventListener( 'click', function () {
			var open = panel.classList.toggle( 'is-open' );
			toggle.setAttribute( 'aria-expanded', open ? 'true' : 'false' );
		} );
	})();
	</script>
	<?php
}
