<?php

function wpautomate_widgets_init()
{
		register_sidebar( array(
			'name'          => esc_html__( 'Sidebar', 'wpautomate' ),
			'id'            => 'sidebar-1',
			'description'   => '',
			'before_widget' => '<aside id="%1$s-'.rand(0,100).'" class="widget %2$s">',
			'after_widget'  => '</aside>',
			'before_title'  => '<h2 class="widget-title">',
			'after_title'   => '</h2>',
		) );
		register_sidebar( array(
			'name'          => esc_html__( 'Footer Widget', 'wpautomate' ),
			'id'            => 'footer-widget-area',
			'description'   => esc_html__('Footer Widget Area','wpautomate'),
			'before_widget' => '<div class="col-xs-12 col-sm-6 col-md-3 column-3"><div id="%1$s-'.rand(0,100).'" class="widget widget-footer  %2$s">',
			'after_widget'  => '</div></div>',
			'before_title'  => '<h4 class="widget-title">',
			'after_title'   => '</h4>',
		) );
		register_sidebar( array(
			'name' 		=> esc_html__( 'Woocomerce Sidebar','wpautomate'),
			'id' 		=> 'woocom-sidebar',
			'class'         => 'clearfix',
			'before_widget' => '<div id="%1$s-'.rand(0,100).'" class="widget %2$s">',
			'after_widget' 	=> '</div>',
			'before_title' 	=> '<h4 class="widget-title">',
			'after_title' 	=> '</h4>',
		) );
}
add_action( 'widgets_init', 'wpautomate_widgets_init' );
