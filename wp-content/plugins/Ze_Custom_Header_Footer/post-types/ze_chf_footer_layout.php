<?php

/*
* Custom Footers
*/
function ze_chf_footer_layout() {

// Set UI labels for Custom Post Type
	$labels = array(
		'name'                => esc_html__( 'Custom Footers', 'Post Type General Name', 'ze_chf' ),
		'singular_name'       => esc_html__( 'Custom Footer', 'Post Type Singular Name', 'ze_chf' ),
		'menu_name'           => esc_html__( 'Custom Footers', 'ze_chf' ),
		'parent_item_colon'   => esc_html__( 'Parent Custom Footers', 'ze_chf' ),
		'all_items'           => esc_html__( 'All Custom Footers', 'ze_chf' ),
		'view_item'           => esc_html__( 'View Custom Footer', 'ze_chf' ),
		'add_new_item'        => esc_html__( 'Add New Custom Footer', 'ze_chf' ),
		'add_new'             => esc_html__( 'Add New', 'ze_chf' ),
		'edit_item'           => esc_html__( 'Edit Custom Footer', 'ze_chf' ),
		'update_item'         => esc_html__( 'Update Custom Footer', 'ze_chf' ),
		'search_items'        => esc_html__( 'Search Custom Footer', 'ze_chf' ),
		'not_found'           => esc_html__( 'Not Found', 'ze_chf' ),
		'not_found_in_trash'  => esc_html__( 'Not found in Trash', 'ze_chf' ),
	);
	// Set other options for Custom Post Type
	$args = array(
		'label'               => esc_html__( 'Custom Footers', 'ze_chf' ),
		'description'         => esc_html__( 'Custom Footer layouts to choose globaly or page wise', 'ze_chf' ),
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
		'publicly_queryable'  => false,
		'capability_type'     => 'post',
		'show_in_rest' => true,
   		'supports' => array('editor')
	);

	// Registering your Custom Post Type
	register_post_type( 'ze_chf_footers', $args );
	/******  ADD TO VISUAL COMPOSER ****/
	if(defined('WPB_VC_VERSION') && version_compare(WPB_VC_VERSION, 4.8) >= 0)
	{
		$administrator     = get_role('administrator');
		$administrator->add_cap( "vc_access_rules_post_types/ze_chf_footers" );
	}

}

add_action( 'init', 'ze_chf_footer_layout', 0 );
