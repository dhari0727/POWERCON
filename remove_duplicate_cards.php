<?php
error_reporting(0);
ini_set('display_errors', 0);

$_SERVER['HTTP_HOST'] = 'localhost';
$_SERVER['REQUEST_URI'] = '/induscity/';
$_SERVER['SERVER_NAME'] = 'localhost';

require_once dirname(__FILE__) . '/wp-load.php';

$content = $wpdb->get_var("SELECT post_content FROM wp_posts WHERE ID = 29");

// Find all powercon_flip_card shortcodes
preg_match_all('/\[powercon_flip_card\s+title="([^"]+)"/', $content, $matches);
echo "Current flip cards:\n";
foreach ($matches[1] as $i => $title) {
    echo "  " . ($i+1) . ". $title\n";
}

// Remove the duplicate Parallel Shaft Gearbox PF05 card
// Find and remove the entire [powercon_flip_card title="Parallel Shaft Gearbox PF05"...][powercon_flip_card]
$content = preg_replace('/\[powercon_flip_card title="Parallel Shaft Gearbox PF05"[^\]]*\]\[\/powercon_flip_card\]/', '', $content);

// Remove the duplicate Heli Bevel Gearbox PK08 card
$content = preg_replace('/\[powercon_flip_card title="Heli Bevel Gearbox PK08"[^\]]*\]\[\/powercon_flip_card\]/', '', $content);

// Verify
preg_match_all('/\[powercon_flip_card\s+title="([^"]+)"/', $content, $matches2);
echo "\nAfter removal:\n";
foreach ($matches2[1] as $i => $title) {
    echo "  " . ($i+1) . ". $title\n";
}

// Update via direct DB to avoid KSES
$wpdb->update('wp_posts', array('post_content' => $content), array('ID' => 29), array('%s'), array('%d'));
echo "\nUpdated page ID 29\n";
