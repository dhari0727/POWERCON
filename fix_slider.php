<?php
error_reporting(0);
ini_set('display_errors', 0);

$_SERVER['HTTP_HOST'] = 'localhost';
$_SERVER['REQUEST_URI'] = '/induscity/';
$_SERVER['SERVER_NAME'] = 'localhost';

require_once dirname(__FILE__) . '/wp-load.php';

$file_url = 'http://localhost/induscity/wp-content/uploads/2026/08/page-header-bg.png';

foreach (array(1, 3) as $slide_id) {
    // Read raw from DB
    $raw = $wpdb->get_var($wpdb->prepare("SELECT params FROM wp_revslider_slides WHERE id = %d", $slide_id));
    
    // The raw string has double-escaped backslashes. Fix that first.
    $raw = str_replace('\\\\/', '\\/', $raw);
    $raw = str_replace('\\"', '"', $raw);
    
    // Now try to decode
    $params = json_decode($raw, true);
    if (!$params) {
        // Try stripslashes
        $params = json_decode(stripslashes($raw), true);
    }
    
    if (!$params) {
        echo "Slide $slide_id: STILL can't decode, raw starts: " . substr($raw, 0, 100) . "\n";
        continue;
    }
    
    $old = isset($params['bg']['image']) ? $params['bg']['image'] : 'none';
    $params['bg']['image'] = $file_url;
    
    // json_encode produces proper JSON with \/ for slashes - that's correct
    $new_json = json_encode($params);
    
    // Store directly - $wpdb->prepare with %s handles SQL escaping
    $result = $wpdb->query($wpdb->prepare(
        "UPDATE wp_revslider_slides SET params = %s WHERE id = %d",
        $new_json,
        $slide_id
    ));
    
    echo "Slide $slide_id: old=$old => new=$file_url (result=$result)\n";
    
    // Verify what was stored
    $check = $wpdb->get_var($wpdb->prepare("SELECT params FROM wp_revslider_slides WHERE id = %d", $slide_id));
    $check_params = json_decode($check, true);
    $check_bg = isset($check_params['bg']['image']) ? $check_params['bg']['image'] : 'PARSE_FAIL';
    echo "  Verify: bg.image = $check_bg\n";
}

// Now do v7 table
foreach (array(1, 3) as $slide_id) {
    $raw = $wpdb->get_var($wpdb->prepare("SELECT params FROM wp_revslider_slides7 WHERE id = %d", $slide_id));
    if (!$raw) { echo "v7 slide $slide_id: not found\n"; continue; }
    
    $raw = str_replace('\\\\/', '\\/', $raw);
    $raw = str_replace('\\"', '"', $raw);
    
    $params = json_decode($raw, true);
    if (!$params) {
        $params = json_decode(stripslashes($raw), true);
    }
    
    if (!$params) {
        echo "v7 Slide $slide_id: can't decode\n";
        continue;
    }
    
    $old = isset($params['bg']['image']) ? $params['bg']['image'] : 'none';
    $params['bg']['image'] = $file_url;
    $new_json = json_encode($params);
    
    $result = $wpdb->query($wpdb->prepare(
        "UPDATE wp_revslider_slides7 SET params = %s WHERE id = %d",
        $new_json,
        $slide_id
    ));
    echo "v7 Slide $slide_id: old=$old => updated (result=$result)\n";
}

// Clear all revslider transients
$wpdb->query("DELETE FROM {$wpdb->options} WHERE option_name LIKE '%revslider%'");
echo "Cache cleared\n";

// Final verification
echo "\n=== FINAL STATE ===\n";
$slides = $wpdb->get_results("SELECT id, params FROM wp_revslider_slides WHERE slider_id = 1 ORDER BY slide_order");
foreach ($slides as $s) {
    $p = json_decode($s->params, true);
    $bg = ($p && isset($p['bg']['image'])) ? $p['bg']['image'] : 'DECODE_FAIL';
    echo "Slide {$s->id}: $bg\n";
}

echo "\nDONE";
