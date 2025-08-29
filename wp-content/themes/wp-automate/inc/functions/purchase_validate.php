<?php

class Wpautomate_Validate_Purchase
{
	private $item_id;
	function __construct()
	{
		$this->item_id=0;
	}//end of function
	function wpautomate_plugins_url($slug,$local=0)
	{
		$purchase_code=$this->wpautomate_is_validate();

		$pc_url=$this->wpautomate_get_url();
		$set_url='';
		if($local==1)
		{
			$set_url=get_template_directory_uri().'/inc/plugin-activation/plugins/'.$slug.'.zip';
			return $set_url;
		}
		if($purchase_code['is_validate']!=1)
		{
			return 'Prepackaged';
		}
		else
		{
			$set_url=$pc_url['url'].'?plugin_slug='.$slug.'&pc_token='.$pc_url['pc_token'];
			return $set_url;
		}
	}
	function wpautomate_get_validated($purchase_code)
	{
			$theme = wp_get_theme();
			$prefix=$theme->get( 'TextDomain' );
			$result_from_json_url = wp_remote_get('http://wp.0effortthemes.com/plugins/check.php?purchase_code='.$purchase_code);
			$result_from_json=wp_remote_retrieve_body($result_from_json_url);
			$result_obj=json_decode($result_from_json,true);

			if ( $result_obj['verify-purchase']['item_name']!='')
			{
				$db_var_name='__site_trans__'.$prefix.'__pc_ver';
				$db_var_url='__site_trans__'.$prefix.'__pc_url';
				$db_var_val['url']=$result_obj['verify-purchase']['pc_url'];
				$db_var_val['pc_token']=$result_obj['verify-purchase']['pc_token'];

				$data['purchase_code']=$purchase_code;
				$data['buyer']=$result_obj['verify-purchase']['buyer'];
				$data['item_id']=$result_obj['verify-purchase']['item_id'];
				$data['is_validate']=1;
				update_option($db_var_name,$data);
				update_option($db_var_url,$db_var_val);
				return 1;
			}
			else
			{
				return 0;
			}
	}//end of function
	function wpautomate_is_validate()
	{
		$theme = wp_get_theme();
		$prefix=$theme->get( 'TextDomain' );
		$db_var_name='__site_trans__'.$prefix.'__pc_ver';
		$data=get_option($db_var_name);

		/******** PLEASE DELETE THIS SECTION ONCE APPROVED : START ****/
		if($this->item_id==0)
		{
			$data['is_validate']=1;
			$db_var_url='__site_trans__'.$prefix.'__pc_url';
			$db_var_val['pc_token']='a0e0a88869f3f3babbc2ed88d288d963'; //wpautomate
			$db_var_val['url']=esc_html__('http://','wpautomate').'wp.0effortthemes.com/plugins/plugins.php';
			update_option($db_var_url,$db_var_val);
		}
		/******** PLEASE DELETE THIS SECTION ONCE APPROVED : END ****/

		return $data;
	}//end of function
	function wpautomate_get_url()
	{
		$theme = wp_get_theme();
		$prefix=$theme->get( 'TextDomain' );
		$db_var_url='__site_trans__'.$prefix.'__pc_url';
		$data=get_option($db_var_url);

		return $data;
	}//end of function
}//end of class
