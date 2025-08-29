<?php

		/**
		 * For full documentation, please visit: http://docs.reduxframework.com/
		 * For a more extensive sample-config file, you may look at:
		 * https://github.com/reduxframework/redux-framework/blob/master/sample/sample-config.php
		 */

		if ( ! class_exists( 'Redux' ) ) {
			return;
		}

		// This is your option name where all the Redux data is stored.
		$opt_name = "theme_options";
		//if changed please change the same in admin/redux-extensions/extensions-init.php

		/**
		 * ---> SET ARGUMENTS
		 * All the possible arguments for Redux.
		 * For full documentation on arguments, please refer to: https://github.com/ReduxFramework/ReduxFramework/wiki/Arguments
		 * */

		$theme = wp_get_theme(); // For use with some settings. Not necessary.
		$inc_assets = get_template_directory_uri().'/inc/assests';
		$inc_images = $inc_assets . '/images/';

		$args = array(
			'opt_name' => 'theme_options',
			'footer_credit'  => '0effortthemes Options panel v1',
			'use_cdn' => false,
			'display_name' => '<div><img src="'.get_template_directory_uri().'/images/theme-logo.png"></div><div class="text-left">'.esc_html__('Theme Options','wpautomate').'</div>',
			'display_version' => $theme->get('Version') ,
			'page_title' => 'Theme Options Panel',
			'update_notice' => TRUE,
			'admin_bar' => TRUE,
			'menu_type' => 'menu',
			'menu_title' => 'Theme Options',
			'allow_sub_menu' => TRUE,
			'page_parent_post_type' => 'your_post_type',
			'default_mark' => '*',
			'customizer' => true,
				// Options need to true for developer
			'dev_mode' => false,
			'show_options_object' => false,
				//
			'hints' => array(
				'icon_position' => 'right',
				'icon_size' => 'normal',
				'tip_style' => array(
					'color' => 'light',
				),
				'tip_position' => array(
					'my' => 'top left',
					'at' => 'bottom right',
				),
				'tip_effect' => array(
					'show' => array(
						'duration' => '500',
						'event' => 'mouseover',
					),
					'hide' => array(
						'duration' => '500',
						'event' => 'mouseleave unfocus',
					),
				),
			),
			'output' => TRUE,
			'output_tag' => TRUE,
			'settings_api' => TRUE,
			'cdn_check_time' => '1440',
			'compiler' => TRUE,
			'page_permissions' => 'manage_options',
			'page_slug'            => 'theme_options',
			'save_defaults' => TRUE,
			'show_import_export' => TRUE,
			'database' => 'options',
			'transient_time' => '3600',
			'network_sites' => TRUE,
		);


		Redux::setArgs( $opt_name, $args );



		/*
		 *
		 * ---> START SECTIONS
		 *
		 */


		/****************  GENERAL SETTINGS STARTS *******/
		Redux::setSection( $opt_name, array(
			'title'  => esc_html__( 'General Settings', 'wpautomate' ),
			'id'     => 'general-settings',
			'icon'   => 'el el-cog',
		) );

		Redux::setSection( $opt_name, array(
			'title'      => esc_html__( 'Site Options', 'wpautomate' ),
			'id'         => 'site-layout-section',
			'icon'       => 'el-icon-list',
			'subsection'=> true,
			'fields'     => array(

				array(
					'id'        => 'layout-settings',
					'type'      => 'button_set',
					'title'     => esc_html__('Layout', 'wpautomate'),
					'options' => array(
						'1' => 'Full Width',
						'2' => 'Default Width',
						'3' => 'Box Layout'
					),
					'default'   => 2
				),
				array(
					'id'        => 'default-width-start',
					'type'      => 'section',
					'title'     => esc_html__('Default Layout Settngs', 'wpautomate'),
					'indent'    => true,
					'required'  => array('layout-settings', "=", 2),
				),

				array(
					'id' => 'default-layout-content-width',
					'type' => 'slider',
					'title' => esc_html__('Container Width', 'wpautomate'),
					"default" => 1170,
					"min" => 960,
					"step" => 10,
					"max" => 1200,
					'display_value' => 'text'
				),


				array(
					'id'        => 'default-width-end',
					'type'      => 'section',
					'indent'    => false,
					'required'  => array('layout-settings', "=", 2),
				),
				array(
					'id'        => 'box-width-start',
					'type'      => 'section',
					'title'     => esc_html__('Box Layout Settngs', 'wpautomate'),
					'indent'    => true,
					'required'  => array('layout-settings', "=", 3),
				),

				array(
					'id' => 'box-layout-content-width',
					'type' => 'slider',
					'title' => esc_html__('Container Width', 'wpautomate'),
					"default" => 1170,
					"min" => 960,
					"step" => 50,
					"max" => 1200,
					'display_value' => 'text'
				),


				array(
					'id'        => 'box-width-end',
					'type'      => 'section',
					'indent'    => false,
					'required'  => array('layout-settings', "=", 3),
				),

				

				array(
					'id' => 'opt-searchoption-switch',
					'type' => 'switch',
					'title' => esc_html__('Search', 'wpautomate'),
					'subtitle' => esc_html__('Add search option to menu.[ Only Appear if Primary Menu is set ]', 'wpautomate'),
					'on' => 'Enable',
					'off' => 'Disable',
				),
				array(
					'id'        => 'opt-breadcrumb',
					'type' => 'switch',
					'title'     => esc_html__('Breadcrumb in Pages and Posts', 'wpautomate'),
					'subtitle'  => esc_html__('can be overriden by page and post settings', 'wpautomate'),
					'on' => 'Enable',
					'off' => 'Disable',
					'default'   => 0
				),
				array(
					'id'        => 'site-loader',
					'type'      => 'switch',
					'title'     => esc_html__('Site Loader', 'wpautomate'),
					'on'       => 'Yes',
					'off'        => 'No',
					'default'   => 0
				),
				array(
					'id'        => 'site-loader-start',
					'type'      => 'section',
					'title'     => esc_html__('Site Loader Settings', 'wpautomate'),
					'indent'    => true,
					'required'  => array('site-loader', "=", 1),
				),
				array(
					'id'        => 'site-loader-bgcolor',
					'type'      => 'color',
					'title'     => esc_html__('Loader Background Color', 'wpautomate'),
					'default'  => '#000000',
					'validate' => 'color',
					'transparent'=>false,
				),
				array(
					'id'       => 'site-loader-type',
					'type'     => 'button_set',
					'options' => array(
						'1' => 'Predefined CSS Loader',
						'2' => 'Image Loader',
						'3' => 'Custom Loader Code'
					),
					'default' => 1,
				),

				array(
					'id'        => 'site-loader-css',
					'type'      => 'select',
					'title'     => esc_html__('Predefined CSS Loader', 'wpautomate'),
					'subtitle'  => esc_html__('All Css loader has been taken fron Spinkit', 'wpautomate'),
					'options'   => array(
						'1' => 'Rotate Plane',
						'2' =>'Single Bounce',
						'3' => 'Double Bounce',
						'4' => 'Rectangle',
						'5'=>'Cube',
						'6'=>'Cube Grid',
						'7'=>'Cube Folding',
						'8'=>'Scaleout',
					),
					'default' => 1,
					'required'  => array('site-loader-type', "=", '1'),
				),
				array(
					'id'       => 'site-loader-image',
					'type'     => 'media',
					'url'      => true,
					'title'    => esc_html__('Site Loader Image', 'wpautomate'),
					'required'  => array('site-loader-type', "=", '2'),
				),

				array(
					'id'        => 'site-loader-custom-css',
					'type'      => 'ace_editor',
					'title'     => esc_html__('Custom CSS Code for Loader', 'wpautomate'),
					'subtitle'  => esc_html__('Paste your CSS code here.', 'wpautomate'),
					'mode'      => 'css',
					'theme'     => 'monokai',
					'required'  => array('site-loader-type', "=", '3'),
				),
				array(
					'id'        => 'site-loader-custom-html',
					'type'      => 'textarea',
					'title'     => esc_html__('Custom HTML Code for Loader', 'wpautomate'),
					'subtitle'  => esc_html__('Paste your HTML code here.', 'wpautomate'),
					'required'  => array('site-loader-type', "=", '3'),
				),

				array(
					'id'        => 'site-loader-end',
					'type'      => 'section',
					'indent'    => false,
					'required'  => array('site-loader', "=", 1),
				),

			),

));


