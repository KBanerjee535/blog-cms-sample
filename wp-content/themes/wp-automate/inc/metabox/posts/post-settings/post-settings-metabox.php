<?php

add_action( 'wpautomate_after_form', 'wpautomate_metabox_post_scripts' , 10, 4 );
function wpautomate_metabox_post_scripts ()
{
	    wp_enqueue_script('metabox-accordion',get_stylesheet_directory_uri() . '/inc/metabox/js/tab.js',array( 'jquery' ));
	    wp_enqueue_style('metabox-accordion',get_stylesheet_directory_uri() . '/inc/metabox/css/metabox.css');
}

add_action( 'cmb2_admin_init', 'wpautomate_post_metabox' );
/**
 * Hook in and add a demo metabox. Can only happen on the 'wpautomate_admin_init' or 'wpautomate_init' hook.
 */
function wpautomate_post_metabox() {

	// Start with an underscore to hide fields from custom fields list
	$prefix = '_wpautomate_post_';

	/**
	 * Sample metabox to demonstrate each field type included
	 */
	$cmb_post = new_cmb2_box( array(
		'id'            => $prefix . 'metabox',
		'title'         => esc_html__( 'Post Options', 'wpautomate' ),
		'object_types'  => array( 'post' ), // Post type
	) );



	$cmb_post->add_field( array(
	           'name' => esc_html__('Layout Settings','wpautomate'),
	           'id'   => $prefix.'layout',
	           'type' => 'title',
	           'before_row' => '<div id="tab-1" class="metabox-accordion-container">',
	           'before_field'  => '<button type="button" class="handlediv button-link" aria-expanded="false"><span class="screen-reader-text">Toggle panel: Test Metabox</span><span class="toggle-indicator" aria-hidden="true"></span></button>',
	       ) );


	$cmb_post->add_field( array(
	    'name'             => esc_html__('Sidebar Position','wpautomate'),
	    'desc'             => esc_html__('select an option','wpautomate'),
	    'id'               => $prefix .'sidebar_position',
	    'before_row' => '<div class="metabox-accordion-content">', // start tab
	    'type'             => 'select',
	    'default'          => 'right',
	    'options'          => array(
	        'right' => esc_html__( 'Right Position', 'wpautomate' ),
	        'left'     => esc_html__( 'Left Position', 'wpautomate' ),
	    ),
	) );
	$cmb_post->add_field( array(
      'name'    => 'Hide Breadcrumb',
      'id'      => $prefix .'hide_breadcrumb',
      'type'    => 'checkbox',
      'default'	=>0,
   ));

	if (class_exists('ze_cpt_class'))
	{
		$cmb_post->add_field( array(
	      'name'    => 'Blurb Icon',
	      'id'      => $prefix .'blurb_icon',
	      'type'    => 'icon_dropdown',
	      'default'	=>0,
	   ));
	}


	$cmb_post->add_field( array(
	            'name'    => esc_html__('Hide sidebar','wpautomate'),
	            'id'      => $prefix .'hide_sidebar',
	            'type'    => 'checkbox',
	            'after_row' => '</div></div>', //close  tab
	        ) );


	$cmb_post->add_field( array(
	           'name' => esc_html__('Header Settings','wpautomate'),
	           'id'   => $prefix.'header',
	           'type' => 'title',
	           'before_row' => '<div id="tab-2" class="metabox-accordion-container">',
	           'before_field'  => '<button type="button" class="handlediv button-link" aria-expanded="true"><span class="screen-reader-text">Toggle panel: Test Metabox</span><span class="toggle-indicator" aria-hidden="true"></span></button>',
	       ) );


	$cmb_post->add_field( array(
	            'name'    => esc_html__('Banner Image','wpautomate'),
	            'id'      => $prefix . 'banner-image',
	            'type'    => 'file',
				'before_row' => '<div class="metabox-accordion-content">',
				'after_row' => '</div></div>'
	        ) );
	// $cmb_post->add_field( array(
	//             'name'    => esc_html__('Post Content Image','wpautomate'),
	//             'id'      => $prefix . 'post-content-image',
	//             'type'    => 'file',
	//         ) );

	// $cmb_post->add_field( array(
	//             'name'    => 'Post Bottom Content',
	//             'id'      => $prefix . 'banner-bottom-content',
	//             'type'    => 'textarea',
	            
	//         ) );


	$cmb_post->add_field( array(
	           'name' => esc_html__('Footer Settings','wpautomate'),
	           'id'   => $prefix.'footer',
	           'type' => 'title',
	           'before_row' => '<div id="tab-3" class="metabox-accordion-container">',
	           'before_field'  => '<button type="button" class="handlediv button-link" aria-expanded="false"><span class="screen-reader-text">Toggle panel: Test Metabox</span><span class="toggle-indicator" aria-hidden="true"></span></button>',
	       ) );

	$cmb_post->add_field( array(
	            'name'    => esc_html__('Disable copyright bar','wpautomate'),
	            'id'      => $prefix . 'copyright-bar',
	            'before_row' => '<div class="metabox-accordion-content">',
	            'type'    => 'checkbox',
	            'after_row' => '</div></div>', //close  tab
	        ) );

}
