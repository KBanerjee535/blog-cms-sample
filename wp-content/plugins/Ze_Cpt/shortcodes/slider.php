<?php

class slider
{

    function __construct()
    {
        add_shortcode("slider",array($this,"slider_shortcode_callback"));
    }//end of function
    function slider_shortcode_callback($atts, $content = null)
    {
        extract( shortcode_atts( array(
            'style'=>'',
            'category'=>''
        ), $atts,'slider' ) );

        $tax_query[]= array('taxonomy' => 'ze_sliders_category','field' => 'slug','terms'=>$atts['category']);
        $args['post_type'] = 'ze_sliders';
        $args['order'] = 'DESC';
        $args['posts_per_page'] = '';
        $args['orderby'] = 'post__in';
        $args['posts_per_page'] = -1;
        $args['tax_query']=$tax_query;
        
        $slider_list = new WP_Query( $args );     

        // if (!wp_style_is( 'slick-css', 'enqueued' ))
        // {
        //     {
        //         wp_enqueue_style( 'slick-css', ZE_CPT_PLUGIN_CSS_URI . 'vendor/slick.css',array(),ZE_CPT_VERSION);
        //     }
        //     {
        //         wp_enqueue_style( 'slick-theme', ZE_CPT_PLUGIN_CSS_URI . 'vendor/slick-theme.css',array(),ZE_CPT_VERSION);
        //     }
        //     // {
        //     //     wp_enqueue_style( 'slick-theme-min', ZE_CPT_PLUGIN_CSS_URI . 'vendor/slick-theme.min.css',array(),ZE_CPT_VERSION);
        //     // }
        
        //     if (!wp_script_is( 'slick-js', 'enqueued' ))
        //     {
        //             wp_enqueue_script( 'slick-js', ZE_CPT_PLUGIN_JS_URI. 'custom/slick.js', array(), '1.8.0',true );
        //     }
        // }

	wp_enqueue_script( 'ze_cpt_slider_js',  ZE_CPT_PLUGIN_JS_URI.'custom/ze_cpt_slider_js.js', array( ), '1.0',true );
    require (ZE_CPT_SHORTCODE_DIR.'/templates/ze_cpt_slider_template.php');
    /******** VIEW/TEMPLATE FILE INCLUDE ENDS ********/
    return $output;    
        
    }//end of function

}//end of class

new slider();