Redux::setSection( $opt_name, array(
	'title'      => esc_html__( 'Logo', 'wpautomate' ),
	'desc'  => 'Can be overriden by page settings',
	'id'         => 'logo-section',
	'icon'       => 'el-icon-list',
	'subsection'=> true,
	'fields'     => array(

		array(
			'id'        => 'logo-settings',
			'type'      => 'switch',
			'title'     => esc_html__('Logo Options', 'wpautomate'),
			'on'       => 'Image Logo',
			'off'        => 'Text Logo',
			'default'   => 1
		),
		array(
			'id'        => 'logo-image-start',
			'type'      => 'section',
			'title'     => esc_html__('Image Logo', 'wpautomate'),
			'indent'    => true,
			'required'  => array('logo-settings', "=", 1),
		),
		array(
			'id'       => 'opt-main-logo',
			'type'     => 'media',
			'url'      => true,
			'title'    => esc_html__('Logo', 'wpautomate'),
		),
		array(
			'id'       => 'opt-retina-main-logo',
			'type'     => 'media',
			'url'      => true,
			'title'    => esc_html__('Retina Logo', 'wpautomate'),
		),

		array(
			'id'        => 'mobile-logo-settings',
			'type'      => 'switch',
			'title'     => esc_html__('Show Logo in Mobile', 'wpautomate'),
			'on'       => 'Show',
			'off'        => 'Hide',
			'default'   => 1
		),

		array(
			'id'        => 'mobile-logo-start',
			'type'      => 'section',
			'indent'    => true,
			'required'  => array(array('logo-settings', "=", 1),array('mobile-logo-settings', "=", 1)),
		),
		array(
			'id'    => 'opt-mobile-logo',
			'type'  => 'media',
			'url'      => true,
			'indent'    => true,
			'title' => esc_html__('Mobile Logo', 'wpautomate'),
		),
		array(
			'id'        => 'mobile-logo-end',
			'type'      => 'section',
			'indent'    => false,
			'required'  => array(array('logo-settings', "=", 1),array('mobile-logo-settings', "=", 1)),
		),

		array(
			'id'        => 'logo-image-end',
			'type'      => 'section',
			'indent'    => false,
			'required'  => array('logo-settings', "=", 1),
		),
		array(
			'id'        => 'logo-text-start',
			'type'      => 'section',
			'title'     => esc_html__('Text Logo', 'wpautomate'),
			'indent'    => true,
			'required'  => array('logo-settings', "=", 0),
		),
		array(
			'id'       => 'opt-text-main-logo',
			'type'     => 'text',
			'default'  => get_bloginfo('name'),
			'title'    => esc_html__('Text', 'wpautomate'),
		),
		array(
			'id'          => 'logo-text-style',
			'type'        => 'typography',
			'title'       => esc_html__('Text Logo Font styles', 'wpautomate'),
			'google'      => true,
			'font-backup' => true,
			'line-height' => false,
			'units'       =>'px',
			'preview'     => true,
			'text-align'  => false,
			'color'       => true,
		),
		array(
			'id'        => 'logo-text-end',
			'type'      => 'section',
			'indent'    => false,
			'required'  => array('logo-settings', "=", 0),
		),
	)
));
Redux::setSection( $opt_name, array(
	'title'      => esc_html__( 'Favicon', 'wpautomate' ),
	'id'         => 'favicon-section',
	'icon'       => 'el-icon-list',
	'subsection'=> true,
	'fields'     => array(

		array(
			'id'       => 'opt-main-favicon',
			'type'     => 'media',
			'url'      => true,
			'title'    => esc_html__('Favicon', 'wpautomate'),
			'desc'     => esc_html__('favicon.ico 32x32 pixels', 'wpautomate'),
		),
		array(
			'id'       => 'opt-main-appletuch-favicon',
			'type'     => 'media',
			'url'      => true,
			'title'    => esc_html__('Apple Touch Icon', 'wpautomate'),
			'desc'     => esc_html__('apple-touch-icon.png 180x180 pixels', 'wpautomate'),
		),
	),

));

Redux::setSection( $opt_name, array(
	'title'      => esc_html__( 'Pagination', 'wpautomate' ),
	'desc'			=> esc_html__('only for blog and archive pages','wpautomate'),
	'id'         => 'pagination-section',
	'icon'       => 'el-icon-list',
	'subsection'=> true,
	'fields'     => array(

		array(
			'id'        => 'opt-pagination-style',
			'type'      => 'image_select',
			'title'     => esc_html__('Pagination Types', 'wpautomate'),
			'desc'			=> esc_html__('WooCommerce pagination will be same if Option 1 or 2 is selected','wpautomate'),
			'options'   => array(
				'1' => array('alt' => 'Default Pagination',   'title' => 'Default Pagination',     'img' =>get_template_directory_uri() . '/images/pagination/default.jpg'),
				'5' => array('alt' => 'Shapes',   'title' => 'Shapes',     'img' => get_template_directory_uri() . '/images/pagination/shapes.jpg'),
				'2' => array('alt' => 'Old Style Pagination',   'title' => 'Old Style Pagination',     'img' => get_template_directory_uri() . '/images/pagination/02.jpg'),
				'3' => array('alt' => 'Load More..',   'title' => 'Load More..',     'img' => get_template_directory_uri() . '/images/pagination/03.jpg'),
				'4' => array('alt' => 'Unlimited Scroll',   'title' => 'Unlimited Scroll',     'img' => get_template_directory_uri() . '/images/pagination/04.jpg'),
			),
			'default'   => '1'
		),
		array(
			'id'        => 'load-more-start',
			'type'      => 'section',
			'title'     => esc_html__('Pagination Styles', 'wpautomate'),
			'indent'    => true,
		),
		array(
			'id'            => 'load-more-typography',
			'type'          => 'typography',
			'title'         => esc_html__('Font Styles and Size', 'wpautomate'),
															//'compiler'      => true,  // Use if you want to hook in your own CSS compiler
															'google'        => true,    // Disable google fonts. Won't work if you haven't defined your google api key
															//'font-backup'   => true,    // Select a backup non-google font in addition to a google font
															'font-style'    => true, // Includes font-style and weight. Can use font-style or font-weight to declare
															'subsets'       => false, // Only appears if google is true and subsets not set to false
															'font-size'     => true,
															'line-height'   => false,
															'text-align'=>false,
															'color'=>false,
															'all_styles'    => true,    // Enable all Google Font style/weight variations to be added to the page
															'compiler'      => array('.load-more-text,.pagination-style-2 a,span.page-numbers,a.page-numbers'), // An array of CSS selectors to apply this font style to dynamically
															'units'         => 'px', // Defaults to px
															'required'  => array('opt-pagination-style', "!=", 5),
														),
		array(
			'id'   => 'pagination-font-color',
			'type' => 'color',
			'title' => esc_html__('Pagination Font Color','wpautomate'),
			'transparent' => false,
			'default'  => '#ffffff',
			'compiler'    => array('color' => '.load-more-text,.pagination-style-2 a,.pagination-style-1 a,.pagination-info ','background-color' => '.sk-wave .sk-rect'),
		),
		array(
			'id'   => 'pagination-bg-color',
			'type' => 'color',
			'title' => esc_html__('Pagination Backgorund Color','wpautomate'),
			'transparent' => false,
			'default'  => '#f58752',
			'compiler'    => array('background-color'=>'.wpautomate-ajax-loadmore, .pagination-style-2 a,.pagination-style-1 a.page-numbers,.pagination-style-5 a.page-numbers')
		),
		array(
			'id'   => 'pagination-hover-font-color',
			'type' => 'color',
			'title' => esc_html__('Pagination Hover Font Color','wpautomate'),
			'transparent' => false,
			'default'  => '#f58752',
			'required'  => array('opt-pagination-style', "!=", array(5)),
		),
		array(
			'id'   => 'pagination-hover-bg-color',
			'type' => 'color',
			'title' => esc_html__('Pagination Hover Backgorund Color','wpautomate'),
			'transparent' => false,
			'default'  => '#ffffff',
		),
		/*******  ACTIVE PAGE COLOR STARTS ****/
		array(
			'id'   => 'active-font-color',
			'type' => 'color',
			'title' => esc_html__('Active Page Font Color','wpautomate'),
			'transparent' => false,
			'default'  => '#f58752',
			'compiler'    => array('color'=>'.page-numbers.current'),
			'required'  => array('opt-pagination-style', "=", array(1)),
		),
		array(
			'id'   => 'active-bg-color',
			'type' => 'color',
			'title' => esc_html__('Active Page Backgorund Color','wpautomate'),
			'transparent' => false,
			'default'  => '#ffffff',
			'compiler'    => array('background-color'=>'.page-numbers.current'),
			'required'  => array('opt-pagination-style', "=", array(1,5)),
		),
		array(
			'id'   => 'active-hover-font-color',
			'type' => 'color',
			'title' => esc_html__('Active Page Hover Font Color','wpautomate'),
			'transparent' => false,
			'default'  => '#f58752',
			'required'  => array('opt-pagination-style', "=", array(1)),
		),
		array(
			'id'   => 'active-hover-bg-color',
			'type' => 'color',
			'title' => esc_html__('Active Page Hover Background Color','wpautomate'),
			'transparent' => false,
			'default'  => '#ffffff',
			'required'  => array('opt-pagination-style', "=", array(1,5)),
		),
		/*******  ACTIVE PAGE COLOR STARTS ****/
		array(
			'id'        => 'load-more-text',
			'type'      => 'text',
			'title'     => esc_html__('Load More Text', 'wpautomate'),
			'default'		=> esc_html__('Load More..','wpautomate'),
			'desc'			=> esc_html__('Only "i" tag and class attribute are allowed with texts','wpautomate'),
			'required'  => array('opt-pagination-style', "=", 3),
		),
		/***** ONLY FOR SHAPES STARTS****/
		array(
			'id'       => 'shapes-choices',
			'type'     => 'select',
			'title'    => esc_html__('Shape Options', 'wpautomate'),
			'desc'     => esc_html__('shape option to shown as pagination shapes', 'wpautomate'),
			'options'  => array(
				'1' => 'Circle',
				'2' => 'Square',
			),
			'default'=>'1',
			'required'  => array('opt-pagination-style', "=", 5),
		),
		array(
			'id'        => 'shapes-more-text',
			'type'      => 'text',
			'title'     => esc_html__('Text with shapes', 'wpautomate'),
			'default'		=> esc_html__('View more posts <i class="fa fa-long-arrow-right"></i>','wpautomate'),
			'desc'			=> esc_html__('Only "i" tag and class attribute are allowed with texts','wpautomate'),
			'required'  => array('opt-pagination-style', "=", 5),
		),
		/***** ONLY FOR SHAPES ENDS****/

		/****** FOR NUMERIC PAGINATION STARTS*****/
		array(
			'id'        => 'prev-text',
			'type'      => 'text',
			'title'     => esc_html__('Prev Text', 'wpautomate'),
			'default'		=> esc_html__('Previous','wpautomate'),
			'desc'			=> esc_html__('Only "i" tag and class attribute are allowed with texts','wpautomate'),
			'required'  => array('opt-pagination-style', "=", 1),
		),
		array(
			'id'        => 'next-text',
			'type'      => 'text',
			'title'     => esc_html__('Next Text', 'wpautomate'),
			'default'		=> esc_html__('Next','wpautomate'),
			'desc'			=> esc_html__('Only "i" tag and class attribute are allowed with texts','wpautomate'),
			'required'  => array('opt-pagination-style', "=", 1),
		),
		array(
			'id'   => 'prevnext-fg-color',
			'type' => 'color',
			'title' => esc_html__('Previous Next Font Color','wpautomate'),
			'transparent' => false,
			'default'  => '#f58752',
			'compiler'    => array('color'=>'.pagination-style-1 a.page-numbers.next,.pagination-style-1 a.page-numbers.prev'),
			'required'  => array('opt-pagination-style', "=", 1),
		),
		array(
			'id'   => 'prevnext-bg-color',
			'type' => 'color',
			'title' => esc_html__('Previous Next Background Color','wpautomate'),
			'transparent' => false,
			'default'  => '#ffffff',
			'compiler'    => array('background-color'=>'.pagination-style-1 a.page-numbers.next,.pagination-style-1 a.page-numbers.prev'),
			'required'  => array('opt-pagination-style', "=", 1),
		),
		/****** FOR NUMERIC PAGINATION END*****/

		array(
			'id'        => 'older-text',
			'type'      => 'text',
			'title'     => esc_html__('Older Posts Text', 'wpautomate'),
			'default'		=> esc_html__('Older Entries','wpautomate'),
			'desc'			=> esc_html__('Only "i" tag and class attribute are allowed with texts','wpautomate'),
			'required'  => array('opt-pagination-style', "=", 2),
		),
		array(
			'id'        => 'newer-text',
			'type'      => 'text',
			'title'     => esc_html__('Newer Posts Text', 'wpautomate'),
			'default'		=> esc_html__('Newer Entries','wpautomate'),
			'desc'			=> esc_html__('Only "i" tag and class attribute are allowed with texts','wpautomate'),
			'required'  => array('opt-pagination-style', "=", 2),
		),
		array(
			'id'        => 'load-more-end',
			'type'      => 'section',
			'indent'    => false,
		),
	),

));


