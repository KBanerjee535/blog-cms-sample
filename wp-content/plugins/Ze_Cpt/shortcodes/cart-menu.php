<?php

class cart
{

    function __construct()
    {
        add_shortcode("cart-menu",array($this,"cart_menu_shortcode_callback"));
    }//end of function
    function cart_menu_shortcode_callback($atts, $content = null)
    {
        extract( shortcode_atts( array(
            'location'=>''
        ), $atts,'cart-menu' ) );
	
    require (ZE_CPT_SHORTCODE_DIR.'/templates/ze_cpt_cart_menu_template.php');
    /******** VIEW/TEMPLATE FILE INCLUDE ENDS ********/
    return $output;    
        
    }//end of function

}//end of class

new cart();