<?php

class logo
{

    function __construct()
    {
        add_shortcode("logo",array($this,"logo_shortcode_callback"));
    }//end of function
    function logo_shortcode_callback($atts, $content = null)
    {
        extract( shortcode_atts( array(
            'style'=>''
        ), $atts,'logo' ) );
  
    require (ZE_CPT_SHORTCODE_DIR.'/templates/ze_cpt_logo_template.php');
    /******** VIEW/TEMPLATE FILE INCLUDE ENDS ********/
    return $output;    
        
    }//end of function

}//end of class

new logo();