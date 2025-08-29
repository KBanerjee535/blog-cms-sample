<?php

add_action( 'cmb2_after_form', 'wpautomate_metabox_page_scripts' , 10, 4 );
function wpautomate_metabox_page_scripts ()
{
    wp_enqueue_script('metabox-accordion',get_stylesheet_directory_uri() . '/inc/metabox/js/tab.js',array( 'jquery' ));
    wp_enqueue_style('metabox-accordion',get_stylesheet_directory_uri() . '/inc/metabox/css/metabox.css');
}
/*==============================
    Allover Page Layout.
    =================================*/
    add_action( 'cmb2_init', 'wpautomate_page_metabox' );
    function wpautomate_page_metabox() {
    // Start with an underscore to hide fields from custom fields list
        $prefix = '_wpautomate_page_';
    /**
     * Sample metabox to demonstrate each field type included
     */
    $cmb_page = new_cmb2_box( array(
        'id'            => $prefix . 'metabox',
        'title'         => esc_html__( 'Page Options', 'wpautomate' ),
        'object_types'  => array( 'page','ze_spl' ), // Post type
    ) );

/*+++++++++++++++++++++++++++++++++++++++++
            Page layout Settings
            ++++++++++++++++++++++++++++++++++++++++++*/

            $cmb_page->add_field( array(
                'name' => esc_html__('Layout Settings','wpautomate'),
                'id'   => $prefix.'layout',
                'type' => 'title',
                'before_row' => '<div id="tab-1" class="metabox-accordion-container">',
                'before_field'  => '<button type="button" class="handlediv button-link" aria-expanded="true"><span class="screen-reader-text">Toggle panel: Test Metabox</span><span class="toggle-indicator" aria-hidden="true"></span></button>',
            ) );

            $layout_settings='';
            if(wpautomate_get_option('layout-settings')==2)
            {
                $layout_settings=esc_html__( 'Default Width','wpautomate');
            }
            if(wpautomate_get_option('layout-settings')==1)
            {
                $layout_settings=esc_html__( 'Full Width','wpautomate');
            }
            if(wpautomate_get_option('layout-settings')==3)
            {
                $layout_settings=esc_html__( 'Box Layout','wpautomate');
            }

    //===========Box Layout============//
            $cmb_page->add_field( array(
                'name' => esc_html__( 'Page Layout Option','wpautomate'),
                'desc' => esc_html__( 'Choose layout option for this page. Global Setting is ','wpautomate').$layout_settings,
                'id'   => $prefix.'container_layout',
                'type' => 'select',
                'default' => 'global',
                'options' => array(
                    'global' => esc_html__( 'Global Settings', 'wpautomate' ),
                    'box_layout'  => esc_html__( 'Box Layout', 'wpautomate' ),
                    'full_layout'  => esc_html__( 'Full Width Layout', 'wpautomate' ),
                ),
        'before_row' => '<div class="metabox-accordion-content" data-global="'.wpautomate_get_option('layout-settings').'">', // start tab
      ) );

            $cmb_page->add_field( array(
                'name' => esc_html__( 'Box Layout Background Options','wpautomate'),
                'id'   => $prefix .'box_layout_bg',
                'type' => 'radio_inline',
                'default'          => '1',
                'options'          => array(
                    '1' => esc_html__( 'Color', 'wpautomate' ),
                    '2'   => esc_html__( 'Image', 'wpautomate' ),
                ),
                'before_row' => '<div class="boxlayout-settings">',
            ) );
    //box layout background color
            $cmb_page->add_field( array(
                'name'    => esc_html__( 'Page Background Color','wpautomate'),
                'desc' => esc_html__( 'Choose background color of box layout','wpautomate'),
                'id'      => $prefix.'box_layout_bg_color',
                'type'    => 'colorpicker',
                'default' => '#ffffff',
            ) );
    //box layout background pattern image
            $cmb_page->add_field( array(
                'name'    => esc_html__( 'Page Background Pattern','wpautomate'),
                'desc' => esc_html__( 'Choose background pattern image( This is repeatable image)','wpautomate'),
                'id'      => $prefix.'box_layout_bg_pattern',
                'type'    => 'file',

            ) );
            $cmb_page->add_field( array(
                'name'    => esc_html__( 'Background Position Fixed','wpautomate'),
                'id'      => $prefix.'box_layout_bg_pattern_attachment',
                'type'    => 'checkbox',
            ) );

    //box layout width
            $cmb_page->add_field( array(
                'name'    => esc_html__( 'Page Container width(For Box Layout)','wpautomate'),
                'desc' => esc_html__( 'This is used for box layout(min: 960px & Max:1200px)','wpautomate'),
                'id'      => $prefix.'box_layout_width',
                'type'    => 'own_slider',
                'min'         => '960',
                'max'         => '1200',
                'default'     => '1170', // start value
                'value_label' => 'Value:',

            ) );
            $cmb_page->add_field( array(
                'name'    => esc_html__( 'Container Background Color','wpautomate'),
                'id'      => $prefix.'box_layout_container_bg_color',
                'type'    => 'colorpicker',
                'default' => '#ffffff',
            ) );
            $cmb_page->add_field( array(
                'name'    => esc_html__( 'Container Box Shadow','wpautomate'),
                'id'      => $prefix.'box_layout_container_box_shadow',
                'type'    => 'checkbox',
            ) );
            $cmb_page->add_field( array(
                'name'    => esc_html__( 'Box Shadow Color','wpautomate'),
                'desc' => esc_html__( 'box shadow color for this page','wpautomate'),
                'id'      => $prefix.'box_layout_container_box_shadow_color',
                'type'    => 'rgba_colorpicker',
            ) );
            $cmb_page->add_field( array(
                'name' => esc_html__( '','wpautomate'),
                'id'   => $prefix.'label_end_box',
                'type' => 'label',
        'after_row' => '</div>', //boxlayout ends here
    ) );

            /**************************  PAGE BACKGROUND COLOR OPTION FOR FULL WIDTH AND DEFAULT **************/
            $cmb_page->add_field( array(
                'name'    => esc_html__( 'Page Background Color','wpautomate'),
                'desc' => esc_html__( 'Choose Page background color','wpautomate'),
                'id'      => $prefix.'layout_bg_color',
                'type'    => 'colorpicker',
                'default' => '#ffffff',
            ) );


    //=========== END Box Layout============//

    //==========Main Page Layout===========//


    //Main layout width
            $cmb_page->add_field( array(
                'name'    => esc_html__( 'Default Page Container width','wpautomate'),
                'desc' => esc_html__( 'This is used for page content(min: 960px & Max:1257)','wpautomate'),
                'id'      => $prefix.'main_layout_width',
                'type'    => 'own_slider',
                'min'         => '960',
                'max'         => '1257',
                'default'     => '1200', // start value
                'value_label' => 'Value:',
                 //close  tab
            ) );

        //Page layout with or with out sidebare
            $cmb_page->add_field( array(
                'name' => esc_html__( 'Choose Sidebar Option ','wpautomate'),
                'desc' => esc_html__( 'Choose sidebar option for this page','wpautomate'),
                'id'   => $prefix.'main_layout',
                'type' => 'select',
                'default' => 'right_sidebar',
                'options' => array(
                    'right_sidebar' => esc_html__( 'Right Sidebar', 'wpautomate' ),
                    'left_sidebar'  => esc_html__( 'Left Sidebar', 'wpautomate' ),
                    'full_width'  => esc_html__( 'No Sidebar', 'wpautomate' ),
                ),
            ) );

    //Choose sidebar option
            $cmb_page->add_field( array(
                'name' => esc_html__( 'Choose Page Sidebar ','wpautomate'),
                'desc' => esc_html__( 'Choose page sidebar which you want to set for this page','wpautomate'),
                'id'   => $prefix.'sidebar',
                'type' => 'select',
                'options' =>wpautomate_get_sidebars(),
                'before_row'=>'<div class="sidebar_dropdown">',
                'after_row' => '</div>', //close  tab
            ) );

            $cmb_page->add_field( array(
                'name'    => esc_html__( 'Hide Page Title','wpautomate'),
                'id'      => $prefix .'hide_title',
                'type'    => 'checkbox',
                'default'   =>0,
            ) );
            $cmb_page->add_field( array(
                'name'    => esc_html__( 'Remove page content TOP and Bottom Padding','wpautomate'),
                'desc' => esc_html__( 'This removes the padding of page content','wpautomate'),
                'id'      => $prefix .'remove_top_bottom_padding',
                'type'    => 'checkbox',
                'default'   =>0,
            ) );

            $cmb_page->add_field( array(
                'name'    => esc_html__( 'Page Specific Class','wpautomate'),
                'id'      => $prefix .'class',
                'type'    => 'text',
            ) );

            $cmb_page->add_field( array(
                'name'    => esc_html__( 'Hide Breadcrumb','wpautomate'),
                'id'      => $prefix .'hide_breadcrumb',
                'type'    => 'checkbox',
                'default'   =>0,
                'after_row' => '</div></div>',

            ) );

            /*+++++++++++++++++++++++END Page Layout settings+++++++++++++++++++++++++*/

/*+++++++++++++++++++++++++++++++++++++++++
            Header Settings
            ++++++++++++++++++++++++++++++++++++++++++*/
            $cmb_page->add_field( array(
                'name' => esc_html__('Header Settings','wpautomate'),
                'id'   => $prefix.'header',
                'type' => 'title',
                'before_row' => '<div id="tab-2" class="metabox-accordion-container">',
                'before_field'  => '<button type="button" class="handlediv button-link" aria-expanded="true"><span class="screen-reader-text">Toggle panel: Test Metabox</span><span class="toggle-indicator" aria-hidden="true"></span></button>',
            ) );
            if(class_exists('Ze_Custom_Header_Footer'))
            {
                $header_template_count=wp_count_posts( 'ze_chf_headers' )->publish;
            }           
            if(class_exists('Ze_Custom_Header_Footer') && $header_template_count>0)
            {

                $cmb_page->add_field( array(
                    'name' => esc_html__( 'Select Header Option','wpautomate'),
                    'id'   => $prefix .'header_option',
                    'type' => 'radio_inline',
                    'default'          => '1',
                    'options'          => array(
                        '1' => esc_html__( 'Custom Design', 'wpautomate' ),
                        '2'   => esc_html__( 'Predefined Headers', 'wpautomate' ),
                    ),
                            'before_row' => '<div class="metabox-accordion-content">', // start tab
                        ) );

                $cmb_page->add_field( array(
                    'name'    => esc_html__( 'Logo','wpautomate'),
                    'desc' => esc_html__( 'Upload Logo Image for this page(This logo shows only in desktop view)','wpautomate'),
                    'id'      => $prefix.'logo',
                    'type'    => 'file',
                    'before_row' => '<div class="custom-header-option">',
                ) );
            }
            else
            {

                $cmb_page->add_field( array(
                    'name'    => esc_html__( 'Logo','wpautomate'),
                    'desc' => esc_html__( 'Upload Logo Image for this page(This logo shows only in desktop view)','wpautomate'),
                    'id'      => $prefix.'logo',
                    'type'    => 'file',
                'before_row' => '<div class="metabox-accordion-content">', // start tab
            ) );
            }

    //NON stickey header settings

    //Header Background Color
            $cmb_page->add_field( array(
                'name'    => esc_html__( 'Header Background Color','wpautomate'),
                'desc' => esc_html__( 'Choose header background color for this page','wpautomate'),
                'id'      => $prefix.'header_bg_color',
                'type'    => 'rgba_colorpicker',
            ) );
    //text color
            $cmb_page->add_field( array(
                'name'    => esc_html__( 'Header Text Color','wpautomate'),
                'desc' => esc_html__( 'Choose header text color for this page','wpautomate'),
                'id'      => $prefix.'header_text_color',
                'type'    => 'rgba_colorpicker',
            ) );



    //STICKY header settings

    //Enable sticky
            $cmb_page->add_field( array(
                'name' => esc_html__( 'Sticky Header','wpautomate'),
                'id'   => $prefix .'sticky_menu',
                'type' => 'radio_inline',
                'default'          => '3',
                'options'          => array(
                    '1' => esc_html__( 'No', 'wpautomate' ),
                    '2'   => esc_html__( 'Yes', 'wpautomate' ),
                    '3'   => esc_html__( 'Global', 'wpautomate' ),
                ),
            ) );


    //background color
            $cmb_page->add_field( array(
                'name'    => esc_html__( ' Sticky Header Background Color','wpautomate'),
                'desc' => esc_html__( 'Choose Sticky header background color for this page','wpautomate'),
                'id'      => $prefix.'sticky_header_bg_color',
                'type'    => 'rgba_colorpicker',
            'before_row' => '<div class="sticky_header_option" data-global="'.wpautomate_get_option('opt-sticky-header').'">', // start tab
        ) );
    //text color
            $cmb_page->add_field( array(
                'name'    => esc_html__( 'Sticky Header Text Color','wpautomate'),
                'desc' => esc_html__( 'Choose Sticky header text color for this page','wpautomate'),
                'id'      => $prefix.'sticky_header_text_color',
                'type'    => 'rgba_colorpicker',
                'after_row'=>'</div>'
            ) );


    //Mobile header settings

    //Mobile logo
            $cmb_page->add_field( array(
                'name'    => esc_html__( 'Mobile Logo','wpautomate'),
                'desc' => esc_html__( 'Upload Page specific mobile logo image','wpautomate'),
                'id'      => $prefix.'mobile_logo',
                'type'    => 'file',
            ) );

    //background color
            $cmb_page->add_field( array(
                'name'    => esc_html__('Mobile Header Background Color','wpautomate'),
                'desc' => esc_html__('Choose Mobile header background color for this page','wpautomate'),
                'id'      => $prefix.'mobile_header_bg_color',
                'type'    => 'rgba_colorpicker',
            ) );
    //text color
            $cmb_page->add_field( array(
                'name'    => esc_html__('Mobile Header Text Color','wpautomate'),
                'desc' => esc_html__('Choose Mobile header text color for this page(This Logo shown only in mobile view)','wpautomate'),
                'id'      => $prefix.'mobile_header_text_color',
                'type'    => 'rgba_colorpicker',
            ) );


    //MENU Page specific

    //Choose Menu

            if(class_exists('Ze_Custom_Header_Footer') && $header_template_count>0)
            {
                $zcf=new Ze_Custom_Header_Footer;

                $cmb_page->add_field( array(
                    'name' => esc_html__( 'Choose Page Menu ','wpautomate'),
                    'desc' => esc_html__( 'Choose page Menu which you want to set for this page','wpautomate'),
                    'id'   => $prefix.'menu',
                    'type' => 'select',
                    'options' =>wpautomate_menus(),
                    'after_row' => '</div>', //close  tab
                ) );

                $cmb_page->add_field( array(
                    'name'    => esc_html__( 'Headers Available','wpautomate'),
                    'id'      => $prefix.'headers',
                    'type'    => 'select',
                    'options' => $zcf->ze_chf_get_posts_cmb_dropdown('ze_chf_headers'),
                    'before_row' => '<div class="predefined-header-option">',

                ) );
                $cmb_page->add_field( array(
                    'name' => esc_html__( 'Sticky Header','wpautomate'),
                    'id'   => $prefix .'sticky_menu_predefined',
                    'type' => 'radio_inline',
                    'default'          => '3',
                    'options'          => array(
                        '1' => esc_html__( 'No', 'wpautomate' ),
                        '2'   => esc_html__( 'Yes', 'wpautomate' ),
                        '3'   => esc_html__( 'Global', 'wpautomate' ),
                    ),
                      'after_row'=>'</div>' // predefined end
                  ) );

            //OVERLAPPED header settings
                $cmb_page->add_field( array(
                    'name'    => esc_html__( 'Overlapped header ','wpautomate'),
                    'desc' => esc_html__( 'This overlapped the header with content','wpautomate'),
                    'id'      => $prefix .'overlap_header',
                    'type'    => 'checkbox',
                    'default'   =>0,
                ) );

                $cmb_page->add_field( array(
                    'name' => esc_html__( '','wpautomate'),
                    'id'   => $prefix.'label_end',
                    'type' => 'label',
                'after_row' => '</div></div>', //close  tab
            ) );




            }
            else
            {

                $cmb_page->add_field( array(
                    'name' => esc_html__( 'Choose Page Menu ','wpautomate'),
                    'desc' => esc_html__( 'Choose page Menu which you want to set for this page','wpautomate'),
                    'id'   => $prefix.'menu',
                    'type' => 'select',
                    'options' =>wpautomate_menus(),
                    'after_row' => '</div></div>', //close  tab
                ) );
            }


            /*++++++++++++++++++++++ END Header Settings +++++++++++++++++++++++++*/




/*+++++++++++++++++++++++++++++++++++++++++
            Footer Settings
            ++++++++++++++++++++++++++++++++++++++++++*/

            $cmb_page->add_field( array(
                'name' => esc_html__('Footer Settings','wpautomate'),
                'id'   => $prefix.'footer',
                'type' => 'title',
                'before_row' => '<div id="tab-3" class="metabox-accordion-container">',
                'before_field'  => '<button type="button" class="handlediv button-link" aria-expanded="true"><span class="screen-reader-text">Toggle panel: Test Metabox</span><span class="toggle-indicator" aria-hidden="true"></span></button>',
            ) );
    //Footer Widget Area



            if(class_exists('Ze_Custom_Header_Footer'))
            {
                $footer_template_count=$count_posts = wp_count_posts( 'ze_chf_footers' )->publish;
            }
            if(class_exists('Ze_Custom_Header_Footer') && $footer_template_count>0)
            {
                $zcf=new Ze_Custom_Header_Footer;
                $cmb_page->add_field( array(
                    'name' => esc_html__( 'Select Footer Option','wpautomate'),
                    'id'   => $prefix .'footer_option',
                    'type' => 'radio_inline',
                    'default'          => '1',
                    'options'          => array(
                        '1' => esc_html__( 'Custom Design', 'wpautomate' ),
                        '2'   => esc_html__( 'Predefined Footers', 'wpautomate' ),
                        '3'   => esc_html__( 'Global Settings', 'wpautomate' ),
                    ),
                                'before_row' => '<div class="metabox-accordion-content">', // start tab
                            ) );

                $cmb_page->add_field( array(
                    'name' => esc_html__( 'Disable Footer Widget area','wpautomate'),
                    'id'   => $prefix.'footer_widget',
                    'type' => 'checkbox',
               'before_row' => '<div class="custom-footer-option">', // start tab
               'default'    =>0,
           ) );
            }
            else
            {

                $cmb_page->add_field( array(
                    'name' => esc_html__( 'Disable Footer Widget area','wpautomate'),
                    'id'   => $prefix.'footer_widget',
                    'type' => 'checkbox',
               'before_row' => '<div class="metabox-accordion-content">', // start tab
               'default'    =>0,
           ) );
            }


    //Enable Footer Widget Area

    //footer widget Background color
            $cmb_page->add_field( array(
                'name'    => esc_html__('Footer Widget Background Color','wpautomate'),
                'desc' => esc_html__( 'Choose Footer Widget Background Color','wpautomate'),
                'id'      => $prefix.'footer_widget_bg_color',
                'type'    => 'rgba_colorpicker',
                'before_row' => '<div class="page-widget-area border-bottom">',
            ) );
            $cmb_page->add_field( array(
                'name'    => esc_html__( 'Footer Widget Font Color', 'wpautomate' ),
                'desc'    => esc_html__( 'Set footer widget font color', 'wpautomate' ),
                'id'      => $prefix . 'footer_widget_fg_color',
                'desc'    => esc_html__( 'set default color if blank', 'wpautomate' ),
                'type'    => 'colorpicker',

            ) );
    //No Of Footer Widget Column

            $cmb_page->add_field( array(
                'name'    => 'Footer Widget Area',
                'id'      => $prefix . 'footer_widget_area',
                'desc'    => esc_html__( 'By Default It will not show any widget area', 'wpautomate' ),
                'type'    => 'select',
        'after_row' => '</div>', //close  tab
        'options' => wpautomate_get_sidebars(),
    ) );
    //Footer Cpyright Area

    //Enable Footer copyright Area


            if(class_exists('Ze_Custom_Header_Footer') && $footer_template_count>0)
            {
                $cmb_page->add_field( array(
                    'name'    => esc_html__('&nbsp;','wpautomate'),
                    'id'      => $prefix.'label',
                    'type'    => 'label',
                'after_row' => '</div>', //close  tab
            ) );
                $cmb_page->add_field( array(
                    'name'    => esc_html__( 'Footers Available','wpautomate'),
                    'id'      => $prefix.'footers',
                    'type'    => 'select',
                    'options' => $zcf->ze_chf_get_posts_cmb_dropdown('ze_chf_footers'),
                    'before_row' => '<div class="predefined-footer-option">',
                    'after_row'=>'</div>'
                ) );
            }

            $cmb_page->add_field( array(
                'name' => esc_html__( 'Disable Footer Copyright area','wpautomate'),
                'id'   => $prefix.'footer_copy',
                'type' => 'checkbox',
                'default'   =>0,
            ) );

    //Footer copyright Background color
            $cmb_page->add_field( array(
                'name'    => esc_html__('Footer Copyright Background Color','wpautomate'),
                'desc' => esc_html__( 'Choose Footer copyright Background Color','wpautomate'),
                'id'      => $prefix.'footer_copy_bg_color',
                'type'    => 'rgba_colorpicker',
                'before_row' => '<div class="footer_copyright_area border-bottom">',
            ) );

    //Footer copyright text color
            $cmb_page->add_field( array(
                'name'    => esc_html__('Footer Copyright Text Color','wpautomate'),
                'desc' => esc_html__( 'Choose Footer copyright Text Color','wpautomate'),
                'id'      => $prefix.'footer_copy_text_color',
                'type'    => 'colorpicker',
            'after_row' => '</div></div></div>', //close  tab
        ) );
        }
        /****** METABBOX END ****/


