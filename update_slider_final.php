<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);

$_SERVER['HTTP_HOST'] = 'localhost';
$_SERVER['REQUEST_URI'] = '/induscity/';
$_SERVER['SERVER_NAME'] = 'localhost';

require_once dirname(__FILE__) . '/wp-load.php';

echo "WP loaded\n";

$file_path = 'C:/Users/HP/Downloads/Untitled design.png';
if (!file_exists($file_path)) {
    die("File not found\n");
}

$upload_dir = wp_upload_dir();
$filename = 'page-header-bg.png';
$target = $upload_dir['path'] . '/' . $filename;

if (!copy($file_path, $target)) {
    die("Copy failed\n");
}

$file_url = $upload_dir['url'] . '/' . $filename;
echo "File URL: $file_url\n";

// Check if attachment already exists for this file
$existing = $wpdb->get_var($wpdb->prepare(
    "SELECT ID FROM {$wpdb->posts} WHERE guid = %s AND post_type = 'attachment' LIMIT 1",
    $file_url
));

if ($existing) {
    $attach_id = $existing;
    echo "Using existing attachment: $attach_id\n";
} else {
    $attach_id = wp_insert_attachment(array(
        'post_title'     => 'Page Header Background',
        'post_mime_type' => 'image/png',
        'post_status'    => 'inherit',
    ), $target);
    echo "New attachment: $attach_id\n";
    
    require_once ABSPATH . 'wp-admin/includes/image.php';
    $meta = wp_generate_attachment_metadata($attach_id, $target);
    wp_update_attachment_metadata($attach_id, $meta);
    echo "Metadata saved\n";
}

// Update slide 1 and 3 (slider_id=1 = "Slider 2")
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

// Clear cache
$wpdb->query("DELETE FROM {$wpdb->options} WHERE option_name LIKE '%_transient_revslider%' OR option_name LIKE '%_transient_timeout_revslider%'");
echo "Cache cleared\nDONE";
