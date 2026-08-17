<?php
add_filter( 'rwmb_meta_boxes', function ( $meta_boxes ) {

	$meta_boxes[] = array(
		'title'      => __( 'Nomenclature', 'induscity-child' ),
		'id'         => 'powercon_nomenclature',
		'post_types' => array( 'product' ),
		'context'    => 'normal',
		'priority'   => 'high',
		'fields'     => array(
			array(
				'id'   => 'nomenclature_intro',
				'name' => __( 'Intro / Model Number Example', 'induscity-child' ),
				'type' => 'text',
				'desc' => __( 'e.g. PF04 -- read as follows:', 'induscity-child' ),
			),
			array(
				'id'          => 'nomenclature_rows',
				'name'        => __( 'Code Breakdown', 'induscity-child' ),
				'desc'        => __( 'One row per line: the left box is the code/spec label (e.g. "P" or "Torque"), the right box is what it means (e.g. "Powercon Series" or "Up to 25,000 N·m"). Drag the ⠿ handle to reorder, click "+ Add" for another row.', 'induscity-child' ),
				'type'        => 'key_value',
				'placeholder' => array(
					'key'   => __( 'Code / Spec label', 'induscity-child' ),
					'value' => __( 'Meaning / value', 'induscity-child' ),
				),
			),
		),
	);

	$meta_boxes[] = array(
		'title'      => __( 'Documentation & Downloads', 'induscity-child' ),
		'id'         => 'powercon_downloads',
		'post_types' => array( 'product' ),
		'context'    => 'normal',
		'priority'   => 'high',
		'fields'     => array(
			array(
				'id'        => 'downloads_files',
				'name'      => __( 'Documents', 'induscity-child' ),
				'desc'      => __( 'Drag PDF files here or click "+ Add File" to upload. Each file shows on the product page using its title -- to rename a file, click "Edit" on it here (or in Media Library) and change its Title field.', 'induscity-child' ),
				'type'      => 'file',
				'mime_type' => 'application/pdf',
			),
		),
	);

	$meta_boxes[] = array(
		'title'      => __( 'Benefits, Features & Applications', 'induscity-child' ),
		'id'         => 'powercon_bfa',
		'post_types' => array( 'product' ),
		'context'    => 'normal',
		'priority'   => 'high',
		'fields'     => array(
			array(
				'id'   => 'bfa_benefits',
				'name' => __( 'Benefits', 'induscity-child' ),
				'type' => 'textarea',
				'desc' => __( 'One benefit per line.', 'induscity-child' ),
			),
			array(
				'id'   => 'bfa_features',
				'name' => __( 'Features', 'induscity-child' ),
				'type' => 'textarea',
				'desc' => __( 'One feature per line.', 'induscity-child' ),
			),
			array(
				'id'   => 'bfa_applications',
				'name' => __( 'Applications', 'induscity-child' ),
				'type' => 'textarea',
				'desc' => __( 'One application per line.', 'induscity-child' ),
			),
			array(
				'id'   => 'bfa_spec_table',
				'name' => __( 'Specification Table', 'induscity-child' ),
				'type' => 'wysiwyg',
				'desc' => __( 'Use the Text/HTML tab to paste or build a table (e.g. width x thickness / TPI grid). Leave empty to hide this section.', 'induscity-child' ),
				'options' => array( 'media_buttons' => false ),
			),
		),
	);

	$meta_boxes[] = array(
		'title'      => __( 'Product Page Hero', 'induscity-child' ),
		'id'         => 'powercon_hero',
		'post_types' => array( 'product' ),
		'context'    => 'normal',
		'priority'   => 'high',
		'fields'     => array(
			array(
				'id'   => 'hero_bg_image',
				'name' => __( 'Hero Background Image', 'induscity-child' ),
				'type' => 'image',
				'desc' => __( 'Background image for the banner at the top of this product page (below the header). Leave empty to use the default.', 'induscity-child' ),
			),
		),
	);

	$meta_boxes[] = array(
		'title'      => __( 'Product Status', 'induscity-child' ),
		'id'         => 'powercon_status',
		'post_types' => array( 'product' ),
		'context'    => 'side',
		'priority'   => 'low',
		'fields'     => array(
			array(
				'id'   => 'under_development',
				'name' => __( 'Under Development', 'induscity-child' ),
				'type' => 'checkbox',
				'desc' => __( 'Show an "Under Development" badge on this product', 'induscity-child' ),
			),
		),
	);

	return $meta_boxes;
} );
