<?php

add_action( 'wpautomate_after_form', 'wpautomate_metabox_product_scripts' , 10, 4 );
function wpautomate_metabox_product_scripts ()
{
	    wp_enqueue_script('metabox-accordion',get_stylesheet_directory_uri() . '/inc/metabox/js/tab.js',array( 'jquery' ));
	    wp_enqueue_style('metabox-accordion',get_stylesheet_directory_uri() . '/inc/metabox/css/metabox.css');
}

add_action( 'cmb2_admin_init', 'wpautomate_product_metabox' );
/**
 * Hook in and add a demo metabox. Can only happen on the 'wpautomate_admin_init' or 'wpautomate_init' hook.
 */
function wpautomate_product_metabox() 
{

	// Start with an underscore to hide fields from custom fields list
	$prefix = '_wpautomate_product_';

	/**
	 * Sample metabox to demonstrate each field type included
	 */
	$cmb_post = new_cmb2_box( array(
		'id'            => $prefix . 'metabox',
		'title'         => esc_html__( 'Product Options', 'wpautomate' ),
		'object_types'  => array( 'product' ), // Post type
	) );

	$cmb_post->add_field( array(
	            'name'    => esc_html__('Product sub title','wpautomate'),
	            'id'      => $prefix . 'subtitle',
	            'type'    => 'text'
	        ) );
	$cmb_post->add_field( array(
	    'name'    => esc_html__('Product Model','wpautomate'),
	    'id'      => $prefix . 'model',
	    'type'    => 'text'
	) );

$cmb_post->add_field( array(
	    'name'    => esc_html__('Product Section Title','wpautomate'),
	    'id'      => $prefix . 'section_title',
	    'type'    => 'text'
	) );

	$group_field_id = $cmb_post->add_field( array(
		'id'          => $prefix . 'icon_repeat_group',
		'type'        => 'group',
		'description' => __( 'Generates reusable form entries', 'wpautomate' ),
		// 'repeatable'  => false, // use false if you want non-repeatable group
		'options'     => array(
			'group_title'       => __( 'Entry {#}', 'wpautomate' ), // since version 1.1.4, {#} gets replaced by row number
			'add_button'        => __( 'Add Another Entry', 'wpautomate' ),
			'remove_button'     => __( 'Remove Entry', 'wpautomate' ),
			'sortable'          => true,
			// 'closed'         => true, // true to have the groups closed by default
			// 'remove_confirm' => esc_html__( 'Are you sure you want to remove?', 'wpautomate' ), // Performs confirmation before removing group.
		),
	) );

	// Id's for group's fields only need to be unique for the group. Prefix is not needed.
	$cmb_post->add_group_field( $group_field_id, array(
		'name' => 'Icons title',
		'id'   => $prefix .'icontitle',
		'type' => 'text',
		// 'repeatable' => true, // Repeatable fields are supported w/in repeatable groups (for most types)
	) );
	$cmb_post->add_group_field( $group_field_id, array(
		'name' => 'Upload Icons',
		'id'   => $prefix .'image_icon',
		'type' => 'file',
	) );

$cmb_post->add_field( array(
	'name'    => 'About Your Pets',
	'desc'    => 'field description (optional)',
	'id'      => $prefix .'moreabutpets',
	'type'    => 'wysiwyg',
	'options' => array(),
) );
$cmb_post->add_field( array(
	'name'    => 'Product Specification List',
	'desc'    => 'field description (optional)',
	'id'      => $prefix .'productspecificationlist',
	'type'    => 'wysiwyg',
	'options' => array(),
) );
$cmb_post->add_field( array(
	'name'    => 'Technical Specification List',
	'desc'    => 'field description (optional)',
	'id'      => $prefix .'technicalspecification',
	'type'    => 'wysiwyg',
	'options' => array(),
) );


$cmb_post->add_field( array(
	'name'    => 'Subscription Plan',
	'desc'    => 'field description (optional)',
	'id'      => $prefix .'subscriptionplan',
	'type'    => 'wysiwyg',
	'options' => array(),
) );
$cmb_post->add_field( array(
	'name'    => 'Getting Started',
	'desc'    => 'field description (optional)',
	'id'      => $prefix .'gettingstarted',
	'type'    => 'wysiwyg',
	'options' => array(),
) );



}
