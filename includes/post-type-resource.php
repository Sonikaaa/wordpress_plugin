<?php
/**
 * Resource custom post type.
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Register the Resource custom post type.
 */
function rcp_register_resources_cpt() {

	$labels = array(
		'name'               => __( 'Resources', 'resources-cpt' ),
		'singular_name'      => __( 'Resource', 'resources-cpt' ),
		'menu_name'          => __( 'Resources', 'resources-cpt' ),
		'add_new'            => __( 'Add New', 'resources-cpt' ),
		'add_new_item'       => __( 'Add New Resource', 'resources-cpt' ),
		'edit_item'          => __( 'Edit Resource', 'resources-cpt' ),
		'new_item'           => __( 'New Resource', 'resources-cpt' ),
		'view_item'          => __( 'View Resource', 'resources-cpt' ),
		'search_items'       => __( 'Search Resources', 'resources-cpt' ),
		'not_found'          => __( 'No resources found.', 'resources-cpt' ),
		'not_found_in_trash' => __( 'No resources found in Trash.', 'resources-cpt' ),
	);

	$args = array(
		'label'           => __( 'Resources', 'resources-cpt' ),
		'labels'          => $labels,
		'public'          => true,
		'show_ui'         => true,
		'show_in_menu'    => true,
		'show_in_rest'    => true,
		'has_archive'     => true,
		'rewrite'         => array( 'slug' => 'resources' ),
		'supports'        => array( 'title', 'thumbnail', 'excerpt' ),
		'menu_icon'       => 'dashicons-portfolio',
		'capability_type' => 'post',
	);

	register_post_type( 'resource', $args );
}
add_action( 'init', 'rcp_register_resources_cpt' );
