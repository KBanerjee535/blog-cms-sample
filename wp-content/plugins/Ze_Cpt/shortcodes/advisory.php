<?php

class advisor
{

    function __construct()
    {
        add_shortcode("advisor",array($this,"advisor_shortcode_callback"));
    }//end of function
    function advisor_shortcode_callback($atts, $content = null)
    {
        extract( shortcode_atts( array(
            'style'=>'',
        ), $atts,'advisor' ) );

        // $tax_query[]= array('taxonomy' => 'ze_sliders_category','field' => 'slug','terms'=>$atts['category']);
        $args['post_type'] = 'ze_advisors';
        $args['order'] = 'DESC';
        $args['orderby'] = 'post__in';
        $args['posts_per_page'] = '6';
        // $args['tax_query']=$tax_query;
        
        $advisor_list = new WP_Query( $args ); 

	wp_enqueue_script( 'ze_cpt_advisor_js',  ZE_CPT_PLUGIN_JS_URI.'custom/ze_cpt_advisor_js.js', array( ), '1.0',true );
    require (ZE_CPT_SHORTCODE_DIR.'/templates/ze_cpt_advisor_template.php');
    /******** VIEW/TEMPLATE FILE INCLUDE ENDS ********/
    return $output;    
        
    }//end of function

}//end of class

new advisor();