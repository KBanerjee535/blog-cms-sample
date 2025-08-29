<?php

    // All extensions placed within the extensions directory will be auto-loaded for your Redux instance.
    Redux::setExtensions( 'theme_options', trailingslashit( get_template_directory()) . 'admin/redux-extensions/extensions/' );

    // Any custom extension configs should be placed within the configs folder.
    if ( file_exists( trailingslashit( get_template_directory()) . 'admin/redux-extensions/configs/' ) ) {
        $files = glob( trailingslashit( get_template_directory()) . 'admin/redux-extensions/configs/*.php' );
        if ( ! empty( $files ) ) {
            foreach ( $files as $file ) {
                include $file;
            }
        }
    }
    /******************** DEMO IMPORTER CODE STARTS ***************************************/
    if ( !function_exists( 'wbc_filter_title' ) )
    {
     	function wbc_filter_title( $title ) {
     		return trim( ucfirst( str_replace( "-", " ", $title ) ) );
     	}
     	// Uncomment the below
     	add_filter( 'wbc_importer_directory_title', 'wbc_filter_title', 10 );
    }

    if ( !function_exists( 'wbc_importer_description_text' ) )
    {
    	function wbc_importer_description_text( $description )
    	{
    		$allowed_tags_before_after=array('h4' => array('class'=>array()),'a'=>array('href'=>array(),'id'=>array()));
    		$message='<h4>'.esc_html__( 'It will import the demo contents set the HOME page, menu options, revolution slider at once.', 'wpautomate' ) .'</h4>';
    		$message.='<h4><a href="'.esc_url( admin_url( add_query_arg( array( 'page' => 'wpautomate-theme-plugin' ), 'themes.php' ) ) ).'">'. esc_html('Please install the required Plugins before doing it.', 'wpautomate') . '</a></h4>';
    		$message=wp_kses($message,$allowed_tags_before_after);
    		return $message;
    	}
    	// Uncomment the below
    	add_filter( 'wbc_importer_description', 'wbc_importer_description_text', 10 );
    }

    /************************************************************************
    * Extended Example:
    * Way to set menu, import revolution slider, and set home page.
    *************************************************************************/

    if ( !function_exists( 'wpautomate_wbc_demo_import' ) )
    {
    	function wpautomate_wbc_demo_import( $demo_active_import , $demo_directory_path ) {

    		reset( $demo_active_import );
    		$current_key = key( $demo_active_import );


    		/************************************************************************
    		* Import slider(s) for the current demo being imported
    		*************************************************************************/

    		if ( class_exists( 'RevSlider' ) ) {

    			// set sliders name to import
    			$wbc_sliders_array = array(
    				'demo1' => array(
    					'slider-1' => '', //slider file name
    					'slider-2' => '', //slider file name
    				),
    				'demo2' => array(
    					'slider-1' => '', //slider file name
    					'slider-2' => '', //slider file name
    				),
    				'demo3' => array(
    					'slider-1' => '', //slider file name
    					'slider-2' => '', //slider file name
    				)
    			);

    			if ( isset( $demo_active_import[$current_key]['directory'] ) && !empty( $demo_active_import[$current_key]['directory'] ) && array_key_exists( $demo_active_import[$current_key]['directory'], $wbc_sliders_array ) ) {
    				$wbc_slider_import = $wbc_sliders_array[$demo_active_import[$current_key]['directory']];

    				foreach ($wbc_slider_import as $slider_name) {
    					$sliderpath  = $demo_directory_path.'revslider/'.$slider_name;
    				   if ( file_exists( $sliderpath ) ) {
    				   	$slider = new RevSlider();
    				   	$slider->importSliderFromPost( true, true, $sliderpath );
    				   }
    				}
    			}
    		}

    		/************************************************************************
    		* Setting Menus
    		*************************************************************************/

    		$wbc_menu_array = array(
    			'demo1'=>array('primary'=>'primary-menu-1','footer'=>'footer-menu-1'), //menu location => menu slug
    			'demo2'=>array('primary'=>'primary-menu-2'), //menu location => menu slug
    			'demo3'=>array('primary'=>'primary-menu-3'), //menu location => menu slug
    		);

    		if ( isset( $demo_active_import[$current_key]['directory'] ) && !empty( $demo_active_import[$current_key]['directory'] ) && in_array( $demo_active_import[$current_key]['directory'], $wbc_menu_array ) ) {

    			$menus=$wbc_menu_array[$demo_active_import[$current_key]['directory']];

    			foreach($menus as $k=>$menu)
    			{
    				$menu_name=get_terms( 'nav_menu', array( 'hide_empty' => true,'slug'=>$menu ) );
	    			if(isset( $menu_name[0]->term_id ) )
	    			{
	    				set_theme_mod( 'nav_menu_locations', array($k => $menu_name[0]->term_id));
	    			}
    			}
    		}

    		/************************************************************************
    		* Set HomePage
    		*************************************************************************/

    		//array of demos/homepages to check/select from
    		$wbc_home_pages = array(
    			'demo1' => 'Home Demo 1', //home page title
    			'demo2' => 'Home Demo 2', //home page title
    			'demo3' => 'Home Demo 3', //home page title
    		);
    		// set blog page
    		$wbc_post_pages = array(
    			'demo1' => 'Blog Demo 1', // blog page title
    			'demo2' => 'Blog Demo 2', // blog page title
    			'demo3' => 'Blog Demo 3', // blog page title
    		);

    		if ( isset( $demo_active_import[$current_key]['directory'] ) && !empty( $demo_active_import[$current_key]['directory'] ) && array_key_exists( $demo_active_import[$current_key]['directory'], $wbc_home_pages ) ) {
    			$page = get_page_by_title( $wbc_home_pages[$demo_active_import[$current_key]['directory']] );
    			$blog_page = get_page_by_title( $wbc_post_pages[$demo_active_import[$current_key]['directory']] );
    			if ( isset( $page->ID ) ) {
    				update_option( 'page_on_front', $page->ID );
    				update_option( 'show_on_front', 'page' );
    			}
    			if ( isset( $blog_page->ID ) ) {
    				update_option( 'page_for_posts', $blog_page->ID );
    			}
    		}

    	}
    	// Uncomment the below
    	add_action( 'wbc_importer_after_content_import', 'wpautomate_wbc_demo_import', 10, 2 );
    }

    /******************** DEMO IMPORTER CODE ENDS ***************************************/