if(count(wpautomate_available_languages())>1)
{
	Redux::setSection( $opt_name, array(
		'title'      => esc_html__( 'Languages', 'wpautomate' ),
		'id'         => 'available-language',
		'icon'       => 'el-icon-list',
		'subsection'=> true,
		'fields'     => array(
			wpautomate_languages_dropdown('site-lang'),
		),

	));
}


Redux::setSection( $opt_name, array(
	'title'      => esc_html__( 'Widget Area', 'wpautomate' ),
	'id'         => 'widget-area',
	'icon'       => 'el-icon-list',
	'subsection'=> true,
	'fields'     => array(
		array(
			'id'       => 'opt-widget-area',
			'type'     => 'multi_text',
			'title'    => esc_html__( 'Widget Area', 'wpautomate' ),
			'subtitle' => esc_html__( 'Add widget areas name', 'wpautomate' ),
			'validate' => 'unique_slug',
			'add_text' => esc_html__('Add New Widget Area','wpautomate'),

		),
	),

));




/****************  GENERAL SETTINGS ENDS *******/



/****** FONT AND STYILING STARTS *****/
Redux::setSection( $opt_name, array(
	'title'      => esc_html__( 'Fonts & Styling', 'wpautomate' ),
	'id'         => 'section-styling-settings',
	'icon'       => 'el-icon-fontsize',
	'fields'     => array(

		array(
			'id'            => 'opt-typography-h1',
			'type'          => 'typography',
			'title'         => esc_html__('H1 Font, size and color', 'wpautomate'),
							//'compiler'      => true,  // Use if you want to hook in your own CSS compiler
							'google'        => true,    // Disable google fonts. Won't work if you haven't defined your google api key
							//'font-backup'   => true,    // Select a backup non-google font in addition to a google font
							'font-style'    => true, // Includes font-style and weight. Can use font-style or font-weight to declare
							'subsets'       => false, // Only appears if google is true and subsets not set to false
							//'font-size'     => false,
							'line-height'   => false,
							//'color'=>true,
							'text-align'=>false,
							'all_styles'    => true,    // Enable all Google Font style/weight variations to be added to the page
							'output'        => array('h2.site-description, .entry-title'), // An array of CSS selectors to apply this font style to dynamically
							'compiler'      => array('h2.site-description-compiler'), // An array of CSS selectors to apply this font style to dynamically
							'units'         => 'px', // Defaults to px
							'subtitle'      => esc_html__('Typography option with each property can be called individually.', 'wpautomate'),

						),


		array(
			'id'            => 'opt-typography-h2',
			'type'          => 'typography',
			'title'         => esc_html__('H2 Font, size and color', 'wpautomate'),
							//'compiler'      => true,  // Use if you want to hook in your own CSS compiler
							'google'        => true,    // Disable google fonts. Won't work if you haven't defined your google api key
							//'font-backup'   => true,    // Select a backup non-google font in addition to a google font
							'font-style'    => true, // Includes font-style and weight. Can use font-style or font-weight to declare
							'subsets'       => false, // Only appears if google is true and subsets not set to false
							//'font-size'     => false,
							'line-height'   => false,
							'text-align'=>false,
							'all_styles'    => true,    // Enable all Google Font style/weight variations to be added to the page
							'output'        => array('h2'), // An array of CSS selectors to apply this font style to dynamically
							'compiler'      => array('h2'), // An array of CSS selectors to apply this font style to dynamically
							'units'         => 'px', // Defaults to px
							'subtitle'      => esc_html__('Typography option with each property can be called individually.', 'wpautomate'),

						),

		array(
			'id'            => 'opt-typography-h3',
			'type'          => 'typography',
			'title'         => esc_html__('H3 Font, size and color', 'wpautomate'),
							//'compiler'      => true,  // Use if you want to hook in your own CSS compiler
							'google'        => true,    // Disable google fonts. Won't work if you haven't defined your google api key
							//'font-backup'   => true,    // Select a backup non-google font in addition to a google font
							'font-style'    => true, // Includes font-style and weight. Can use font-style or font-weight to declare
							'subsets'       => false, // Only appears if google is true and subsets not set to false
							//'font-size'     => false,
							'line-height'   => false,
							'text-align'=>false,
							'all_styles'    => true,    // Enable all Google Font style/weight variations to be added to the page
							'output'        => array('h3.site-description, .entry-title'), // An array of CSS selectors to apply this font style to dynamically
							'compiler'      => array('h3.site-description-compiler'), // An array of CSS selectors to apply this font style to dynamically
							'units'         => 'px', // Defaults to px
							'subtitle'      => esc_html__('Typography option with each property can be called individually.', 'wpautomate'),

						),

		array(
			'id'            => 'opt-typography-h4',
			'type'          => 'typography',
			'title'         => esc_html__('H4 Font, size and color', 'wpautomate'),
							//'compiler'      => true,  // Use if you want to hook in your own CSS compiler
							'google'        => true,    // Disable google fonts. Won't work if you haven't defined your google api key
							//'font-backup'   => true,    // Select a backup non-google font in addition to a google font
							'font-style'    => true, // Includes font-style and weight. Can use font-style or font-weight to declare
							'subsets'       => false, // Only appears if google is true and subsets not set to false
							//'font-size'     => false,
							'line-height'   => false,
							'text-align'=>false,
							'all_styles'    => true,    // Enable all Google Font style/weight variations to be added to the page
							'output'        => array('h4.site-description, .entry-title'), // An array of CSS selectors to apply this font style to dynamically
							'compiler'      => array('h4.site-description-compiler'), // An array of CSS selectors to apply this font style to dynamically
							'units'         => 'px', // Defaults to px
							'subtitle'      => esc_html__('Typography option with each property can be called individually.', 'wpautomate'),

						),

		array(
			'id'            => 'opt-typography-h5',
			'type'          => 'typography',
			'title'         => esc_html__('H5 Font, size and color', 'wpautomate'),
							//'compiler'      => true,  // Use if you want to hook in your own CSS compiler
							'google'        => true,    // Disable google fonts. Won't work if you haven't defined your google api key
							//'font-backup'   => true,    // Select a backup non-google font in addition to a google font
							'font-style'    => true, // Includes font-style and weight. Can use font-style or font-weight to declare
							'subsets'       => false, // Only appears if google is true and subsets not set to false
							//'font-size'     => false,
							'line-height'   => false,
							'text-align'=>false,
							'all_styles'    => true,    // Enable all Google Font style/weight variations to be added to the page
							'output'        => array('h5.site-description, .entry-title'), // An array of CSS selectors to apply this font style to dynamically
							'compiler'      => array('h5.site-description-compiler'), // An array of CSS selectors to apply this font style to dynamically
							'units'         => 'px', // Defaults to px
							'subtitle'      => esc_html__('Typography option with each property can be called individually.', 'wpautomate'),

						),
		array(
			'id'            => 'opt-typography-h6',
			'type'          => 'typography',
			'title'         => esc_html__('H6 Font, size and color', 'wpautomate'),
							//'compiler'      => true,  // Use if you want to hook in your own CSS compiler
							'google'        => true,    // Disable google fonts. Won't work if you haven't defined your google api key
							//'font-backup'   => true,    // Select a backup non-google font in addition to a google font
							'font-style'    => true, // Includes font-style and weight. Can use font-style or font-weight to declare
							'subsets'       => false, // Only appears if google is true and subsets not set to false
							//'font-size'     => false,
							'line-height'   => false,
							'text-align'=>false,
							'all_styles'    => true,    // Enable all Google Font style/weight variations to be added to the page
							'output'        => array('h6.site-description, .entry-title'), // An array of CSS selectors to apply this font style to dynamically
							'compiler'      => array('h6.site-description-compiler'), // An array of CSS selectors to apply this font style to dynamically
							'units'         => 'px', // Defaults to px
							'subtitle'      => esc_html__('Typography option with each property can be called individually.', 'wpautomate'),

						),
	)
) );
/****** FONT AND STYILING ENDS *****/


