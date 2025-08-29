<?php

class menu
{

    function __construct()
    {
        add_shortcode("menu",array($this,"menu_shortcode_callback"));
    }//end of function
    function menu_shortcode_callback($atts, $content = null)
    {
        extract( shortcode_atts( array(
            'location'=>''
        ), $atts,'menu' ) );
  
  
	$atts['menu-id'] = 'mob-main-menu-'.rand(1000,9999);
	
    require (ZE_CPT_SHORTCODE_DIR.'/templates/ze_cpt_menu_template.php');
    /******** VIEW/TEMPLATE FILE INCLUDE ENDS ********/
    return $output;    
        
    }//end of function

}//end of class

new menu();