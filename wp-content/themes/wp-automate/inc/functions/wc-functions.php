<?php
/****** WOOCOMMERCE SPECIFIC STYLE AND SCRIPT ENQUEUE FUNCTION ***/
function wpautomate_shop_scripts_styles()
{
	wp_register_style( 'wpautomate-shop', get_template_directory_uri() . '/css/shop.css', array(), 'v1' );
	wp_register_script( 'wpautomate-shop', get_template_directory_uri() . '/js/shop.js', array(), 'v1', true );

	/*******  SHOP JS *****/
		wp_enqueue_style( 'wpautomate-shop' );
		wp_enqueue_script( 'wpautomate-shop' );
		$related_product_slider=wpautomate_get_option('related-product-slider');
		wp_localize_script( 'wpautomate-shop', 'sitesettings', array('ajaxurl' => admin_url( 'admin-ajax.php' ),'related_product_slider'=>$related_product_slider) );
	/*******  SHOP JS *****/
	remove_action( 'woocommerce_cart_collaterals', 'woocommerce_cross_sell_display', 10 );
	remove_action( 'woocommerce_after_single_product_summary', 'woocommerce_upsell_display', 15 );
	if(wpautomate_get_option('opt-cart-cross-sell')==0)
	{
		add_action( 'woocommerce_after_cart', 'woocommerce_cross_sell_display', 20 );
		add_action( 'woocommerce_after_single_product_summary', 'woocommerce_upsell_display', 15 );
	}

	$wc_checkout_params = apply_filters( 'wc_checkout_params', array(
			'ajax_url'                  => WC()->ajax_url(),
			'update_order_review_nonce' => wp_create_nonce( "update-order-review" ),
			'apply_coupon_nonce'        => wp_create_nonce( "apply-coupon" ),
			'option_guest_checkout'     => get_option( 'woocommerce_enable_guest_checkout' ),
			'checkout_url'              => add_query_arg( 'action', 'woocommerce_checkout', WC()->ajax_url() ),
			'is_checkout'               => is_page( wc_get_page_id( 'checkout' ) ) && empty( $wp->query_vars['order-pay'] ) && ! isset( $wp->query_vars['order-received'] ) ? 1 : 0
		) );

	if(wpautomate_get_option('opt-cart-menu')==0 && wpautomate_get_option('opt-cart-off')==0 && wpautomate_get_option('side-cart')==1)
  {
		wp_enqueue_style( 'side-cart-css', get_template_directory_uri().'/css/side-cart.css',array(), '1.6.2' );
		wp_enqueue_script( 'side-cart-js',get_template_directory_uri().'/js/side-cart.js', array('jquery'),  '1.6.2', true );
		wp_localize_script( 'side-cart-js', 'sidecart', array('ajaxurl' => admin_url( 'admin-ajax.php' ),'seaops_checkout_data'=>json_encode($wc_checkout_params)));
	}
	/******** BREADCRUMB POSITION CHANGED : START ****/
	remove_action( 'woocommerce_before_main_content', 'woocommerce_breadcrumb', 20);
	if(wpautomate_get_option('opt-woo-breadcrumb')==1 )
	{
		add_action('woocommerce_before_main_content', 'woocommerce_breadcrumb',5);
	}
	/******** BREADCRUMB POSITION CHANGED : END ****/
	/******** SHIPPING FORM OPTION IN CHECKOUT PAGE ******/
	add_filter( 'woocommerce_cart_needs_shipping_address', '__return_true', 50 );// added to get shipping address on checkout page

}//end of function
add_action( 'wp_enqueue_scripts', 'wpautomate_shop_scripts_styles', 100 );

