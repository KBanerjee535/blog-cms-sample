
<?php

class testimonial
{

    function __construct()
    {
        add_shortcode("testimonial",array($this,"testimonial_shortcode_callback"));
    }//end of function
    function testimonial_shortcode_callback($atts, $content = null)
    {
        extract( shortcode_atts( array(
            'style'=>'',
        ), $atts,'testimonial' ) );

        
        $args['post_type'] = 'ze_testimonials';
        $args['order'] = 'DESC';
        $args['posts_per_page'] = '';
        $args['orderby'] = 'post__in';
        $args['posts_per_page'] = -1;

        
        $testimonial_list = new WP_Query( $args ); 

	wp_enqueue_script( 'ze_cpt_testimonial_js',  ZE_CPT_PLUGIN_JS_URI.'custom/ze_cpt_testimonial_js.js', array( ), '1.0',true );
    require (ZE_CPT_SHORTCODE_DIR.'/templates/ze_cpt_testimonial_template.php');
    /******** VIEW/TEMPLATE FILE INCLUDE ENDS ********/
    return $output;    
        
    }//end of function

}//end of class

new testimonial();







