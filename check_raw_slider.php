<?php
error_reporting(0);
ini_set('display_errors', 0);

$_SERVER['HTTP_HOST'] = 'localhost';
$_SERVER['REQUEST_URI'] = '/induscity/';
$_SERVER['SERVER_NAME'] = 'localhost';

require_once dirname(__FILE__) . '/wp-load.php';

$lines = [];

// Read raw params to understand exact format
$slides = $wpdb->get_results("SELECT id, slider_id, slide_order, params FROM wp_revslider_slides WHERE slider_id = 1 ORDER BY slide_order");
foreach ($slides as $s) {
    $lines[] = "=== Slide {$s->id} (order={$s->slide_order}) ===";
    // Show the first 300 chars of raw params
    $lines[] = "RAW params (first 300): " . substr($s->params, 0, 300);
    
    $params = json_decode($s->params, true);
    if ($params && isset($params['bg'])) {
        $lines[] = "bg type: " . (isset($params['bg']['type']) ? $params['bg']['type'] : 'N/A');
        $lines[] = "bg image: " . (isset($params['bg']['image']) ? $params['bg']['image'] : 'N/A');
    } else {
        $lines[] = "No bg found or JSON decode issue";
        $lines[] = "json_last_error: " . json_last_error_msg();
    }
    $lines[] = '';
}

file_put_contents('C:/xampp/htdocs/induscity/slider_raw.txt', implode("\n", $lines));
echo "Done";