/******** Social Link Starts Here  *******/


Redux::setSection( $opt_name, array(
	'title' => esc_html__( 'Social Links', 'wpautomate' ),
	'id'    => 'section-sociallinks-settings',
	'icon'  => 'el el-icon-link',
	'desc'  => 'has been used for specific purpose in vc extensions',
	'fields'=> array(

		/***** Social Media One Starts HERE **/

		array(
			'id'        => 'social-media-one-checkbox',
			'type'      => 'switch',
			'title'     => esc_html__('Social Media One', 'wpautomate'),

		),
		array(
			'id'        => 'social-media-one-start',
			'type'      => 'section',
			'title'     => esc_html__('Social One', 'wpautomate'),
						'indent'    => true, // Indent all options below until the next 'section' option is set.
						'required'  => array('social-media-one-checkbox', "=", 1),
					),
		array(
			'id'        => 'social-one-text',
			'type'      => 'text',
			'title'     => esc_html__('Social One Title', 'wpautomate'),
			'desc'      => esc_html__('Please enter the title for Social One', 'wpautomate'),
		),
		array(
			'id'        => 'social-one-url',
			'type'      => 'text',
			'title'     => esc_html__('Social One URL', 'wpautomate'),
			'desc'      => esc_html__('Please enter your social one page', 'wpautomate'),
			'validate'  => 'url',
		),
		array(
			'id'        => 'social-one-icon',
			'type'      => 'select',
			'title'     => esc_html__('Social Icons', 'wpautomate'),
			'subtitle'  => esc_html__('Selected Icon will be shown in called sections', 'wpautomate'),
			'class'    => ' font-icons',
			'placeholder'=>esc_html__('Select Social Icon','wpautomate'),
			'options'   => wpautomate_socialIconsArray(),
		),
		array(
			'id'        => 'social-media-one-end',
			'type'      => 'section',
						'indent'    => false, // Indent all options below until the next 'section' option is set.
						'required'  => array('social-media-one-checkbox', "=", 1),
					),
		array(
			'id'        => 'social-media-two-checkbox',
			'type'      => 'switch',
			'title'     => esc_html__('Social Media Two', 'wpautomate'),
		),
		array(
			'id'        => 'social-media-two-start',
			'type'      => 'section',
			'title'     => esc_html__('Social Two', 'wpautomate'),
						'indent'    => true, // Indent all options below until the next 'section' option is set.
						'required'  => array('social-media-two-checkbox', "=", 1),
					),
		array(
			'id'        => 'social-two-text',
			'type'      => 'text',
			'title'     => esc_html__('Social Two Title', 'wpautomate'),
			'desc'      => esc_html__('Please enter the title for Social Two', 'wpautomate'),
		),
		array(
			'id'        => 'social-two-url',
			'type'      => 'text',
			'title'     => esc_html__('Social Two URL', 'wpautomate'),
			'desc'      => esc_html__('Please enter your social two page', 'wpautomate'),
			'validate'  => 'url',
		),
		array(
			'id'        => 'social-two-icon',
			'type'      => 'select',
			'title'     => esc_html__('Social Icons', 'wpautomate'),
			'subtitle'  => esc_html__('Selected Icon will be shown in called sections', 'wpautomate'),
			'class'    => ' font-icons fa',
			'placeholder'=>'Select Social Icon',
			'options'   => wpautomate_socialIconsArray(),
		),
		array(
			'id'        => 'social-media-two-end',
			'type'      => 'section',
						'indent'    => false, // Indent all options below until the next 'section' option is set.
						'required'  => array('social-media-two-checkbox', "=", 1),
					),
		array(
			'id'        => 'social-media-three-checkbox',
			'type'      => 'switch',
			'title'     => esc_html__('Social Media Three', 'wpautomate'),

		),
		array(
			'id'        => 'social-media-three-start',
			'type'      => 'section',
			'title'     => esc_html__('Social Three', 'wpautomate'),
						'indent'    => true, // Indent all options below until the next 'section' option is set.
						'required'  => array('social-media-three-checkbox', "=", 1),
					),
		array(
			'id'        => 'social-three-text',
			'type'      => 'text',
			'title'     => esc_html__('Social Three Title', 'wpautomate'),
			'desc'      => esc_html__('Please enter the title for Social Three', 'wpautomate'),
		),
		array(
			'id'        => 'social-three-url',
			'type'      => 'text',
			'title'     => esc_html__('Social Three URL', 'wpautomate'),
			'desc'      => esc_html__('Please enter your social three page', 'wpautomate'),
			'validate'  => 'url',
		),
		array(
			'id'        => 'social-three-icon',
			'type'      => 'select',
			'title'     => esc_html__('Social Icons', 'wpautomate'),
			'subtitle'  => esc_html__('Selected Icon will be shown in called sections', 'wpautomate'),
			'class'    => ' font-icons fa',
			'placeholder'=>'Select Social Icon',
			'options'   => wpautomate_socialIconsArray(),
		),
		array(
			'id'        => 'social-media-three-end',
			'type'      => 'section',
						'indent'    => false, // Indent all options below until the next 'section' option is set.
						'required'  => array('social-media-three-checkbox', "=", 1),
					),
		array(
			'id'        => 'social-media-four-checkbox',
			'type'      => 'switch',
			'title'     => esc_html__('Social Media Four', 'wpautomate'),
		),
		array(
			'id'        => 'social-media-four-start',
			'type'      => 'section',
			'title'     => esc_html__('Social Four', 'wpautomate'),
						'indent'    => true, // Indent all options below until the next 'section' option is set.
						'required'  => array('social-media-four-checkbox', "=", 1),
					),
		array(
			'id'        => 'social-four-text',
			'type'      => 'text',
			'title'     => esc_html__('Social Four Title', 'wpautomate'),
			'desc'      => esc_html__('Please enter the title for Social Four', 'wpautomate'),
		),
		array(
			'id'        => 'social-four-url',
			'type'      => 'text',
			'title'     => esc_html__('Social Four URL', 'wpautomate'),
			'desc'      => esc_html__('Please enter your social three page', 'wpautomate'),
			'validate'  => 'url',
		),
		array(
			'id'        => 'social-four-icon',
			'type'      => 'select',
			'title'     => esc_html__('Social Icons', 'wpautomate'),
			'subtitle'  => esc_html__('Selected Icon will be shown in called sections', 'wpautomate'),
			'class'    => ' font-icons fa',
			'placeholder'=>'Select Social Icon',
			'options'   => wpautomate_socialIconsArray(),
		),
		array(
			'id'        => 'social-media-four-end',
			'type'      => 'section',
						'indent'    => false, // Indent all options below until the next 'section' option is set.
						'required'  => array('social-media-four-checkbox', "=", 1),
					),

		array(
			'id'        => 'social-media-five-checkbox',
			'type'      => 'switch',
			'title'     => esc_html__('Social Media Five', 'wpautomate'),
		),
		array(
			'id'        => 'social-media-five-start',
			'type'      => 'section',
			'title'     => esc_html__('Social Five', 'wpautomate'),
						'indent'    => true, // Indent all options below until the next 'section' option is set.
						'required'  => array('social-media-five-checkbox', "=", 1),
					),
		array(
			'id'        => 'social-five-text',
			'type'      => 'text',
			'title'     => esc_html__('Social Five Title', 'wpautomate'),
			'desc'      => esc_html__('Please enter the title for Social five', 'wpautomate'),
		),
		array(
			'id'        => 'social-five-url',
			'type'      => 'text',
			'title'     => esc_html__('Social Five URL', 'wpautomate'),
			'desc'      => esc_html__('Please enter your social three page', 'wpautomate'),
			'validate'  => 'url',
		),
		array(
			'id'        => 'social-five-icon',
			'type'      => 'select',
			'title'     => esc_html__('Social Icons', 'wpautomate'),
			'subtitle'  => esc_html__('Selected Icon will be shown in called sections', 'wpautomate'),
			'class'    => ' font-icons fa',
			'placeholder'=>'Select Social Icon',
			'options'   => wpautomate_socialIconsArray(),
		),
		array(
			'id'        => 'social-media-five-end',
			'type'      => 'section',
						'indent'    => false, // Indent all options below until the next 'section' option is set.
						'required'  => array('social-media-five-checkbox', "=", 1),
					),

		array(
			'id'        => 'social-media-six-checkbox',
			'type'      => 'switch',
			'title'     => esc_html__('Social Media Six', 'wpautomate'),
		),
		array(
			'id'        => 'social-media-six-start',
			'type'      => 'section',
			'title'     => esc_html__('Social Six', 'wpautomate'),
						'indent'    => true, // Indent all options below until the next 'section' option is set.
						'required'  => array('social-media-six-checkbox', "=", 1),
					),
		array(
			'id'        => 'social-six-text',
			'type'      => 'text',
			'title'     => esc_html__('Social Six Title', 'wpautomate'),
			'desc'      => esc_html__('Please enter the title for Social six', 'wpautomate'),
		),
		array(
			'id'        => 'social-six-url',
			'type'      => 'text',
			'title'     => esc_html__('Social Six URL', 'wpautomate'),
			'desc'      => esc_html__('Please enter your social three page', 'wpautomate'),
			'validate'  => 'url',
		),
		array(
			'id'        => 'social-six-icon',
			'type'      => 'select',
			'title'     => esc_html__('Social Icons', 'wpautomate'),
			'subtitle'  => esc_html__('Selected Icon will be shown in called sections', 'wpautomate'),
			'class'    => ' font-icons fa',
			'placeholder'=>'Select Social Icon',
			'options'   => wpautomate_socialIconsArray(),
		),
		array(
			'id'        => 'social-media-six-end',
			'type'      => 'section',
						'indent'    => false, // Indent all options below until the next 'section' option is set.
						'required'  => array('social-media-six-checkbox', "=", 1),
					),



	),
) );
/******* Social Links ends here ******/

