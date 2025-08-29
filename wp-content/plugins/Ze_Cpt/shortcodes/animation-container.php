<?php

class animation_container
{

    function __construct()
    {
        add_shortcode("animation_container",array($this,"animation_container_shortcode_callback"));
    }//end of function
    function animation_container_shortcode_callback($atts, $content = null)
    {
        extract( shortcode_atts( array(
            'style'=>'',
            'file_path'=>''
        ), $atts,'animation_container' ) );

	wp_enqueue_script( 'ze_cpt_bodymovin_js',  ZE_CPT_PLUGIN_JS_URI.'vendor/bodymovin.js', array( ), '1.0',true );
	wp_enqueue_script( 'ze_cpt_animation_container_js',  ZE_CPT_PLUGIN_JS_URI.'custom/ze_cpt_animation_container_js.js', array( ), '1.0',true );
    require (ZE_CPT_SHORTCODE_DIR.'/templates/ze_cpt_animation-container_template.php');
    /******** VIEW/TEMPLATE FILE INCLUDE ENDS ********/
    return $output;    
        
    }//end of function

}//end of class

new animation_container();