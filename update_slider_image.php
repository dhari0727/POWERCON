<?php
require_once 'wp-load.php';

// 1. Sideload the image into WordPress media library
$file_path = 'C:\Users\HP\Downloads\Untitled design.png';
if (!file_exists($file_path)) {
    echo "File not found: $file_path";
    exit(1);
}

$filetype = wp_check_filetype(basename($file_path), null);
$upload_dir = wp_upload_dir();

$attach_id = media_sideload_image($file_path, 0, 'Page Header Background', 'id');

if (is_wp_error($attach_id)) {
    echo "Error uploading: " . $attach_id->get_error_message();
    exit(1);
}

$new_image_url = wp_get_attachment_url($attach_id);
$lines = [];
$lines[] = "Uploaded image ID: $attach_id";
$lines[] = "New image URL: $new_image_url";

// 2. Replace image in slide 1 (id=1) and slide 3 (id=3) of slider 2 (slider_id=1)
$slide_ids = [1, 3];

foreach ($slide_ids as $slide_id) {
    $row = $wpdb->get_row($wpdb->prepare("SELECT params FROM wp_revslider_slides WHERE id = %d", $slide_id));
    if (!$row) {
        $lines[] = "Slide $slide_id not found!";
        continue;
    }

    $params = json_decode($row->params, true);
    if (!$params) {
        $lines[] = "Slide $slide_id: failed to decode params JSON";
        continue;
    }

    $old_image = isset($params['bg']['image']) ? $params['bg']['image'] : 'none';
    $params['bg']['image'] = $new_image_url;

    $new_params_json = wp_slash(json_encode($params));

    $result = $wpdb->update(
        'wp_revslider_slides',
        ['params' => $new_params_json],
        ['id' => $slide_id],
        ['%s'],
        ['%d']
    );

    $lines[] = "Slide $slide_id: old=$old_image => new OK (update result: " . var_export($result, true) . ")";

    // Also update v7 table if it has the same row
    $result7 = $wpdb->update(
        'wp_revslider_slides7',
        ['params' => $new_params_json],
        ['id' => $slide_id],
        ['%s'],
        ['%d']
    );
    $lines[] = "  v7 table update: " . var_export($result7, true);
}

// Clear Revolution Slider transients/cache
$wpdb->query("DELETE FROM {$wpdb->options} WHERE option_name LIKE '%revslider%'");
$lines[] = "Cleared revslider transients";

file_put_contents('C:/xampp/htdocs/induscity/slider_update.txt', implode("\n", $lines));
echo "Done";
