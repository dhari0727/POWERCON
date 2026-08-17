<?php
global $product;
if ( ! $product ) {
	return;
}

$product_id = $product->get_id();

$short_desc = $product->get_short_description();
if ( ! $short_desc ) {
	$short_desc = wp_trim_words( get_post_field( 'post_content', $product_id ), 45 );
}
?>
<section class="powercon-product-detail">
	<div class="container">
		<div class="powercon-product-detail-grid">
			<div class="powercon-product-media">
				<?php
				$thumbnail_id = get_post_thumbnail_id( $product_id );
				if ( $thumbnail_id ) {
					echo wp_get_attachment_image( $thumbnail_id, 'large' );
				} else {
					echo '<span class="powercon-product-media-placeholder"><i class="fa fa-cog" aria-hidden="true"></i></span>';
				}
				?>
			</div>
			<div class="powercon-product-copy">
				<?php powercon_render_dev_badge(); ?>
				<?php if ( $short_desc ) : ?>
					<div class="powercon-product-desc"><?php echo wp_kses_post( wpautop( $short_desc ) ); ?></div>
				<?php endif; ?>
				<?php powercon_render_nomenclature( $product_id ); ?>
			</div>
		</div>
		<?php powercon_render_bfa( $product_id ); ?>
	</div>
</section>
