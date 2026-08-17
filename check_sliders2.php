<?php
require_once 'wp-load.php';

$lines = [];

// Get raw params and layers for all slides in slider 1 and 2
$slides = $wpdb->get_results("SELECT id, slider_id, slide_order, layers, params FROM wp_revslider_slides WHERE slider_id IN (1,2) ORDER BY slider_id, slide_order");

foreach ($slides as $s) {
    $lines[] = "=== Slide ID={$s->id} | slider_id={$s->slider_id} | order={$s->slide_order} ===";
    $lines[] = "PARAMS (raw):";
    $lines[] = $s->params;
    $lines[] = '';
    $lines[] = "LAYERS (raw, first 2000 chars):";
    $lines[] = substr($s->layers, 0, 2000);
    $lines[] = '';
    $lines[] = str_repeat('-', 60);
}

// Also check the v7 tables
$lines[] = '';
$lines[] = '=== wp_revslider_slides7 ===';
$slides7 = $wpdb->get_results("SELECT id, slider_id, slide_order, layers, params FROM wp_revslider_slides7 WHERE slider_id IN (1,2) ORDER BY slider_id, slide_order");
foreach ($slides7 as $s) {
    $params = json_decode($s->params, true);
    $bg = isset($params['image']) ? $params['image'] : 'N/A';
    $lines[] = "  Slide ID={$s->id} | slider_id={$s->slider_id} | order={$s->slide_order} | bg_image={$bg}";
}

// Also check sliders7
$lines[] = '';
$lines[] = '=== wp_revslider_sliders7 ===';
$sliders7 = $wpdb->get_results("SELECT id, title, alias FROM wp_revslider_sliders7 ORDER BY id");
foreach ($sliders7 as $sl) {
    $lines[] = "  Slider ID={$sl->id} | title={$sl->title} | alias={$sl->alias}";
}

file_put_contents('C:/xampp/htdocs/induscity/slider_info2.txt', implode("\n", $lines));
echo "Done";
