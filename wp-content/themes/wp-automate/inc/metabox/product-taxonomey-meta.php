<?php
/**
 * Include and setup custom metaboxes and fields. (make sure you copy this file to outside the CMB Taxonomy directory)
 *
 * @category wpautomate
 * @package  Metaboxes
 * @license  http://www.opensource.org/licenses/gpl-license.php GPL v2.0 (or later)
 * @link     https://github.com/jcchavezs/cmb2-taxonomy
 */

/**
 * Get the bootstrap! If using the plugin from wordpress.org, REMOVE THIS!
 */
if ( !file_exists(trailingslashit( get_template_directory() ).'inc/extensions/cmb2-taxonomy/init.php') ) {
	exit;
}

require_once trailingslashit( get_template_directory() ).'inc/extensions/cmb2-taxonomy/init.php';

// add_filter('cmb2-taxonomy_meta_boxes', 'wpautomate_taxonomy_product_brand_metaboxes');

// /**
//  * Define the metabox and field configurations.
//  *
//  * @param  array $meta_boxes
//  * @return array
//  */
// function wpautomate_taxonomy_product_brand_metaboxes( array $meta_boxes ) {
// 	// Start with an underscore to hide fields from custom fields list
// 	$prefix = '_wpautomate_';

// 	/**
// 	 * wpautomate_taxonomy_product_brand_metaboxes metabox field type included
// 	 */
// 	$meta_boxes['product_brads_metabox'] = array(
// 		'id'            => 'taxonomey_metabox',
// 		'title'         => esc_html__( 'Taxonomy Metabox', 'wpautomate' ),
// 		'object_types'  => array( 'product_cat'), // Taxonomy
// 		'context'       => 'normal',
// 		'priority'      => 'high',
// 		'show_names'    => true, // Show field names on the left
// 		'fields'        => array(			
// 			array(
// 				'name' => esc_html__( 'Brands Logo Uploads', 'wpautomate' ),
// 				'desc' => esc_html__( 'Upload an image or enter a URL.', 'wpautomate' ),
// 				'id'   => $prefix . 'product_brands_image',
// 				'type' => 'file',
// 				'options' => array(
// 				'add_upload_file_text' => esc_html__( 'Upload brands Logo', 'wpautomate' ), 
// 					),
// 				'query_args' => array( 'type' =>  array('image/jpeg', 'image/png')), 
// 			),
// 			array(
// 				'name' => esc_html__( 'Product Brands Banner Image Uploads', 'wpautomate' ),
// 				'desc' => esc_html__( 'Upload an image or enter a URL.', 'wpautomate' ),
// 				'id'   => $prefix . 'product_brands_banner_image',
// 				'type' => 'file',
// 				'options' => array(
// 				'add_upload_file_text' => esc_html__( 'Upload Banner Image', 'wpautomate' ),
// 				),
// 				'query_args' => array( 'type' =>  array('image/jpeg', 'image/png')), // Make library only display images.
// 			),

// 		),
// 	);

// 	return $meta_boxes;
// }

add_filter('cmb2-taxonomy_meta_boxes', 'wpautomate_taxonomy_product_cat_metaboxes');
function wpautomate_taxonomy_product_cat_metaboxes( array $meta_boxes ) {
	// Start with an underscore to hide fields from custom fields list
	
	$prefix = '_wpautomate_';

	/**
	 * wpautomate_taxonomy_product_cat_metaboxes metabox field type included
	 */
	$meta_boxes['product_cat_metabox'] = array(
		'id'            => 'taxonomey_product_cat_metabox',
		'title'         => esc_html__( 'Taxonomy Metabox', 'wpautomate' ),
		'object_types'  => array( 'product_cat'), // Taxonomy
		'context'       => 'normal',
		'priority'      => 'high',
		'show_names'    => true, // Show field names on the left
		'fields'        => array(			
			array(
				'name' => esc_html__( 'Produc Category Banner', 'wpautomate' ),
				'desc' => esc_html__( 'Upload an image or enter a URL.', 'wpautomate' ),
				'id'   => $prefix . 'product_cat_banner_image',
				'type' => 'file',
				'options' => array(
				'add_upload_file_text' => esc_html__( 'Upload Banner Image', 'wpautomate' ),
				),
				'query_args' => array( 'type' =>  array('image/jpeg', 'image/png')), // Make library only display images.
			),			
		),
	);

	return $meta_boxes;

}