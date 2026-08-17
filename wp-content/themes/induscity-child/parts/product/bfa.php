<?php
/**
 * Benefits / Features / Applications + spec table section, rendered inside
 * the product hero (parts/product/hero.php), below Nomenclature.
 *
 * @package induscity-child
 */

global $product;
if ( ! $product ) {
	return;
}

$product_id = $product->get_id();

$benefits     = function_exists( 'rwmb_meta' ) ? rwmb_meta( 'bfa_benefits', '', $product_id ) : '';
$features     = function_exists( 'rwmb_meta' ) ? rwmb_meta( 'bfa_features', '', $product_id ) : '';
$applications = function_exists( 'rwmb_meta' ) ? rwmb_meta( 'bfa_applications', '', $product_id ) : '';
$spec_table   = function_exists( 'rwmb_meta' ) ? rwmb_meta( 'bfa_spec_table', '', $product_id ) : '';

if ( ! $benefits && ! $features && ! $applications && ! $spec_table ) {
	return;
}
?>
<div class="powercon-bfa">
	<?php if ( $benefits || $features || $applications ) : ?>
		<div class="powercon-bfa-grid">
			<?php if ( $benefits ) : ?>
				<div class="powercon-bfa-col">
					<h4><?php esc_html_e( 'Benefits', 'induscity-child' ); ?></h4>
					<ul>
						<?php foreach ( powercon_bfa_lines( $benefits ) as $line ) : ?>
							<li><?php echo esc_html( $line ); ?></li>
						<?php endforeach; ?>
					</ul>
				</div>
			<?php endif; ?>
			<?php if ( $features ) : ?>
				<div class="powercon-bfa-col">
					<h4><?php esc_html_e( 'Features', 'induscity-child' ); ?></h4>
					<ul>
						<?php foreach ( powercon_bfa_lines( $features ) as $line ) : ?>
							<li><?php echo esc_html( $line ); ?></li>
						<?php endforeach; ?>
					</ul>
				</div>
			<?php endif; ?>
			<?php if ( $applications ) : ?>
				<div class="powercon-bfa-col">
					<h4><?php esc_html_e( 'Applications', 'induscity-child' ); ?></h4>
					<ul>
						<?php foreach ( powercon_bfa_lines( $applications ) as $line ) : ?>
							<li><?php echo esc_html( $line ); ?></li>
						<?php endforeach; ?>
					</ul>
				</div>
			<?php endif; ?>
		</div>
	<?php endif; ?>
	<?php if ( $spec_table ) : ?>
		<div class="powercon-bfa-spec-table">
			<?php echo wp_kses_post( wpautop( $spec_table ) ); ?>
		</div>
	<?php endif; ?>
</div>
