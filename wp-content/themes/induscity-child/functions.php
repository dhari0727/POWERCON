<?php
add_action( 'wp_enqueue_scripts', 'induscity_child_enqueue_scripts', 60 );

function induscity_child_enqueue_scripts() {
    wp_enqueue_style( 'induscity-child-style', get_stylesheet_uri() );

    $powercon_css_path = get_stylesheet_directory() . '/css/powercon.css';
    $powercon_css_ver  = file_exists( $powercon_css_path ) ? filemtime( $powercon_css_path ) : '4.3';
    wp_enqueue_style( 'powercon-style', get_stylesheet_directory_uri() . '/css/powercon.css', array( 'induscity-child-style' ), $powercon_css_ver );

    $powercon_js_path = get_stylesheet_directory() . '/js/powercon.js';
    $powercon_js_ver  = file_exists( $powercon_js_path ) ? filemtime( $powercon_js_path ) : '4.3';
    wp_enqueue_script( 'powercon-script', get_stylesheet_directory_uri() . '/js/powercon.js', array(), $powercon_js_ver, true );
}

require_once get_stylesheet_directory() . '/inc/meta-boxes.php';
require_once get_stylesheet_directory() . '/inc/woocommerce-catalog-mode.php';
require_once get_stylesheet_directory() . '/inc/product-sections.php';
require_once get_stylesheet_directory() . '/inc/product-hero.php';
require_once get_stylesheet_directory() . '/inc/product-catalog.php';
require_once get_stylesheet_directory() . '/inc/flip-card-shortcodes.php';
require_once get_stylesheet_directory() . '/inc/history-timeline-shortcodes.php';