/*********** PRODUCTS PER PAGE SETTINGS ************************/
add_filter( 'loop_shop_per_page', 'wpautomate_shop_products', 20 );
function wpautomate_shop_products($cols)
{
	$product_per_page=wpautomate_get_option('opt-products-number'); //will be changed later
	return $product_per_page;
}
/*******************PRODUCTS GRID COLUMN************************/
add_filter( 'loop_shop_columns', 'wpautomate_loop_columns' );
function wpautomate_loop_columns()
{
	$grid_no=wpautomate_get_option('opt-grid-number')+1;
	return $grid_no;
}//end of function
/*******************PRODUCT CONTENT WRAPPER CHANGE ************************/
remove_action( 'woocommerce_before_main_content', 'woocommerce_output_content_wrapper', 10);
add_action('woocommerce_before_main_content', 'wpautomate_theme_wrapper_start', 10);
function wpautomate_theme_wrapper_start()
{
    $col_class="col-md-9";
    if(!is_product())
    {
	    if(wpautomate_get_option('opt-shop-layout')==1)
	    {
	   		$col_class="col-md-12";
	   		remove_action( 'woocommerce_sidebar', 'woocommerce_get_sidebar', 10);
	    }
	    else if(wpautomate_get_option('opt-shop-layout')==2)
	    {
	   		$col_class.=" sidebar-position-left";
	    }
	    else
	    {
	    	$col_class.=" sidebar-position-right";
	    }
	    $grid_no=wpautomate_get_option('opt-grid-number')+1;
   		$col_class.=" col-shop-".$grid_no;
	  }
	  else
	  {
	  	if(get_post_meta( get_the_ID(), '_product_settings_sidebar', true )=='yes')
	  	{
	  		if(get_post_meta( get_the_ID(), '_product_sidebar', true )=='2')
		    {
		   		$col_class.=" sidebar-position-left";
		    }
		    else
		    {
		    	$col_class.=" sidebar-position-right";
		    }
	  	}
	  	else
	  	{
	  		$col_class="col-md-12";
	   		remove_action( 'woocommerce_sidebar', 'woocommerce_get_sidebar', 10);
	  	}
	  }
	  if(is_singular('product'))
	  {
	  	$col_class.=" col-xs-12 col-shop-4";
	  }
   	printf(__('<div id="primary" class="%1$s"><main><div id="woo-content">','wpautomate'),$col_class);
}//end of function


/*******************PRODUCTS CONTENT WRAPPER CHANGE ************************/
function wpautomate_remove_cart()
{

	if(wpautomate_get_option('opt-cart-off'))
	{
		remove_action( 'woocommerce_after_shop_loop_item', 'woocommerce_template_loop_add_to_cart', 10 );
		remove_action( 'woocommerce_single_product_summary', 'woocommerce_template_single_add_to_cart', 30 );
	}
}//end of function
add_action('wp_head','wpautomate_remove_cart');

/*******************CART MENU ADDED TO TOP MENU ************************/
function wpautomate_add_cart_menu($items,$args)
{
		$template_dir = get_template_directory_uri();
		wp_enqueue_style( 'font-awesome', $template_dir . '/css/font-awesome.min.css', array() );
		$cart_menu_class='';
			if(!is_cart())
			{
	      if(wpautomate_get_option('opt-cart-menu')==1 && wpautomate_get_option('opt-cart-off')==0)
	      {
	      	if ( !in_array( 'woocommerce/woocommerce.php', apply_filters( 'active_plugins', get_option( 'active_plugins' ) ) ) || 'main-menu' !== $args->menu_id )
					{
						return $items;
					}
					ob_start();
					global $woocommerce;
	        $items .= '<li class="menu-item menu-item-type-post_type menu-item-object-page menu-cart menu-item-has-children">';
	        $items .='<a href="'.wc_get_cart_url().'">';
	        $class_cart="display_none";
	        if($woocommerce->cart->cart_contents_count>0)
	        {
	        	$class_cart="";
	        }
	        $items .='<span class="item-count '.$class_cart.'">'.sprintf(__('%d', 'wpautomate'), $woocommerce->cart->cart_contents_count).'</span>';
	        $items .='</a>';

	        if(wpautomate_get_option('mini-cart-menu')==0)
	        {
	        	$cart_menu_class='mini-cart-menu';
	        }
	        // Start of Sub Menu //
	        $items .='<ul class="sub-menu '.esc_attr($cart_menu_class).'">';
	        if($woocommerce->cart->cart_contents_count>0)
	        {
	        	if(wpautomate_get_option('mini-cart-menu')==1)
	        	{
	      			$items .= '<li><a class="cart-amount" href="'.wc_get_cart_url().'">'.sprintf(__('Total Amount : %s','wpautomate'),$woocommerce->cart->get_cart_total()).'</a></li>';
	        	}
	        	else
	        	{
	        		$items.=wpautomate_mini_cart_menu();
	        	}
	        }
	        else
	        {
	        	$items .= '<li><a class="cart-amount" href="'.wc_get_cart_url().'"><span class="no-cart-item">'.esc_html__('Cart is Empty','wpautomate').'</span></a></li>';

	        }
	        $items .= '</ul>';
	        //End of submenu
	       	$items .= '</li>'; //main menu li
	      }
	    }
    return $items;
}//end of function
add_filter('wp_nav_menu_items','wpautomate_add_cart_menu',10,2);

