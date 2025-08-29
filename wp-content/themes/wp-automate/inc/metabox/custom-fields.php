<?php

/*=========================================
	Custom Field for CMB2
==========================================*/
class wpautomate_cmb2_custom_fields
{
	const VERSION = '0.1.0';
	public function __construct()
	{
		add_action( 'cmb2_render_rgba_colorpicker',array($this,'wpautomate_render_color_picker'), 10, 5 );
		add_action( 'admin_enqueue_scripts', array($this,'wpautomate_rgba_colorpicker_admin_scripts'));
		/**** FOR SLIDER ***/
		add_filter( 'cmb2_render_own_slider',  array( $this, 'wpautomate_slider_field' ), 10, 5 );
	}//end of function
	public function wpautomate_render_color_picker( $field, $field_escaped_value, $field_object_id, $field_object_type, $field_type_object )
	{
	    printf('%s', $field_type_object->input( array(
	      'class'              => 'cmb2-colorpicker color-picker',
	      'data-default-color' => $field->args( 'default' ),
	      'data-alpha'         => 'true',
	    ) ));
	}//end of function
	public function wpautomate_rgba_colorpicker_admin_scripts()
	{
	    wp_enqueue_style( 'wp-color-picker' );
	    wp_enqueue_script( 'wpautomate-cmb2-rgba-picker-js', get_stylesheet_directory_uri() . '/inc/extensions/CMB2/js/wp-color-picker-alpha.js', array( 'wp-color-picker' ), self::VERSION, true );	    
	}//end of function

	public function wpautomate_slider_field( $field, $field_escaped_value, $field_object_id, $field_object_type, $field_type_object ) {
		// Only enqueue scripts if field is used.
		$this->wpautomate_slider_admin_scripts();
		echo '<div class="own-slider-field"></div>';
		printf('%s',$field_type_object->input( array(
			'type'       => 'hidden',
			'class'      => 'own-slider-field-value',
			'readonly'   => 'readonly',
			'data-start' => absint( $field_escaped_value ),
			'data-min'   => $field->min(),
			'data-max'   => $field->max(),
			'desc'       => '',
		) ));
		echo '<span class="own-slider-field-value-display">'. $field->value_label() .' <span class="own-slider-field-value-text"></span></span>';
		$field_type_object->_desc( true, true );
	}
	public function wpautomate_slider_admin_scripts() {
		wp_enqueue_script( 'cmb2_field_slider_js',  get_template_directory_uri().'/inc/metabox/js/cmb2_field_slider.js', array( 'jquery', 'jquery-ui-slider' ), self::VERSION );
		wp_register_style( 'jqueryui', get_template_directory_uri().'/css/jquery-ui.css', array(), '1.0' );
		wp_enqueue_style( 'cmb2_field_slider_css', get_template_directory_uri().'/inc/metabox/css/cmb2_field_slider.css', array( 'jqueryui' ), self::VERSION );
	}

}//end of class
new wpautomate_cmb2_custom_fields();