/********  PAGE SETTINGS STARTS ********/
Redux::setSection( $opt_name, array(
	'title'  => esc_html__( 'Page Settings', 'wpautomate' ),
	'id'     => 'page-settings',
	'fields' => array(
		array(
			'id'       => 'opt-page-comments',
			'type'     => 'switch',
			'title'    => esc_html__('Page comments', 'wpautomate'),
			'subtitle'  => esc_html__('it will override indiviual page settings', 'wpautomate'),
			'default'  => 1,
		),
	),

) );

/********  PAGE SETTINGS ENDS ********/

/********* 404 Page Settings STARTS ******/
Redux::setSection( $opt_name, array(
	'title'      => esc_html__( '404 Page Settings', 'wpautomate' ),
	'id'         => 'fourofour-page-settings',
	'icon'       => 'el-icon-list',
	'fields'     => array(
		array(
			'id'       => 'banner-404-image',
			'type'     => 'media',
			'url'      => true,
			'title'    => esc_html__('Banner Image for 404', 'wpautomate'),
		),
		
		array(
			'id'               => '404-page-text',
			'type'             => 'editor',
			'title'            => esc_html__('Page Text', 'wpautomate'),
			'default'          => '<h2>Oops! That page can&rsquo;t be found.</h2>',
			'args'   => array(
				'media_buttons'    => true,
				'teeny'            => true,
				'textarea_rows'    => 10
			)
		),

	)
) );
/********* 404 Page Settings ENDS ******/
/*********  UNDER CONSTRUCTIONS STARTS *****/
Redux::setSection( $opt_name, array(
	'title'  => esc_html__( 'Maintainance Mode', 'wpautomate' ),
	'id'     => 'page-maintainance',
	'fields' => array(
		array(
			'id'       => 'opt-undercon-status',
			'type'     => 'switch',
			'title'    => esc_html__('Maintainance Mode', 'wpautomate'),
			'default'  => 0,
		),

		array(
			'id'        => 'opt-undercon-status-start',
			'type'      => 'section',
			'title'     => esc_html__('Maintainance Mode Page Settings', 'wpautomate'),
						'indent'    => true, // Indent all options below until the next 'section' option is set.
						'required'  => array('opt-undercon-status', "=", 1),
					),
		array(
			'id'        => 'under-construction-page-id',
			'type'      => 'select',
			'title'    => esc_html__('Maintainance Mode Page', 'wpautomate'),
			'placeholder'=>esc_html__('Select Under Construction Page','wpautomate'),
			'options'   => wpautomate_page_list(0),
		),

		array(
			'id'        => 'opt-undercon-status-end',
			'type'      => 'section',
						'indent'    => false, // Indent all options below until the next 'section' option is set.
						'required'  => array('opt-undercon-status', "=", 1),
					),
	)
) );
/*********  UNDER CONSTRUCTIONS ENDS *****/

Redux::setSection( $opt_name, array(
	'title'      => esc_html__( 'Blog Page Settings', 'wpautomate' ),
	'desc'  => esc_html__('Settings will be implemented to all blog and post related page like Archive, Tags, Category etc.','wpautomate'),
	'id'         => 'blog-page-settings',
	'icon'       => 'el-icon-list',
	'fields'     => array(

		array(
			'id'        => 'opt-blog-page',
			'type'      => 'image_select',
			'title'     => esc_html__('Blog Page Options', 'wpautomate'),
			'options'   => array(

				'1' => array('alt' => '4 Column',   'img' =>get_template_directory_uri() . '/inc/assests/images/blog-settings/four-column.png'),
				'2' => array('alt' => '3 Column',   'img' =>get_template_directory_uri() . '/inc/assests/images/blog-settings/three-columns.png'),
				'3' => array('alt' => '2 Column',  'img' =>get_template_directory_uri() . '/inc/assests/images/blog-settings/two-columns.png'),
				'4' => array('alt' => 'Grid View',  'img' =>get_template_directory_uri() . '/inc/assests/images/blog-settings/one-column.png'),
				'5' => array('alt' => 'Masonary 2 col',  'img' =>get_template_directory_uri() . '/inc/assests/images/blog-settings/masonry-2-cols.png'),
				'6' => array('alt' => 'Masonary 3 col',  'img' =>get_template_directory_uri() . '/inc/assests/images/blog-settings/masonry-3-cols.png'),
				'7' => array('alt' => 'Masonary 4 col',  'img' =>get_template_directory_uri() . '/inc/assests/images/blog-settings/masonry-4-cols.png'),
			),
			'default' => '1'
		),
		array(
			'id'        => 'blog-page-sidebar',
			'type'      => 'image_select',
			'title'     => esc_html__('Sidebar Options', 'wpautomate'),
			'options'  => array(
				'1'=> array('alt'   => '1 Column','img'   => ReduxFramework::$_url.'assets/img/1col.png'),
				'2'=> array('alt'   => '2 Column Left','img'   => ReduxFramework::$_url.'assets/img/2cl.png'),
				'3'=> array('alt'   => '2 Column Right','img'  => ReduxFramework::$_url.'assets/img/2cr.png',	),
			),
			'default' => '1'
		),
		array(
			'id'        => 'blog-page-excerpt',
			'type'      => 'text',
			'title'     => esc_html__('Exerpt Length', 'wpautomate'),
			'desc'      => esc_html__('Post Excerpt Length for listing only', 'wpautomate'),
		),
		array(
			'id'        => 'blog-page-read-more',
			'type'      => 'switch',
			'title'     => esc_html__('Read More Option', 'wpautomate'),
			'default'		=> '1'
		),
		array(
			'id'        => 'blog-page-read-more-text',
			'type'      => 'text',
			'title'     => esc_html__('Read More Text', 'wpautomate'),
			'default'		=> esc_html__('Read More..','wpautomate'),
			'required'	=> array('blog-page-read-more','=','1'),
		),
		array(
			'id'        => 'blog-page-no-posts',
			'type'      => 'text',
			'title'     => esc_html__('No.of Posts per page', 'wpautomate'),
			'subtitle'  => esc_html__('To control the structure depending on column', 'wpautomate'),
			'desc'      => esc_html__('For all archive pages, set blank or 0 for default wordpress settings', 'wpautomate'),
			'default' 	=> get_option('posts_per_page')
		),

		array(
			'id'        => 'blog-page-banner',
			'type'      => 'switch',
			'title'     => esc_html__('Blog Page banner', 'wpautomate'),
			'on'       => 'Static',
			'off'        => 'Slider',
			'default'   => 1
		),
		array(
			'id'        => 'blog-page-start',
			'type'      => 'section',
			'title'     => esc_html__('Static Banner', 'wpautomate'),
			'indent'    => true,
			'required'  => array('blog-page-banner', "=", 1),
		),
		array(
			'id'       => 'blog-page-static-banner',
			'type'     => 'media',
			'url'      => true,
			'title'    => esc_html__('Blog Page Static Banner', 'wpautomate'),
		),
		array(
			'id'               => 'blog-page-banner-text',
			'type'             => 'editor',
			'title'            => esc_html__('Banner Text', 'wpautomate'),
			'default'          => '<h2>Set Banner Image from Admin Theme Option</h2>',
			'args'   => array(
				'media_buttons'    => false,
				'teeny'            => true,
				'textarea_rows'    => 10
			)
		),

		array(
			'id'        => 'blog-page-end',
			'type'      => 'section',
			'indent'    => false,
			'required'  => array('blog-page-banner', "=", 1),
		),
		/*****************************************************/
		array(
			'id'        => 'blog-slider-start',
			'type'      => 'section',
			'title'     => esc_html__('Blog Page slider', 'wpautomate'),
			'indent'    => true,
			'required'  => array('blog-page-banner', "=", 0),
		),
												wpautomate_SliderSettingsRedux('blog-page-slider-shortcode'), //defined in functions.php line no : 738
												array(
													'id'        => 'blog-slider-end',
													'type'      => 'section',
													'indent'    => false,
													'required'  => array('Blog-page-banner', "=", 0),
												),
											)
) );