/*******************MINICART FUNCTION TO SHOW UP THE DETAILED CART ************************/
function wpautomate_mini_cart_menu()
{
	$str='';
	if ( ! WC()->cart->is_empty() )
	{

			foreach ( WC()->cart->get_cart() as $cart_item_key => $cart_item )
			{
				$_product     = apply_filters( 'woocommerce_cart_item_product', $cart_item['data'], $cart_item, $cart_item_key );
				$product_id   = apply_filters( 'woocommerce_cart_item_product_id', $cart_item['product_id'], $cart_item, $cart_item_key );

				if ( $_product && $_product->exists() && $cart_item['quantity'] > 0 && apply_filters( 'woocommerce_widget_cart_item_visible', true, $cart_item, $cart_item_key ) )
				{
					$product_name  = apply_filters( 'woocommerce_cart_item_name', $_product->get_title(), $cart_item, $cart_item_key );
					$thumbnail     = apply_filters( 'woocommerce_cart_item_thumbnail', $_product->get_image(), $cart_item, $cart_item_key );
					$product_price = apply_filters( 'woocommerce_cart_item_price', WC()->cart->get_product_price( $_product ), $cart_item, $cart_item_key );

					$str.=sprintf('<li class="'.esc_attr( apply_filters( 'woocommerce_mini_cart_item_class', 'mini_cart_item', $cart_item, $cart_item_key ) ).'">');
					$str.=apply_filters( 'woocommerce_cart_item_remove_link', sprintf(
							'<a href="%s" class="remove" title="%s" data-product_id="%s" data-product_sku="%s">&times;</a>',
							esc_url( WC()->cart->get_remove_url( $cart_item_key ) ),
							__( 'Remove this item', 'wpautomate' ),
							esc_attr( $product_id ),
							esc_attr( $_product->get_sku() )
						), $cart_item_key );

							if ( ! $_product->is_visible() ) :

								$str.=str_replace( array( 'http:', 'https:' ), '', $thumbnail ) . $product_name . '&nbsp;';
								$str.=WC()->cart->get_item_data( $cart_item );
								$str.=apply_filters( 'woocommerce_widget_cart_item_quantity', '<span class="quantity">' . sprintf( '%s &times; %s', $cart_item['quantity'], $product_price ) . '</span>', $cart_item, $cart_item_key );

							else :

							$str.=sprintf(__('<a class="product-thumbnail" href="%s">','wpautomate'),esc_url( $_product->get_permalink( $cart_item ) ));
							$str.=str_replace( array( 'http:', 'https:' ), '', $thumbnail );
							$str.=sprintf(__('</a>','wpautomate'));
							$str.=sprintf(__('<div class="product-meta">','wpautomate'));
							$str.=sprintf(__('<a href="%s">','wpautomate'),esc_url( $_product->get_permalink( $cart_item ) ));
								$str.=sprintf(__('%s ','wpautomate'),$product_name );
							$str.=sprintf(__('</a>','wpautomate'));

							$str.=WC()->cart->get_item_data( $cart_item );
							$str.=apply_filters( 'woocommerce_widget_cart_item_quantity', '<span class="quantity">' . sprintf( '%s &times; %s', $cart_item['quantity'], $product_price ) . '</span>', $cart_item, $cart_item_key );

							$str.=sprintf(__('</div>','wpautomate'));
							endif;

							$str.=sprintf(__('</li>','wpautomate'));
				}

			}
			$str.=sprintf(__('<li><p class="total"><strong> Subtotal </strong> <span>%s</span> </p></li>','wpautomate'),WC()->cart->get_cart_subtotal());
			$str.=sprintf(__('<li class="view_cart"><a href="%s" class="button wc-forward"> '.esc_html__('View Cart','wpautomate').'</a>','wpautomate'),esc_url( wc_get_cart_url() ));
			$str.=sprintf(__('<li class="checkout"><a href="%s" class="button checkout wc-forward"> '.esc_html__('Checkout','wpautomate').' </a>','wpautomate'),esc_url( wc_get_checkout_url() ));
	}
	else
	{

		$str = '<li><a class="cart-amount"><span class="no-cart-item">'.esc_html__('Cart is Empty','wpautomate').'</span></a></li>';
	}
	return $str;
} //end of function


