<?php
require_once 'wp-load.php';

$lines = [];

// 1. Manually upload the file to media library
$file_path = 'C:\Users\HP\Downloads\Untitled design.png';
if (!file_exists($file_path)) {
    echo "File not found: $file_path";
    exit(1);
}

$upload_dir = wp_upload_dir();
$filename = 'page-header-bg-' . time() . '.png';
$target = $upload_dir['path'] . '/' . $filename;

if (!copy($file_path, $target)) {
    echo "Failed to copy file to uploads dir";
    exit(1);
}

$file_url = $upload_dir['url'] . '/' . $filename;
$lines[] = "File copied to: $target";
$lines[] = "File URL: $file_url";

// Create attachment post
$attach_data = array(
    'post_title'     => 'Page Header Background',
    'post_mime_type' => 'image/png',
    'post_status'    => 'inherit',
    'post_content'   => '',
);
$attach_id = wp_insert_attachment($attach_data, $target);
$lines[] = "Attachment ID: $attach_id";

// Generate attachment metadata
$attach_metadata = wp_generate_attachment_metadata($attach_id, $target);
wp_update_attachment_metadata($attach_id, $attach_metadata);
$lines[] = "Attachment metadata saved";

// 2. Replace image in slide 1 (id=1) and slide 3 (id=3) of slider 2 (slider_id=1)
$slide_ids = array(1, 3);
$new_image_url = $file_url;

foreach ($slide_ids as $slide_id) {
    // v6 table (primary - what front-end renders)
    $row = $wpdb->get_row($wpdb->prepare("SELECT params FROM wp_revslider_slides WHERE id = %d", $slide_id));
    if (!$row) {
        $lines[] = "Slide $slide_id: NOT FOUND in v6 table";
        continue;
    }

    $params = json_decode($row->params, true);
    if (!$params) {
        $lines[] = "Slide $slide_id: failed to decode params JSON";
        continue;
    }

    $old_image = isset($params['bg']['image']) ? $params['bg']['image'] : 'none';
    $lines[] = "Slide $slide_id (v6): old image = $old_image";

    $params['bg']['image'] = $new_image_url;
    $new_params_json = wp_slash(json_encode($params));

    // Update v6 table directly viawpdb
    $result = $wpdb->update(
        'wp_revslider_slides',
        array('params' => $new_params_json),
        array('id' => $slide_id),
        array('%s'),
        array('%d')
    );
    $lines[] = "Slide $slide_id (v6): updated OK (rows affected: $result)";

    // Update v7 table if exists
    $row7 = $wpdb->get_row($wpdb->prepare("SELECT params FROM wp_revslider_slides7 WHERE id = %d", $slide_id));
    if ($row7) {
        $params7 = json_decode($row7->params, true);
        if ($params7) {
            $params7['bg']['image'] = $new_image_url;
            $result7 = $wpdb->update(
                'wp_revslider_slides7',
                array('params' => wp_slash(json_encode($params7))),
                array('id' => $slide_id),
                array('%s'),
                array('%d')
            );
            $lines[] = "Slide $slide_id (v7): updated OK (rows affected: $result7)";
        }
    }
}

// 3. Clear revslider cache/transients
$wpdb->query("DELETE FROM {$wpdb->options} WHERE option_name LIKE '%_transient_revslider%' OR option_name LIKE '%_transient_timeout_revslider%'");
$lines[] = "Cleared revslider transients";

file_put_contents('C:/xampp/htdocs/induscity/slider_update.txt', implode("\n", $lines));
echo "Done - check slider_update.txt";
