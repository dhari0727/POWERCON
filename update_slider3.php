<?php
// Minimal WP load - just DB connection
define('ABSPATH', dirname(__FILE__) . '/');
define('WPINC', 'wp-includes');

// Load only what we need
require_once ABSPATH . 'wp-config.php';
require_once ABSPATH . WPINC . '/formatting.php';
require_once ABSPATH . WPINC . '/plugin.php';
require_once ABSPATH . WPINC . '/l10n.php';

// Check WP error tracking
error_reporting(E_ALL);
ini_set('display_errors', 1);

echo "Step 1: WP loaded OK\n";

// 1. Copy file to uploads
$file_path = 'C:/Users/HP/Downloads/Untitled design.png';
if (!file_exists($file_path)) {
    die("File not found: $file_path\n");
}

echo "Step 2: File exists\n";

$upload_dir = wp_upload_dir();
$filename = 'page-header-bg-' . time() . '.png';
$target = $upload_dir['path'] . '/' . $filename;

if (!copy($file_path, $target)) {
    die("Failed to copy file\n");
}

$file_url = $upload_dir['url'] . '/' . $filename;
echo "Step 3: File uploaded to $file_url\n";

// Create attachment post
$attach_id = wp_insert_attachment(array(
    'post_title'     => 'Page Header Background',
    'post_mime_type' => 'image/png',
    'post_status'    => 'inherit',
), $target);

echo "Step 4: Attachment ID = $attach_id\n";

$attach_metadata = wp_generate_attachment_metadata($attach_id, $target);
wp_update_attachment_metadata($attach_id, $attach_metadata);
echo "Step 5: Metadata saved\n";

// 2. Update slider slides
$slide_ids = array(1, 3);

foreach ($slide_ids as $slide_id) {
    $row = $wpdb->get_row($wpdb->prepare("SELECT params FROM wp_revslider_slides WHERE id = %d", $slide_id));
    if (!$row) {
        echo "Slide $slide_id: NOT FOUND\n";
        continue;
    }

    $params = json_decode($row->params, true);
    if (!$params) {
        echo "Slide $slide_id: JSON decode failed\n";
        continue;
    }

    $old_image = isset($params['bg']['image']) ? $params['bg']['image'] : 'none';
    $params['bg']['image'] = $file_url;
    $new_params_json = wp_slash(json_encode($params));

    $result = $wpdb->update(
        'wp_revslider_slides',
        array('params' => $new_params_json),
        array('id' => $slide_id),
        array('%s'),
        array('%d')
    );
    echo "Slide $slide_id: old=$old_image => updated (rows: $result)\n";

    // v7 table
    $row7 = $wpdb->get_row($wpdb->prepare("SELECT params FROM wp_revslider_slides7 WHERE id = %d", $slide_id));
    if ($row7) {
        $params7 = json_decode($row7->params, true);
        if ($params7) {
            $params7['bg']['image'] = $file_url;
            $wpdb->update(
                'wp_revslider_slides7',
                array('params' => wp_slash(json_encode($params7))),
                array('id' => $slide_id),
                array('%s'),
                array('%d')
            );
            echo "Slide $slide_id: v7 also updated\n";
        }
    }
}

// Clear transients
$wpdb->query("DELETE FROM {$wpdb->options} WHERE option_name LIKE '%_transient_revslider%' OR option_name LIKE '%_transient_timeout_revslider%'");
echo "Step 6: Transients cleared\n";

echo "DONE";
