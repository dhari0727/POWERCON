<?php
require_once 'wp-load.php';

$lines = [];

$pages = get_posts(array('post_type' => 'page', 'numberposts' => -1, 'post_status' => 'publish'));
$lines[] = 'Pages found: ' . count($pages);
foreach ($pages as $p) {
    $bg = get_post_meta($p->ID, 'page_bg', true);
    $custom = get_post_meta($p->ID, 'custom_layout', true);
    $hide = get_post_meta($p->ID, 'hide_page_header', true);
    $lines[] = 'ID=' . $p->ID . ' | ' . $p->post_title . ' | custom=' . var_export($custom, true) . ' | bg=' . var_export($bg, true) . ' | hide=' . var_export($hide, true);
}

$lines[] = '';
$lines[] = '=== Customizer page header bg mods ===';
$mods = get_theme_mods();
foreach ($mods as $k => $v) {
    if (stripos($k, 'page') !== false && stripos($k, 'header') !== false) {
        $lines[] = '  ' . $k . ' = ' . var_export($v, true);
    }
}

file_put_contents('C:/xampp/htdocs/induscity/page_list.txt', implode("\n", $lines));
echo 'Done';
