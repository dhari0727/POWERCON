<?php
error_reporting(0);
ini_set('display_errors', 0);

$_SERVER['HTTP_HOST'] = 'localhost';
$_SERVER['REQUEST_URI'] = '/induscity/';
$_SERVER['SERVER_NAME'] = 'localhost';

require_once dirname(__FILE__) . '/wp-load.php';

$content = $wpdb->get_var("SELECT post_content FROM wp_posts WHERE ID = 29");

// Map card titles to image IDs
$image_map = array(
	'Worm Gear Reducer'              => 3961,
	'Inline Helical Gearbox'         => 3962,
	'Parallel Shaft Gearbox PF04'   => 3963,
	'Heli Bevel Gearbox PK07'       => 3964,
	'Crane Duty Gearbox'             => 3965,
	'Customized Helical Gearbox'     => 3966,
	'Extruder Gearbox'               => 3967,
);

foreach ($image_map as $title => $image_id) {
	// Add image="ID" attribute after the title attribute in the matching shortcode
	$pattern = '/(\[powercon_flip_card\s+title="' . preg_quote($title, '/') . '"[^]]*?)( link=)/';
	$replacement = '$1 image="' . $image_id . '"$2';
	$content = preg_replace($pattern, $replacement, $content);
}

// Verify
preg_match_all('/\[powercon_flip_card\s+title="([^"]+)"[^]]*image="(\d+)"/', $content, $matches);
echo "Cards with images:\n";
foreach ($matches[1] as $i => $title) {
	echo "  $title => image " . $matches[2][$i] . "\n";
}

$wpdb->update('wp_posts', array('post_content' => $content), array('ID' => 29), array('%s'), array('%d'));
echo "\nHomepage updated\n";
