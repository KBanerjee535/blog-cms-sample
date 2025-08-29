<?php
function wpautomate_search_modal()
{
	require_once trailingslashit(get_template_directory()). '/template-parts/search-modal.php';
}//end of function
add_action('wpautomate_search_modal_action','wpautomate_search_modal'); // to call in footer.php
/****** ONLY TO SETUP THE DEMO ****/
function wpautomate_settings_sidebar()
{
	if(!is_admin() && wpautomate_get_option('settings-sidebar')==1)
	{
		$file_name="settings-sidebar.php";
		require_once trailingslashit(get_template_directory()).'template-parts/settings-sidebar.php';
	}
}//end of function
add_action('wpautomate_settings_sidebar_action','wpautomate_settings_sidebar'); // called in functions.php setup function

function wpautomate_header_block()
{
	$file_name="custom-header.php";
	// if((is_page() || is_single()) && !is_account_page() && !is_cart() && !is_product() && !is_checkout()&& !is_singular('post') )

	if(1)
	{
		$id = get_the_ID();
		if(is_singular('product')){
			$id  = get_post_meta(get_the_ID(),'_product_layout',true);
		}
		if(1)
		{
			$file_name="predefine-header.php";
			$header_post_id=wpautomate_get_option('header-layout-options-vc');
		}
		elseif(get_post_meta($id,'_wpautomate_page_header_option',true)==1 || get_post_meta($id,'_wpautomate_page_header_option',true)== '' )
		{
			$file_name="custom-header.php";
		}
		else
		{
			$file_name="predefine-header.php";
			$header_post_id=get_post_meta($id,'_wpautomate_page_headers',true);
		}
		if(is_tax( 'ze_questions_category' ) )
		{
			$id = get_option('page_on_front');
			$file_name="predefine-header.php";
			$header_post_id=get_post_meta($id,'_wpautomate_page_headers',true);
		}
		require_once trailingslashit(get_template_directory()). '/inc/header-styles/'.$file_name;
	}
	else
		{
			$file_name="custom-header.php";
			if(wpautomate_get_option('header-layout-options')==0)
			{
				$file_name="predefine-header.php";
				$header_post_id=wpautomate_get_option('header-layout-options-vc');
			}
			require_once trailingslashit(get_template_directory()). '/inc/header-styles/'.$file_name;
		}
}//end of function
add_action('wpautomate_header_block_action','wpautomate_header_block'); // to call in footer block

function wpautomate_menu_navigation()
{
	if(is_home())
	{
		wp_nav_menu(array('theme_location' 	=> 'primary','menu_id'=> 'main-menu','container'=>false,'fallback_cb'=>'wpautomate_menu_fallback','menu_class'=>'main-navigation'));
	}
	else
	{
		$page_menu_name=get_post_meta(get_the_ID(),'_wpautomate_page_menu',true)==''?'wpautomate-nomenu':get_post_meta(get_the_ID(),'_wpautomate_page_menu',true);
		if($page_menu_name==='wpautomate-nomenu')
 		{
			wp_nav_menu(array('theme_location' 	=> 'primary','menu_id'=> 'main-menu','container'=>false,'fallback_cb'=>'wpautomate_menu_fallback','menu_class'=>'main-navigation'));
 		}
 		else
 		{
			wp_nav_menu(array('menu_id'=> 'main-menu' , 'container'=>false, 'menu'=>$page_menu_name,'fallback_cb'=>'wpautomate_menu_fallback','menu_class'=>'main-navigation'));
		}
	}
}//end of function
add_action('wpautomate_menu_block_action','wpautomate_menu_navigation');

