<?php

/*
* Custom Header
*/

function ze_chf_header_layout() {

// Set UI labels for Custom Post Type
	$labels = array(
		'name'                => esc_html__( 'Custom Headers', 'Post Type General Name', 'ze_chf' ),
		'singular_name'       => esc_html__( 'Custom Header', 'Post Type Singular Name', 'ze_chf' ),
		'menu_name'           => esc_html__( 'Custom Headers', 'ze_chf' ),
		'parent_item_colon'   => esc_html__( 'Parent Custom Headers', 'ze_chf' ),
		'all_items'           => esc_html__( 'All Custom Headers', 'ze_chf' ),
		'view_item'           => esc_html__( 'View Custom Header', 'ze_chf' ),
		'add_new_item'        => esc_html__( 'Add New Custom Header', 'ze_chf' ),
		'add_new'             => esc_html__( 'Add New', 'ze_chf' ),
		'edit_item'           => esc_html__( 'Edit Custom Header', 'ze_chf' ),
		'update_item'         => esc_html__( 'Update Custom Header', 'ze_chf' ),
		'search_items'        => esc_html__( 'Search Custom Header', 'ze_chf' ),
		'not_found'           => esc_html__( 'Not Found', 'ze_chf' ),
		'not_found_in_trash'  => esc_html__( 'Not found in Trash', 'ze_chf' ),
	);

// Set other options for Custom Post Type

	$args = array(
		'label'               => esc_html__( 'Custom Headers', 'ze_chf' ),
		'description'         => esc_html__( 'Custom Header layouts to choose globaly or page wise', 'ze_chf' ),
		'labels'              => $labels,
		// Features this CPT supports in Post Editor
		'supports'            => array( 'title', 'editor','thumbnail'),
		'hierarchical'        => false,
		'public'              => true,
		'show_ui'             => true,
		'show_in_menu'        => true,
		'show_in_nav_menus'   => false,
		'show_in_admin_bar'   => true,
		'can_export'          => true,
		'has_archive'         => false,
		'exclude_from_search' => true,
		'publicly_queryable'  => true,
		'capability_type'     => 'post',
		'show_in_rest' => true,
   		'supports' => array('editor')
	);

	// Registering your Custom Post Type
	register_post_type( 'ze_chf_headers', $args );
	/******  ADD TO VISUAL COMPOSER ****/
	if(defined('WPB_VC_VERSION') && version_compare(WPB_VC_VERSION, 4.8) >= 0)
	{
		$administrator     = get_role('administrator');
		$administrator->add_cap( "vc_access_rules_post_types/ze_chf_headers" );
	}
}

add_action( 'init', 'ze_chf_header_layout', 0 );
