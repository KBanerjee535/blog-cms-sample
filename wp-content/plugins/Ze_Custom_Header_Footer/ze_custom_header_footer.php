<?php
/*
Plugin Name: Ze Custom Header Footer
Plugin URI: http://0effortthemes.com
Author: 0effort Theme
Author URI: http://0effortthemes.com
Version: 1.0.0
Description: Includes theme Custom Header footer. Best work with page builder like Visual Composer.
Text Domain: ze_chf
*/

if ( ! defined( 'ABSPATH' ) ) exit;
if(!defined('ZE_CHF_VERSION'))
{
 	define('ZE_CHF_VERSION', '1.0.0');
}
class Ze_Custom_Header_Footer
{
		function __construct()
		{
				$this->post_type_dir = plugin_dir_path( __FILE__ ).'post-types';
				$this->css_dir = 'css/';
				add_action( 'admin_enqueue_scripts', array($this,'ze_chf_admin_script_styles'));
				add_action( 'wp_enqueue_scripts',array($this,'ze_chf_front_script_styles') );
				$this->ze_chf_init();
		}//end of constructor
		function ze_chf_init()
		{
				// Activationg VC Elements
				foreach(glob($this->post_type_dir."/*.php") as $element)
				{
					require_once($element);
				}
		}
		function ze_chf_admin_script_styles()
		{
			//nothing to enqueue
		}
		function ze_chf_front_script_styles()
		{
			//ULTIMATE VC ADDONS MODAL JS
			if(class_exists('Ultimate_Modals'))
			{
				$bsf_dev_mode = bsf_get_option('dev_mode');
				if($bsf_dev_mode === 'enable') 
				{
					$js_path = plugins_url('Ultimate_VC_Addons/assets/js/');
					$css_path = plugins_url('Ultimate_VC_Addons/assets/css/');
					wp_enqueue_script("ultimate-modal-customizer",$js_path."modernizr-custom.js",array('jquery'),'1.1.1');
					wp_enqueue_script("ultimate-modal-classie",$js_path."classie.js",array('jquery'),'1.1.1');
					wp_enqueue_script("ultimate-modal-froogaloop2",$js_path."froogaloop2-min.js",array('jquery'),'1.1.1');
					wp_enqueue_script("ultimate-modal-snap-svg",$js_path."snap-svg.js",array('jquery'),'1.1.1');
					wp_enqueue_script("ultimate-modal",$js_path."modal.js",array('jquery', 'ultimate-modal-customizer', 'ultimate-modal-classie', 'ultimate-modal-froogaloop2', 'ultimate-modal-snap-svg' ),'1.1.1');
					wp_enqueue_script("ultimate-modal-all",plugins_url("Ultimate_VC_Addons/assets/min-js/modal-all.min.js"),array('jquery'),'1.1.1');
				}else{
					$js_path = plugins_url('Ultimate_VC_Addons/assets/min-js/');
					$css_path = plugins_url('Ultimate_VC_Addons/assets/min-css/');
					wp_register_script("ultimate-modal-all",plugins_url("../assets/min-js/modal-all.min.js",__FILE__),array('jquery'),'1.1.1');

				}

				Ultimate_VC_Addons::ultimate_register_style( 'ultimate-modal', 'modal' );
			}
			if(!class_exists("Ultimate_Google_Maps")){
				
				$api_key = get_option( 'ze-vc-api-menu' );
				$google_map_api_key='';
				if($api_key){
					if(array_key_exists('ze_vc_settings_google_map_key',$api_key))
					{
						$google_map_api_key = $api_key['ze_vc_settings_google_map_key'];					
					}
				}

				$front_js_file_path = plugins_url() . '/Ultimate_VC_Addons/assets/min-js/';
				
				//wp_enqueue_script('ultimate-vc-params',$front_js_file_path.'ultimate-params.min.js',array('jquery'), '1.1.1');
				//wp_enqueue_script('ultimate-appear',$front_js_file_path.'jquery-appear.min.js',array('jquery'), '1.1.1');
				wp_register_script('ultimate-custom',$front_js_file_path.'custom.min.js',array('jquery'), '1.1.1');
				//wp_enqueue_script("googleapis","https://maps.googleapis.com/maps/api/js?key=".$google_map_api_key,array(),'1.1.1',false);
			}
		}
		function ze_chf_get_posts_cmb_dropdown($post_type='')
		{
			$post_arr=NULL;
			$posts=get_terms( 'nav_menu', array( 'hide_empty' => true ) );
			$args = array('post_type' => $post_type,'post_staus'=> 'publish','posts_per_page' => -1);
    	$query = new WP_Query($args);

			foreach ( $query->posts as $post ){
				$post_arr[$post->ID]=$post->post_title;
			}
			return $post_arr;
		}//end of function

}//end of class

new Ze_Custom_Header_Footer;
