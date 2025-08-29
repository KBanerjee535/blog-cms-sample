<?php

    global $woocommerce;
    $cart_item_count = $woocommerce->cart->cart_contents_count;
    $output = '';

    $output.='<div class="ze-gb-cart-menu ze-gb-cart-menu-top" >';
    $output.= '<a href="'.get_site_url().'/cart">';
    $output.='<i class="wpautomate wpautomate-bag"></i>';
    $output.='<span class="item-count">'.$cart_item_count.'</span>';
    $output.= '</a>';  
    
    $output.='</div>';