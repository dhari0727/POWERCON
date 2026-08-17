<?php
$_SERVER['HTTP_HOST'] = 'localhost';
$_SERVER['REQUEST_URI'] = '/induscity/';
$_SERVER['SERVER_NAME'] = 'localhost';

require_once dirname( __FILE__ ) . '/wp-load.php';

// Map product post ID => product-type attachment ID (uploaded to the Media Library).
$map = array(
	3832 => 3962, // Inline Helical Gearbox   -> product-helical
	3833 => 3963, // Parallel Shaft PF04      -> product-parallel
	3834 => 3963, // Parallel Shaft PF05      -> product-parallel
	3835 => 3964, // Heli Bevel PK07          -> product-helibevel
	3836 => 3964, // Heli Bevel PK08          -> product-helibevel
	3837 => 3966, // Customized Helical       -> product-customized
	3838 => 3967, // Extruder Gearbox         -> product-extruder
	3839 => 3961, // Worm Gear Reducer NMRV   -> product-worm
	3840 => 3961, // Worm Gears               -> product-worm
	3841 => 3965, // Crane Duty Gearbox       -> product-crane
);

foreach ( $map as $post_id => $attach_id ) {
	if ( get_post_type( $post_id ) !== 'product' ) {
		echo "SKIP $post_id (not a product)\n";
		continue;
	}
	if ( ! wp_attachment_is_image( $attach_id ) ) {
		echo "SKIP $post_id (attachment $attach_id not an image)\n";
		continue;
	}
	set_post_thumbnail( $post_id, $attach_id );
	echo "SET thumbnail for $post_id -> $attach_id\n";
}
echo "Done";