/*******************AJAX FUNCTION TO UPDATE CART TOTAL  ************************/
add_action('wp_ajax_nopriv_cartMenuUpdate', 'wpautomate_cartMenuUpdate' );
add_action("wp_ajax_cartMenuUpdate","wpautomate_cartMenuUpdate");
function wpautomate_cartMenuUpdate()
{
	if ( !in_array( 'woocommerce/woocommerce.php', apply_filters( 'active_plugins', get_option( 'active_plugins' ) ) ) )
	{
		return $items;
	}
	ob_start();
	global $woocommerce;
	echo sprintf(__('%d','wpautomate'), $woocommerce->cart->cart_contents_count);
	die();
}//end of function
/******************* AJAX FUNCTION TO UPDATE CART TOTAL TEXT ******************/

add_action('wp_ajax_nopriv_cartMenuTextUpdate', 'wpautomate_cartMenuTextUpdate' );
add_action("wp_ajax_cartMenuTextUpdate","wpautomate_cartMenuTextUpdate");
function wpautomate_cartMenuTextUpdate()
{
	if ( !in_array( 'woocommerce/woocommerce.php', apply_filters( 'active_plugins', get_option( 'active_plugins' ) ) ) )
	{
		return $items;
	}
	ob_start();
	global $woocommerce;
	echo sprintf(__('Total Amount : %s','wpautomate'), $woocommerce->cart->get_cart_total());
	die();
}//end of function

/*******************AJAX FUNCTION TO UPDATE MINI CART  ************************/
add_action('wp_ajax_nopriv_miniCartMenuUpdate', 'wpautomate_miniCartMenuUpdate' );
add_action("wp_ajax_miniCartMenuUpdate","wpautomate_miniCartMenuUpdate");
function wpautomate_miniCartMenuUpdate()
{
	if ( !in_array( 'woocommerce/woocommerce.php', apply_filters( 'active_plugins', get_option( 'active_plugins' ) ) ) )
	{
		return $items;
	}
	ob_start();
	global $woocommerce;
	echo sprintf(__('%s','wpautomate'), wpautomate_mini_cart_menu());
	die();
}//end of function

/**************  ADD CONTINUE SHOPPING BUTTON TO CART PAGE : POSTION CAN BE CHANGED BY USING DIFFERENT HOOKs ****/

add_action('woocommerce_cart_coupon', 'wpautomate_continueShopping');
function wpautomate_continueShopping()
{
	if(wpautomate_get_option('opt-cart-continue-shopping'))
	{
		$shop_page_url = get_permalink( wc_get_page_id( 'shop' ) );
		printf(__('<a href="%s" class="button">','wpautomate'),$shop_page_url);
		esc_html_e('Continue Shopping','wpautomate');
		printf(__('</a>','wpautomate'));
	}
}//end of function
function wpautomate_side_cart()
{
	global $woocommerce;
	$str='';
	$cart_item_count = $woocommerce->cart->cart_contents_count;
	if(wpautomate_get_option('opt-cart-menu')==0 && wpautomate_get_option('opt-cart-off')==0 && wpautomate_get_option('side-cart')==1)
  {
  	$str.='<div class="toggle-shop openslideoutcart">';
  	$str.='<span class="cart__count item-count cartitems">';
  		if($woocommerce->cart->cart_contents_count>0)
  		{
	    	$str.=sprintf(_n('%d', '%d', $woocommerce->cart->cart_contents_count,'wpautomate'), $woocommerce->cart->cart_contents_count);
	    }
	    $str.='</span>';
	    $str.='<i class="fa fa-shopping-cart" aria-hidden="true"></i>';
		$str.='</div>';
  }
  return $str;
}//end of function
add_filter( 'woocommerce_breadcrumb_defaults', 'wpautomate_woocommerce_breadcrumbs' );
function wpautomate_woocommerce_breadcrumbs() {

    return array(
            'delimiter'   => ' / ',
            'wrap_before' => '<div id="crumbs" class="col-xs-12 crumb-links">',
            'wrap_after'  => '</div>',
            'before'      => '',
            'after'       => '',
            'home'        => _x( 'Home', 'breadcrumb', 'wpautomate' ),
        );

}//end of function

