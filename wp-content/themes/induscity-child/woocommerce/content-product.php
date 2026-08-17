<?php
/**
 * Modern product card for catalog archives (shop / category / tag).
 * Overrides WooCommerce's default content-product.php loop template.
 *
 * @package induscity-child
 */

defined( 'ABSPATH' ) || exit;

global $product;

if ( ! is_a( $product, WC_Product::class ) || ! $product->is_visible() ) {
	return;
}

$product_id = $product->get_id();

$short_desc = $product->get_short_description();
if ( ! $short_desc ) {
	$short_desc = wp_trim_words( get_post_field( 'post_content', $product_id ), 20 );
}

$terms       = get_the_terms( $product_id, 'product_cat' );
$family_name = ( $terms && ! is_wp_error( $terms ) ) ? $terms[0]->name : '';

$dev_badge = function_exists( 'rwmb_meta' ) && rwmb_meta( 'under_development', '', $product_id );
?>
<li <?php wc_product_class( 'powercon-product-card', $product ); ?>>
	<a href="<?php echo esc_url( get_permalink( $product_id ) ); ?>" class="powercon-card-media">
		<?php
		$thumbnail_id = get_post_thumbnail_id( $product_id );
		if ( $thumbnail_id ) {
			echo wp_get_attachment_image( $thumbnail_id, 'medium' );
		} else {
			echo '<span class="powercon-card-media-placeholder"><i class="fa fa-cog" aria-hidden="true"></i></span>';
		}
		if ( $dev_badge ) {
			echo '<span class="powercon-dev-badge">' . esc_html__( 'Under Development', 'induscity-child' ) . '</span>';
		}
		?>
	</a>
	<div class="powercon-card-body">
		<?php if ( $family_name ) : ?>
			<span class="powercon-card-family"><?php echo esc_html( $family_name ); ?></span>
		<?php endif; ?>
		<h3 class="powercon-card-title">
			<a href="<?php echo esc_url( get_permalink( $product_id ) ); ?>"><?php echo esc_html( get_the_title( $product_id ) ); ?></a>
		</h3>
		<?php if ( $short_desc ) : ?>
			<p class="powercon-card-desc"><?php echo esc_html( wp_strip_all_tags( $short_desc ) ); ?></p>
		<?php endif; ?>
		<a href="<?php echo esc_url( get_permalink( $product_id ) ); ?>" class="powercon-card-btn">
			<?php esc_html_e( 'View Product', 'induscity-child' ); ?> <i class="fa fa-arrow-right" aria-hidden="true"></i>
		</a>
	</div>
</li>