/********* BLOG PAGE SETTINGS ENDS *******/
/********* HEADER SETTINGS STARTS *******/
Redux::setSection( $opt_name,array(
	'icon'      => ' el el-screen',
	'title'     => esc_html__('Header', 'wpautomate'),
	'desc'  => esc_html__( 'Header Settings can be overridden by indiviual page. This option will work for the basic pages of wordpress like : Category, Single Posts etc.', 'wpautomate' ),

	'fields'    => array(

		array(
			'id'        => 'opt-sticky-header',
			'type'      => 'switch',
			'title'     => esc_html__('Sticky Menu', 'wpautomate'),
			'on'       => 'Yes',
			'off'        => 'No',
			'default'   =>0
		),

		array(
				'id'       => 'header-layout-options',
				'type'      => 'switch',
				'title'     => esc_html__('Header Layout Options', 'wpautomate'),
				'on'       => 'Default Header',
				'off'        => 'VC Predefined',
				'default'   =>1
		),
		array(
				'id'        => 'header-section-start',
				'type'      => 'section',
				'title'     => esc_html__('&nbsp;', 'wpautomate'),
				'indent'    => true,
				'required'  => array('header-layout-options', "=", 0),
		),
				wpautomate_vc_reduxFooter('header-layout-options-vc','ze_chf_headers'),
		array(
				'id'        => 'header-section-end',
				'type'      => 'section',
				'title'     => esc_html__('&nbsp;', 'wpautomate'),
				'indent'    => true,
				'required'  => array('header-layout-options', "=", 0),
		),

	),
));
/********* HEADER SETTINGS ENDS *******/

Redux::setSection( $opt_name, array(
	'title'  => esc_html__( 'Footer', 'wpautomate' ),
	'id'     => 'footer-settings',
	'icon'   => 'el el-cog',
) );
Redux::setSection( $opt_name, array(
	'title'      => esc_html__( 'General Options', 'wpautomate' ),
	'id'         => 'footer-back-settings-section',
	'icon'       => 'el-icon-list',
	'subsection'=> true,
	'fields'     => array(
		array(
			'id'    => 'footer-back-settings',
			'type'  => 'background',
			'title' => esc_html__('Footer Background', 'wpautomate'),
			'compiler' => array('background' => '.site-footer')
		),
		
		array(
			'id'    => 'footer-back-to-top',
			'type'      => 'switch',
			'title' => esc_html__('Back to Top', 'wpautomate'),
			'default'=>1,
		),
		array(
			'id'        => 'backtotop-section-start',
			'type'      => 'section',
			'title'     => esc_html__('&nbsp;', 'wpautomate'),
			'indent'    => true,
			'required'  => array('footer-back-to-top', "=", 1),
		),
		array(
			'id'        => 'backtotop-shape',
			'type'      => 'select',
			'title'     => esc_html__('Back to Top Background Shape', 'wpautomate'),
			'options'   => array(
				'1' => 'Circle',
				'2' => 'Square',
			),
			'default' => 1,
		),
		array(
			'id'   => 'backtotop-background',
			'type' => 'color_rgba',
			'title' => esc_html__('Back to Top Background','wpautomate'),
			'default'   => array(
				'color'     => '#ff0000',
				'alpha'     => 0.5
			),
			'compiler' => array('background' => '.scrollToTop')
		),
		array(
			'id'   => 'backtotop-font-color',
			'type' => 'color',
			'title' => esc_html__('Back to Top Font Color','wpautomate'),
			'transparent' => false,
			'default'  => '#ffffff',
			'compiler'    => array('color' => '.scrollToTop')
		),
		array(
			'id'        => 'backtotop-section-ends',
			'type'      => 'section',
			'title'     => esc_html__('&nbsp;', 'wpautomate'),
			'indent'    => true,
			'required'  => array('footer-back-to-top', "=", 1),
		),

	)
));
Redux::setSection( $opt_name, array(
	'title' => esc_html__('Footer Widget Options', 'wpautomate' ),
	'icon'      => 'el el-photo',
	'subsection'=> true,
	'fields' => array(

		array(
			'id'       => 'opt-footer-widget-4col',
			'type'     => 'multi_text',
			'title'    => esc_html__( 'Four Column Footer Widget', 'wpautomate' ),
			'subtitle' => esc_html__( 'Add widget areas name', 'wpautomate' ),
			'validate' => 'unique_slug',
			'add_text'=> esc_html__('Add New Widget Area','wpautomate'),

		),

		array(
			'id'       => 'opt-footer-widget-3col',
			'type'     => 'multi_text',
			'title'    => esc_html__( 'Three Column Footer Widget', 'wpautomate' ),
			'subtitle' => esc_html__( 'Add widget areas name', 'wpautomate' ),
			'validate' => 'unique_slug',
			'add_text' => esc_html__('Add New Widget Area','wpautomate'),

		),
		array(
			'id'       => 'footer-widget-options',
			'type'      => 'switch',
			'title'     => esc_html__('Footer Layout Options', 'wpautomate'),
			'on'       => 'Default Widgets',
			'off'        => 'VC Predefined',
			'default'   =>1
		),
		array(
			'id'        => 'footer-widget-options-section-start',
			'type'      => 'section',
			'title'     => esc_html__('&nbsp;', 'wpautomate'),
			'indent'    => true,
			'required'  => array('footer-widget-options', "=", 1),
		),
		array(
			'id'       => 'opt-footer-widgets',
			'type'     => 'select',
			'title'    => esc_html__('Default Footer Widgets', 'wpautomate'),
			'add_text' => esc_html__('widget area for all archive pages','wpautomate'),
			'data'			=> 'sidebars'
		),
		array(
			'id'        => 'footer-widget-options-section-end',
			'type'      => 'section',
			'title'     => esc_html__('&nbsp;', 'wpautomate'),
			'required'  => array('footer-widget-options', "=", 1),
		),
		array(
			'id'        => 'footer-widget-options2-section-start',
			'type'      => 'section',
			'title'     => esc_html__('&nbsp;', 'wpautomate'),
			'indent'    => true,
			'required'  => array('footer-widget-options', "=", 0),
		),
		wpautomate_vc_reduxFooter('footer-widget-options-vc'),
		array(
			'id'        => 'footer-widget-options2-section-end',
			'type'      => 'section',
			'title'     => esc_html__('&nbsp;', 'wpautomate'),
			'indent'    => true,
			'required'  => array('footer-widget-options', "=", 0),
		),
	)
));

Redux::setSection( $opt_name, array(
	'title'      => esc_html__( 'Copyright Settings', 'wpautomate' ),
	'id'         => 'copyright-settings-section',
	'icon'       => 'el-icon-list',
	'subsection'=> true,
	'fields'     => array(
		array(
			'id'        => 'copyright-section',
			'type'      => 'switch',
			'title'     => esc_html__('Show Copyright section in footer', 'wpautomate'),
			'subtitle'  => esc_html__('can be overriden by page and post settings', 'wpautomate'),
			'default'   => 1
		),
		array(
			'id'        => 'copyright-section-start',
			'type'      => 'section',
			'title'     => esc_html__('&nbsp;', 'wpautomate'),
			'indent'    => true,
			'required'  => array('copyright-section', "=", 1),
		),
		array(
			'id'        => 'footer-copyright-text',
			'type'      => 'text',
			'title'     => esc_html__('Footer Copyright Text', 'wpautomate'),
			'desc'      => esc_html__('Will show only when value is set', 'wpautomate'),
		),
		array(
			'id'   => 'footer-copyright-background',
			'type' => 'color_rgba',
			'title' => esc_html__('Copyright Section Background','wpautomate'),
			'default'   => array(
				'color'     => '#f58752',
				'alpha'     => 1
			),
		),
		array(
			'id'   => 'footer-copyright-font-color',
			'type' => 'color',
			'title' => esc_html__('Copyright Section Font Color','wpautomate'),
			'transparent' => false,
			'default'   => 'ffffff'
		),
		array(
			'id'       => 'footer-social-icons',
			'type'      => 'switch',
			'title'     => esc_html__('Show Social Icons', 'wpautomate'),
			'description'=> esc_html__('Only shows if the social links are set','wpautomate'),
			'on'       => 'Yes',
			'off'        => 'No',
			'default'   =>1
		),

		array(
			'id'        => 'copyright-section-ends',
			'type'      => 'section',
			'indent'    => false,
			'required'  => array('copyright-section', "=", 1),
		),
	)
));




Redux::setSection( $opt_name, array(
	'title'  => esc_html__( 'Post Settings', 'wpautomate' ),
	'id'     => 'post-settings',
	'icon'   => 'el el-cog',
) );