add_action('wp_ajax_nopriv_miniCartDeleteAjax', 'wpautomate_miniCartDeleteAjax' );
add_action("wp_ajax_miniCartDeleteAjax","wpautomate_miniCartDeleteAjax");
function wpautomate_miniCartDeleteAjax()
{
	global $woocommerce;
	ob_start();
	$cart = $woocommerce->cart;

	foreach ($woocommerce->cart->get_cart() as $cart_item_key => $cart_item){
	    if($cart_item['product_id'] == $_POST['product_id'] ){
	        // Remove product in the cart using  cart_item_key.
	        $cart->remove_cart_item($cart_item_key);
	    }
	}
  echo sprintf(__('%s','wpautomate'), $woocommerce->cart->cart_contents_count);
	die();
}//end of function

/*************************  ADDING PRODUCT SETTINGS FOR SIDEBARS  ***/
add_filter( 'woocommerce_product_data_tabs', 'wpautomate_add_product_setting_options' , 99 , 1 );
function wpautomate_add_product_setting_options( $product_data_tabs ) {
    $product_data_tabs['porduct-settings-option'] = array(
        'label' =>  esc_html__( 'Setting Options', 'wpautomate' ),
        'target' => 'product_setting_options',
        'class' => '',
    );
    return $product_data_tabs;
}//end of function
add_action( 'woocommerce_product_data_panels', 'wpautomate_add_product_setting_options_fields' );
function wpautomate_add_product_setting_options_fields() {
    global $woocommerce, $post;
    ?>
    <!-- id below must match target registered in above wpautomate_add_product_setting_options_tab function -->
    <div id="product_setting_options" class="panel woocommerce_options_panel">
        <?php
        woocommerce_wp_checkbox( array(
            'id'            => '_product_settings_sidebar',
            'label'         => esc_html__( 'Show Product Sidebar', 'wpautomate' ),
            'description'   => esc_html__( 'Showing Sidebar with single product page. Will take Theme Option by default, If Not edited yet', 'wpautomate' ),
            'default'       => '0',
            'desc_tip'      => false,
        ) );
        woocommerce_wp_select( array(
						'id'          => '_product_sidebar',
						'label'       => esc_html__( 'Sidebar Opions', 'wpautomate' ),
						'value'       => get_post_meta( get_the_ID(), '_product_sidebar', true ),
						'options' => array(
							'1'   => esc_html__( 'Right Sidebar', 'wpautomate' ),
							'2'   => esc_html__( 'Left Sidebar', 'wpautomate' ),
							)
						)
				);
				if(class_exists('Ze_Single_Product_Layout'))
			  {
			  	$spl_count=wp_count_posts( 'ze_spl' )->publish;
			  }
			  if ( ! function_exists( 'is_plugin_active' ) )
			  {
			      require_once trailingslashit(ABSPATH).'/wp-admin/includes/plugin.php';
			  }
			  if(class_exists('Ze_Single_Product_Layout') && $spl_count>0)
			  {
					woocommerce_wp_select( array(
							'id'          => '_product_layout',
							'label'       => esc_html__( 'Product Layout', 'wpautomate' ),
							'value'       => get_post_meta( get_the_ID(), '_product_layout', true ),
							'options' => wpautomate_single_product_layout_dropdown(),
							)
					);
				}
        ?>
    </div>
    <?php
}//end of function
add_action( 'woocommerce_process_product_meta', 'woocommerce_process_product_meta_fields_save' );
function woocommerce_process_product_meta_fields_save( $post_id )
{
    // This is the case to save custom field data of checkbox. You have to do it as per your custom fields
    $woo_checkbox = isset( $_POST['_product_settings_sidebar'] ) ? 'yes' : 'no';
    $woo_sidebar = isset( $_POST['_product_sidebar'] ) ? $_POST['_product_sidebar'] : '1';
    $woo_layout = isset( $_POST['_product_layout'] ) ? $_POST['_product_layout'] : '1';
    update_post_meta( $post_id, '_product_settings_sidebar', $woo_checkbox );
    update_post_meta( $post_id, '_product_sidebar', $woo_sidebar );
    update_post_meta( $post_id, '_product_layout', $woo_layout );
}//end of function

