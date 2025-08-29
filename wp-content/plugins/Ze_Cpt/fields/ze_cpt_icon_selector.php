<?php

if(class_exists('Ze_VC_Addons'))
{	
		
	function ze_cpt_icons()
	{
		$icon_set=array();
		foreach(glob(ZE_VC_PLUGIN_CUSTOM_ICON_DIR."/*-icon.php") as $element)
		{
			require($element);
		}	
		$icons=array();
		foreach($icon_set as $k => $font)
		{
			$arr_key=strtolower(str_replace(' ','-',$k));
			$icons[$arr_key]['name']=$k;
			foreach($font as $fontk => $font_name)
			{	
				$fk=array_keys($font_name);					
				$icons[$arr_key]['icons'][$fk[0]]=$fk[0];
			}
		}
		return $icons;
	}//end of function
	add_action( 'cmb2_render_icon_dropdown', 'ze_cpt_icon_dropdown', 10, 5 );
	function ze_cpt_icon_dropdown( $field_args, $escaped_value, $object_id, $object_type, $field_type_object )
	{
		global $post;
		if(!class_exists( 'Redux' ) ) 
		{
			return;
		}
		foreach(glob(ZE_VC_PLUGIN_CUSTOM_ICON_DIR."css/*.css") as $element)
		{
			$icon_handler=pathinfo($element,PATHINFO_FILENAME);
			$icon_style_file_path=ZE_VC_PLUGIN_CUSTOM_ICON_PATH.'css/'.$icon_handler.'.css';
			wp_enqueue_style( $icon_handler, $icon_style_file_path, array(), 'v1' );
		}

		wp_enqueue_style( 'select-style', get_template_directory_uri(). '/admin/redux-extensions/extensions/vendor_support/vendor/select2/select2.css');
		wp_enqueue_script( 'select-js', get_template_directory_uri(). '/admin/redux-extensions/extensions/vendor_support/vendor/select2/select2.js', array( 'jquery' ), '1.1.5',true );
		wp_enqueue_script( 'select-custom',  ZE_CPT_PLUGIN_JS_URI.'/ze_cpt_custom.js', array( 'select-js' ), '1.0',true );

		$select=get_post_meta($post->ID,$field_args->args['id'],true);
		$name=$field_args->args['id'];
		echo ze_cpt_icon_meta($select,$name);
	}
	add_filter( 'cmb2_validate_icon_dropdown', 'ze_cpt_cmb2_validate_icon_dropdown',10,2 );
	function ze_cpt_cmb2_validate_icon_dropdown( $override_value, $value )
	{
	    return $value;
	}
	function ze_cpt_icon_meta( $select,$name)
	{
			global $post;			
			$icons=ze_cpt_icons(); //return icon classes
			$str='<select name="'.esc_attr($name).'" id="mse_social_list_'.esc_attr($post->ID).'" class="input-block-level wpmse_select2" style="width:350px;">';
			$str.='<option value="0"> Select Icons </option>';
			foreach($icons as $k=>$icon)
			{				
				$str.='<optgroup label="'.$icon['name'].'">';
				foreach($icon['icons'] as $class_name)
				{
					$selected="";
					if($class_name==$select)
					{
						$selected="selected";
					}
					$str.='<option value="'.$class_name.'" data-icon="'.$class_name.'" '.esc_attr($selected).'> '.ucwords(str_replace('_',' ',str_replace('-',' ',$class_name))).'</option>';
				}	
				$str.='</optgroup>';			
			}
			$str.='</select>';
			$str.='<span style="float:left;">';
			if($select!='')
			{
				$str.='<i class="'.$select.'"></i>';
			}
			$str.='</span>';
			return $str;
	}//end of function

}//if ze vc addons