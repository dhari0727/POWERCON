<?php
error_reporting(0);
ini_set('display_errors', 0);

$_SERVER['HTTP_HOST'] = 'localhost';
$_SERVER['REQUEST_URI'] = '/induscity/';
$_SERVER['SERVER_NAME'] = 'localhost';

require_once dirname(__FILE__) . '/wp-load.php';

$images = array(
	'worm'        => 'C:/Users/HP/Downloads/products/Worm-Geaarboxes-thumbb.jpg',
	'helical'     => 'C:/Users/HP/Downloads/products/holical.png',
	'parallel'    => 'C:/Users/HP/Downloads/products/parallel.webp',
	'helibevel'   => 'C:/Users/HP/Downloads/products/heli_bevel.jpg',
	'crane'       => 'C:/Users/HP/Downloads/products/crane_duty.jpg',
	'customized'  => 'C:/Users/HP/Downloads/products/customized.webp',
	'extruder'    => 'C:/Users/HP/Downloads/products/extruder.jpg',
);

$upload_dir = wp_upload_dir();
$results = array();

foreach ($images as $key => $file_path) {
	if (!file_exists($file_path)) {
		$results[$key] = "FILE NOT FOUND: $file_path";
		continue;
	}

	$ext = pathinfo($file_path, PATHINFO_EXTENSION);
	$filename = 'product-' . $key . '-' . time() . '.' . $ext;
	$target = $upload_dir['path'] . '/' . $filename;

	if (!copy($file_path, $target)) {
		$results[$key] = "COPY FAILED";
		continue;
	}

	$file_url = $upload_dir['url'] . '/' . $filename;
	$mime = mime_content_type($target);

	$attach_id = wp_insert_attachment(array(
		'post_title'     => 'Product - ' . $key,
		'post_mime_type' => $mime,
		'post_status'    => 'inherit',
	), $target);

	$results[$key] = $attach_id;
}

file_put_contents('C:/xampp/htdocs/induscity/product_uploads.txt', print_r($results, true));
echo "Done";
