<?php
error_reporting(0);
ini_set('display_errors', 0);

$_SERVER['HTTP_HOST'] = 'localhost';
$_SERVER['REQUEST_URI'] = '/induscity/';
$_SERVER['SERVER_NAME'] = 'localhost';

require_once dirname(__FILE__) . '/wp-load.php';

// Verify current state of slides
$lines = [];

$slides = $wpdb->get_results("SELECT id, slider_id, slide_order, params FROM wp_revslider_slides WHERE slider_id = 1 ORDER BY slide_order");
foreach ($slides as $s) {
    $params = json_decode($s->params, true);
    $bg = isset($params['bg']['image']) ? $params['bg']['image'] : 'none';
    $lines[] = "v6 Slide ID={$s->id} | order={$s->slide_order} | bg_image={$bg}";
}

$lines[] = '';

$slides7 = $wpdb->get_results("SELECT id, slider_id, slide_order, params FROM wp_revslider_slides7 WHERE slider_id = 1 ORDER BY slide_order");
foreach ($slides7 as $s) {
    $params = json_decode($s->params, true);
    $bg = isset($params['bg']['image']) ? $params['bg']['image'] : 'none';
    $lines[] = "v7 Slide ID={$s->id} | order={$s->slide_order} | bg_image={$bg}";
}

// Check if there's any caching plugin active
$lines[] = '';
$lines[] = '=== Active plugins ===';
$active = get_option('active_plugins', array());
foreach ($active as $p) {
    $lines[] = '  ' . $p;
}

// Check if revolution slider has its own caching
$lines[] = '';
$lines[] = '=== Revslider options ===';
$rsliders = $wpdb->get_row("SELECT params FROM wp_revslider_sliders WHERE id = 1");
if ($rsliders) {
    $lines[] = 'Slider 1 params: ' . substr($rsliders->params, 0, 500);
}

file_put_contents('C:/xampp/htdocs/induscity/slider_verify.txt', implode("\n", $lines));
echo "Done";
