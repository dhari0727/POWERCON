<?php
error_reporting(0);
ini_set('display_errors', 0);

$_SERVER['HTTP_HOST'] = 'localhost';
$_SERVER['REQUEST_URI'] = '/induscity/';
$_SERVER['SERVER_NAME'] = 'localhost';

require_once dirname(__FILE__) . '/wp-load.php';

$file_url = 'http://localhost/induscity/wp-content/uploads/2026/08/page-header-bg.png';

// 1. Revert slider_id=1 (Slider 2) slides 1 and 3 back to originals
$reverts = array(
    1 => 'http://localhost/induscity/wp-content/uploads/2026/08/isis-franca-hsPFuudRg5I-unsplash.jpg',
    3 => 'http://localhost/induscity/wp-content/uploads/2026/08/pexels-alex-tepetidis-3531434-5279346.jpg',
);

foreach ($reverts as $slide_id => $orig_url) {
    $raw = $wpdb->get_var($wpdb->prepare("SELECT params FROM wp_revslider_slides WHERE id = %d", $slide_id));
    $raw = str_replace('\\\\/', '\\/', $raw);
    $raw = str_replace('\\"', '"', $raw);
    $params = json_decode($raw, true) ?: json_decode(stripslashes($raw), true);
    
    if ($params) {
        $params['bg']['image'] = $orig_url;
        $wpdb->query($wpdb->prepare("UPDATE wp_revslider_slides SET params = %s WHERE id = %d", json_encode($params), $slide_id));
        
        // v7
        $raw7 = $wpdb->get_var($wpdb->prepare("SELECT params FROM wp_revslider_slides7 WHERE id = %d", $slide_id));
        if ($raw7) {
            $raw7 = str_replace('\\\\/', '\\/', $raw7);
            $raw7 = str_replace('\\"', '"', $raw7);
            $params7 = json_decode($raw7, true) ?: json_decode(stripslashes($raw7), true);
            if ($params7) {
                $params7['bg']['image'] = $orig_url;
                $wpdb->query($wpdb->prepare("UPDATE wp_revslider_slides7 SET params = %s WHERE id = %d", json_encode($params7), $slide_id));
            }
        }
        echo "Reverted slide $slide_id to $orig_url\n";
    }
}

// 2. Update slider_id=2 (Slider 3) - slides 4 (order=1) and 6 (order=3)
$targets = array(4, 6);
foreach ($targets as $slide_id) {
    $raw = $wpdb->get_var($wpdb->prepare("SELECT params FROM wp_revslider_slides WHERE id = %d", $slide_id));
    $raw = str_replace('\\\\/', '\\/', $raw);
    $raw = str_replace('\\"', '"', $raw);
    $params = json_decode($raw, true) ?: json_decode(stripslashes($raw), true);
    
    if ($params) {
        $old = isset($params['bg']['image']) ? $params['bg']['image'] : 'none';
        $params['bg']['image'] = $file_url;
        $wpdb->query($wpdb->prepare("UPDATE wp_revslider_slides SET params = %s WHERE id = %d", json_encode($params), $slide_id));
        
        // v7
        $raw7 = $wpdb->get_var($wpdb->prepare("SELECT params FROM wp_revslider_slides7 WHERE id = %d", $slide_id));
        if ($raw7) {
            $raw7 = str_replace('\\\\/', '\\/', $raw7);
            $raw7 = str_replace('\\"', '"', $raw7);
            $params7 = json_decode($raw7, true) ?: json_decode(stripslashes($raw7), true);
            if ($params7) {
                $params7['bg']['image'] = $file_url;
                $wpdb->query($wpdb->prepare("UPDATE wp_revslider_slides7 SET params = %s WHERE id = %d", json_encode($params7), $slide_id));
            }
        }
        echo "Slide $slide_id (slider_id=2): $old => $file_url\n";
    }
}

$wpdb->query("DELETE FROM {$wpdb->options} WHERE option_name LIKE '%revslider%'");
echo "Cache cleared\n";

// Final state
echo "\n=== Slider 2 (id=1) ===\n";
foreach ($wpdb->get_results("SELECT id, params FROM wp_revslider_slides WHERE slider_id = 1 ORDER BY slide_order") as $s) {
    $p = json_decode($s->params, true);
    echo "Slide {$s->id}: " . ($p && isset($p['bg']['image']) ? $p['bg']['image'] : 'DECODE_FAIL') . "\n";
}

echo "\n=== Slider 3 (id=2) ===\n";
foreach ($wpdb->get_results("SELECT id, params FROM wp_revslider_slides WHERE slider_id = 2 ORDER BY slide_order") as $s) {
    $p = json_decode($s->params, true);
    echo "Slide {$s->id}: " . ($p && isset($p['bg']['image']) ? $p['bg']['image'] : 'DECODE_FAIL') . "\n";
}
