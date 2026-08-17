<?php
/**
 * Single product content (child-theme override).
 *
 * The product hero (image + title + desc + nomenclature) is rendered below the
 * header via the `induscity_after_header` hook, so this template only outputs
 * the content that sits below it: the description tabs and downloads.
 *
 * @package induscity-child
 */

defined( 'ABSPATH' ) || exit;

global $product;

/**
 * Hook: woocommerce_before_single_product.
 *
 * @hooked wc_print_notices - 10
 */
do_action( 'woocommerce_before_single_product' );

if ( post_password_required() ) {
	echo get_the_password_form(); // WPCS: XSS ok.
	return;
}
?>
<div id="product-<?php the_ID(); ?>" <?php wc_product_class( '', $product ); ?>>

	<?php
	/**
	 * woocommerce_after_single_product_summary hook.
	 *
	 * @hooked powercon_render_downloads - 9
	 * @hooked woocommerce_output_product_data_tabs - 10
	 */
	do_action( 'woocommerce_after_single_product_summary' );
	?>

</div>

<?php do_action( 'woocommerce_after_single_product' ); ?>
