<?php
error_reporting(0);
ini_set('display_errors', 0);

$_SERVER['HTTP_HOST'] = 'localhost';
$_SERVER['REQUEST_URI'] = '/induscity/';
$_SERVER['SERVER_NAME'] = 'localhost';

require_once dirname(__FILE__) . '/wp-load.php';

// Generate metadata for attachment 3960
require_once ABSPATH . 'wp-admin/includes/image.php';

$attach_id = 3960;
$upload_dir = wp_upload_dir();
$target = $upload_dir['path'] . '/page-header-bg.png';
$file_url = $upload_dir['url'] . '/page-header-bg.png';

if (file_exists($target)) {
    $meta = wp_generate_attachment_metadata($attach_id, $target);
    wp_update_attachment_metadata($attach_id, $meta);
    echo "Metadata saved for attachment $attach_id\n";
} else {
    echo "File not found: $target\n";
}

// Update slide 1 and 3
foreach (array(1, 3) as $slide_id) {
    $row = $wpdb->get_row($wpdb->prepare("SELECT params FROM wp_revslider_slides WHERE id = %d", $slide_id));
    if (!$row) { echo "Slide $slide_id not found\n"; continue; }

    $params = json_decode($row->params, true);
    $old = isset($params['bg']['image']) ? $params['bg']['image'] : 'none';
    $params['bg']['image'] = $file_url;

    $wpdb->update('wp_revslider_slides', array('params' => wp_slash(json_encode($params))), array('id' => $slide_id), array('%s'), array('%d'));
    echo "Slide $slide_id (v6): $old => $file_url\n";

    $r7 = $wpdb->get_row($wpdb->prepare("SELECT params FROM wp_revslider_slides7 WHERE id = %d", $slide_id));
    if ($r7) {
        $p7 = json_decode($r7->params, true);
        if ($p7) {
            $p7['bg']['image'] = $file_url;
            $wpdb->update('wp_revslider_slides7', array('params' => wp_slash(json_encode($p7))), array('id' => $slide_id), array('%s'), array('%d'));
            echo "Slide $slide_id (v7): also updated\n";
        }
    }
}

$wpdb->query("DELETE FROM {$wpdb->options} WHERE option_name LIKE '%_transient_revslider%' OR option_name LIKE '%_transient_timeout_revslider%'");
echo "Cache cleared\nDONE";