function wpautomate_footer_block()
{
	$file_name="default-footer.php";
	if(1)
	{
		$id=get_the_ID();
		if(class_exists( 'WooCommerce' ))
		{
			if(is_product())
			{
				$id=get_post_meta( get_the_ID(), '_product_layout', true );
			}
		}

		if(get_post_meta($id,'_wpautomate_page_footer_widget',true) != 'on')
		{

			if(get_post_meta($id,'_wpautomate_page_footer_option',true)==1 || get_post_meta($id,'_wpautomate_page_footer_option',true)== ''  )
			{

				/********* CUSTOM FOOTER WIDGET SECTION *************/
				if(get_post_meta($id,'_wpautomate_page_footer_widget_area',true)=='no-sidebar')
				{
					$file_name="default-footer.php";
				}
				else
				{
					if(1)
					{
						$footer_post_id=wpautomate_get_option('footer-widget-options-vc');

						if($footer_post_id!='')
						{
							$file_name="predefine-footer.php";
						}
					}
					else{
						$sidebar_id=get_post_meta($id,'_wpautomate_page_footer_widget_area',true)==''?'no-sidebar':get_post_meta($id,'_wpautomate_page_footer_widget_area',true);
						$file_name="custom-footer.php";
					  }
				}
			}
			else if( get_post_meta($id,'_wpautomate_page_footer_option',true)==3 )
			{

				if(wpautomate_get_option('footer-widget-options')==1)
				{
					if(wpautomate_get_option('opt-footer-widgets')=='')
					{
						$file_name="default-footer.php";
					}
					else
					{
						$sidebar_id=wpautomate_get_option('opt-footer-widgets');
						$file_name="custom-footer.php";
					}
				}
				else
				{
					$footer_post_id=wpautomate_get_option('footer-widget-options-vc');
					/********* PREDEFINED FOOTER WIDGET SECTION *************/
					if($footer_post_id!='')
					{
						$file_name="predefine-footer.php";
					}
				}
			}
			else
			{

				$footer_post_id=get_post_meta($id,'_wpautomate_page_footers',true);
				/********* PREDEFINED FOOTER WIDGET SECTION *************/
				$file_name="predefine-footer.php";
			}

			require_once trailingslashit(get_template_directory()). '/inc/footer-styles/'.$file_name;
		}
		else
		{
			return;
		}
	}
	else
	{
		if(wpautomate_get_option('footer-widget-options')==1)
		{
			if(wpautomate_get_option('opt-footer-widgets')=='')
			{
				$file_name="default-footer.php";
			}
			else
			{
				$sidebar_id=wpautomate_get_option('opt-footer-widgets');
				$file_name="custom-footer.php";
			}
		}
		else
		{
			$footer_post_id=wpautomate_get_option('footer-widget-options-vc');
			/********* PREDEFINED FOOTER WIDGET SECTION *************/
			if($footer_post_id!='')
			{
				$file_name="predefine-footer.php";
			}
		}

		require_once trailingslashit(get_template_directory()). '/inc/footer-styles/'.$file_name;
	}

}//end of function
add_action('wpautomate_footer_block_action','wpautomate_footer_block'); // to call in footer block

function wpautomate_copyright_block()
{
	$file_name="copyright.php";
	require_once trailingslashit(get_template_directory()). '/inc/footer-styles/'.$file_name;
}//end of function
add_action('wpautomate_copyright_block_action','wpautomate_copyright_block'); // to call in footer block


function wpautomate_blog_banner()
{
	$html='';
	$banner_args = array(
		'post_type' => 'post',
		'posts_per_page' => 1,
		'nopaging' => true,
		'meta_query' => array(
			array(
				'key' => 'slider_confirm',
				'value' => 'on'
			)
		)
	);
	$banner_query = new WP_Query( $banner_args );

	$html.='<div class="blog-banners col-md-12">';

		foreach ($banner_query->posts as $banners)
		{
	        $html.='<div class="blog-banner col-md-12" style="background-image:url('.get_post_meta( $banners->ID, 'single_banner', true ) .');">';
	            $html.='<div class="container">';

	                $html.='<div class="col-md-6">';
	                    $html.= '<h1 class="banner-title"><a href="'.get_the_permalink($banners->ID).'"style="color:'.get_post_meta( $banners->ID, 'banner_title_color', true ).';border-bottom:2px solid '.get_post_meta( $banners->ID, 'banner_title_color', true ).'">'. $banners->post_title.'</a></h1>';
	                    $html.='<div class="posted-by"><div class="post-author"> <a style="color:'.get_post_meta( $banners->ID, 'banner_meta_color', true ).'" href="'.get_author_posts_url($banners->post_author).'">by '.get_the_author_meta('display_name',$banners->post_author)." " .'  </a></div>';
	                    $posted = get_the_time('U',$allpost->ID);
	                    $html.='<div class="post-date" style="color:'.get_post_meta( $banners->ID, 'banner_meta_color', true ).'"> <span>.</span>     '.human_time_diff($posted,current_time('U')).' ago</div></div>';
	                $html.='</div>';

	            $html.='</div>';
			$html.='</div>';

		}
	$html.='</div>';
	echo $html;
		wp_reset_postdata();


}//end of fucntion
add_action('wpautomate_blog_banner_action','wpautomate_blog_banner'); // to call in footer block