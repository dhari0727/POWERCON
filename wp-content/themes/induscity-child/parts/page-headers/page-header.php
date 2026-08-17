<?php
/**
 * Child-theme override of parts/page-headers/page-header.php.
 *
 * Same as the parent theme's version, except:
 * - On single product pages, shows the product's own title (the_title())
 *   instead of the_archive_title() (which resolves to the product's
 *   category on a singular product, not the product name).
 * - On single product pages, uses the product's own "Hero Background Image"
 *   (Meta Box field) when set, falling back to the theme's configured
 *   single-product header image otherwise -- so each product can have its
 *   own banner photo instead of one shared image for the whole catalog.
 *
 * @package induscity-child
 */

$page_header = induscity_get_page_header_image();

if ( ! $page_header ) {
	return;
}

$is_product_page = function_exists( 'is_product' ) && is_product();

if ( $is_product_page && function_exists( 'powercon_product_hero_bg_url' ) ) {
	$page_header['bg_image'] = powercon_product_hero_bg_url( get_the_ID() );
}

$css_item    = 'hide-title';
$breadcrumbs = false;
if ( isset( $page_header['elements'] ) && $page_header['elements'] ) {
	$els = $page_header['elements'];

	if ( in_array( 'title', $els ) ) {
		$css_item = '';
	}

	if ( in_array( 'breadcrumb', $els ) ) {
		$breadcrumbs = true;
	}
}

if ( isset( $page_header['parallax'] ) && $page_header['parallax'] ) {
	$css_item .= ' parallax';
}


if ( isset( $page_header['bg_image'] ) && $page_header['bg_image'] ) {
	$css_item .= ' has-image';
}

?>
<div class="page-header <?php echo esc_attr( $css_item ); ?>">
	<div class="page-header-content">
		<?php if ( isset( $page_header['bg_image'] ) && $page_header['bg_image'] ) {
            echo sprintf( '<div class="featured-image" style="background-image: url(%s)"></div>', esc_url( $page_header['bg_image'] ) );
        } ?>
		<div class="container">
			<?php
			if ( $is_product_page || is_singular( 'service' ) || is_singular( 'portfolio' ) ) {
				the_title( '<h1>', '</h1>' );
			} else {
				the_archive_title( '<h1>', '</h1>' );
			}

			if ( $breadcrumbs ) {
				induscity_get_breadcrumbs();
			}
			?>

		</div>
	</div>
</div>