Redux::setSection( $opt_name, array(
	'title'      => esc_html__( 'Posts Meta', 'wpautomate' ),
	'id'         => 'post-settings-section',
	'icon'       => 'el-icon-list',
	'subsection'=> true,
	'fields'     => array(
		array(
			'id' => 'gn-author-checkbox',
			'type' => 'switch',
			'title'=> esc_html__('Author', 'wpautomate'),
			'desc' => esc_html__('Applicable to post listing page only', 'wpautomate'),
			'default'=> '1',
		),
		array(
			'id'        => 'gn-cat-checkbox',
			'type'      => 'switch',
			'title'     => esc_html__('Category', 'wpautomate'),
			'default'=> '1',

		),
		array(
			'id'        => 'gn-comments-checkbox',
			'type'      => 'switch',
			'title'     => esc_html__('Comments', 'wpautomate'),
			'desc' => esc_html__('Applicable to post listing page only', 'wpautomate'),
			'default'=> '1',
		),
		array(
			'id'        => 'gn-tags-checkbox',
			'type'      => 'switch',
			'title'     => esc_html__('Tags', 'wpautomate'),
			'default'=> '1',
		),
		array(
			'id'        => 'gn-like-checkbox',
			'type'      => 'switch',
			'title'     => esc_html__('Like', 'wpautomate'),
			'desc' => __('Applicable to post single page only', 'wpautomate'),
			'default'=> '1',
		),

		array(
			'id'        => 'gn-date-checkbox',
			'type'      => 'switch',
			'title'     => esc_html__('Date', 'wpautomate'),
			'default'=> '1',
		),

		array(
			'id'        => 'gn-date-start',
			'type'      => 'section',
			'title'     => esc_html__('Date Format Settings', 'wpautomate'),
																'indent'    => true, // Indent all options below until the next 'section' option is set.
																'required'  => array('gn-date-checkbox', "=", 1),
															),
		array(
			'id'        => 'date-format-text',
			'type'      => 'text',
			'title'     => esc_html__('Date Format', 'wpautomate'),
			'desc'      => 'Please enter date format you want, to get the formats please check codex.wordpress.org/Formatting_Date_and_Time',
			'default'   => 'dS F, Y'
		),
		array(
			'id'        => 'gn-date-end',
			'type'      => 'section',
																'indent'    => false, // Indent all options below until the next 'section' option is set.
																'required'  => array('gn-date-checkbox', "=", 1),
															),

		/***********************************/



	)
) );
Redux::setSection( $opt_name, array(
	'title'      => esc_html__( 'Post Share', 'wpautomate' ),
	'id'         => 'post-share-settings',
	'icon'       => 'el-icon-list',
	'subsection'=> true,
	'fields'     => array(
		/************************************/

		array(
			'id'        => 'wpautomate-share-checkbox',
			'type'      => 'switch',
			'title'     =>'Show Social Share',
			'default'   => 1

		),
		array(
			'id'        => 'social-share-start',
			'type'      => 'section',
			'title'     => esc_html__('Social Sharing', 'wpautomate'),
				'indent'    => true, // Indent all options below until the next 'section' option is set.
				'required'  => array('wpautomate-share-checkbox', "=", 1),
			),
		array(
			'id'        => 'social-share-text',
			'type'      => 'text',
			'title'     =>  esc_html__('Share It Text', 'wpautomate'),
			'desc'      => 'Social Share Text, If not required make it blank',
			'default'   => 'Share It'
		),

		array(
			'id'        => 'twitter-share',
			'type'      => 'switch',
			'title'     => esc_html__('Share in Twitter', 'wpautomate'),
			'default'   => 1

		),
		array(
			'id'        => 'fb-share',
			'type'      => 'switch',
			'title'     => esc_html__('Share in Facebook', 'wpautomate'),
			'default'   => 1

		),
		array(
			'id'        => 'pinterest-share',
			'type'      => 'switch',
			'title'     => esc_html__('Share in Pinterest', 'wpautomate'),
			'default'   => 1

		),

		array(
			'id'        => 'gp-share',
			'type'      => 'switch',
			'title'     => esc_html__('Share in Google Plus', 'wpautomate'),
			'default'   => 1

		),

		array(
			'id'        => 'linkedin-share',
			'type'      => 'switch',
			'title'     => esc_html__('Share in Linkedin', 'wpautomate'),
			'default'   => 1

		),

		array(
			'id'        => 'social-share-end',
			'type'      => 'section',
																		),
																		array(
																				'id'        => 'social-share-text',
																				'type'      => 'text',
																				'title'     =>  esc_html__('Share It Text', 'wpautomate'),
																				'desc'      => 'Social Share Text, If not required make it blank',
																				'default'   => 'Share It'
																		),

																		array(
																				'id'        => 'twitter-share',
																				'type'      => 'switch',
																				'title'     => esc_html__('Share in Twitter', 'wpautomate'),
																				'default'   => 1

																		),
																		 array(
																				'id'        => 'fb-share',
																				'type'      => 'switch',
																				'title'     => esc_html__('Share in Facebook', 'wpautomate'),
																				'default'   => 1

																		),
																			array(
																				'id'        => 'pinterest-share',
																				'type'      => 'switch',
																				'title'     => esc_html__('Share in Pinterest', 'wpautomate'),
																				'default'   => 1

																		),
																		array(
																			'id'        => 'instagram-share',
																			'type'      => 'switch',
																			'title'     => esc_html__('Share in Instagram', 'wpautomate'),
																			'default'   => 1

																	),

																		array(
																				'id'        => 'gp-share',
																				'type'      => 'switch',
																				'title'     => esc_html__('Share in Google Plus', 'wpautomate'),
																				'default'   => 1

																		),

																		array(
																				'id'        => 'linkedin-share',
																				'type'      => 'switch',
																				'title'     => esc_html__('Share in Linkedin', 'wpautomate'),
																				'default'   => 1

																		),

																		array(
																				'id'        => 'social-share-end',
																				'type'      => 'section',
																				'indent'    => false, // Indent all options below until the next 'section' option is set.
																				'required'  => array('wpautomate-share-checkbox', "=", 1),
																			),

		/***********************************/


		/***********************************/



	)
) );

Redux::setSection( $opt_name, array(
	'title'      => esc_html__( 'Author Settings', 'wpautomate' ),
	'id'         => 'author-settings-section',
	'icon'       => 'el-icon-list',
	'subsection'=> true,
	'desc' => esc_html__('For Single Post & Author Page Only', 'wpautomate'),
	'fields'=> array(
		array(
			'id'        => 'wpautomate-author-checkbox',
			'type'      => 'switch',
			'title'     =>'Show Author Box',
			'default'   => 1

		),
		array(
			'id'        => 'wpautomate-author-start',
			'type'      => 'section',
			'title'     => esc_html__('Author Box Content', 'wpautomate'),
																					 'indent'    => true, // Indent all options below until the next 'section' option is set.
																					 'required'  => array('wpautomate-author-checkbox', "=", 1),
																					),
		array(
			'id'        => 'gn-auhtor-name-checkbox',
			'type'      => 'switch',
			'title'     => esc_html__('Show Name', 'wpautomate'),
			'default'=> '1',

		),
		array(
			'id'        => 'gn-avatar-checkbox',
			'type'      => 'switch',
			'title'     => esc_html__('Show Avatar', 'wpautomate'),
			'default'=> '1',
		),
		array(
			'id'        => 'wpautomate-author-avatar-start',
			'type'      => 'section',
			'title'     => esc_html__('Avatar Settings', 'wpautomate'),
																					 'indent'    => true, // Indent all options below until the next 'section' option is set.
																					 'required'  => array(array('wpautomate-author-checkbox', "=", 1),array('gn-avatar-checkbox', "=", 1)),
																					),

		array(
			'id'        => 'gn-avatar-size',
			'type'      => 'slider',
			'title'     => esc_html__('Avatar Size', 'wpautomate'),
			"min"       => 30,
			"step"      => 10,
			"max"       => 200,
			'display_value' => 'label'
		),
		array(
			'id'        => 'gn-avatar-border',
			'type'      => 'slider',
			'title'     => esc_html__('Avatar Border Radius(%)', 'wpautomate'),
			"min"       => 0,
			"step"      => 1,
			"max"       => 50,
			'display_value' => 'label'
		),

		array(
			'id'        => 'wpautomate-author-avatar-end',
			'type'      => 'section',
																					 'indent'    => false, // Indent all options below until the next 'section' option is set.
																					 'required'  => array(array('wpautomate-author-checkbox', "=", 1),array('gn-avatar-checkbox', "=", 1)),
																					),
		array(
			'id'        => 'gn-auhtor-desc-checkbox',
			'type'      => 'switch',
			'title'     => esc_html__('Show Description', 'wpautomate'),
			'default'=> '1',
			'required'=>array('wpautomate-author-checkbox', "=", 1),

		),
		array(
			'id'        => 'gn-post-count-checkbox',
			'type'      => 'switch',
			'title'     => esc_html__('Show Post Count', 'wpautomate'),
			'default'=> '1',
			'required'=>array('wpautomate-author-checkbox', "=", 1),

		),
		array(
			'id'        => 'gn-author-follower-checkbox',
			'type'      => 'switch',
			'title'     => esc_html__('Show Follower', 'wpautomate'),
			'default'=> '1',
			'required'=>array('wpautomate-author-checkbox', "=", 1),


		),

		array(
			'id'        => 'wpautomate-author-end',
			'type'      => 'section',
																					 'indent'    => false, // Indent all options below until the next 'section' option is set.
																					 'required'  => array('wpautomate-author-checkbox', "=", 1),
																					),
	)
));


