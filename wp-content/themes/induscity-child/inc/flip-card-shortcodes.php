<?php
// Custom WPBakery shortcodes so the product flip-card grid is fully editable
// from wp-admin (add/remove/reorder cards, edit title/description/icon/variant
// links) instead of being hardcoded HTML. No native WPBakery/theme shortcode
// covers a 3D flip card with multiple clickable back-side links.

add_action( 'vc_before_init', 'powercon_map_flip_shortcodes' );
function powercon_map_flip_shortcodes() {
	if ( ! function_exists( 'vc_map' ) ) {
		return;
	}

	vc_map( array(
		'name'            => __( 'Product Flip Grid', 'induscity-child' ),
		'base'            => 'powercon_flip_grid',
		'category'        => __( 'Induscity', 'induscity' ),
		'as_parent'       => array( 'only' => 'powercon_flip_card' ),
		'content_element' => true,
		'is_container'    => true,
		'js_view'         => 'VcColumnView',
		'params'          => array(
			array(
				'type'       => 'textfield',
				'heading'    => __( 'Extra class name', 'induscity-child' ),
				'param_name' => 'el_class',
				'value'      => '',
			),
		),
	) );

	vc_map( array(
		'name'            => __( 'Flip Card', 'induscity-child' ),
		'base'            => 'powercon_flip_card',
		'category'        => __( 'Induscity', 'induscity' ),
		'as_child'        => array( 'only' => 'powercon_flip_grid' ),
		'content_element' => true,
		'params'          => array(
			array(
				'type'       => 'textfield',
				'heading'    => __( 'Title', 'induscity-child' ),
				'param_name' => 'title',
				'value'      => '',
			),
			array(
				'type'       => 'textarea',
				'heading'    => __( 'Front description', 'induscity-child' ),
				'param_name' => 'description',
				'value'      => '',
			),
			array(
				'type'       => 'iconpicker',
				'heading'    => __( 'Icon', 'induscity-child' ),
				'param_name' => 'icon',
				'value'      => 'fa fa-cogs',
				'settings'   => array(
					'type'         => 'fontawesome',
					'iconsPerPage' => 4000,
				),
			),
			array(
				'type'       => 'attach_image',
				'heading'    => __( 'Card image', 'induscity-child' ),
				'param_name' => 'image',
				'description' => __( 'Optional image shown on the front face. If set, replaces the icon.', 'induscity-child' ),
			),
			array(
				'type'       => 'vc_link',
				'heading'    => __( 'Primary card link (front face)', 'induscity-child' ),
				'param_name' => 'link',
				'value'      => '',
			),
			array(
				'type'        => 'param_group',
				'heading'     => __( 'Back-side variant links', 'induscity-child' ),
				'param_name'  => 'variants',
				'description' => __( 'One row per clickable variant link shown on the card back. If left empty, the primary link above is used as a single "View Details" entry.', 'induscity-child' ),
				'params'      => array(
					array(
						'type'       => 'textfield',
						'heading'    => __( 'Label', 'induscity-child' ),
						'param_name' => 'label',
					),
					array(
						'type'       => 'vc_link',
						'heading'    => __( 'Link', 'induscity-child' ),
						'param_name' => 'url',
					),
				),
			),
			array(
				'type'       => 'textfield',
				'heading'    => __( 'Extra class name', 'induscity-child' ),
				'param_name' => 'el_class',
				'value'      => '',
			),
		),
	) );
}

add_shortcode( 'powercon_flip_grid', 'powercon_flip_grid_shortcode' );
function powercon_flip_grid_shortcode( $atts, $content = '' ) {
	$atts = shortcode_atts( array( 'el_class' => '' ), $atts );
	return sprintf(
		'<div class="powercon-range %s">%s</div>',
		esc_attr( $atts['el_class'] ),
		do_shortcode( $content )
	);
}

add_shortcode( 'powercon_flip_card', 'powercon_flip_card_shortcode' );
function powercon_flip_card_shortcode( $atts ) {
	$atts = shortcode_atts( array(
		'title'       => '',
		'description' => '',
		'icon'        => 'fa fa-cogs',
		'image'       => '',
		'link'        => '',
		'variants'    => '',
		'el_class'    => '',
	), $atts );

	$primary_link = function_exists( 'vc_build_link' ) ? vc_build_link( $atts['link'] ) : array( 'url' => '', 'title' => '' );
	$primary_url  = ! empty( $primary_link['url'] ) ? $primary_link['url'] : '#';

	$variant_rows = array();
	if ( ! empty( $atts['variants'] ) && function_exists( 'vc_param_group_parse_atts' ) ) {
		$variant_rows = vc_param_group_parse_atts( $atts['variants'] );
	}

	ob_start();
	?>
	<div class="powercon-flip-card <?php echo esc_attr( $atts['el_class'] ); ?>">
		<div class="powercon-flip-card-inner">
			<div class="powercon-flip-face powercon-flip-front">
				<div class="powercon-flip-image">
				<?php if ( $atts['image'] ) :
					$img_url = wp_get_attachment_image_url( $atts['image'], 'full' );
					if ( $img_url ) : ?>
						<img src="<?php echo esc_url( $img_url ); ?>" alt="<?php echo esc_attr( $atts['title'] ); ?>">
					<?php else : ?>
						<i class="<?php echo esc_attr( $atts['icon'] ); ?>"></i>
					<?php endif;
				else : ?>
					<i class="<?php echo esc_attr( $atts['icon'] ); ?>"></i>
				<?php endif; ?>
			</div>
				<div class="powercon-flip-body">
					<h4><?php echo esc_html( $atts['title'] ); ?></h4>
					<p><?php echo esc_html( $atts['description'] ); ?></p>
				</div>
				<a href="<?php echo esc_url( $primary_url ); ?>" class="powercon-flip-card-link" aria-label="<?php echo esc_attr( $atts['title'] ); ?>">&nbsp;</a>
			</div>
			<div class="powercon-flip-face powercon-flip-back">
				<strong><?php esc_html_e( 'Variants', 'induscity-child' ); ?></strong>
				<ul class="powercon-flip-variants">
					<?php if ( $variant_rows ) : ?>
						<?php foreach ( $variant_rows as $row ) :
							$row_link = function_exists( 'vc_build_link' ) ? vc_build_link( $row['url'] ?? '' ) : array( 'url' => '' );
							if ( empty( $row_link['url'] ) || empty( $row['label'] ) ) {
								continue;
							}
							?>
							<li><a href="<?php echo esc_url( $row_link['url'] ); ?>"><?php echo esc_html( $row['label'] ); ?></a></li>
						<?php endforeach; ?>
					<?php else : ?>
						<li><a href="<?php echo esc_url( $primary_url ); ?>"><?php echo esc_html( $atts['title'] ); ?></a></li>
					<?php endif; ?>
				</ul>
			</div>
		</div>
	</div>
	<?php
	return ob_get_clean();
}