/***** To Control single product page related products ****/
add_filter( 'woocommerce_output_related_products_args', 'wpautomate_related_products_args' );
function wpautomate_related_products_args( $args )
{
	$number_of_releted_poduct = wpautomate_get_option('opt-related-products-number');
	$args['posts_per_page']     = $number_of_releted_poduct; // 4 related products
	return $args;
}//end of function

/**********  MAKE THE PAGINATION SAME FOR WOOCOMMERCE AND BLOG PAGE **********/
remove_action( 'woocommerce_after_shop_loop', 'woocommerce_pagination', 10 );
add_action( 'woocommerce_after_shop_loop', 'wpautomate_woocommerce_pagination', 10);
function wpautomate_woocommerce_pagination()
{
	$result=wpautomate_pagination_class();
	if($result['style']==1 || $result['style']==5)
	{
		wpautomate_pagination_block();
	}
	else
	{
		woocommerce_pagination();
  }
}//end of function
function wpautomate_single_product_layout_dropdown()
{
	$spl_posts=array();
	if ( ! function_exists( 'is_plugin_active' ) )
  {
      require_once trailingslashit(ABSPATH).'/wp-admin/includes/plugin.php';
  }
  if(class_exists('Ze_Single_Product_Layout'))
  {
  	$args = array(
  		'post_type'  => 'ze_spl',
  		'order'      => 'ASC',
  		'post_status' => 'publish',
  	);
  	$spls = new WP_Query( $args );
  	$spl_posts[0]=esc_html__('Select Product Layout','wpautomate');
  	if ( $spls->have_posts() ) : while ( $spls->have_posts() ) : $spls->the_post();
  			$spl_posts[get_the_ID()]=get_the_title();
  	endwhile;endif;
  }
  return $spl_posts;

}//end of function


if(class_exists('Ze_Single_Product_Layout'))
{
	//solution for updated woocmmerce 3.3.5
	add_action('init','wpautomate_load_template_init');
	function wpautomate_load_template_init(){
		add_filter('template_include', 'wpautomate_plugin_templates');
	}


	function wpautomate_plugin_templates( $template )
	{	
		$plugin_path='';
		if(class_exists('Ze_Single_Product_Layout'))
		{
				$reflector = new ReflectionClass('Ze_Single_Product_Layout');
				$file_name=plugin_dir_path($reflector->getFileName());
				$plugin_path=$file_name.'/';
			  	$post_types = array('product');
			  	$template_id=get_post_meta( get_the_ID(), '_product_layout', true );
			  	if (is_singular($post_types) && !empty($template_id))
			  	{
					//render custom template  for single product
			  		$template = $plugin_path . 'template/woo-single-page.php';
			  	}
			  	return  $template;
			
			
		}
		else
		{
			return;
		}			
	  	
	}//end of function
}

// add_filter('woocommerce_available_variation', 'variation_price_custom_suffix', 10, 3 );
// function variation_price_custom_suffix( $variation_data, $product, $variation ) {
//     $variation_data['price_html'] .= ' <span class="price-suffix">' . '<input type="checkbox" name="product-compare" id="product-compare" class="product-compare">Add to Compare' . '</span>  <span class="checkmark"></span>
// ';

//     return $variation_data;
// }

/**
 * @snippet       Move / ReOrder Fields @ Checkout Page, WooCommerce version 3.0+
 * @how-to        Get CustomizeWoo.com FREE
 * @compatible    Woo 3.5.3
 */
 
add_filter( 'woocommerce_billing_fields', 'wpautomate_move_checkout_email_field', 10, 1 );
 
function wpautomate_move_checkout_email_field( $address_fields ) {
    $address_fields['billing_email']['priority'] = 5;
    return $address_fields;
}
/**
 * @snippet       Set Default Billing Country @ WooCommerce Checkout Page
 * @how-to        Get CustomizeWoo.com FREE
 * @compatible    Woo 3.5.4
 */ 
add_filter( 'default_checkout_billing_country', 'wpautomate_change_default_checkout_country' ); 
function wpautomate_change_default_checkout_country() {
  return 'IN'; 
}
add_filter( 'default_checkout_billing_state', 'wpautomate_change_default_checkout_state' );  
function wpautomate_change_default_checkout_state() {
  return 'DL'; // state code
} 