if ( class_exists( 'woocommerce' ) )
{

	Redux::setSection( $opt_name, array(
		'title'  => esc_html__( 'Woocommerce', 'wpautomate' ),
		'id'     => 'shop-settings',
		'icon'       => 'el-icon-shopping-cart-sign',
	) );
	Redux::setSection( $opt_name, array(
		'title'      => esc_html__( 'Shop Settings', 'wpautomate' ),
		'id'         => 'section-woocommerce-settings',
		'subsection'=> true,
		'icon'       => 'el-icon-shopping-cart-sign',
		'fields'     => array(


			array(
				'id'        => 'opt-cart-menu',
				'type'      => 'switch',
				'title'     => esc_html__('Cart in Top Menu', 'wpautomate'),
				'on'       => 'Yes',
				'off'        => 'No',
				'default'   =>1
			),
			/****************************************************/
			array(
				'id'        => 'mini-cart-menu-start',
				'type'      => 'section',
				'title'     => esc_html__('Cart Menu Option For Top Menu', 'wpautomate'),
				'indent'    => true,
				'required'  => array('opt-cart-menu', "=", 1),
			),
			array(
				'id'       => 'mini-cart-menu',
				'type'      => 'switch',
				'title'     => esc_html__('Cart Menu Options', 'wpautomate'),
				'on'       => 'Cart Total',
				'off'        => 'Mini Cart',
				'default'   =>1,
				'required'  => array('opt-cart-menu', "=", 1),
			),

			array(
				'id'        => 'mini-cart-menu-end',
				'type'      => 'section',
				'indent'    => false,
				'required'  => array('opt-cart-menu', "=", 1),
			),

			/************************************************************/
			

			array(
				'id'        => 'opt-cart-off',
				'type'      => 'switch',
				'title'     => esc_html__('Catalogue Mode', 'wpautomate'),
				'on'       => 'Yes',
				'off'        => 'No',
				'default'   =>0
			),

			array(
				'id'        => 'opt-woo-breadcrumb',
				'type' => 'switch',
				'title'     => esc_html__('Breadcrumb in Shop Page', 'wpautomate'),
				'subtitle'  => esc_html__('will be same for other porduct related page like single products, category etc', 'wpautomate'),
				'on' => 'Enable',
				'off' => 'Disable',
				'default'   => 0
			),

			array(
				'id'        => 'opt-products-number',
				'type'      => 'text',
																		'title'     => esc_html__('Number of products in shop page', 'wpautomate'),                                    //
																		'validate'  => 'no_special_chars',
																		'default'   => '12'
																	),

			array(
				'id'        => 'opt-grid-number',
				'type'      => 'image_select',
				'title'     => esc_html__('Grid Column', 'wpautomate'),

				'options'   => array(
					'1' => array('alt' => 'Two Column',   'title' => '2 Col',     'img' =>ReduxFramework::$_url.'assets/img/2-col-portfolio.png'),
					'2' => array('alt' => 'Three Column',   'title' => '3 Col',     'img' => ReduxFramework::$_url.'assets/img/3-col-portfolio.png'),
					'3' => array('alt' => 'Four Column', 'class'=>'col-4-shop',  'title' => '4 Col',     'img' => ReduxFramework::$_url.'assets/img/4-col-portfolio.png'),

				),
				'default'   => '3'
			),

			array(
				'id'        => 'opt-shop-layout',
				'type'      => 'image_select',
				'title'     => esc_html__('Shop Page Layout', 'wpautomate'),
				'subtitle'  => esc_html__('will be same for woocommerce pages.Single product have option to ovreride it.', 'wpautomate'),
				'options'  => array(
					'1'      => array(
						'alt'   => '1 Column',
						'img'   => ReduxFramework::$_url.'assets/img/1col.png'
					),
					'2'      => array(
						'alt'   => '2 Column Left',
						'img'   => ReduxFramework::$_url.'assets/img/2cl.png'
					),
					'3'      => array(
						'alt'   => '2 Column Right',
						'img'  => ReduxFramework::$_url.'assets/img/2cr.png',

					),
				),
				'default' => '1'
			),

		)
) );

Redux::setSection( $opt_name, array(
	'title'  => esc_html__( 'Cart Settings', 'wpautomate' ),
	'id'     => 'cart-settings',
	'subsection'=> true,
	'icon'       => 'el-icon-shopping-cart-sign',
	'desc' => esc_html__('For cart page only', 'wpautomate'),
	'fields'     => array(
		array(
			'id'        => 'opt-cart-sidebar',
			'type'      => 'switch',
			'title'     => esc_html__('Hide Sidebar', 'wpautomate'),
			'on'       => 'Yes',
			'off'        => 'No',
			'default'   =>1
		),
		array(
			'id'        => 'opt-cart-continue-shopping',
			'type'      => 'switch',
			'title'     => esc_html__('Continue Shopping Option', 'wpautomate'),
			'on'       => 'Yes',
			'off'        => 'No',
			'default'   =>1
		),
		array(
			'id'        => 'opt-cart-cross-sell',
			'type'      => 'switch',
			'title'     => esc_html__('Hide Cross & Up Sell', 'wpautomate'),
			'subtitle'  => esc_html__('will work in single product page and other place where cross and up-sells comes', 'wpautomate'),
			'on'       => 'Yes',
			'off'        => 'No',
			'default'   =>1
		),
	)
) );
Redux::setSection( $opt_name, array(
	'title'  => esc_html__( 'Other Pages', 'wpautomate' ),
	'id'     => 'other-settings',
	'subsection'=> true,
	'icon'       => 'el-icon-shopping-cart-sign',
	'desc' => esc_html__('For woocommerce pages except Shop, Single Product and Cart', 'wpautomate'),
	'fields'     => array(
		array(
			'id'        => 'opt-woocommerce-sidebar',
			'type'      => 'switch',
			'title'     => esc_html__('Hide Sidebar', 'wpautomate'),
			'on'       => 'Yes',
			'off'        => 'No',
			'default'   =>1
		),
		array(
			'id'        => 'opt-related-products-number',
			'type'      => 'text',
																		'title'     => esc_html__('Number of Related products in Single Product Page', 'wpautomate'),                                    //
																		'subtitle'  => esc_html__('set -1 to get all the related products', 'wpautomate'),
																		'validate'  => 'number',
																		'default'   => '4'
																	),
		array(
			'id'        => 'related-product-slider',
			'type'      => 'switch',
			'title'     => esc_html__('Related Product Slider', 'wpautomate'),
			'on'       => 'Yes',
			'off'        => 'No',
			'default'   =>1
		),



	)
) );
			}//woocommerce end
				/*
				* Custom Code
				*/
				Redux::setSection( $opt_name, array(
					'title'  => esc_html__( 'Custom Codes', 'wpautomate' ),
					'id'     => 'customcode',
				) );
				
				Redux::setSection( $opt_name, array(
					'title'  => esc_html__( 'Js', 'wpautomate' ),
					'id'     => 'customcode-js',
					'subsection' => true,
					'fields' => array(
						array(
							'id'       => 'js_editor',
							'type'     => 'ace_editor',
							'title'    => esc_html__('Custom JS Code', 'wpautomate'),
							'mode'     => 'js',
							'theme'    => 'monokai',
						),
					)
				) );
				Redux::setSection( $opt_name, array(
										'title'  => esc_html__( 'Css', 'wpautomate' ),
										'id'     => 'customcode-css',
										'subsection' => true,
										'fields' => array(
											array(
											'id'        => 'opt-ace-editor-css',
											'type'      => 'ace_editor',
											'title'     => esc_html__('Custom CSS Code', 'searchly'),
											'subtitle'  => esc_html__('Paste your CSS code here.', 'wpautomate'),
											'mode'      => 'css',
											'theme'     => 'monokai',
											'default'   => "#header{\nmargin: 0 auto;\n}"
											),
											 
										)
								) );
				/******  FOR DEMO OPTIONS STARTS ***/
				if(isset($_GET['ze_is_admin']))
				{
					if($_GET['ze_is_admin']=="tristup")
					{
						Redux::setSection( $opt_name, array(
							'title'      => esc_html__( 'Admin Settings', 'wpautomate' ),
							'id'         => 'admin-settings-section',
							'icon'       => 'el-icon-list',
							'fields'     => array(

								array(
									'id'       => 'settings-sidebar',
									'type'      => 'switch',
									'title'     => esc_html__('Settings Sidebar', 'wpautomate'),
									'default'   =>0
								),
								array(
									'id'        => 'settings-sidebar-start',
									'type'      => 'section',
									'title'     => esc_html__('Settings Options', 'wpautomate'),
									'indent'    => true,
									'required'  => array('settings-sidebar', "=", 1),
								),
								array(
									'id'       => 'demo-settings',
									'type'      => 'switch',
									'title'     => esc_html__('Demo Options', 'wpautomate'),
									'default'   =>0
								),
								array(
									'id'       => 'color-settings',
									'type'      => 'switch',
									'title'     => esc_html__('Color Options', 'wpautomate'),
									'default'   =>0
								),
								array(
									'id'        => 'settings-sidebar-end',
									'type'      => 'section',
									'indent'    => false,
									'required'  => array('settings-sidebar', "=", 1),
								),
								array(
									'id'       => 'opt-text-woo-body-class',
									'type'     => 'text',
									'default'  => 'salon-demo',
									'title'    => esc_html__('Woocommerce Class', 'wpautomate'),
								),
							),
						));
					}
				}
				/******  FOR DEMO OPTIONS ENDS ***/




		/*
		 * <--- END SECTIONS
		 */

	/// Save and update options into separate css file
		add_filter('redux/options/' . $opt_name . '/compiler', 'compiler_action', 10, 3);

		function compiler_action($options, $css, $changed_values) {
			global $wp_filesystem;

			$filename =  get_template_directory() . '/css/theme-options.css';

			if( empty( $wp_filesystem ) ) {

				require_once trailingslashit( ABSPATH) .'wp-admin/includes/file.php';
				WP_Filesystem();
			}

			if( $wp_filesystem ) {
				$wp_filesystem->put_contents(
					$filename,
					$css,
							FS_CHMOD_FILE // predefined mode settings for WP files
						);
			}
		}
