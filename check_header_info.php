<?php
require_once 'wp-load.php';

$lines = [];

// Check theme mods
$theme_name = wp_get_theme()->get('Template');
$mod_name = 'theme_mods_' . $theme_name;
$mods = get_option($mod_name, []);
$lines[] = "Theme: $theme_name, Mod key: $mod_name";
$lines[] = "Total mods: " . count($mods);
foreach ($mods as $k => $v) {
    $val = is_string($v) ? (strlen($v) > 100 ? substr($v, 0, 100) . '...' : $v) : var_export($v, true);
    $lines[] = "  $k = $val";
}

// Check what induscity_get_option returns for page header
if (function_exists('induscity_get_option')) {
    $lines[] = '';
    $lines[] = '=== induscity_get_option values ===';
    $keys = [
        'page_page_header', 'page_page_header_bg', 'page_page_header_els', 'page_page_header_parallax',
        'single_page_header', 'single_page_header_bg', 'single_page_header_els', 'single_page_header_parallax',
        'portfolio_page_header', 'portfolio_page_header_bg',
        'service_page_header', 'service_page_header_bg',
        'page_header_shop', 'page_header_shop_bg',
        'blog_page_header', 'blog_page_header_bg',
    ];
    foreach ($keys as $k) {
        $lines[] = "  $k = " . var_export(induscity_get_option($k), true);
    }
}

// Check available media library images
$lines[] = '';
$lines[] = '=== Media Library images ===';
$images = get_posts([
    'post_type' => 'attachment',
    'post_mime_type' => 'image',
    'numberposts' => 20,
    'post_status' => 'inherit',
    'orderby' => 'date',
    'order' => 'DESC',
]);
foreach ($images as $img) {
    $lines[] = "  ID={$img->ID} | {$img->post_title} | " . wp_get_attachment_url($img->ID);
}

file_put_contents('C:/xampp/htdocs/induscity/header_info.txt', implode("\n", $lines));
echo "Done";
