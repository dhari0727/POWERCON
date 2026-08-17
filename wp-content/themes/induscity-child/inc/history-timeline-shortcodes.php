<?php
// Custom WPBakery shortcodes so the "Our History" timeline is fully
// editable from wp-admin (add/remove/reorder milestones, edit year/text)
// instead of being hardcoded HTML. No native WPBakery/theme shortcode
// covers a year-marker timeline.

add_action( 'vc_before_init', 'powercon_map_history_shortcodes' );
function powercon_map_history_shortcodes() {
	if ( ! function_exists( 'vc_map' ) ) {
		return;
	}

	vc_map( array(
		'name'            => __( 'History Timeline', 'induscity-child' ),
		'base'            => 'powercon_history_timeline',
		'category'        => __( 'Induscity', 'induscity' ),
		'as_parent'       => array( 'only' => 'powercon_history_item' ),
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
		'name'            => __( 'History Milestone', 'induscity-child' ),
		'base'            => 'powercon_history_item',
		'category'        => __( 'Induscity', 'induscity' ),
		'as_child'        => array( 'only' => 'powercon_history_timeline' ),
		'content_element' => true,
		'params'          => array(
			array(
				'type'       => 'textfield',
				'heading'    => __( 'Year', 'induscity-child' ),
				'param_name' => 'year',
				'value'      => '',
			),
			array(
				'type'       => 'textarea_html',
				'heading'    => __( 'Description', 'induscity-child' ),
				'param_name' => 'content',
				'value'      => '',
			),
		),
	) );
}

add_shortcode( 'powercon_history_timeline', 'powercon_history_timeline_shortcode' );
function powercon_history_timeline_shortcode( $atts, $content = '' ) {
	$atts = shortcode_atts( array( 'el_class' => '' ), $atts );
	return sprintf(
		'<div class="powercon-history %s">%s</div>',
		esc_attr( $atts['el_class'] ),
		do_shortcode( $content )
	);
}

add_shortcode( 'powercon_history_item', 'powercon_history_item_shortcode' );
function powercon_history_item_shortcode( $atts, $content = '' ) {
	$atts = shortcode_atts( array( 'year' => '' ), $atts );

	ob_start();
	?>
	<div class="powercon-history-item">
		<?php if ( $atts['year'] ) : ?>
			<span class="powercon-history-year"><?php echo esc_html( $atts['year'] ); ?></span>
		<?php endif; ?>
		<?php echo wp_kses_post( wpautop( $content ) ); ?>
	</div>
	<?php
	return ob_get_clean();
}
