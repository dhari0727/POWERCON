<?php
require_once 'wp-load.php';

$lines = [];

// Check Revolution Slider slides
$lines[] = '=== wp_revslider_slides (v6) ===';
$slides = $wpdb->get_results("SELECT id, slider_id, slide_order, layers, params FROM wp_revslider_slides ORDER BY slider_id, slide_order");
foreach ($slides as $s) {
    $params = json_decode($s->params, true);
    $bg_image = isset($params['image']) ? $params['image'] : 'none';
    $bg_color = isset($params['color']) ? $params['color'] : 'none';
    $lines[] = "  Slide ID={$s->id} | slider_id={$s->slider_id} | order={$s->slide_order} | image={$bg_image} | color={$bg_color}";
    
    // Check layers for image references
    $layers = json_decode($s->layers, true);
    if (is_array($layers)) {
        foreach ($layers as $i => $layer) {
            if (isset($layer['media']) && is_array($layer['media'])) {
                foreach ($layer['media'] as $mk => $mv) {
                    if (stripos($mk, 'image') !== false || stripos($mk, 'src') !== false || stripos($mk, 'bg') !== false) {
                        $lines[] = "    Layer[{$i}] media {$mk} = {$mv}";
                    }
                }
            }
            if (isset($layer['style']) && is_array($layer['style'])) {
                foreach ($layer['style'] as $sk => $sv) {
                    if (stripos($sv, 'url(') !== false || stripos($sk, 'image') !== false || stripos($sk, 'bg') !== false) {
                        $lines[] = "    Layer[{$i}] style {$sk} = {$sv}";
                    }
                }
            }
        }
    }
}

$lines[] = '';
$lines[] = '=== wp_revslider_sliders (all) ===';
$sliders = $wpdb->get_results("SELECT id, title, alias, params FROM wp_revslider_sliders ORDER BY id");
foreach ($sliders as $sl) {
    $lines[] = "  Slider ID={$sl->id} | title={$sl->title} | alias={$sl->alias}";
}

// Check static slides too
$lines[] = '';
$lines[] = '=== wp_revslider_static_slides ===';
$static = $wpdb->get_results("SELECT * FROM wp_revslider_static_slides ORDER BY slider_id, slide_order");
foreach ($static as $st) {
    $lines[] = "  Static ID={$st->id} | slider_id={$st->slider_id} | order={$st->slide_order}";
}

file_put_contents('C:/xampp/htdocs/induscity/slider_info.txt', implode("\n", $lines));
echo "Done";
