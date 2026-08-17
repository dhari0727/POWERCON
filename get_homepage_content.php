<?php
error_reporting(0);
ini_set('display_errors', 0);

$_SERVER['HTTP_HOST'] = 'localhost';
$_SERVER['REQUEST_URI'] = '/induscity/';
$_SERVER['SERVER_NAME'] = 'localhost';

require_once dirname(__FILE__) . '/wp-load.php';

$content = $wpdb->get_var("SELECT post_content FROM wp_posts WHERE ID = 29");
file_put_contents('C:/xampp/htdocs/induscity/homepage_shortcodes.txt', $content);
echo "Done - " . strlen($content) . " bytes";
