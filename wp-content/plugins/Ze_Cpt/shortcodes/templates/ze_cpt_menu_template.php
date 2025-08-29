<?php
		// if($ze_menu_desktopmenu_onmobile !='Yes'){
		global $woocommerce;
		$cart_item_count = $woocommerce->cart->cart_contents_count;
		$output = '';

		$output.='<div class="header-top-bar ze-gb-menu-top" >';
        $output.=wp_nav_menu(array('echo'=>false,'menu_id'=> $atts['menu-id'] ,'menu'=>$atts['location'],'container'=>false,'fallback_cb'=>'wpautomate_menu_fallback','menu_class'=>'main-navigation mob-menu ze-menu-humburger'));
        $output.='<button class="nav-toggle full-modal-nav-toggel" data-menu="'.$atts['menu-id'].'" data-menu-class="custom-menu"><span class="icon-bar"></span></button>';
		// $output.=ze_gb_mini_cart_menu();
		// $output.='<i class="fa fa-shopping-cart"></i>';
		// $output.='<span class="item-count">'.$cart_item_count.'</span>';
		

		// }
		// 	$output.='<div class="ze-vc-menu '.$css_class.'" data-id="'.$menu_wrapper_id.'" id="'.$menu_wrapper_id.'">';
		// 		$output.=wp_nav_menu(array('echo'=>false,'menu_id'=> $menu_id ,'menu'=>$ze_menu_name,'container'=>false,'fallback_cb'=>'wpautomate_menu_fallback','menu_class'=>'main-navigation desktop-menu'.$desktop_menu_class.''));
	    // $output.='</div>';
    $output.='</div>';