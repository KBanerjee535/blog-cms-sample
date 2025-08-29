<?php
/**
 * wpautomate functions and definitions.
 *
 * @link https://developer.wordpress.org/themes/basics/theme-functions/
 *
 * @package wpautomate
 */

if ( ! function_exists( 'wpautomate_setup' ) ) :
/**
 * Sets up theme defaults and registers support for various WordPress features.
 *
 * Note that this function is hooked into the after_setup_theme hook, which
 * runs before the init hook. The init hook is too late for some features, such
 * as indicating support for post thumbnails.
 */
function wpautomate_setup()
{

	function my_lzb_block_render_allow_wrapper( $allow_wrapper, $attributes, $context ) {
    // Disable block output for block "lazyblock/how-it-works-blockk"
    return false;
	}

	add_filter( 'lazyblock/how-it-works-blockk/allow_wrapper', 'my_lzb_block_render_allow_wrapper', 10, 3 );


	if ( ! class_exists( 'cmb_Meta_Box' ) )
	{
		require_once (get_template_directory().'/inc/extensions/CMB2/init.php');
		add_filter('cmb2_meta_box_url','wpautomate_filter_cmb2_url');
	}

	load_theme_textdomain( 'wpautomate', get_template_directory() . '/languages' );
	// Add default posts and comments RSS feed links to head.
	add_theme_support( 'automatic-feed-links' );

	add_theme_support( 'title-tag' );
	/*	Editor Style	 */
	add_editor_style('css/editor-style.css');
	/* Enable support for Post Thumbnails on posts and pages.	 */
	add_theme_support( 'post-thumbnails' );
	// This theme uses wp_nav_menu() in one location.
	register_nav_menus( array('primary' => esc_html__( 'Primary Menu', 'wpautomate' ),'footer' => esc_html__( 'Footer Menu', 'wpautomate' ),) );

	/**************  IMAGE SIZES :START *********************/

	add_image_size( 'wpautomate_blog_list_col_4', 370, 223,true);
	add_image_size( 'wpautomate_blog_list_col_3', 370, 223,true);
	add_image_size( 'wpautomate_blog_list_col_2', 571, 223,true);
	add_image_size( 'wpautomate_blog_list_col_1', 1171, 223,true);
	add_image_size( 'wpautomate_blog_list_tailtag', 640, 9999,true );
	/**************  IMAGE SIZES :END *********************/

	add_theme_support( 'html5', array('search-form','comment-form','comment-list','gallery','caption',) );
	/**** POST FORMAT ***/
	add_theme_support('post-formats', array('aside','image','video','quote','link','gallery','audio','chat','status'));

	// Set up the WordPress core custom background feature.
	add_theme_support( 'custom-background', apply_filters( 'wpautomate_custom_background_args', array(
		'default-color' => 'ffffff',
		'default-image' => '',
	) ) );

	add_action( 'admin_enqueue_scripts', 'wpautomate_admin_scripts_styles' );

	/********  WELCOME PAGE ******/
	if (isset($_GET["activated"]) && $pagenow = "themes.php")
	{
		wp_safe_redirect(admin_url('themes.php?page=wpautomate-welcome-page'));
	}
	add_theme_support('woocommerce');
	add_theme_support( 'wc-product-gallery-zoom' );
	add_theme_support( 'wc-product-gallery-lightbox' );
	add_theme_support( 'wc-product-gallery-slider' );

}
endif; // wpautomate_setup
add_action( 'after_setup_theme', 'wpautomate_setup' );

/**
* Function Name : wpautomate_get_option
* Description : Getting the redux options with the specific option name as parmater.
**/
if (!function_exists('wpautomate_get_option'))
{
	function wpautomate_get_option($option_name, $default_value = '', $used_for_object = '')
	{
		global $theme_options, $shortname;
		if (class_exists('ReduxFramework'))
		{
			if (gettype($option_name) == 'string')
			{
				$option_value = isset( $theme_options[$option_name] )? $theme_options[$option_name] : false;
			}
			elseif (is_array($option_name) && count($option_name) > 0)
			{
				$option_value = $theme_options;
				foreach ($option_name as $i => $val)
				{
					if (is_array($option_value) && count($option_value) > 0)
					{
						$option_value = isset( $option_value[$val] )? $option_value[$val] : false;
					}
				}
			}
		}
		else
		{
			$option_value = get_option($option_name);
		}
		if (!$option_value && '' != $default_value)
		{
			$option_value = $default_value;
		}
		return $option_value;
	}//end of function
}

function wpautomate_content_width()
{
	$GLOBALS['content_width'] = apply_filters( 'wpautomate_content_width', 1170 );
}
add_action( 'after_setup_theme', 'wpautomate_content_width', 0 );

/*****  ADDING GOOGLE FONT *****/
function wpautomate_google_fonts()
{
	$font_families="Open Sans:400italic,400,600,300,700|Roboto:400,100,,300,500,700,900|Poppins:100,200,300,400,500,600,700,800,900|Montserrat:100,200,300,400,500,600,700,800,900|Raleway:100,200,300,400,500,600,700,800,900";
	$query_args['family'] = urlencode( $font_families );
	$fonts_url =esc_url_raw(add_query_arg( $query_args, 'https://fonts.googleapis.com/css' ));
	return $fonts_url;
}//end of function
function wpautomate_enqueue_google_fonts()
{
	wp_enqueue_style( 'wpautomate-theme-style-fonts',wpautomate_google_fonts(), array(), null );
}//end of function
add_action( 'wp_enqueue_scripts', 'wpautomate_enqueue_google_fonts' );
/**  Enqueue scripts and styles.  **/
function wpautomate_scripts()
{


	// vendor styles will be genarate from scss
	wp_register_style( 'wpautomate-vendor', get_template_directory_uri() . '/css/vendor.css', array(), 'v1' );

	wp_register_style( 'dashicons', get_template_directory_uri() . '/css/dasicons.css', array(), 'v1' );
//magnific-popup.css
wp_register_style( 'popup-css', get_template_directory_uri() . '/css/magnific-popup.css', array(), 'v1' );
	// main styles will be genarate from scss
	wp_register_style( 'wpautomate-main', get_template_directory_uri() . '/css/main.css',['wpautomate-vendor'], 'v1' );
	wp_register_style( 'wpautomate-icons', get_template_directory_uri() . '/css/icons.css', array(), 'v1' );
		// styles enqueue
		wp_register_style( 'flexslider-css', get_template_directory_uri() . '/css/flex-slider/flexslider.css', array(), 'v1' );
	wp_register_style( 'wpautomate-style', get_stylesheet_uri() , ['wpautomate-main']);

	wp_register_style( 'wpautomate-custom', get_template_directory_uri() . '/css/custom.css', array(), 'v1' );
	wp_register_style( 'wpautomate-about', get_template_directory_uri() . '/css/about.css', array(), 'v1' );

	wp_register_style( 'wpautomate-labs', get_template_directory_uri() . '/css/labs.css', array(), 'v1' );

	//wp_register_style( 'wpautomate-masonry', get_template_directory_uri() . '/css/masonry.css', array(), 'v1' );

	// enqueue stylesheet
	wp_enqueue_style( 'wpautomate-icons' );
	wp_enqueue_style( 'wpautomate-labs' );
	wp_enqueue_style( 'popup-css' );
	wp_enqueue_style( 'flexslider-css' );

	wp_enqueue_style( 'wpautomate-style' );
	wp_enqueue_style( 'wpautomate-about' );

	wp_register_style( 'ghostkit-style', get_site_url().'/wp-content/plugins/ghostkit/assets/css/main.min.css', array(), 'v1' );
	wp_register_style( 'ghostkit-block-grid', get_site_url().'/wp-content/plugins/ghostkit/assets/css/block-grid.min.css', 'v1' );
	wp_register_style( 'animate-css', get_template_directory_uri() . '/css/animate.min.css', array(), 'v1' );

	wp_enqueue_style( 'ghostkit-style' );
	wp_enqueue_style( 'ghostkit-block-grid' );
	wp_enqueue_style( 'animate.css' );
	wp_enqueue_style( 'wpautomate-custom' );
	//wp_enqueue_style( 'wpautomate-masonry' );
	/// optimize styles loading
	if(wpautomate_get_option('opt-style-optimize'))
	{
		wp_enqueue_style( 'wpautomate-vendor-min' );
		wp_enqueue_style( 'wpautomate-main-min' );
	}
	else
	{
		wp_enqueue_style( 'wpautomate-vendor' );
		wp_enqueue_style( 'wpautomate-main' );
	}
	if(wpautomate_get_option('site-loader')==1 && wpautomate_get_option('site-loader-type')==1)
	{
		wp_enqueue_style( 'spinner-css', get_template_directory_uri() . '/css/wpautomate-spinner.css', array(), 'v1' );
	}

	if(wpautomate_get_option('opt-smooth-scroll-switch'))
	{
		wp_enqueue_script( 'smoothscroll', get_template_directory_uri().'/js/smoothScroll.js', array( 'jquery' ), '1.6.2', true );
	}
	if(wpautomate_get_option('opt-imgliquid-switch'))
	{
		wp_enqueue_script( 'imgLiquid', get_template_directory_uri().'/js/imgLiquid-min.js', array( 'jquery' ), '' );
	}

	if (!wp_style_is( 'slick-css', 'enqueued' ))
	{
		wp_enqueue_style( 'slick-css', get_template_directory_uri().'/css/slick.css',array(), '1.6.2' );
		wp_enqueue_style( 'slick-theme-css', get_template_directory_uri().'/css/slick-theme.css',array(), '1.6.2' );
	}
	if (!wp_script_is( 'slick-js', 'enqueued' ))
	{
		wp_enqueue_script( 'slick-js',get_template_directory_uri().'/js/slick.js', array('jquery'),  '1.6.2', true );
	}
	wp_enqueue_script( 'matchheight', get_template_directory_uri(). '/js/vendor/matchheight/jquery.matchHeight-min.js', array(), '0.7.2', true );
	wp_enqueue_script( 'waypoint-js', get_template_directory_uri(). '/js/vendor/jquery.waypoints.js', array(), '4.0.1', true );
	wp_enqueue_script( 'ripple-js', get_template_directory_uri(). '/js/vendor/jquery.ripples.min.js', array(), '0.5.3', true );

	wp_enqueue_script('bootnumber', get_template_directory_uri() . '/js/bootstrap-number-input.js', array('jquery'), 'v1', true);
	// javascript enqueue
	wp_register_script( 'bootstrap', get_template_directory_uri() . '/js/vendor/bootstrap.js', array( 'jquery' ), 'v1', true );
	wp_register_script( 'wpautoate-js', get_template_directory_uri() . '/js/jquery.js', array( 'jquery' ), 'v1.9.1', true );
	wp_register_script( 'popper', get_template_directory_uri() . '/js/vendor/popper.js', array( 'jquery' ), '', true );
	wp_enqueue_script( 'imagesloaded', get_template_directory_uri().'/js/imagesloaded.pkgd.min.js', array( 'jquery' ), '' );
	wp_enqueue_script( 'bowser', get_template_directory_uri().'/js/bowser.min.js', array( 'jquery' ), '1.9.4', true );
	wp_enqueue_script( 'loadjs', get_template_directory_uri().'/js/loadjs.min.js', array( 'jquery' ), '', true );
	wp_register_script( 'wpautomate-mainscript', get_template_directory_uri() . '/js/main.js', array(), 'v1', true );


	// Livereload removed by Tristup
	// min js code removed by tristup
	// Optimized js code removed by Tristup

	// enqqueue scripts
	wp_enqueue_script( 'imagesloaded' );
	wp_enqueue_script( 'popupjs');
	wp_enqueue_script( 'bootstrap' );
	wp_enqueue_script( 'ripple-js');
	wp_enqueue_script( 'wpautomate-mainscript' );
	wp_localize_script( 'wpautomate-mainscript', 'sitesettings', array('ajaxurl' => admin_url( 'admin-ajax.php' )));


	// comment form enqueue
	if ( is_singular() && comments_open() && get_option( 'thread_comments' ) )
	{
		wp_enqueue_script( 'comment-reply' );
	}
	/*****  TO LOAD THE CSS FROM REDUX *****/
	wp_enqueue_style('wpautomate-theme-options', get_template_directory_uri() . '/css/theme-options.css',['wpautomate-style','wpautomate-main']);


	if (!wp_script_is( 'isotope', 'enqueued' ))
	{
		wp_enqueue_script( 'isotope', get_template_directory_uri(). '/js/vendor/isotope.pkgd.min.js', array('jquery'), '1.0.1', true );
	}

	if (!wp_style_is( 'font-awesome', 'enqueued' ))
	{
		wp_enqueue_style( 'font-awesome',  get_template_directory_uri(). '/css/font-awesome.min.css', array() );
	}

}
add_action( 'wp_enqueue_scripts', 'wpautomate_scripts', 100 );

add_action('wp_footer','wpautomate_settings_sidebar_footer');
function wpautomate_settings_sidebar_footer()
{
	/**** SETTINGS SIDEBAR STARTS****/
	do_action('wpautomate_settings_sidebar_action');
	/**** SETTINGS SIDEBAR ENDS ****/
}
/*** ACTION HOOKS STARTS **/
require get_template_directory() . '/inc/functions/wpautomate-action-hooks.php';
/*** ACTION HOOKS ENDS **/

/*** Implement the Custom Header feature. */
require get_template_directory() . '/inc/custom-header.php';
/*** Custom template tags for this theme. */
require get_template_directory() . '/inc/template-tags.php';
/*** Customizer additions. */
require get_template_directory() . '/inc/customizer.php';
/****************************************************************************
	Install Plugins
	****************************************************************************/
	require_once trailingslashit(get_template_directory()).'/inc/functions/purchase_validate.php';
	require trailingslashit(get_template_directory()) . '/inc/plugin-activation/plugin-activation.php';

	/*** Redux Options*/
	require get_template_directory() . '/admin/admin-init.php';

	/*MetaBox : CMB2 : includes at setup function */
	if ( ! class_exists( 'cmb_Meta_Box' ) )
	{
		require_once get_template_directory() . '/inc/metabox/metabox-init.php';
	}
	/*****************  WIDGET AREA DEFINATIONS STARTS************************/
	require_once get_template_directory() . '/inc/widgets/register-widget-areas.php';


	/* Tonsque : NOT USING */
	require_once get_template_directory() . '/inc/tonesque/tonesque.php';

	/* Woocommerce Support */
	add_action( 'after_setup_theme', 'wpautomate_woocommerce_support' );
	function wpautomate_woocommerce_support() {
		add_theme_support( 'woocommerce' );
	}

	/* Editor RTL Support */

	$rtl_editor_support = wpautomate_get_option('opt-rtl-editor');
	if ($rtl_editor_support)
	{
		require_once get_template_directory() . '/inc/plugins/wp-rtl.php';
	}


	function wpdocs_custom_excerpt_length( $length ) {
		return 20;
	}
	add_filter( 'excerpt_length', 'wpdocs_custom_excerpt_length', 999 );


// Tinymce editor custom class
	function wpautomate_themeit_mce_buttons_2( $buttons )
	{
		array_unshift( $buttons, 'styleselect' );
		return $buttons;
	}
	add_filter( 'mce_buttons_2', 'wpautomate_themeit_mce_buttons_2' );

	function wpautomate_themeit_tiny_mce_before_init( $settings )
	{
		$style_formats = array(

			array( 'title' => 'Wpautomate blockquote v1', 'block' => 'blockquote', 'classes' => 'blockquote-v1' ),
			array( 'title' => 'Wpautomate blockquote v2', 'block' => 'blockquote', 'classes' => 'blockquote-v2' ),
		);
		$settings['style_formats'] = json_encode( $style_formats );
		return $settings;
	}
	add_filter( 'tiny_mce_before_init', 'wpautomate_themeit_tiny_mce_before_init' );


	/***************  CODE STARTED **********************/
	if ( class_exists( 'WooCommerce' ) )
	{
		require_once (get_template_directory().'/inc/functions/wc-functions.php');

	}
	/*****************************************************/
	/*  Function to Enqueue scripts and styles for admin */
	/*****************************************************/
	function wpautomate_admin_scripts_styles()
	{
		wp_enqueue_style( 'wpautomate-admin-style', get_template_directory_uri() . '/css/admin.css');
		wp_enqueue_script( 'wpautomate-admin', get_template_directory_uri() . '/js/admin.js', array('jquery'), 'v1.1', true );
		/****** MESSAGES FROM ADMIN.JS ******/
		$js_msg_arr=array();
		$js_msg_arr['blank_msg']=esc_html__("Purchase code can't be blank","wpautomate");
		$js_msg_arr['valid_msg']=esc_html__("Your Purchase code is valid","wpautomate");
		$js_msg_arr['invalid_msg']=esc_html__("Your Purchase code is invalid","wpautomate");
		wp_localize_script( 'wpautomate-admin', 'adminsettings', array('ajaxurl' => admin_url( 'admin-ajax.php' ),'js_msgs'=>$js_msg_arr));

} //end of function
if(! class_exists('CMB2_Taxonomy'))
{
require_once get_template_directory() . '/inc/metabox/product-taxonomey-meta.php';
}

/**** THIS FUNCTION IS TO AVOID THE CONFLCIT WITH WOOCOMMERCE SELECT JS AND REDUX SELECT JS. $OPTNAME is the option name ***/
function wpautomate_admin_dequeue_stylesandscripts()
{
	global $opt_name;
	if(is_admin())
	{
		$p=get_current_screen();
		if($p)
		{
			if ($p->id=='appearance_page_'.$opt_name ) //need to change according to appearance_page_<opt_name>_options
			{
				wp_dequeue_style( 'woocommerce_admin_styles' );
			}
			else
			{
				wp_enqueue_style( 'woocommerce_admin_styles' );
			}
		}
	}
}//end of function
/***********  AUTHOR BOX FOR SINGLE POST PAGE ***/
function wpautomate_author_box()
{

	$allowed_tags_before_after=array('span' => array('class'=>array()),'i'=>array('class'=>array(),'aria-hidden'=>array(),'data-author'=>array()),'a'=>array('class'=>array(),'href'=>array()),'div'=>array('class'=>array(),'id'=>array()),'img'=>array('src'=>array(),'id'=>array(),'alt'=>array(),'class'=>array()));
	$str='<div class="author-box">';
	$str.='<div class="author-box-inner">';

	if(wpautomate_get_option('gn-avatar-checkbox'))
	{
		$avatar_size=wpautomate_get_option('gn-avatar-size')?:'50';
		$avatar_border=wpautomate_get_option('gn-avatar-border')?:'50';
		$str.='<div class="author-image">';
		$str.='<img class="author-avatar" src="'.get_avatar_url(get_the_author_meta( 'user_email' ),array('size'=>$avatar_size)).'" alt="'.get_the_author().'">';
		$str.='</div>';
	}
	if(wpautomate_get_option('gn-auhtor-name-checkbox'))
	{
		$str.='<div class="author-name">';
		$str.=sprintf(esc_html_x( '%s', 'post author', 'wpautomate' ),'<span class="author vcard"><a class="url fn n" href="' . esc_url( get_author_posts_url( get_the_author_meta( 'ID' ) ) ) . '">' . esc_html( ucwords(get_the_author() )) . '</a></span>');
		$str.='</div>';
	}
	if(wpautomate_get_option('gn-auhtor-desc-checkbox') && get_the_author_meta( 'description' )!='')
	{
		$str.='<div class="author-description">';
		$str.=wpautop(get_the_author_meta( 'description' ));
		$str.='</div>';
	}
	if(wpautomate_get_option('gn-post-count-checkbox'))
	{
		$str.='<span class="wpautomate-author-article">'.count_user_posts( get_the_author_meta( 'ID' ) );
		$str.= sprintf(__(' Articles','wpautomate'));
		$str.=' </span>';
	}
	if(wpautomate_get_option('gn-author-follower-checkbox'))
	{
		$author_id=get_the_author_meta( 'ID' );
		$user_lists= get_user_meta($author_id, "author_follower",true);
		$str.='<span class="wpautomate-author-article"> <i class="fa fa-thumbs-up author-follow" aria-hidden="true" data-author="'.get_the_author_meta( 'ID' ).'"></i><span class="author-follow-count">'.count($user_lists).'</span>';
		$str.=' </span>';
	}
	$str.='</div>';
	$str.='</div>';
	$author_box_content=wp_kses($str,$allowed_tags_before_after);

	return $author_box_content;

}//end of function

/* Dyanamic sidebar */
function wpautomate_dynamic_sidebars()
{
	$wpautomate_4col_sidebar=wpautomate_get_option('opt-footer-widget-4col');
	$wpautomate_3col_sidebar=wpautomate_get_option('opt-footer-widget-3col');
	$wpautomate_widget_area=wpautomate_get_option('opt-widget-area');

	if(!empty($wpautomate_4col_sidebar))
	{
		foreach($wpautomate_4col_sidebar as $widget_area)
		{
			$widget_area_id=strtolower(str_replace(' ','-',$widget_area));
			register_sidebar( array(
				'name'          => ucwords($widget_area).' Footer Widget',
				'id'            => 'sidebar_'.$widget_area_id,
				'description'   => '',
				'before_widget' => '<div class="col-xs-12 col-sm-6 col-md-3 column-3"><div id="%1$s" class="widget widget-footer  %2$s">',
				'after_widget'  => '</div></div>',
				'before_title'  => '<h4 class="widget-title">',
				'after_title'   => '</h4>',
			) );
		}
	}
	if(!empty($wpautomate_3col_sidebar))
	{
		foreach($wpautomate_3col_sidebar as $widget_area)
		{
			$widget_area_id=strtolower(str_replace(' ','-',$widget_area));
			register_sidebar( array(
				'name'          => ucwords($widget_area).' Footer Widget',
				'id'            => 'sidebar_'.$widget_area_id,
				'description'   => '',
				'before_widget' => '<div class="col-xs-12 col-sm-6 col-md-4 column-4"><div id="%1$s" class="widget widget-footer  %2$s">',
				'after_widget'  => '</div></div>',
				'before_title'  => '<h4 class="widget-title">',
				'after_title'   => '</h4>',
			) );
		}
	}
	if(!empty($wpautomate_widget_area))
	{
		foreach($wpautomate_widget_area as $widget_area)
		{
			$widget_area_id=strtolower(str_replace(' ','-',$widget_area));
			register_sidebar( array(
				'name'          => ucwords($widget_area).' Widget',
				'id'            => 'sidebar_'.$widget_area_id,
				'description'   => '',
				'before_widget' => '<div class="default-widget"><div id="%1$s" class="widget widget-footer  %2$s">',
				'after_widget'  => '</div></div>',
				'before_title'  => '<h4 class="widget-title">',
				'after_title'   => '</h4>',
			) );
		}
	}

}//end of function
add_action( 'widgets_init','wpautomate_dynamic_sidebars');

/**** LISTING SIDEBAR WIDGET : NEED TO CALL WHEREEVER REQUIRED : MOSTLY IN CMB METABOX FOR PAGE SETTINGS ***/
function wpautomate_get_sidebars()
{
	global $wp_registered_sidebars;
	$sidebar_arr=array();
	if ( empty( $wp_registered_sidebars ) )
	{
		return;
	}
	$sidebar_arr['no-sidebar']='Select Widget Area';
	foreach ( $wp_registered_sidebars as $sidebar )
	{
		$sidebar_arr[$sidebar['id']]=$sidebar['name'];
	}
	return $sidebar_arr;
}//end of function

function wpautomate_SocialMeta($url='')
{
	$str='';
	$flag=0;
	if(wpautomate_get_option('wpautomate-share-checkbox'))
	{
		if(wpautomate_get_option('instagram-share'))
		{
			$str.='<a href="javascript:void(0);" class="instagram-sharer" onClick="wpautomateShare(\'instagram\',\''.$url.'\')"><i class="fa fa-instagram"></i></a>';
			$flag=1;
		}
		if(wpautomate_get_option('fb-share'))
		{
			$str.='<a href="javascript:void(0);" class="facebook-sharer" onClick="wpautomateShare(\'fb\',\''.$url.'\')"><i class="fa fa-facebook"></i></a>';
			$flag=1;
		}
		if(wpautomate_get_option('pinterest-share'))
		{
			$str.='<a href="javascript:void(0);" class="pinterest-sharer" onClick="wpautomateShare(\'pinterest\',\''.$url.'\')"><i class="fa fa-pinterest"></i></a>';
			$flag=1;
		}
		if(wpautomate_get_option('twitter-share'))
		{
			$str.='<a href="javascript:void(0);" class="twitter-sharer" onClick="wpautomateShare(\'twitter\',\''.$url.'\')"><i class="fa fa-twitter"></i></a>';
			$flag=1;
		}
		if(wpautomate_get_option('gp-share'))
		{
			$str.='<a href="javascript:void(0);" class="google-sharer" onClick="wpautomateShare(\'gp\',\''.$url.'\')"><i class="fa fa-google-plus"></i></a>';
			$flag=1;
		}
		if(wpautomate_get_option('linkedin-share'))
		{
			$str.='<a href="javascript:void(0);" class="linkedin-sharer" onClick="wpautomateShare(\'linkedin\',\''.$url.'\')"><i class="fa fa-linkedin"></i></a>';
			$flag=1;
		}
		if($flag==1)
		{
			return $str;
		}
	}
}//end of function


/***************  POSTED META FUNCTIONS STARTED *********************/

function wpautomate_postedBy()
{
	global $post;
	$byline='';
	$allowed_tags_before_after=array('span' => array('class'=>array()),'i'=>array('class'=>array()),'a'=>array('class'=>array(),'href'=>array()));
	if(wpautomate_get_option('gn-author-checkbox')==1) {
		$byline = wp_kses(sprintf(esc_html_x( '%s', 'author', 'wpautomate' ),'<span class="blog-meta wpautomate-author"><i class="fa fa-user"></i><a class="url fn n" href="' . esc_url( get_author_posts_url( get_the_author_meta( 'ID' ) ) ) . '">' . esc_html( ucwords(get_the_author()) ) . '</a></span>'),$allowed_tags_before_after);
		printf(__('%s','wpautomate'),$byline);
	}
}

function wpautomate_postCategories()
{
	$categories_list = get_the_category_list( esc_html__( ', ', 'wpautomate' ) );
	$allowed_tags_before_after=array('span' => array('class'=>array()),'i'=>array('class'=>array()),'a'=>array('class'=>array(),'href'=>array(),'rel'=>array()));
	if(wpautomate_get_option('gn-cat-checkbox')==1)
	{
		if ( $categories_list )
		{
				printf(wp_kses(sprintf(__('<span class="blog-meta cat-links"> <i class="fa fa-folder-open"></i> %1$s </span>','wpautomate'), $categories_list ),$allowed_tags_before_after)); // WPCS: XSS OK.
			}
		}
	}

	function wpautomate_postTags()
	{
		if(wpautomate_get_option('gn-tags-checkbox')==1)
		{
			$tags_list = get_the_tag_list( '', esc_html__( ', ', 'wpautomate' ) );
			$allowed_tags_before_after=array('span' => array('class'=>array()),'i'=>array('class'=>array()),'a'=>array('class'=>array(),'href'=>array(),'rel'=>array()));
			if ( $tags_list )
			{
			printf(wp_kses(sprintf(__('<span class="blog-meta tags-links"> <i class="fa fa-tags"></i> %1$s </span>','wpautomate'), $tags_list ),$allowed_tags_before_after));  // WPCS: XSS OK.
		}
	}
} //end of function

function wpautomate_postComments()
{
	if(wpautomate_get_option('gn-comments-checkbox')==1)
	{
		$single_post_meta='';
		if(get_comments_number()>0)
		{
			$single_post_meta.='<div class="comment-number"><i class="fa fa-comments"></i>'.get_comments_number( 0, 1, '%' ).'</div>';
		}
	}

}//end of function

function wpautomate_postedOn()
{
	$posted_on='';
	if(wpautomate_get_option('gn-date-checkbox')==1)
	{
		$date_format=wpautomate_get_option('date-format-text');
		$allowed_tags_before_after=array('span' => array('class'=>array()),'i'=>array('class'=>array()),'a'=>array('class'=>array(),'href'=>array(),'rel'=>array()));
		$posted_on = wp_kses(sprintf('<i class="fa fa-calendar"></i>'.esc_html_x( ' %s', 'post date', 'wpautomate' ),esc_html( get_the_date($date_format))),$allowed_tags_before_after);

	}
	if($posted_on!='')
	{
		printf(__('<span class="posted-on">%s</span>','wpautomate'),$posted_on);
	}
}

/***************  POSTED META FUNCTIONS ENDED *********************/

/**********  TO SHOW THE LIKE OPTION WITH SINGLE POST ***/
function wpautomate_postLikeOutput($comments=true)
{
	$allowed_tags_before_after=array('i'=>array('class'=>array(),'data-src'=>array()),'div'=>array('class'=>array(),'data-toggle'=>array(),'data-palcement'=>array(),'title'=>array()),'span'=>array('class'=>array()));
	$like_class="wpautomate-not-logged";
	$user_ID = get_current_user_id();
	$user_lists= get_post_meta(get_the_ID(), "wpautomate_post_like",true);
	$total_like='';
	if(!empty($user_lists))
	{
		$total_like=count($user_lists);
	}
	$single_post_meta='';
	$notlog = 'data-toggle="tooltip" data-placement="left" title="'.esc_html__('Please Logged In to Like','wpautomate').'"';
	$single_post_meta.='<div class="comment-number">';
	if(!comments_open())
	{
		$single_post_meta.='<i class="fa fa-ban"></i>'.wpautomate_get_comments_popup_link( esc_html__(' 0 comments','wpautomate'), esc_html__(' 1 comment','wpautomate'), ' %'.esc_html__(' Comments','wpautomate') );
	}
	else
	{
		if(get_comments_number()>0)
		{
			$single_post_meta.='<i class="fa fa-comments"></i>'.get_comments_number( 0, 1, '%' );
		}
		else
		{
			$single_post_meta.='<i class="fa fa-comments"></i>'.esc_html__(' 0','wpautomate');
		}
	}
	$single_post_meta.='</div>';
	if(!$comments)
	{
		$single_post_meta='';
	}
	if(is_user_logged_in ())
	{
		$like_class="wpautomate-like-post";
		$notlog = '';
		if(!empty($user_lists))
		{
			if(in_array($user_ID,$user_lists))
			{
				$flag=1;
				$like_class.=" liked";
			}
		}

	}
	$single_post_meta.=wp_kses(sprintf(__('<div class="comment-like"><i class="fa fa-heart %s" data-src="%4$s" %s></i><span class="like_count">%s</span></div>','wpautomate'),esc_attr($like_class),$notlog,$total_like,get_the_ID()),$allowed_tags_before_after);
	return $single_post_meta;
} //end of function

/**
 *  Function Name   : postLike
 *  Description     : Single Post Like Function
 */
add_action('wp_ajax_nopriv_postLike', 'wpautomate_postLike' ); //witout logged in
add_action("wp_ajax_postLike","wpautomate_postLike");           //logged in
function wpautomate_postLike()
{
	$flag=0;
	$user_likes=array();
	$result=array();
	$post_id=$_POST["post_id"];
	$user_ID = get_current_user_id();
	$user_lists= get_post_meta($post_id, "wpautomate_post_like",true);

	if(!empty($user_lists))
	{
		if(in_array($user_ID,$user_lists))
		{
			$flag=1;
			$key = array_search($user_ID, $user_lists);
			unset($user_lists[$key]);
			update_post_meta($post_id, "wpautomate_post_like", $user_lists);
		}
	}
	else
	{
		$user_lists= array();
	}
	if($flag==0)
	{
		array_push($user_lists,$user_ID);
		update_post_meta($post_id, "wpautomate_post_like", $user_lists);
	}
	$result['flag']=$flag;
	$result['total']=count($user_lists);

	echo json_encode($result);
	die();
}//end of function

/******************  FOLLOWER CODE FOR AUTHOR *****************/
add_action('wp_ajax_nopriv_authorFollower', 'wpautomate_authorFollower' ); //witout logged in
add_action("wp_ajax_authorFollower","wpautomate_authorFollower");           //logged in
function wpautomate_authorFollower()
{
	$flag=0;
	$author_id=$_POST["author_id"];
	$user_ID = get_current_user_id();
	$user_lists= get_user_meta($author_id, "author_follower",true);

	if(!empty($user_lists))
	{
		if(in_array($user_ID,$user_lists))
		{
			$flag=1;
			$key = array_search($user_ID, $user_lists);
			unset($user_lists[$key]);
			update_user_meta($author_id, "author_follower", $user_lists);
		}
	}
	else
	{
		$user_lists= array();
	}
	if($flag==0)
	{
		array_push($user_lists,$user_ID);
		update_user_meta($author_id, "author_follower", $user_lists);
	}
	$result['flag']=$flag;
	$result['total']=count($user_lists);

	echo json_encode($result);
	die();
}//end of function

/**** SOCIAL ARRAY FOR SOCIAL SETTINGS *****/
function wpautomate_socialIconsArray()
{
	$social_arr=array('el el-facebook' => 'Facebook',
		'el el-googleplus' => 'Google+',
		'el el-twitter' => 'Twitter',
		'el el-dribbble'=>'Dribble',
		'el el-pinterest'=>'Pinterest',
		'el el-instagram'=>'Instagram',
		'el el-linkedin'=>'Linkedin',
		'el el-reddit'=>'Red IT',
		'el el-flickr'=>'Flickr',
		'el el-behance'=>'Behance',
		'el el-digg'=>'Digg',
		'el el-youtube'=>'Youtube',
		'el el-tumblr'=>'Tumblr',
		'el el-delicious'=>'Delicious',
		'el el-vimeo'=>'Vimeo'
	);
	return $social_arr;
}//end of function
/******  SCOIAL ICON CLASS *******/

/*** PHP :$icon=wpautomate_get_option('social-one-icon'); **/
/*** HTML : <i class="<?php echo wpautomate_socialIconConvertion($icon) ?>"></i> **/

function wpautomate_socialIconConvertion($icon,$theme_font_prefix='fa fa-')
{
	$replace_string="el";
	$icon=str_replace($replace_string,$theme_font_prefix,$icon); //for google plus in fontawesome need to change the logic
	return $icon;
}//end of function

/*************  FUNCTION TO GET REVOLUTION SLIDER  *******/

function wpautomate_revSlidersShortcodes($default=0)
{
	$slider_arr=array();
	if ( class_exists( 'RevSlider' ) )
	{

		$rev_slider = new RevSlider();
		$sliders = $rev_slider->getArrSliders();
		$option_val='';
		if($default==1)
		{
			$slider_arr['empire-no-slider']= 'Select Slider ';
		}
		foreach ( $sliders as $slider )
		{
			$option_val="[rev_slider alias='".$slider->getAlias()."']";
			$slider_arr[$option_val]=$slider->getAlias();
		}
	}
	return $slider_arr;
}//end of function

/***************  SLIDER SHORTCODE PARAMS FOR REDUX ***************/
function wpautomate_SliderSettingsRedux($id)
{
	$default_slider_array=array();
	if ( class_exists( 'RevSlider' ) )
	{
		$default_slider_array=array(
			'id'        => $id,
			'type'      => 'select',
			'title'    => esc_html__('Slider Shortcode', 'wpautomate'),
			'subtitle'  => esc_html__('Revolution Slider Shortcodes', 'wpautomate'),
			'class'    => ' font-icons',
			'placeholder'=>esc_html__('Select Slider Shortcode','wpautomate'),
			'options'   => wpautomate_revSlidersShortcodes(0),
		);
	}
	else
	{
		$default_slider_array=array(
			'id'       => $id,
			'type'     => 'text',
			'title'    => esc_html__('Slider Shortcode', 'wpautomate'),
		);
	}
	return $default_slider_array;
}//end of function

/************  LANDING PAGE FOR THEME *******/
add_action('admin_menu', 'wpautomate_welcome_page');
function wpautomate_welcome_page()
{
	add_theme_page('Wpautomate Welcome Page', 'Welcome Page', 'edit_theme_options', 'wpautomate-welcome-page', 'wpautomate_welcomeFunction');
	add_theme_page('Wpautomate Theme Plugins', 'Plugin Page', 'edit_theme_options', 'wpautomate-theme-plugin', 'wpautomate_pluginFunction');
	add_theme_page('Wpautomate Theme Courtesy', 'Plugin Page', 'edit_theme_options', 'wpautomate-theme-courtesy', 'wpautomate_courtesyFunction');
	add_theme_page('Wpautomate Auto Update', 'Update Page', 'edit_theme_options', 'wpautomate-theme-update', 'wpautomate_updateFunction');

	remove_submenu_page( 'themes.php', 'wpautomate-theme-plugin' );
	remove_submenu_page( 'themes.php', 'wpautomate-theme-courtesy' );
	remove_submenu_page( 'themes.php', 'wpautomate-theme-update' );
}//end of function
function wpautomate_welcomeFunction()
{
	require_once( get_template_directory() . '/template-parts/theme-landing/welcome-page.php');
}//end of function
function wpautomate_pluginFunction()
{
	require_once( get_template_directory() . '/template-parts/theme-landing/theme-plugin.php');
}//end of function
function wpautomate_courtesyFunction()
{
	require_once( get_template_directory() . '/template-parts/theme-landing/theme-courtesy.php');
}//end of function
function wpautomate_updateFunction()
{
	require_once( get_template_directory() . '/template-parts/theme-landing/theme-update.php');
}//end of function

/*******  SITE LOADER SCRIPT *****/
if ( ! function_exists( 'wpautomate_site_loader' ) )
{
	function wpautomate_site_loader()
	{
		$site_loader='';
		$loader_container_html='';
		$loader_html='';
		$custom_loader_css='';
		if(wpautomate_get_option('site-loader-type')==1)
		{
			$site_loader=wpautomate_get_option('site-loader-css');
			switch($site_loader)
			{
				default :
				case 1:
				$loader_html='<div class="sk-rotating-plane"></div>';
				break;
				case 2:
				$loader_html='<div class="sk-three-bounce">';
				$loader_html.='<div class="sk-child sk-bounce1"></div>';
				$loader_html.='<div class="sk-child sk-bounce2"></div>';
				$loader_html.='<div class="sk-child sk-bounce3"></div>';
				$loader_html.='</div>';
				break;

				case 3:
				$loader_html='<div class="sk-double-bounce"><div class="sk-child sk-double-bounce1"></div><div class="sk-child sk-double-bounce2"></div></div>';
				break;

				case 4:
				$loader_html='<div class="sk-wave"><div class="sk-rect sk-rect1"></div><div class="sk-rect sk-rect2"></div><div class="sk-rect sk-rect3"></div><div class="sk-rect sk-rect4"></div><div class="sk-rect sk-rect5"></div></div>';
				break;

				case 5:
				$loader_html='<div class="sk-wandering-cubes"><div class="sk-cube sk-cube1"></div><div class="sk-cube sk-cube2"></div></div>';
				break;

				case 6:
				$loader_html='<div class="sk-cube-grid">';
				$loader_html.='<div class="sk-cube sk-cube1"></div>';
				$loader_html.='<div class="sk-cube sk-cube2"></div>';
				$loader_html.='<div class="sk-cube sk-cube3"></div>';
				$loader_html.='<div class="sk-cube sk-cube4"></div>';
				$loader_html.='<div class="sk-cube sk-cube5"></div>';
				$loader_html.='<div class="sk-cube sk-cube6"></div>';
				$loader_html.='<div class="sk-cube sk-cube7"></div>';
				$loader_html.='<div class="sk-cube sk-cube8"></div>';
				$loader_html.='<div class="sk-cube sk-cube9"></div>';
				$loader_html.='</div>';
				break;
				case 7:
				$loader_html='<div class="sk-folding-cube">';
				$loader_html.='<div class="sk-cube1 sk-cube"></div>';
				$loader_html.='<div class="sk-cube2 sk-cube"></div>';
				$loader_html.='<div class="sk-cube4 sk-cube"></div>';
				$loader_html.='<div class="sk-cube3 sk-cube"></div>';
				$loader_html.='</div>';
				break;
				case 8:
				$loader_html='<div class="sk-spinner sk-spinner-pulse"></div>';
				break;
			}
		}
		if(wpautomate_get_option('site-loader-type')==2)
		{
			$loader_image=wpautomate_get_option('site-loader-image');
			$loader_image_url=$loader_image['url'];
			$loader_html='<img src="'.esc_url($loader_image_url).'" />';
		}
		if(wpautomate_get_option('site-loader-type')==3)
		{
			$loader_html=wpautomate_get_option('site-loader-custom-html');
		}

		$loader_container_html.='<div class="loader-wrapper">';
		$loader_container_html.='<div class="loader-backdrop"></div>';
		$loader_container_html.='<div class="loader-image">';
		$loader_container_html.=$loader_html;
		$loader_container_html.='</div>';
		$loader_container_html.='</div>';

		return $loader_container_html;
	}

}//end of function


/**
 *  Function Name   : wpautomate_get_favicon
 *  Description     : Setting the favicon
 */
function wpautomate_get_favicon()
{
	$favicon=wpautomate_get_option(array('opt-main-favicon','url'));
	if($favicon!='')
	{
		printf('<link rel="shortcut icon" href="%1$s" type="image/png" sizes="32x32">',esc_url($favicon));
		$apple_touch_icon=wpautomate_get_option(array('opt-main-appletuch-favicon','url'));
		if($apple_touch_icon!='')
		{
			printf('<link rel="apple-touch-icon" href="%1$s" type="image/png" sizes="180x180">',esc_url($apple_touch_icon));
		}
	}
	else
	{
		if (!function_exists( 'has_site_icon' ) || ! has_site_icon() )
		{
			$favicon=get_template_directory_uri().'/favicon.png';
			printf('<link rel="shortcut icon" href="%1$s" type="image/png" sizes="32x32">',esc_url($favicon));
		}
		else
		{
			if(function_exists('wp_site_icon'))
			{
				wp_site_icon();
			}
		}
	}

}//end of function

function wpautomate_add_search_menu($items,$args)
{
	$template_dir = get_template_directory_uri();
	if (!wp_style_is( 'slick-css', 'enqueued' ))
	{
		wp_enqueue_style( 'font-awesome', $template_dir . '/css/font-awesome.min.css', array() );
	}
	$cart_menu_class='';

	if(wpautomate_get_option('opt-searchoption-switch')==1 && 'main-menu'=== $args->menu_id)
	{

		$items.='<li class="search clearfix ">
		<a href="javascript:void(0);" class="search-link">
		<i class="wpautomate wpautomate-magnifying-glass"></i>
		</a>
		</li>';
	}

	return $items;
}
add_filter('wp_nav_menu_items','wpautomate_add_search_menu',11,2);

function excludePages($query) {


	if ($query->is_search) {
		$query->set('post_type', 'post');

	}
		return $query;

	}

	add_filter('pre_get_posts','excludePages');

/**** CALLED FOR CLACULATING THE COL MD CLASSES FOR POST ITEMS **/
function wpautomate_post_item_classes()
{
	$blog_style=wpautomate_get_option('opt-blog-page');
	$post_classes=array();
	$col_no=4;
	switch($blog_style)
	{
		default:
		case 1:
		case 7:
		$col_no=4;
		$post_classes['post_item_class']='four-column col-md-3';
		$post_classes['post_image_size']='wpautomate_blog_list_col_4';
		break;

		case 2:
		case 6:
		$col_no=3;
		$post_classes['post_item_class']='three-column col-md-4';
		$post_classes['post_image_size']='wpautomate_blog_list_col_3';
		break;

		case 3:
		case 5:
		$col_no=2;
		$post_classes['post_item_class']='two-column col-md-6';
		$post_classes['post_image_size']='wpautomate_blog_list_col_2';
		break;

		case 4:
		$col_no=1;
		$post_classes['post_item_class']='one-column col-md-12';
		$post_classes['post_image_size']='wpautomate_blog_list_col_1';
		break;

	}//end of sweitch

	global $post_loop;

	if ( empty( $post_loop['loop'] ))
	{
		$post_loop['loop'] = 0;
	}
	if(!is_sticky() || !in_array('sticky',get_post_class()))
	{
		$post_loop['loop']++;
		$post_classes['col_class']='col-no-'.$post_loop['loop'];
		if($post_loop['loop']==$col_no)
		{
			$post_loop['loop']=0;
		}
	}
	else
	{
		/*** MASONRY LAYOUT CHECKING *****/
		if($blog_style!=7 && $blog_style!=6 && $blog_style!=5)
		{
			$post_classes['post_item_class']='one-column col-md-12';
			$post_classes['col_class']='col-no-0';
		}
		else
		{
			$post_loop['loop']++;
			$post_classes['col_class']='col-no-'.$post_loop['loop'];
			if($post_loop['loop']==$col_no)
			{
				$post_loop['loop']=0;
			}
		}
	}
	return $post_classes;
}//end of function

function wpautomate_pagination()
{
	global $wp_query;
    $big = 999999999; // need an unlikely integer
    $allowed_tags_before_after=array('i'=>array('class'=>array()));
    $prev_text=wp_kses(sprintf(esc_html__('%s','wpautomate' ),wpautomate_get_option('prev-text')),$allowed_tags_before_after);
    $next_text=wp_kses(sprintf(esc_html__('%s','wpautomate' ),wpautomate_get_option('next-text')),$allowed_tags_before_after);

    echo paginate_links( array(
    	'base' => str_replace( $big, '%#%', esc_url( get_pagenum_link( $big ) ) ),
    	'format' => '?paged=%#%',
    	'type'=>'list',
    	'current' => max( 1, get_query_var('paged') ),
    	'total' => $wp_query->max_num_pages,
    	'prev_text'    => sprintf(__('%s','wpautomate'),$prev_text),
    	'next_text'    => sprintf(__('%s','wpautomate'),$next_text),
    ));
}//end of function
function wpautomate_pagination_class()
{
	$result=array();
	$flag=1;
	if(isset($_GET['pagi_example']))
	{
		if($_GET['pagi_example']>0 && $_GET['pagi_example']<6)
		{
			$flag=$_GET['pagi_example'];
		}
	}
	else
	{
		$flag=(wpautomate_get_option('opt-pagination-style')==''?'1':wpautomate_get_option('opt-pagination-style'));
	}
	$result['style']=$flag;
	$result['pagi_class']="pagination-style-".$flag;
	return $result;
}//end of function
function wpautomate_pagination_block()
{
	global $post;
	require_once (get_template_directory().'/template-parts/pagination-block.php');
}
add_action('wpautomate_pagination_block','wpautomate_pagination_block');
/***** CHANGE EXCERPT LENGTH FROM REDUX SETTINGS *****/
function wpautomate_excerpt_length( $length )
{
	if(wpautomate_get_option('blog-page-excerpt'))
	{
		$length=wpautomate_get_option('blog-page-excerpt');
	}
	return $length;
}
add_filter( 'excerpt_length', 'wpautomate_excerpt_length', 999 );
/****** CHANGE THE READ MORE TEXT *****/
function wpautomate_read_more_text($more)
{
	global $post;
	$read_more_text='';
	if(wpautomate_get_option('blog-page-read-more')==1)
	{
		$read_more_text=wpautomate_get_option('blog-page-read-more-text')==''?esc_html__('Read More..','wpautomate'):wpautomate_get_option('blog-page-read-more-text');
	}
	return '<a class="blog-read-more" href="'. get_permalink($post->ID) . '"> '.$read_more_text.'</a>';
}//end of function
add_filter('excerpt_more', 'wpautomate_read_more_text');

/********* FOR ALL ARCHIVE PAGE CONTAINER CLASS ****/
function wpautomate_archive_container_classes()
{
	$blog_style=wpautomate_get_option('opt-blog-page');
	$class='row';
	if($blog_style==5 || $blog_style==6 || $blog_style==7)
	{
		$class.=' wpautomate-post-list-masonry';
	}
	return $class;
}//end of function
/******* UNDER CONSTRUCTIONS REDIRECTION *****/
add_action( 'wp_head', 'wpautomate_under_construction' );
function wpautomate_under_construction()
{
	if(wpautomate_get_option('opt-undercon-status')==1)
	{
		$page_id=wpautomate_get_option('under-construction-page-id');
		if(!is_user_logged_in())
		{
			$page_id=wpautomate_get_option('under-construction-page-id');
			$url=get_permalink($page_id);
			if(get_permalink()!=get_permalink($page_id))
			{
				wp_redirect($url);
				exit;
			}
		}
		else
		{
			if(get_the_ID()==$page_id)
			{
				wp_redirect(site_url());
			}
		}
	}
}//end of function
/*******  PAGE LIST *****/
function wpautomate_page_list()
{
	$pages = get_pages();
	foreach ( $pages as $k=>$page )
	{
		$page_arr[$page->ID]= $page->post_title;
	}
	return $page_arr;
}//end of function

/**
* 	Function Name 	: wpautomate_get_comments_popup_link
*		Description 	: Will show the Comment Popup Section
*/
function wpautomate_get_comments_popup_link( $zero = false, $one = false, $more = false, $css_class = '', $none = false ) {
	global $wpcommentspopupfile, $wpcommentsjavascript;

	$id = get_the_ID();

	if ( false === $zero ) $zero = esc_html__( '0 Comment','wpautomate' );
	if ( false === $one ) $one = esc_html__( '1 Comment' ,'wpautomate');
	if ( false === $more ) $more = esc_html__( '% Comments','wpautomate' );
	if ( false === $none )
	{
		if(!comments_open())
		{
			$css_class='comment-off ';
		}
		$none = esc_html__( ' Comments Off ','wpautomate' );
	}

	$number = get_comments_number( $id );

	$str = '';

	if ( 0 == $number && !comments_open() && !pings_open() ) {
		$str = '<span' . ((!empty($css_class)) ? ' class="' . esc_attr( $css_class ) . '"' : '') . '>' . $none . '</span>';
		return $str;
	}

	if ( post_password_required() ) {
		$str = esc_html__('Enter your password to view comments.','wpautomate');
		return $str;
	}

	$str = '<a href="';
	if ( $wpcommentsjavascript ) {
		if ( empty( $wpcommentspopupfile ) )
			$home = home_url();
		else
			$home = get_option('siteurl');
		$str .= $home . '/' . $wpcommentspopupfile . '?comments_popup=' . $id;
		$str .= '" onclick="wpopen(this.href); return false"';
    } else { // if comments_popup_script() is not in the template, display simple comment link
    	if ( 0 == $number )
    		$str .= get_permalink() . '#respond';
    	else
    		$str .= get_comments_link();
    	$str .= '"';
    }

    if ( !empty( $css_class ) ) {
    	$str .= ' class="'.$css_class.'" ';
    }
    $title = the_title_attribute( array('echo' => 0 ) );

    $str .= apply_filters( 'comments_popup_link_attributes', '' );

    $str .= ' title="' . esc_attr( sprintf( __('Comment on %s','wpautomate'), $title ) ) . '">';
    $str .= wpautomate_get_comments_number_str( $zero, $one, $more );
    $str .= '</a>';

    return $str;
}//end of function
/**
* 	Function Name 	: wpautomate_get_comments_number_str
*	Description 	: Will show the number of comment for the respective post
*/
function wpautomate_get_comments_number_str( $zero = false, $one = false, $more = false, $deprecated = '' )
{
	if ( !empty( $deprecated ) )
		_deprecated_argument( __FUNCTION__, '1.3' );

	$number = get_comments_number();

	if ( $number > 1 )
		$output = str_replace('%', number_format_i18n($number), ( false === $more ) ? esc_html__('% Comments','wpautomate') : $more);
	elseif ( $number == 0 )
		$output = ( false === $zero ) ? esc_html__('No Comments','wpautomate') : $zero;
    else // must be one
    $output = ( false === $one ) ? esc_html__('1 Comment','wpautomate') : $one;

    return apply_filters('comments_number', $output, $number);
}//end of function
/********** SEARCH ON POST ONLY ****/
function wpautomate_SearchFilter($query)
{
	if(!is_admin())
	{
		if ($query->is_search)
		{
			$query->set('post_type', 'post');
			if(wpautomate_get_option('blog-page-no-posts')!=0)
			{
				$query->set('posts_per_page', wpautomate_get_option('blog-page-no-posts'));
			}

		}

		return $query;
	}
}
add_filter('pre_get_posts','wpautomate_SearchFilter');
/********** SET NO.of POSTS ****/
function wpautomate_NoofPosts($query)
{

	if(!is_admin())
	{

		if(wpautomate_get_option('blog-page-no-posts')!='' && wpautomate_get_option('blog-page-no-posts')>0)
		{

			if(is_archive()||is_home())
			{
				if ( class_exists( 'WooCommerce' ) )
				{
					if( is_woocommerce())
					{
						return;
					}
				}
				$query->set( 'posts_per_page', wpautomate_get_option('blog-page-no-posts') );
			}
		}
		return $query;
	}
}
add_filter('pre_get_posts','wpautomate_NoofPosts');

function wpautomate_searchResultCount()
{
	global $wp_query;
	return $wp_query->found_posts;
}
/*****  CMB2 URL For WINDOWS **/
function wpautomate_filter_cmb2_url()
{
	return get_template_directory_uri()."/inc/extensions/CMB2/";
}//end of function
/**
 * 	Function Name 	: wpautomate_custom_comments_template
 *	Description 	: Overriding the default design for Custom Template
 */
if ( ! function_exists( 'wpautomate_custom_comments_template' ) ) :
	function wpautomate_custom_comments_template($comment, $args, $depth)
	{
		$GLOBALS['comment'] = $comment; ?>
		<li <?php comment_class(); ?> id="post-comment-<?php comment_ID() ?>">


			<div id="comment-<?php comment_ID(); ?>" class="comment-body clearfix posted-comments level-1">

				<div class="user-img-holder">
					<?php echo get_avatar( $comment, $size='60' ); ?>
				</div>
				<div class="comment-details">
					<div class="comment-title">
						<h4><?php echo ucwords(get_comment_author()); ?></h4>
						<h6 class="date"><?php printf( __( '%1$s', 'wpautomate' ), get_comment_date() ); ?></h6>

					</div>

					<?php if ($comment->comment_approved == '0') : ?>
						<em class="moderation"><?php esc_html_e('Your comment is awaiting moderation.','wpautomate') ?></em>
					<?php endif; ?>

					<?php
					$allowed_comment_tags=array('cite' => array(),'b' => array(),'s' => array(),'strike' => array(),'strong'=>array(),'blockquote' => array('cite'=>array()),'q' => array('cite'=>array()),'code' => array(),'a'=>array('href'=>array(),'title'=>array()),'acronym'=>array('title'=>array()));
					echo wp_kses(get_comment_text(),$allowed_comment_tags);
					?>
					<div class="comment-content clearfix">
						<?php
						edit_comment_link( esc_html__( 'Edit', 'wpautomate' ), ' ' );
						$wpautomate_comment_reply_link = get_comment_reply_link( array_merge( $args, array('reply_text' => '<i class="fa fa-reply"></i>'.esc_attr__('Reply','wpautomate'),'depth' => $depth, 'max_depth' => $args['max_depth'])) );
						if ( $wpautomate_comment_reply_link )
						{
							$allowed_comment_tags=array('a'=>array('class'=>array(),'href'=>array(),'aria-label'=>array(),'onclick'=>array()),'div' => array('class'=>array()),'i'=>array('class'=>array()));
							$comment_text='<div class="reply-container">'.sprintf(__('%s','wpautomate'),$wpautomate_comment_reply_link).'</div>';
							echo wp_kses($comment_text,$allowed_comment_tags);
						}
						?>
					</div>

				</div>

			</div>

			<?php

}//end of function
endif;
function wpautomate_layout_settings()
{
	$site_container = 'container';
	if(empty(get_post_meta(get_the_ID(),'_wpautomate_page_container_layout',true)) || get_post_meta(get_the_ID(),'_wpautomate_page_container_layout',true)=='global')
	{
		$layout_settings=wpautomate_get_option('layout-settings');
	}
	else
	{
		$layout_settings=2;
		if(get_post_meta(get_the_ID(),'_wpautomate_page_container_layout',true)=='full_layout')
		{
			$layout_settings=1;
		}
	}
	if(is_cart() || is_checkout() || is_account_page()){
		$layout_settings=2;
	}
	switch($layout_settings)
	{
		case 1:
		$site_container = 'container-fluid';
		break;

		default:
		case 2:
		case 3:
		$site_container = 'container';
		break;
	}
	return $site_container;
}//end of function

/**
*   Function Name   : wpautomate_inline_styling
*   Description     : Will add internal CSS added through Redux at the header section on Load
*/
add_action('wp_enqueue_scripts','wpautomate_inline_styling');
function wpautomate_inline_styling()
{
	wp_enqueue_style('wpautomate-inline-style', get_template_directory_uri() . '/css/wpautomate-inline.css',['wpautomate-style','wpautomate-main']);
	/**** LOADER STARTS ***/
	$loader_bg_css='';
	$bg_color='';
	$box_style='';
	$conatiner_width='';
	$conatiner_width_css='';
	$page_bg_css='';
	$copyright_css='';
  	$pagination_css=''; //mainly hover
  	if(wpautomate_get_option('site-loader')==1)
  	{
  		$bg_color=wpautomate_get_option('site-loader-bgcolor');
  		$loader_bg_css.='.loader-backdrop { background:'.$bg_color.' !important; }';
  	}
  	if($loader_bg_css!='')
  	{
  		wp_add_inline_style( 'wpautomate-inline-style', $loader_bg_css );
  	}
  	if(wpautomate_get_option('site-loader-type')==3)
  	{
  		$custom_loader_css = wpautomate_get_option('site-loader-custom-css');
  		if ( false !== $custom_loader_css || '' !== $custom_loader_css )
  		{
  			wp_add_inline_style( 'wpautomate-inline-style', $custom_loader_css );
  		}
  	}
  	/**** LOADER ENDS ***/
  	/**** Scroll to TOP starts ****/
  	$backtotop_bg_css='';
  	if(wpautomate_get_option('footer-back-to-top')==1)
  	{
  		$backtotop_bg_color=wpautomate_get_option('backtotop-background');
  		if(!empty($backtotop_bg_color) && array_key_exists('rgba',$backtotop_bg_color))
  		{
  			$backtotop_bg_css=' background:'.$backtotop_bg_color['rgba'].' !important;';
  		}
  		$backtotop_fg_color=wpautomate_get_option('backtotop-font-color');
  		if(!empty($backtotop_fg_color))
  		{
  			$backtotop_bg_css.=' color:'.$backtotop_fg_color.' !important;';
  		}
  		$backtotop_shape=wpautomate_get_option('backtotop-shape');
  		if(!empty($backtotop_shape))
  		{
  			if($backtotop_shape==2)
  			{
  				$backtotop_bg_css.=' border-radius:0; !important;';
  			}
  			else
  			{
  				$backtotop_bg_css.=' border-radius:50%; !important;';
  			}
  		}
  		if(!empty($backtotop_bg_css))
  		{
  			$backtotop_bg_css='.scrollToTop {'.$backtotop_bg_css.'}';
  			wp_add_inline_style( 'wpautomate-inline-style', $backtotop_bg_css );
  		}
  	}
  	/**** Scroll to TOP ends ****/
  	/**** CONTAINER WIDTH STARTS ****/
  	if(empty(get_post_meta(get_the_ID(),'_wpautomate_page_container_layout',true)) || get_post_meta(get_the_ID(),'_wpautomate_page_container_layout',true)=='global')
  	{
  		if(wpautomate_get_option('layout-settings')==3)
  		{
  			$conatiner_width=wpautomate_get_option('box-layout-content-width');
  			$conatiner_width_css='@media (min-width: 1200px){ .container { width:'.$conatiner_width.'px; } }';
  			wp_add_inline_style( 'wpautomate-inline-style', $conatiner_width_css );
  		}

  		if(wpautomate_get_option('layout-settings')==2)
  		{
  			$container_width=wpautomate_get_option('default-layout-content-width');

  			if(is_page())
  			{
  				if(wpautomate_get_option('default-layout-content-width')!=get_post_meta(get_the_ID(),'_wpautomate_page_main_layout_width',true))
  				{
  					$container_width=get_post_meta(get_the_ID(),'_wpautomate_page_main_layout_width',true);
  				}
  			}

  			$conatiner_width_css='@media (min-width: 1200px){ .container { width:'.$container_width.'px; } }';
  			wp_add_inline_style( 'wpautomate-inline-style', $conatiner_width_css );
  		}
			if((wpautomate_get_option('layout-settings')==2 || wpautomate_get_option('layout-settings')==3 ) && !empty(get_post_meta(get_the_ID(),'_wpautomate_page_layout_bg_color',true))) //wpautomate-page-layout-bg-color
			{
				$page_bg=get_post_meta(get_the_ID(),'_wpautomate_page_layout_bg_color',true);
				$page_bg_css.='#page { background:'.$page_bg.' !important; }';
				wp_add_inline_style( 'wpautomate-inline-style', $page_bg_css );
			}
		}
		else
		{
			if(get_post_meta(get_the_ID(),'_wpautomate_page_container_layout',true)=='box_layout')
			{
				$conatiner_width=1170;
				if(!empty(get_post_meta(get_the_ID(),'_wpautomate_page_box_layout_width',true)))
				{
					$conatiner_width=get_post_meta(get_the_ID(),'_wpautomate_page_box_layout_width',true);
				}
				if(!empty(get_post_meta(get_the_ID(),'_wpautomate_page_box_layout_container_bg_color',true)))
				{
					$box_style.=' background-color:'.get_post_meta(get_the_ID(),'_wpautomate_page_box_layout_container_bg_color',true).' !important;';
				}
				if(get_post_meta(get_the_ID(),'_wpautomate_page_box_layout_container_box_shadow',true)=='on' && !empty(get_post_meta(get_the_ID(),'_wpautomate_page_box_layout_container_box_shadow_color',true)))
				{
					$shadow_color=get_post_meta(get_the_ID(),'_wpautomate_page_box_layout_container_box_shadow_color',true);
					$box_style.='-webkit-box-shadow: -1px 0px 38px 2px '.$shadow_color.';';
					$box_style.='-moz-box-shadow: -1px 0px 38px 2px '.$shadow_color.';';
					$box_style.='box-shadow: -1px 0px 38px 2px '.$shadow_color.';';
				}
				$box_style.='width:'.$conatiner_width.'px !important;';
				$conatiner_width=get_post_meta(get_the_ID(),'_wpautomate_page_box_layout_width',true);
				$conatiner_width_css='.container { '.$box_style.' }';
				if(get_post_meta(get_the_ID(),'_wpautomate_page_box_layout_bg',true)==1 && !empty(get_post_meta(get_the_ID(),'_wpautomate_page_box_layout_bg_color',true)))
				{
					$page_bg=get_post_meta(get_the_ID(),'_wpautomate_page_box_layout_bg_color',true);
					$page_bg_css.='#page { background:'.$page_bg.' !important; }';
				}
				if(get_post_meta(get_the_ID(),'_wpautomate_page_box_layout_bg',true)==2 && !empty(get_post_meta(get_the_ID(),'_wpautomate_page_box_layout_bg_pattern',true)))
				{
					$page_bg=get_post_meta(get_the_ID(),'_wpautomate_page_box_layout_bg_pattern',true);
					$page_bg_css.='#page { background:url("'.$page_bg.'") !important;';

					if(get_post_meta(get_the_ID(),'_wpautomate_page_box_layout_bg_pattern_attachment',true)=="on")
					{
						$page_bg_css.='background-attachment:fixed !important;';
					}
					$page_bg_css.='}';
				}

				wp_add_inline_style( 'wpautomate-inline-style', $conatiner_width_css.$page_bg_css );
			}
			else
			{
	  		if(!empty(get_post_meta(get_the_ID(),'_wpautomate_page_layout_bg_color',true))) //wpautomate-page-layout-bg-color
	  		{
	  			$page_bg=get_post_meta(get_the_ID(),'_wpautomate_page_layout_bg_color',true);
	  			$page_bg_css.='#page { background:'.$page_bg.' !important; }';
	  			wp_add_inline_style( 'wpautomate-inline-style', $page_bg_css );
	  		}
	  	}
	  }
	  /**** CONTAINER WIDTH ENDS ****/
	  /***** FOOTER STYLE STARTS ***/
	  $footer_css='';
	  if(is_page() || is_single())
	  {
	  	if(get_post_meta(get_the_ID(),'_wpautomate_page_footer_widget',true) != 'on')
	  	{
	  		if(get_post_meta(get_the_ID(),'_wpautomate_page_footer_option',true)==1 || get_post_meta(get_the_ID(),'_wpautomate_page_footer_option',true)== '' )
	  		{
	  			/********* CUSTOM/DEFAULT  FOOTER WIDGET SECTION STYLE *************/
	  			$footer_css='.custom-footer .site-footer,.default-footer .site-footer { background:'.get_post_meta(get_the_ID(),'_wpautomate_page_footer_widget_bg_color',true).'}';
	  			$footer_css.='.custom-footer .site-footer .customize-footer ul li, .default-footer .site-footer .default-footer-area ul li{ color:'.get_post_meta(get_the_ID(),'_wpautomate_page_footer_widget_fg_color',true).'}';
	  		}
	  	}
	  }
	  if ( false !== $footer_css || '' != $footer_css )
	  {
	  	wp_add_inline_style( 'wpautomate-inline-style', $footer_css );
	  }

	  /***** FOOTER STYLE ENDS ***/
	  /***** REDUX STYLE STARTS  ***/
	  $internal_css = wpautomate_get_option('opt-ace-editor-css');
	  if ( false === $internal_css || '' == $internal_css )
	  {
	  	return;
	  }
	  wp_add_inline_style( 'wpautomate-inline-style', $internal_css );
	  /***** REDUX STYLE ENDS  ***/
	  /***** COPYRIGHT SECTION STYLE STARTS *****/
	  if(is_page())
	  {
	  	$copy_bg_color='';
	  	$copy_fg_color='';
	  	if(get_post_meta(get_the_ID(),'_wpautomate_page_footer_copy',true)!='on')
	  	{
	  		if(get_post_meta(get_the_ID(),'_wpautomate_page_footer_copy_bg_color',true)!=='')
	  		{
	  			$copy_bg_color=get_post_meta(get_the_ID(),'_wpautomate_page_footer_copy_bg_color',true);
	  		}
	  		else
	  		{
	  			/*** THEME OPTION STYLE **/
	  			$copy_bg_color=wpautomate_get_option('footer-copyright-background');
	  			if(array_key_exists("rgba",$copy_bg_color))
	  			{
	  				$copy_bg_color=$copy_bg_color['rgba'];
	  			}
	  			else
	  			{
	  				$copy_bg_color=$copy_bg_color['color'];
	  			}
	  		}
	  		if(get_post_meta(get_the_ID(),'_wpautomate_page_footer_copy_text_color',true)!=='')
	  		{
	  			$copy_fg_color=get_post_meta(get_the_ID(),'_wpautomate_page_footer_copy_text_color',true);
	  		}
	  		else
	  		{
	  			/*** THEME OPTION STYLE **/
	  			$copy_fg_color=wpautomate_get_option('footer-copyright-font-color');
	  		}


	  		$copyright_css='.footer-copyright  { background-color:'.$copy_bg_color.'}';
	  		$copyright_css.='.footer-copyright , .footer-copyright .row a{ color:'.$copy_fg_color.'}';
	  	}
	  }
	  else
	  {
	  	if(wpautomate_get_option('copyright-section')==1)
	  	{
	  		$copy_bg_color=wpautomate_get_option('footer-copyright-background');
	  		if(array_key_exists("rgba",$copy_bg_color))
	  		{
	  			$copy_bg_color=$copy_bg_color['rgba'];
	  		}
	  		else
	  		{
	  			$copy_bg_color=$copy_bg_color['color'];
	  		}
	  		$copy_fg_color=wpautomate_get_option('footer-copyright-font-color');
	  		$copyright_css='.footer-copyright  { background-color:'.$copy_bg_color.'}';
	  		$copyright_css.='.footer-copyright , .footer-copyright .row a{ color:'.$copy_fg_color.'}';
	  	}
	  }
	  if($copyright_css!='')
	  {
	  	wp_add_inline_style( 'wpautomate-inline-style', $copyright_css );
	  }
	  $logo_image=get_post_meta(get_the_ID(),'_wpautomate_page_logo',true);
	  if(empty($logo_image))
	  {
	  	$text_logo_css='';
	  	if(wpautomate_get_option('logo-settings')==0)
	  	{
	  		$logo_style=wpautomate_get_option('logo-text-style');
	  		$text_logo_css='.theme-text-logo { font-family:'.$logo_style['font-family'].';font-weight:'.$logo_style['font-weight'].';font-style:'.$logo_style['font-style'].';font-size:'.$logo_style['font-size'].';color:'.$logo_style['color'].'}';
	  	}
	  	if($text_logo_css!='')
	  	{
	  		wp_add_inline_style( 'wpautomate-inline-style', $text_logo_css );
	  	}
	  }
	  /***** COPYRIGHT SECTION STYLE ENDS *****/
	  /*****  PAGINATION STYLE STARTS *******/
	  $pagination_css.='.pagination-block li a.page-numbers:hover,.wpautomate-ajax-loadmore:hover, .load-more-text:hover, .pagination-block.pagination-style-2 a:hover { color:'.wpautomate_get_option('pagination-hover-font-color').' !important;background-color:'.wpautomate_get_option('pagination-hover-bg-color').'!important; }';
	  if(wpautomate_get_option('opt-pagination-style')==1 || wpautomate_get_option('opt-pagination-style')=='')
	  {
	  	$pagination_css.='.pagination-style-1 li a.prev:hover,.pagination-style-1 li a.next:hover { background-color:transparent!important; }';
	  }
	  if(wpautomate_get_option('opt-pagination-style')==5)
	  {
	  	$border_radius=wpautomate_get_option('shapes-choices')==1?'50%':'';
	  	$pagination_css.='.pagination-style-5 .page-numbers li  a, .pagination-style-5 .page-numbers li span { border-radius:'.$border_radius.' !important;}';
	  }
	  $pagination_css.='.pagination-block li .current:hover { color:'.wpautomate_get_option('active-hover-font-color').'!important;background-color:'.wpautomate_get_option('active-hover-bg-color').'!important; }';
	  wp_add_inline_style( 'wpautomate-inline-style', $pagination_css );
	  /*****  PAGINATION STYLE ENDS *******/
	  /*****  AVATAR BORDER RADIUS : STARTS  ******/
	  $gravatar_css='';
	  if(wpautomate_get_option('gn-avatar-checkbox'))
	  {
	  	$avatar_border=wpautomate_get_option('gn-avatar-border')?:'50';
	  	$gravatar_css.=' .author-avatar { border-radius:'.$avatar_border.'%;}';
	  	wp_add_inline_style( 'wpautomate-inline-style', $gravatar_css );

	  }
	  /*****  AVATAR BORDER RADIUS : ENDS  ******/
	  /*****  HEADER CSS STARTS ***/
	  $header_css='';
	  if(!is_archive())
	  {
	  	if(get_post_meta(get_the_ID(),'_wpautomate_page_header_bg_color',true))
	  	{
	  		$header_css.='.site-header {background: '.get_post_meta(get_the_ID(),'_wpautomate_page_header_bg_color',true).';}';
	  	}
	  	if(get_post_meta(get_the_ID(),'_wpautomate_page_header_text_color',true))
	  	{
	  		$header_css.='.main-navigation li a{color: '.get_post_meta(get_the_ID(),'_wpautomate_page_header_text_color',true).';}';
	  	}
	  	if(get_post_meta(get_the_ID(),'_wpautomate_page_sticky_menu',true)==2)
	  	{
	  		if(get_post_meta(get_the_ID(),'_wpautomate_page_sticky_header_bg_color',true))
	  		{
	  			$header_css.='.site-header.fixed-menu{background:'.get_post_meta(get_the_ID(),'_wpautomate_page_sticky_header_bg_color',true).';}';
	  		}
	  		if(get_post_meta(get_the_ID(),'_wpautomate_page_sticky_header_text_color',true))
	  		{
	  			$header_css.='.site-header.fixed-menu .main-navigation li a{color:'.get_post_meta(get_the_ID(),'_wpautomate_page_sticky_header_text_color',true).';}';
	  		}
	  	}
	  }
	  else
	  {

	  }
	  wp_add_inline_style( 'wpautomate-inline-style', $header_css );

	  if(is_404())
	  {
	  	$banner_css='';
	  	$banner_404=wpautomate_get_option('banner-404-image');

	  	if($banner_404['url']!='')
	  	{
	  		$banner_css.='.error404 .site-content{ background-image: url("'.esc_url($banner_404['url']).'") !important; width:100%; background-size:cover !important;background-repeat:no-repeat;background-position:center  !important; height:100vh; }';
	  	}
	  	else
	  	{
	  		$banner_img=get_template_directory_uri().'/images/404.jpg';
	  		$banner_css.='.error404 .site-content{ background-image: url("'.esc_url($banner_img).'") !important; width:100%; background-size:cover !important;background-repeat:no-repeat;background-position:center  !important; height:100vh; }';

	  	}

	  	wp_add_inline_style( 'wpautomate-inline-style', $banner_css );

	  }


	  /*****  HEADER CSS ENDS ***/

}//end of fucntion
/**
*   Function Name   : wpautomate_inline_scripting
*   Description     : Will add internal Scripting added through Redux at the header section on Load
*/
add_action('wp_enqueue_scripts','wpautomate_inline_scripting');
function wpautomate_inline_scripting()
{
	wp_enqueue_script( 'wpautomate-inline-script', get_template_directory_uri().'/js/wpautomate-inline.js', array(), '1.6.2', true );
	/***** REDUX SCRIPT STARTS  ***/
	$integrate_script = wpautomate_get_option('js_editor');
	if ( false === $integrate_script || '' == $integrate_script )
	{
		return;
	}
	wp_add_inline_script( 'wpautomate-inline-script', esc_js($integrate_script) );
	/***** REDUX STYLE ENDS  ***/
}//end of function
function wpautomate_body_classes( $classes )
{
	if(wpautomate_get_option('site-loader')==1)
	{
		$classes[] = 'wpautomate-loading';
	}
	$container_parent='';
	$layout_settings=wpautomate_get_option('layout-settings');
	switch($layout_settings)
	{
		case 1:
		$container_parent = 'full-width';
		break;

		default:
		case 2:
		$container_parent = 'default-width';
		break;
		case 3:
		$container_parent = 'box-width';
		break;
	}
	$classes[] = $container_parent;
	/*** ADD BODY CLASS FOR FOOTER OPTIONS STARTS ***/
	$footer_body_class='';
	if(is_page())
	{
		if(get_post_meta(get_the_ID(),'_wpautomate_page_footer_widget',true) != 'on')
		{
			if(get_post_meta(get_the_ID(),'_wpautomate_page_footer_option',true)==1 || get_post_meta(get_the_ID(),'_wpautomate_page_footer_option',true)== '' )
			{
				/********* CUSTOM FOOTER WIDGET SECTION *************/
				if(get_post_meta(get_the_ID(),'_wpautomate_page_footer_widget_area',true)=='no-sidebar')
				{
					$footer_body_class='default-footer';
				}
				else
				{
					$footer_body_class="custom-footer";
				}
			}
			else
			{
				/********* PREDEFINED FOOTER WIDGET SECTION *************/
				$footer_body_class="predefine-footer";
			}
		}
	}
	else
	{
		if(wpautomate_get_option('footer-widget-options')==1)
		{
			if(wpautomate_get_option('opt-footer-widgets')=='')
			{
				$footer_body_class="default-footer";
			}
			else
			{
				$footer_body_class="custom-footer";
			}
		}
		else
		{
			$footer_post_id=wpautomate_get_option('footer-widget-options-vc');
			if($footer_post_id == NULL){$footer_post_id = 1;}
			/********* PREDEFINED FOOTER WIDGET SECTION *************/
			if($footer_post_id!='')
			{
				$footer_body_class="predefine-footer";
			}
		}
	}
	$classes[] = $footer_body_class;
	/*** ADD BODY CLASS FOR FOOTER OPTIONS ENDS ***/
	$woo_body_class='';
	if(wpautomate_get_option('opt-text-woo-body-class')!='')
	{
		$woo_body_class=wpautomate_get_option('opt-text-woo-body-class');
		$classes[] = $woo_body_class;
	}
	if(get_post_meta(get_the_ID(), '_wpautomate_page_class',true))
	{
		$classes[]=get_post_meta(get_the_ID(), '_wpautomate_page_class',true);
	}

	return $classes;
}
add_filter( 'body_class', 'wpautomate_body_classes' );

function wpautomate_custom_breadcrumbs()
{
	$classes = get_body_class();
	if(is_404())
	{
		return;
	}
	if (in_array('woocommerce-page',$classes))
	{
		if(wpautomate_get_option('opt-woo-breadcrumb')==0 )
		{
			return;
		}
	}
	else
	{
		if(wpautomate_get_option('opt-breadcrumb')==0 || get_post_meta(get_the_ID(),'_wpautomate_page_hide_breadcrumb',true)=="on" || get_post_meta(get_the_ID(),'_wpautomate_post_hide_breadcrumb',true)=="on")
		{
			return;
		}
	}
  $showOnHome = 0; // 1 - show breadcrumbs on the homepage, 0 - don't show
  $delimiter = '/'; // delimiter between crumbs
  $home = 'Home'; // text for the 'Home' link
  $showCurrent = 1; // 1 - show current post/page title in breadcrumbs, 0 - don't show
  $before = '<span class="current">'; // tag before the current crumb
  $after = '</span>'; // tag after the current crumb

  $allowed_tags_before_after=array('span' => array('class'=>array()),'a'=>array('class'=>array(),'id'=>array(),'href'=>array(),'title'=>array()),'div'=>array('id'=>array(),'class'=>array()));

  $classes = get_body_class();
  global $post;
  $homeLink =  home_url();

  if (is_front_page() || in_array('woocommerce',$classes))
  {
  	if ($showOnHome == 1)
  	{
  		echo wp_kses('<div id="crumbs" class="col-xs-12 crumb-links">',$allowed_tags_before_after);
  		echo wp_kses('<a href="' . esc_attr($homeLink) . '" class="links">',$allowed_tags_before_after);
  		printf(__('%s ','wpautomate'),$home);
  		echo wp_kses('</a>' ,$allowed_tags_before_after);
  		echo wp_kses('</div>',$allowed_tags_before_after);
  	}

  }
  else
  {

  	echo wp_kses('<div id="crumbs" class="col-xs-12 crumb-links">',$allowed_tags_before_after);
  	echo wp_kses('<a href="' . esc_attr($homeLink) . '" class="links">',$allowed_tags_before_after);
  	printf(__('%s ','wpautomate'),$home);
  	echo wp_kses('</a>' ,$allowed_tags_before_after);
  	printf(__('%s ','wpautomate'),$delimiter);

  	if(is_home())
  	{
  		esc_html_e('Blog Listing ','wpautomate');
  	}
  	if ( is_category() )
  	{
  		$thisCat = get_category(get_query_var('cat'), false);
  		if ($thisCat->parent != 0)
  		{
  			echo get_category_parents($thisCat->parent, TRUE, ' ' . $delimiter . ' ');
  		}
  		echo wp_kses($before,$allowed_tags_before_after);
  		esc_html_e('Archive by category "','wpautomate');
  		echo single_cat_title('', false) . '"';
  		echo wp_kses($after,$allowed_tags_before_after);

  	}
  	elseif ( is_search() )
  	{
  		echo wp_kses($before,$allowed_tags_before_after);
  		esc_html_e('Search results for "','wpautomate');
  		echo get_search_query() . '"';
  		echo wp_kses($after,$allowed_tags_before_after);

  	}
  	elseif ( is_day() )
  	{
  		echo wp_kses('<a href="' . get_year_link(get_the_time('Y')) . '">',$allowed_tags_before_after);
  		echo get_the_time('Y');
  		echo wp_kses('</a>' ,$allowed_tags_before_after);
  		printf(__('%s ','wpautomate'),$delimiter);
  		echo wp_kses('<a href="' . get_month_link(get_the_time('Y'),get_the_time('m')) . '">',$allowed_tags_before_after);
  		echo get_the_time('F');
  		echo wp_kses('</a>' ,$allowed_tags_before_after);
  		printf(__('%s ','wpautomate'),$delimiter);
  		echo wp_kses($before,$allowed_tags_before_after) . get_the_time('d') . wp_kses($after,$allowed_tags_before_after);

  	}
  	elseif ( is_month() )
  	{
  		echo wp_kses('<a href="' . get_year_link(get_the_time('Y')) . '">',$allowed_tags_before_after);
  		echo get_the_time('Y');
  		echo wp_kses('</a>' ,$allowed_tags_before_after);
  		printf(__('%s ','wpautomate'),$delimiter);
  		echo wp_kses($before,$allowed_tags_before_after);
  		echo get_the_time('F');
  		echo wp_kses($after,$allowed_tags_before_after);

  	}
  	elseif ( is_year() )
  	{
  		echo wp_kses($before,$allowed_tags_before_after);
  		echo get_the_time('Y');
  		echo wp_kses($after,$allowed_tags_before_after);

  	}
  	elseif ( is_single() && !is_attachment() )
  	{
  		if ( get_post_type() != 'post' )
  		{
  			$post_type_var = get_post_type_object(get_post_type());
  			$slug = $post_type_var->rewrite;
  			echo wp_kses('<a href="' . esc_attr($homeLink) . '/' . esc_attr($slug['slug']) . '/">',$allowed_tags_before_after);
  			printf(__('%s','wpautomate'),$post_type_var->labels->singular_name);
  			echo wp_kses('</a>' ,$allowed_tags_before_after);
  			if ($showCurrent == 1)
  			{
  				printf(__(' %s ','wpautomate'),$delimiter);
  				echo wp_kses($before,$allowed_tags_before_after);
  				echo get_the_title();
  				echo wp_kses($after,$allowed_tags_before_after);
  			}
  		}
  		else
  		{
  			$cat = get_the_category(); $cat = $cat[0];
  			$cats = get_category_parents($cat, TRUE, ' ' . $delimiter . ' ');
  			if ($showCurrent == 0) $cats = preg_replace("#^(.+)\s$delimiter\s$#", "$1", $cats);
  			echo wp_kses($cats,$allowed_tags_before_after);
  			if ($showCurrent == 1)
  			{
  				echo wp_kses($before,$allowed_tags_before_after);
  				echo get_the_title();
  				echo wp_kses($after,$allowed_tags_before_after);
  			}
  		}

  	}
  	elseif ( !is_single() && !is_page() && get_post_type() != 'post' && !is_404() )
  	{
  		$post_type = get_post_type_object(get_post_type());
  		echo wp_kses($before,$allowed_tags_before_after);
  		printf(__('%s ','wpautomate'),$post_type->labels->singular_name);
  		echo wp_kses($after,$allowed_tags_before_after);
  	}
  	elseif ( is_attachment() )
  	{
  		$parent = get_post($post->post_parent);
  		$cat = get_the_category($parent->ID); $cat = $cat[0];
  		echo get_category_parents($cat, TRUE, ' ' . $delimiter . ' ');
  		echo wp_kses('<a href="' . get_permalink($parent) . '">',$allowed_tags_before_after);
  		printf(__('%s ','wpautomate'),$parent->post_title);
  		echo wp_kses('</a>',$allowed_tags_before_after);
  		if ($showCurrent == 1)
  		{
  			printf(__(' %s ','wpautomate'),$delimiter);
  			echo wp_kses($before,$allowed_tags_before_after);
  			echo get_the_title();
  			echo wp_kses($after,$allowed_tags_before_after);
  		}
  	}
  	elseif ( is_page() && !$post->post_parent )
  	{
  		if ($showCurrent == 1)
  		{
  			echo wp_kses($before,$allowed_tags_before_after);
  			echo get_the_title();
  			echo wp_kses($after,$allowed_tags_before_after);
  		}
  	}
  	elseif ( is_page() && $post->post_parent )
  	{
  		$parent_id  = $post->post_parent;
  		$breadcrumbs = array();
  		while ($parent_id)
  		{
  			$page = get_page($parent_id);
  			$breadcrumbs[] = '<a href="' . get_permalink($page->ID) . '">' . get_the_title($page->ID) . '</a>';
  			$parent_id  = $page->post_parent;
  		}
  		$breadcrumbs = array_reverse($breadcrumbs);
  		for ($i = 0; $i < count($breadcrumbs); $i++)
  		{
  			echo wp_kses($breadcrumbs[$i],$allowed_tags_before_after);
  			if ($i != count($breadcrumbs)-1)
  			{
  				printf(__(' %s ','wpautomate'),$delimiter);
  			}
  		}
  		if ($showCurrent == 1)
  		{
  			printf(__(' %s ','wpautomate'),$delimiter);
  			echo wp_kses($before,$allowed_tags_before_after);
  			echo get_the_title();
  			echo wp_kses($after,$allowed_tags_before_after);
  		}
  	}
  	elseif ( is_tag() )
  	{
  		echo wp_kses($before,$allowed_tags_before_after);
  		esc_html_e('Posts tagged "','wpautomate');
  		echo single_tag_title('', false) . '"';
  		echo wp_kses($after,$allowed_tags_before_after);
  	}
  	elseif ( is_author() )
  	{
  		global $author;
  		$userdata = get_userdata($author);
  		echo wp_kses($before,$allowed_tags_before_after);
  		esc_html_e('Articles posted by ','wpautomate');
  		printf(__('%s ','wpautomate'),$userdata->display_name);
  		echo wp_kses($after,$allowed_tags_before_after);
  	}
  	elseif ( is_404() )
  	{
  		echo wp_kses($before,$allowed_tags_before_after);
  		esc_html_e('Error 404','wpautomate');
  		echo wp_kses($after,$allowed_tags_before_after);
  	}
  	if ( get_query_var('paged') )
  	{
  		if ( is_category() || is_day() || is_month() || is_year() || is_search() || is_tag() || is_author() )
  		{
  			esc_html_e(' (','wpautomate');
  		}
  		esc_html_e('Page ','wpautomate');
  		echo get_query_var('paged');
  		if ( is_category() || is_day() || is_month() || is_year() || is_search() || is_tag() || is_author() )
  		{
  			esc_html_e(')','wpautomate');
  		}
  	}
  	echo wp_kses('</div>',$allowed_tags_before_after);
  }
} // end wpautomate_custom_breadcrumbs
if (!function_exists('wpautomate_menu_fallback'))
{
	function wpautomate_menu_fallback()
	{
		$allowed_tags_before_after=array('div'=>array('id'=>array(),'class'=>array()),'ul'=>array('class'=>array(),'id'=>array()));

		$args = array('depth' => 5,'title_li' => '','sort_column' => 'menu_order'	);
		echo wp_kses('<div class="wpautomate-menu-container">',$allowed_tags_before_after);
		echo wp_kses('<ul id="main-menu" class="main-navigation ">',$allowed_tags_before_after);
		wp_list_pages($args);
		echo wp_kses('</ul>',$allowed_tags_before_after);
		echo wp_kses('</div>',$allowed_tags_before_after);
	}

}
//Furnction To get all menus
function wpautomate_menus()
{
	$menu_arr=NULL;
	$menus=get_terms( 'nav_menu', array( 'hide_empty' => true ) );
	$menu_arr['wpautomate-nomenu']='Default';
	foreach ( $menus as $menu ){
		$menu_arr[$menu->slug]=$menu->name;
	}
	return $menu_arr;
}//end of function

/******* WORK AFTER APPROVAL FROM THEMEFOREST ******/
add_action('wp_ajax_nopriv_verify_purchase_code', 'wpautomate_verify_purchase_code' ); //witout logged in
add_action("wp_ajax_verify_purchase_code","wpautomate_verify_purchase_code");
function wpautomate_verify_purchase_code() //ajax purchase code
{
	$wpautomate_validate=new Wpautomate_Validate_Purchase();
	$purchase_code=$_POST['purchase_code'];
	$flag=$wpautomate_validate->wpautomate_get_validated($purchase_code);
	printf('%s',$flag);
	die();
}//end of function
/***************** ADD INLINE STYLES FOR VC HEADER & FOOTER **********/
add_action('wp_enqueue_scripts','wpautomate_custom_vc_header_footer_css');
function wpautomate_custom_vc_header_footer_css()
{
	if(is_page() || is_single())
	{
		$id = get_the_ID();
		if(is_singular('product') && class_exists('WooCommerce')){
			$id = get_post_meta( get_the_ID(), '_product_layout', true );
		}


		if(get_post_meta($id,'_wpautomate_page_footer_option',true)==2 || get_post_meta($id,'_wpautomate_page_header_option',true)==2)
		{

			$footer_post_id=get_post_meta($id,'_wpautomate_page_footers',true);

			$header_post_id=get_post_meta($id,'_wpautomate_page_headers',true);

	  	}//
	  	else
	  	{
	  		if(wpautomate_get_option('footer-widget-options')==0)
	  		{
				  $footer_post_id=wpautomate_get_option('footer-widget-options-vc');
	  		}
	  		$header_post_id=wpautomate_get_option('header-layout-options-vc');
	  	}
	  	if($header_post_id )
	  	{
	  		$shortcodes_custom_css = get_post_meta( $header_post_id, '_wpb_shortcodes_custom_css', true );
	  		if (!empty( $shortcodes_custom_css ) )
	  		{
	  			wp_enqueue_style('wpautomate-vc-inline-style', get_template_directory_uri() . '/css/wpautomate-vc-inline.css');
	  			wp_add_inline_style('wpautomate-inline-style', $shortcodes_custom_css );
		      }//
	  	}//
	  	if($footer_post_id )
	  	{
	  		$shortcodes_custom_css = get_post_meta( $footer_post_id, '_wpb_shortcodes_custom_css', true );
	  		if (!empty( $shortcodes_custom_css ) )
	  		{
	  			wp_enqueue_style('wpautomate-vc-inline-style', get_template_directory_uri() . '/css/wpautomate-vc-inline.css');
	  			wp_add_inline_style('wpautomate-inline-style', $shortcodes_custom_css );
		      }//
	  	}//
	  }
	  else
	  {

	  	if(wpautomate_get_option('footer-widget-options')==0)
	  	{
	  		$footer_post_id=wpautomate_get_option('footer-widget-options-vc');
	  		if($footer_post_id )
	  		{
	  			$shortcodes_custom_css = get_post_meta( $footer_post_id, '_wpb_shortcodes_custom_css', true );
	  			if (!empty( $shortcodes_custom_css ) )
	  			{
	  				wp_enqueue_style('wpautomate-vc-inline-style', get_template_directory_uri() . '/css/wpautomate-vc-inline.css');
	  				wp_add_inline_style('wpautomate-inline-style', $shortcodes_custom_css );
			      }//
		  	}//
		  }
		  if(wpautomate_get_option('header-layout-options')==0)
		  {
		  	$header_post_id=wpautomate_get_option('header-layout-options-vc');
		  	if($header_post_id )
		  	{
		  		$shortcodes_custom_css = get_post_meta( $header_post_id, '_wpb_shortcodes_custom_css', true );
		  		if (!empty( $shortcodes_custom_css ) )
		  		{
		  			wp_add_inline_style('wpautomate-inline-style', $shortcodes_custom_css );
			    }//
		   	}//
		   }

		}
}//end of function
function wpautomate_vc_reduxFooter($id,$type='ze_chf_footers')
{
	$default_footer_array=array();
	if ( ! function_exists( 'is_plugin_active' ) )
	{
		require_once trailingslashit(ABSPATH).'/wp-admin/includes/plugin.php';
	}
	if(is_plugin_active('Ze_Custom_Header_Footer/ze_custom_header_footer.php'))
	{
		$zcf=new Ze_Custom_Header_Footer;
		$default_footer_array=array(
			'id'        => $id,
			'type'      => 'select',
			'title'    =>  esc_html__('VC Footer Layouts', 'wpautomate'),
			'class'    => ' font-icons',
			'placeholder'=>esc_html__('Select Slider Shortcode','wpautomate'),
			'options'   => $zcf->ze_chf_get_posts_cmb_dropdown($type),
		);
	}
	else
	{
		$default_footer_array=array(
			'id'       => $id,
			'type'     => 'label',
			'title'    => esc_html__('No VC Footer Found', 'wpautomate'),
		);
	}
	return $default_footer_array;
}//end of function



function wpautomate_is_no_header_footer()
{
	return is_page_template("page_templates/page-no-header-no-footer.php")==1?true:false;
}//end of function
/****** TO CHECK STICKY HEADER IN PAGE AND GLOBAL SETTINGS ***/
function wpautomate_menu_class()
{


$id = get_the_ID();
if(is_singular('product')){
	$id  = get_post_meta($id,'_product_layout',true);
}

$menu_sticky_class='';
$var_name="_wpautomate_page_sticky_menu";
if(get_post_meta($id,'_wpautomate_page_header_option',true)==2)
	{
		$var_name="_wpautomate_page_sticky_menu_predefined";
	}
if(get_post_meta($id,$var_name,true)=='' || get_post_meta(get_the_ID(),$var_name,true)==3)
	{
	if(wpautomate_get_option('opt-sticky-header')==1)
		{
			$menu_sticky_class.='sticky-menu';
		}
	}
if(get_post_meta($id,$var_name,true)==2)
{
	$menu_sticky_class.='sticky-menu';
}

//add header layout class
if(is_singular()){
	if(get_post_meta($id,'_wpautomate_page_header_option',true)==2){
	$menu_sticky_class .=' predefine-header-layout';

	}else{
	if(is_singular('product') || is_cart() || is_checkout())
	{
	$menu_sticky_class .=' predefine-header-layout';

	}
	else{
	$menu_sticky_class .=' white-header-layout';

	}
}
}else{

	if(is_tax( 'ze_questions_category' ) || is_shop())
	{
		$menu_sticky_class .=' predefine-header-layout';

	}
	else
	{
		if(wpautomate_get_option('header-layout-options')==0){
		$menu_sticky_class .=' predefine-header-layout';
	}else{
		$menu_sticky_class .=' white-header-layout';
	}
	}

}

//add overlapped header class
if(get_post_meta($id,'_wpautomate_page_overlap_header',true)){
$menu_sticky_class .=' overlapped-header';
}

return $menu_sticky_class;
}//end of function
function wpautomate_logo()
{

	$allowed_tags_in_logo=array('img'=>array('src'=>array(),'class'=>array(),'alt'=>array()),'a'=>array('href'=>array(),'id'=>array()),'h1'=>array('class'=>array()));
	$logo_url=get_template_directory_uri().'/logo.png';
	if(!is_archive())
	{
		$logo_image=get_post_meta(get_the_ID(),'_wpautomate_page_logo',true);
	}
	$logo_html='<a href="'.site_url('/').'">';
	if(empty($logo_image))
	{
		if(wpautomate_get_option('logo-settings')==1)
		{
			$logo_image=wpautomate_get_option('opt-main-logo');
			if(!empty($logo_image['url']))
			{
				$logo_url=$logo_image['url'];
			}
			$logo_html.='<img src="'.esc_url($logo_url).'" alt="'.get_bloginfo('name').'">';
		}
		else
		{
			$logo_html.='<h1 class="theme-text-logo">'.get_bloginfo('name').'</h1>';
		}
	}
	else
	{
		$logo_url=$logo_image;
		$logo_html.='<img src="'.esc_url($logo_url).'" alt="'.get_bloginfo('name').'">';
	}
	$logo_html.='</a>';
	echo wp_kses(sprintf(__('%s','wpautomate'),$logo_html),$allowed_tags_in_logo);
}//end of function

function wpautomate_available_languages()
{
	$languages=array();
	require_once( ABSPATH . 'wp-admin/includes/translation-install.php' );
	$translations = wp_get_available_translations();
	$languages['blank']='Select Language';
	foreach(glob(get_template_directory()."/languages/*.po") as $element)
	{
		$file_info=pathinfo($element);
		if($file_info['filename']!="en_EN")
		{
			$languages[$file_info['filename']] = $translations[$file_info['filename']]['native_name'];
		}
	}
	return $languages;
}//end of function
function wpautomate_languages_dropdown($id)
{
	$default_slider_array=array(
		'id'        => $id,
		'type'      => 'select',
		'title'    => esc_html__('Available Languages', 'wpautomate'),
		'subtitle'  => esc_html__('select languages available with the theme, can be change from settings', 'wpautomate'),
		'class'    => ' font-icons',
		'placeholder'=>esc_html__('Select Language','wpautomate'),
		'options'   => wpautomate_available_languages(),
	);
	return $default_slider_array;
}//end of function

/******** Updating Redux Site Lang Key on update of language Setting **/
add_action('update_option_WPLANG', function( $old_value, $value ) {
	/**** REDUX INSTANCE CREATED **/
	$lang=new Redux();
		$lang->setOption('theme_options','site-lang',get_option('WPLANG')); // setting

	}, 10, 2);
/******** Updating option while setting redux option ***/
add_action('redux/options/theme_options/settings/change','wpautomate_site_lang_save',10,2);
function wpautomate_site_lang_save()
{
	update_option('WPLANG',wpautomate_get_option('site-lang')=='blank'?'':wpautomate_get_option('site-lang'));
}//end of function

function wpautomate_post_col_class_ajax()
{
	$blog_style=wpautomate_get_option('opt-blog-page');
	$col_no=4;
	switch($blog_style)
	{
		default:
		case 1:
		case 7:
		$col_no=4;
		break;

		case 2:
		case 6:
		$col_no=3;
		break;

		case 3:
		case 5:
		$col_no=2;
		break;

		case 4:
		$col_no=1;
		break;

	}//end of sweitch
	return $col_no;
}//end of function
add_action('wp_ajax_nopriv_ajaxLoadPosts', 'wpautomate_ajaxLoadPosts' );
add_action("wp_ajax_ajaxLoadPosts","wpautomate_ajaxLoadPosts");
function wpautomate_ajaxLoadPosts()
{
	$offset=$_POST['offset'];
	$post_per_page=$_POST['post_per_page'];

	$args['post_type']='post';
	$args['post_status']='publish';
	$args['posts_per_page']=$posts_per_page;
	$args['offset']=$offset;

	$ajax_posts = new WP_Query($args);
	$result=array();
	$output='';
	require_once (get_template_directory().'/template-parts/ajax-load.php');
	echo json_encode($result);
	die();
}//end of function

/***** REMOVE FRAMEBORDER ATTRIBUTES FROM IFRAME : YOUTUBE VIDEOS ONLY  ****/

function wpautomate_iframe_frameborder_removed($html,$url,$args)
{
	$html=str_replace('frameborder="0"','',$html);
	$html=str_replace('frameborder="no"','',$html);
	return $html;
}
add_filter('oembed_result','wpautomate_iframe_frameborder_removed',10,3);


function wpautomate_SocialIcon($echo=true)
{
	$social_one_icon='';
	$social_two_icon='';
	$social_three_icon='';
	$social_four_icon='';
	$social_four_link='';
	$social_five_icon =	'';
	$social_five_link =	'';
	$social_six_icon =	'';
	$social_six_url =	'';
	$theme_font_prefix="wpautomate";

	$class='';
	if(wpautomate_get_option('social-media-one-checkbox')==1)
	{
		$social_one_icon = (( $social_one = wpautomate_get_option('social-one-icon') ) && '' != $social_one ) ? $social_one : false;
		$social_one_url = (( $social_one_link = wpautomate_get_option('social-one-url') ) && '' != $social_one_link ) ? $social_one_link : false;
	}
	if(wpautomate_get_option('social-media-two-checkbox')==1)
	{
		$social_two_icon = (( $social_two = wpautomate_get_option('social-two-icon') ) && '' != $social_two ) ? $social_two : false;
		$social_two_url = (( $social_two_link = wpautomate_get_option('social-two-url') ) && '' != $social_two_link ) ? $social_two_link : false;
	}
	if(wpautomate_get_option('social-media-three-checkbox')==1)
	{
		$social_three_icon = (( $social_three = wpautomate_get_option('social-three-icon') ) && '' != $social_three ) ? $social_three : false;
		$social_three_url = (( $social_three_link = wpautomate_get_option('social-three-url') ) && '' != $social_three_link ) ? $social_three_link : false;
	}
	if(wpautomate_get_option('social-media-four-checkbox')==1)
	{
		$social_four_icon = (( $social_four = wpautomate_get_option('social-four-icon') ) && '' != $social_four ) ? $social_four : false;
		$social_four_url = (( $social_four_link = wpautomate_get_option('social-four-url') ) && '' != $social_four_link ) ? $social_four_link : false;
	}
	if(wpautomate_get_option('social-media-five-checkbox')==1)
	{
		$social_five_icon = (( $social_five = wpautomate_get_option('social-five-icon') ) && '' != $social_five ) ? $social_five : false;
		$social_five_url = (( $social_five_link = wpautomate_get_option('social-five-url') ) && '' != $social_five_link ) ? $social_five_link : false;
	}
	if(wpautomate_get_option('social-media-six-checkbox')==1)
	{
		$social_six_icon = (( $social_six = wpautomate_get_option('social-six-icon') ) && '' != $social_six ) ? $social_six : false;
		$social_six_url = (( $social_six_link = wpautomate_get_option('social-six-url') ) && '' != $social_six_link ) ? $social_six_link : false;
	}

	$allowed_tags_before_after=array('ul' => array('class'=>array(),'id'=>array()),'i'=>array('class'=>array()),'li' => array('class'=>array()),'a'=>array('class'=>array(),'id'=>array(),'href'=>array(),'title'=>array(),'target'=>array()),'strong'=>array());

	$str='<ul class="social-btns clearfix">';

	if($social_one_icon)
	{
		$class=substr($social_one_icon,3);
		$icon=wpautomate_socialIconConvertion($class,$theme_font_prefix);
		$str.='<li><a class="'.$class.'" target="_blank" href="'.esc_url($social_one_url).'"><i class="'.esc_attr($icon).'"></i></a></li>';
	}
	if($social_two_icon)
	{
		$class=substr($social_two_icon,3);
		$icon=wpautomate_socialIconConvertion($class,$theme_font_prefix);
		$str.='<li><a class="'.$class.'" target="_blank" href="'.esc_url($social_two_url).'"><i class="'.esc_attr($icon).'"></i></a></li>';
	}
	if($social_three_icon)
	{
		$class=substr($social_three_icon,3);
		$icon=wpautomate_socialIconConvertion($class,$theme_font_prefix);
		$str.='<li><a class="'.$class.'" target="_blank" href="'.esc_url($social_three_url).'"><i class="'.esc_attr($icon).'"></i></a></li>';
	}
	if($social_four_icon)
	{

		$class=substr($social_four_icon,3);
		$icon=wpautomate_socialIconConvertion($class,$theme_font_prefix);
		$str.='<li><a class="'.$class.'" target="_blank" href="'.esc_url($social_four_url).'"><i class="'.esc_attr($icon).'"></i></a></li>';
	}

	if($social_five_icon)
	{
		$class=substr($social_five_icon,3);
		$icon=wpautomate_socialIconConvertion($class,$theme_font_prefix);
		$str.='<li><a class="'.$class.'" target="_blank" href="'.esc_url($social_five_url).'"><i class="'.esc_attr($icon).'"></i></a></li>';
	}
	if($social_six_icon)
	{
		$class=substr($social_six_icon,3);
		$icon=wpautomate_socialIconConvertion($class,$theme_font_prefix);
		$str.='<li><a class="'.$class.'" target="_blank" href="'.esc_url($social_six_url).'"><i class="'.esc_attr($icon).'"></i></a></li>';
	}

	$str.='</ul>';
	if($echo==true)
	{
		echo wp_kses(sprintf(__('%s','wpautomate'), $str),$allowed_tags_before_after);
	}
	else
	{
		return $str;
	}

}//end of function


add_action('wp_loaded', 'wpautomate_output_buffer_start');
function wpautomate_output_buffer_start() {
	ob_start("wpautomate_output_callback");
}

add_action('shutdown', 'wpautomate_output_buffer_end');
function wpautomate_output_buffer_end() {
	if (ob_get_level()>1){
		ob_end_flush();
	}
}

function wpautomate_output_callback($buffer) {
	return preg_replace( "%[ ]type=[\'\"]text\/(javascript|css)[\'\"]%", '', $buffer );
}
// add_filter('use_block_editor_for_post', '__return_false', 10);

// // disable for post types
// add_filter('use_block_editor_for_post_type', '__return_false', 10);

function cc_mime_types($mimes) {
	$mimes['svg'] = 'image/svg+xml';
	return $mimes;
}
add_filter('upload_mimes', 'cc_mime_types');


add_action( 'cmb2_admin_init', 'cmb2_sample_metaboxes' );
/**
 * Define the metabox and field configurations.
 */
function cmb2_sample_metaboxes() {

    /**
     * Initiate the metabox
     */
    $cmb = new_cmb2_box( array(
    	'id'            => 'url_metabox',
    	'title'         => __( 'URL Metabox', 'cmb2' ),
        'object_types'  => array( 'post','page', ), // Post type
        'context'       => 'normal',
        'priority'      => 'high',
        'show_names'    => true, // Show field names on the left
        // 'cmb_styles' => false, // false to disable the CMB stylesheet
        // 'closed'     => true, // Keep the metabox closed by default
    ) );

	// Regular text field
	$cmb->add_field( array(
    	'name'       => __( 'Use this post as Banner', 'cmb2' ),
    	'desc'       => __( 'field description (optional)', 'cmb2' ),
    	'id'         => 'slider_confirm',
    	'type'       => 'checkbox',
        'show_on_cb' => 'cmb2_hide_if_no_cats', // function should return a bool value
    ) );
    $cmb->add_field( array(
		'name'    => 'Banner Title Color',
		'id'      => 'banner_title_color',
		'type'    => 'colorpicker',
		'default' => '#ffffff',
	) );
	$cmb->add_field( array(
		'name'    => 'Banner Meta Color',
		'id'      => 'banner_meta_color',
		'type'    => 'colorpicker',
		'default' => '#ffffff',
	) );
    $cmb->add_field( array(
    	'name'       => __( 'Slider Image', 'cmb2' ),
    	'desc'       => __( 'field description (optional)', 'cmb2' ),
    	'id'         => 'single_banner',
    	'type'       => 'file',
        'show_on_cb' => 'cmb2_hide_if_no_cats', // function should return a bool value
        // 'sanitization_cb' => 'my_custom_sanitization', // custom sanitization callback parameter
        // 'escape_cb'       => 'my_custom_escaping',  // custom escaping callback parameter
        // 'on_front'        => false, // Optionally designate a field to wp-admin only
        // 'repeatable'      => true,
	) );
	$cmb->add_field( array(
		'name'    => esc_html__('Post Content Image','wpautomate'),
		'id'      =>  'post-content-image',
		'type'    => 'file',
	) );

	$cmb->add_field( array(
		'name'    => 'Post Bottom Content',
		'id'      => 'banner-bottom-content',
		'type'    => 'textarea_code',
	) );
}

//allow html tag in description area

foreach (array('pre_term_description', 'pre_link_description', 'pre_link_notes', 'pre_user_description') as $filter) {
	remove_filter($filter, 'wp_filter_kses');
}

	// Disables Kses only for textarea admin displays
foreach (array('term_description', 'link_description', 'link_notes', 'user_description') as $filter) {
	remove_filter($filter, 'wp_kses_data');
}



//add_action('product_cat_add_form_fields', 'wh_taxonomy_add_new_meta_field', 10, 1);
// add_action('product_cat_edit_form_fields', 'wh_taxonomy_edit_meta_field', 10, 1);
//Product Cat Create page
function wh_taxonomy_add_new_meta_field() {
	?>

	<div class="form-field">
		<label for="wh_meta_desc"><?php _e('Meta Description', 'wh'); ?></label>
		<textarea name="wh_meta_desc" id="wh_meta_desc"></textarea>

		<p class="description"><?php _e('Enter a meta description, <= 160 character', 'wh'); ?></p>
	</div>
	<?php
}
//Product Cat Edit page
function wh_taxonomy_edit_meta_field($term) {
    //getting term ID
	$term_id = $term->term_id;
    // retrieve the existing value(s) for this meta field.
	$wh_meta_desc = get_term_meta($term_id, 'wh_meta_desc', true);

	?>

	<tr class="form-field">
		<th scope="row" valign="top"><label for="wh_meta_desc"><?php _e('Meta Description', 'wh'); ?></label></th>
		<td>
			<textarea name="wh_meta_desc" id="wh_meta_desc"><?php echo esc_attr($wh_meta_desc) ? esc_attr($wh_meta_desc) : ''; ?></textarea>
			<p class="description"><?php _e('Enter a meta description', 'wh'); ?></p>
		</td>
	</tr>
	<?php
}

//add_action('edited_product_cat', 'wh_save_taxonomy_custom_meta', 10, 2);
//add_action('create_product_cat', 'wh_save_taxonomy_custom_meta', 10, 2);
function wh_save_taxonomy_custom_meta($term_id) {
	$wh_meta_desc = filter_input(INPUT_POST, 'wh_meta_desc');
	update_term_meta($term_id, 'wh_meta_desc', $wh_meta_desc);
}


/* add meta to woo pages */
//add_action( 'woocommerce_product_options_general_product_data', 'custom_discont_inpercent' );
function custom_discont_inpercent(){

	echo '<div class="options_group">';

	woocommerce_wp_text_input( array(
		'id'      => 'discount_percent',
		'value'   => get_post_meta( get_the_ID(), 'discount_percent', true ),
		'label'   => 'Discount',
		'desc_tip' => true,
		'description' => 'Percentage od discount',
	) );

	echo '</div>';

}


//add_action( 'woocommerce_process_product_meta', 'custom_discont_save', 10, 2 );
function custom_discont_save( $id, $post ){

	//if( !empty( $_POST['discount_percent'] ) ) {
	update_post_meta( $id, 'discount_percent', $_POST['discount_percent'] );
	//} else {
	//	delete_post_meta( $id, 'discount_percent' );
	//}

}

//  add_filter( 'woocommerce_get_price_html', 'change_displayed_sale_price_html', 10, 2 );
// function change_displayed_sale_price_html( $price, $product ) {
//     // Only on sale products on frontend and excluding min/max price on variable products
//         // Get product prices
// 		global $saving_price;
//         $regular_price = $product->get_regular_price(); // Regular price
//         $discount_price = get_post_meta( get_the_id(), 'discount_percent',true);;

//         // "Saving price" calculation and formatting
//         $discount_price = ($discount_price / 100) * $regular_price;
//         $saving_price = wc_price( $regular_price - $discount_price );
//         return $saving_price;
//         // Append to the formated html price
//         $price .= sprintf( __('<p class="sale-price">Price: %s</p><p class="you-save"> You Save: %s</p>', 'woocommerce' ),$saving_price, $discount_price );
// 		add_action( 'woocommerce_before_calculate_totals', 'add_custom_price', 20, 1);

//     return $price;
// }

// function add_custom_price( $cart ) {
//     // Loop through cart items
// 		global $saving_price;
//     foreach ( $cart->get_cart() as $item ) {
//         $item['data']->set_price( $saving_price);
//         print_r($item);
//         die();
//     }
// }
//add_action( 'woocommerce_before_shop_loop', 'best_selling_products_catpgae' );

function best_selling_products_catpgae($best_selling){
	if(is_product_category()){
		$category = get_queried_object();
		$category_name = $category->name;
		$args = array(
			'post_type' => 'product',
			'meta_key' => 'total_sales',
			'orderby' => 'meta_value_num',
			'posts_per_page' => 3,
			'product_cat'=> $category->name
			);?>
			<div class="col-md-12 top-selling-produce-cat">
				<div class="top-selling-title"> <img src="<?php echo get_home_url('/').'/wp-content/uploads/2019/10/medal.png';?>" > Top Selling <?php echo $category_name; ?> </div>
				<?php $loop = new WP_Query( $args );
				while ( $loop->have_posts() ) : $loop->the_post();
					global $product; ?>
					<div class="col-xs-12 col-sm-4 clearfix text-center">
						<a href="<?php the_permalink(); ?>" id="id-<?php the_id(); ?>" title="<?php the_title(); ?> "> </a>
						<?php echo do_shortcode("[ti_wishlists_addtowishlist loop=yes]");

						if (has_post_thumbnail( $loop->post->ID ))
							echo get_the_post_thumbnail($loop->post->ID, 'shop_catalog');
						else echo '<img src="'.woocommerce_placeholder_img_src().'" alt="product placeholder Image" width="65px" height="115px" />'; ?>

						<a href="<?php echo get_the_permalink();?> "><h3 class="woocommerce-loop-product__title"><?php the_title(); ?></h3> </a>
						<?php echo"<div class='top-desc-wrapper'><div class='tax-product-content'> 1 pack </div> <div class='tax-product-price'> {$product->get_price_html()} </div></div>";
						woocommerce_template_loop_add_to_cart(); ?>
					</a>
				</div>
			<?php endwhile; ?>
		</div>
		<?php wp_reset_query();
	}
}

// add_action( 'woocommerce_after_shop_loop_item_title', 'wishlist_category_product' );

function wishlist_category_product(){
	echo do_shortcode("[ti_wishlists_addtowishlist loop=yes]");
}

//remove_action( 'woocommerce_archive_description', 'woocommerce_taxonomy_archive_description', 10 );
//remove_action( 'woocommerce_before_shop_loop', 'woocommerce_result_count', 20 );
//add_action( 'woocommerce_before_shop_loop', 'addcat_title', 10 );
function  addcat_title(){
	$category = get_queried_object();
	if(is_shop()){
	echo "<div class='top-selling-title cat-title'>All Products</div>";
	}else{
	echo "<div class='top-selling-title cat-title'>".$category->name."</div>";
	}
}


function woocommerce_after_shop_loop_item_title_short_description() {
	global $product;
	if ( ! $product->get_short_description() ) return;
	?>
	<div itemprop=”description”>
		<?php echo apply_filters( 'woocommerce_short_description', $product->get_short_description() ) ?>
	</div>
	<?php
}
//add_action('woocommerce_after_shop_loop_item_title','woocommerce_after_shop_loop_item_title_short_description', 5);

// remove_action('woocommerce_single_product_summary', 'woocommerce_template_single_price' );
// function custom_remove_all_quantity_fields( $return, $product ) {return true;}
//add_filter( 'woocommerce_is_sold_individually','custom_remove_all_quantity_fields', 10,2);
//remove_action( 'woocommerce_single_product_summary', 'woocommerce_template_single_meta', 40 );
//add_action( 'woocommerce_before_add_to_cart_button', 'woocommerce_template_single_meta', 20 );

function translate_woocommerce($translation, $text, $domain) {
	if ($domain == 'woocommerce') {
		switch ($text) {
			case 'SKU':
			$translation = 'Product Code :';
			break;
			case 'SKU:':
			$translation = 'Product Code :';
			break;
		}
	}
	return $translation;
}

//add_filter('gettext', 'translate_woocommerce', 10, 3);



	//add_shortcode( 'wc_login_form_custom_woocomnmerce', 'custom_woocomnmerce_login_form' );

	function custom_woocomnmerce_login_form() {
		if ( is_admin() ) return;
		if ( is_user_logged_in() ) return;
		ob_start();
		woocommerce_login_form();
		return ob_get_clean();
	}
	//add_filter( 'woocommerce_before_single_product_summary', 'wsm_prepend_shop_link', 11, 2 );
	//add_filter( 'woocommerce_before_single_product_summary', 'wsm_prepend_shop_link', 11, 2 );
	function wsm_prepend_shop_link() {
	if ( is_singular( 'product' ) || is_tax( 'product_cat' ) || is_tax( 'product_tag' ) ) {
	return woocommerce_breadcrumb();
	}
	}
 //add_filter( 'woocommerce_show_page_title', 'bbloomer_hide_shop_page_title' );
function bbloomer_hide_shop_page_title( $title ) {
   if ( is_shop() ) $title = false;
   return $title;
}
//add_filter( 'woocommerce_product_subcategories_args', 'custom_woocommerce_product_subcategories_args' );
function custom_woocommerce_product_subcategories_args( $args ) {
  $args['exclude'] = get_option( 'default_product_cat' );
  return $args;
}

//add_action( 'woocommerce_check_cart_items', 'required_min_cart_subtotal_amount' );
function required_min_cart_subtotal_amount() {
    if( is_cart() || is_checkout() ) {
         $total = WC()->cart->subtotal;
        if( $total < "175"  ) {
            wc_add_notice( '<strong>' . sprintf( __("A minimum total purchase amount of %s is required to checkout."), '175' ) . '<strong>', 'error' );
        }
    }
}


function my_update_comment_fields( $fields ) {

	$commenter = wp_get_current_commenter();
	$req       = get_option( 'require_name_email' );
	$label     = $req ? '*' : ' ' . __( '(optional)', 'text-domain' );
	$aria_req  = $req ? "aria-required='true'" : '';

	$fields['author'] =
		'<p class="comment-form-author">
			<label for="author">' . __( "Name", "text-domain" ) . $label . '</label>
			<input id="author" name="author" type="text" placeholder="' . esc_attr__( "Your Name", "text-domain" ) . '" value="' . esc_attr( $commenter['comment_author'] ) .
		'" size="30" ' . $aria_req . ' />
		</p>';

	$fields['email'] =
		'<p class="comment-form-email">
			<label for="email">' . __( "Email", "text-domain" ) . $label . '</label>
			<input id="email" name="email" type="email" placeholder="' . esc_attr__( "Email Address", "text-domain" ) . '" value="' . esc_attr( $commenter['comment_author_email'] ) .
		'" size="30" ' . $aria_req . ' />
		</p>';

	$fields['url'] =
		'<p class="comment-form-url">
			<label for="url">' . __( "Website", "text-domain" ) . '</label>
			<input id="url" name="url" type="url"  placeholder="' . esc_attr__( "http://google.com", "text-domain" ) . '" value="' . esc_attr( $commenter['comment_author_url'] ) .
		'" size="30" />
			</p>';

	return $fields;
}
add_filter( 'comment_form_default_fields', 'my_update_comment_fields' );
function my_update_comment_field( $comment_field ) {

	$comment_field =
	  '<p class="comment-form-comment">
			  <label for="comment">' . __( "Comment", "text-domain" ) . '</label>
			  <textarea required id="comment" name="comment" placeholder="' . esc_attr__( "Comment", "text-domain" ) . '" cols="45" rows="8" aria-required="true"></textarea>
		  </p>';

	return $comment_field;
  }
  add_filter( 'comment_form_field_comment', 'my_update_comment_field' );

  add_filter('comment_form_default_fields', 'unset_url_field');
function unset_url_field($fields){
    if(isset($fields['url']))
       unset($fields['url']);
       return $fields;
}

function wt_get_category_count($input = '') {
	global $wpdb;
	if($input == '')
	{
		$category = get_the_category();
		return $category[0]->category_count;
	}
	elseif(is_numeric($input))
	{
		$SQL = "SELECT $wpdb->term_taxonomy.count FROM $wpdb->terms, $wpdb->term_taxonomy WHERE $wpdb->terms.term_id=$wpdb->term_taxonomy.term_id AND $wpdb->term_taxonomy.term_id=$input";
		return $wpdb->get_var($SQL);
	}
	else
	{
		$SQL = "SELECT $wpdb->term_taxonomy.count FROM $wpdb->terms, $wpdb->term_taxonomy WHERE $wpdb->terms.term_id=$wpdb->term_taxonomy.term_id AND $wpdb->terms.slug='$input'";
		return $wpdb->get_var($SQL);
	}
}

function wpb_move_comment_field_to_bottom( $fields ) {
$comment_field = $fields['comment'];
unset( $fields['comment'] );
$fields['comment'] = $comment_field;
return $fields;
}

add_filter( 'comment_form_fields', 'wpb_move_comment_field_to_bottom' );

add_filter( 'comment_form_default_fields', 'tu_comment_form_hide_cookies_consent' );
function tu_comment_form_hide_cookies_consent( $fields ) {
	unset( $fields['cookies'] );
	return $fields;
}
	function wpsites_change_comment_form_submit_label($arg) {
		$arg['label_submit'] = 'Submit Comment';
		return $arg;
	}
add_filter('comment_form_defaults', 'wpsites_change_comment_form_submit_label');

	function isa_comment_reform ($arg) {
		$arg['title_reply'] = __('Leave a Comment:');
		return $arg;
	}

add_filter('comment_form_defaults','isa_comment_reform');

	function change_up($fields) {
		$fields['comment_notes_before'] = '';
		return $fields;
	}

add_filter('comment_form_defaults','change_up');

function add_file_types_to_uploads($file_types){
	$new_filetypes = array();
	$new_filetypes['svg'] = 'image/svg+xml';
	$new_filetypes['json'] = 'application/json';
	$file_types = array_merge($file_types, $new_filetypes );
	return $file_types;
	}
add_filter('upload_mimes', 'add_file_types_to_uploads',10,1);

// Remove woocommerce tab
add_filter( 'woocommerce_product_tabs', 'wpautomate_woo_remove_product_tabs', 98 );
function wpautomate_woo_remove_product_tabs( $tabs ) {
    unset( $tabs['description'] );          // Remove the description tab
    unset( $tabs['reviews'] );          // Remove the reviews tab
    unset( $tabs['additional_information'] );   // Remove the additional information tab
    return $tabs;
}


/**************************************************/
/*------------------Accordion----------------------*/
/**************************************************/

function wpautomate_accordiong_shortcode($atts, $content = null ) {

   return '<div class="accordion-pet-wrapper row">' . do_shortcode($content) . '</div>';
}

add_shortcode( 'wpautomate-accordion', 'wpautomate_accordiong_shortcode' );

function wpautomate_accordiong_image($atts ) {
	extract( shortcode_atts( array(
      'imageurl'=>'',
      'image_link_id'=> ''
  ), $atts ) );
   return '<img id="'.$image_link_id.'" class="acc-img" src="'.$imageurl.'" />';
}
add_shortcode( 'wpautomate-accordion-image', 'wpautomate_accordiong_image' );

function wpautomate_image_containers($atts, $content = null ) {
   return '<div class="image-wrapper col col-12 col-md-6">' . do_shortcode($content) . '</div>';
}
add_shortcode( 'wpautomate-image-holders', 'wpautomate_image_containers' );


function wpautomate_text_containers($atts, $content = null ) {
   return '<div class="accordion-lists col col-12 col-md-6"><div id="accordion">' . do_shortcode($content) . '</div></div>';
}
add_shortcode( 'wpautomate-text-holder', 'wpautomate_text_containers' );



function wpautomate_accordion_section_shortcode( $atts, $content = null  ) {

  extract( shortcode_atts( array(
      'title' => 'Title',
      'content_id'=>'',
      'image_link_id'=> '',
      'icon'=>'tailtag-svg-icon-app-io'
  ), $atts ) );


   // return '<h2 class="wpautomate-accordion-header"><i class="fa fa-'.$icon.'"></i>'. $title .'</h2>
   // <div class="wpautomate-accordion-content">
   // 	<div class="image-wrap-accordion"><img src="'.$imagurl.'" alt="'.get_the_title(get_the_ID()).'"></div>
   // 	<div class="accordion-text-wrap">' . do_shortcode($content) . '</div>
   // </div>';

   	return'<div class="card">
			<div id="'.$image_link_id.'" class="card-header">
			<h5 class="mb-0">
			<button class="btn btn-link collapsed" data-toggle="collapse" data-target="#'.$content_id.'">
			<svg class="tailtag-svg-icon"><use xlink:href="#'.$icon.'" /></svg>'.$title.'
			</button>
			</h5>
			</div>
			<div id="'.$content_id.'" class="collapse" aria-labelledby="headingOne" data-parent="#accordion">
			<div class="card-body">'. do_shortcode($content) .'</div>
			</div>
			</div>';
}

add_shortcode( 'wpautomate-accordion-item', 'wpautomate_accordion_section_shortcode' );


/*
-Page call by page ID-
@otion------
@layout_type == add class Eg-- layout_type = "aaaaa"
@page_id == "122"
@Full short code = [wpautomate_pagecontent layout_type="anyclass" page_id="12"][/wpautomate_pagecontent]
*/
function wpautomate_pagecontent_id($atts){
	extract(shortcode_atts(array(
	  'layout_type' => 'layoutstyle-1',
	  'page_id'=>'',
	  ), $atts) );
	$q = new WP_Query(
		array(
			'page_id'=>$page_id,
			'order'=>'ASC'
		));
	$output = '';
	if($page_id !='')
	{
		$output.= '<div class="page-conten-by-id">';
			while($q->have_posts()) : $q->the_post();
			$output.= '<div class="'.$layout_type.'">';
				$output.= '<div class="content-box-wraper">';
					$output.=  get_the_content() ;
				$output.= '</div>';
			$output.= '</div>';
			endwhile;
			wp_reset_query();
		$output.= '</div>';
	}
	return $output;
  }
  add_shortcode('wpautomate_pagecontent','wpautomate_pagecontent_id');
/*
===================pricing shortcode================
@
[wpautomate-pricing-table]
[wpautomate-pricing-item title="xxxx" col="4" icon="rupee-sign'"] content goes her[/wpautomate-pricing-item]
[/wpautomate-pricing-table]
*/

function wpautomate_pricing_shortcode($atts, $content = null ) {
	return '<div class="wpautomate-pricing-container row">' . do_shortcode($content) . '</div>';
 }

 add_shortcode( 'wpautomate-pricing-table', 'wpautomate_pricing_shortcode' );

 function wpautomate_pricing_item_shortcode( $atts, $content = null  ) {

   extract( shortcode_atts( array(
	   'title' => 'Title',
	   'col'=> 4,
	   'icon_image'=>' '
   ), $atts ) );


	return '
	<div class="col-md-'.$col.'">
	 <div class="pricing-box">
		<div class="title-wrap">

			<img src="' . $icon_image . '" />
			<h2 class="wpautomate-pricing-header">'. $title .'</h2>
		</div>
		<div class="wpautomate-pricing-content">' . do_shortcode($content) . '</div>
		</div>
	</div>';
 }

 add_shortcode( 'wpautomate-pricing-item', 'wpautomate_pricing_item_shortcode' );

/*
===================image shortcode================
@
[wpautomate-image col="4" img_src="image url" title="fffffff"]contant goes here [/wpautomate-image]
*/
function wpautomate_image_wrap_shortcode($atts, $content = null ) {
	return '<div class="wpautomate-image-container row">' . do_shortcode($content) . '</div>';
 }

 add_shortcode( 'wpautomate-image-holder', 'wpautomate_image_wrap_shortcode' );

 function wpautomate_image_shortcode($atts, $content = null){
	extract(shortcode_atts(array(
	  'col' => 4 ,
	  'img_src' => '',
	  'title' => ''
	  ), $atts) );
	$output = '';
	$output .= '<div class="image-wrap col-md-'.$col.'">';

			if($img_src !== ''){
				$output .= '<img src="'. $img_src .'" alt="'.$title.'" />';
			}
			$output .= '<div class="image-caption">';
				$output .= '<h4>'.$title.'</h4>';
				$output .= '<p>'.do_shortcode($content).'</p>';
			$output .= '</div>';

	$output .= '</div>';
	return $output;
  }
  add_shortcode('wpautomate-image','wpautomate_image_shortcode');


function adding_metaaa()
{
echo '<div class="pro-details-texts">Questions before buying Read our Faqs of
 before your buy Or Contact our customer representative on 18001800</div>';

}
add_action('woocommerce_after_add_to_cart_form','adding_metaaa');

if(!is_checkout())
// Remove breadcrumbs from shop & categories
remove_action( 'woocommerce_after_main_content','woocommerce_breadcrumb', 20, 0);
// remove product meta

remove_action( 'woocommerce_single_product_summary','woocommerce_template_single_meta', 40, 0);

	//search interms of all CPT's
	function wpautomate_cpt_search( $query ) {
		if ( is_search() && $query->is_main_query() && $query->get( 's' ) ){

			$query->set( 'post_type', array(
				'post',
				'page',
				'ze_team',
				'ze_questions',
				'ze_humans',
				'ze_advisors'
			) );
		}
	 }
	 add_filter('pre_get_posts', 'wpautomate_cpt_search');



/**
 * Add the order_comments field to the cart
 **/
add_action('woocommerce_cart_collaterals', 'order_comments_custom_cart_field');

function order_comments_custom_cart_field() {
    echo '<div id="cart_order_notes">';

?>
<div class="customer_notes_on_cart">
<label for="customer_notes_text"><?php _e('Order notes','woocommerce'); ?></label>
<textarea id="customer_notes_text"></textarea>
</div>
<?php
}

/**
 * Process the checkout and overwriting the normal button
 *
 */
function woocommerce_button_proceed_to_checkout() {
    $checkout_url = wc_get_checkout_url();
    ?>
       <form id="checkout_form" method="POST" action="<?php echo $checkout_url; ?>">
       <input type="hidden" name="customer_notes" id="customer_notes" value="">
       <a  href="#" onclick="document.getElementById('customer_notes').value=document.getElementById('customer_notes_text').value;document.getElementById('checkout_form').submit()" class="checkout-button button alt wc-forward">
       <?php _e( 'Checkout', 'woocommerce' ); ?></a>
       </form>
       <?php
     }


// getting the values in checkout again
add_action('woocommerce_checkout_before_customer_details',function(){
?>
<script>
jQuery( document ).ready(function() {
    jQuery('#order_comments' ).val("<?php echo sanitize_text_field($_POST['customer_notes']); ?>");
});
</script>

<?php

});
remove_action( 'woocommerce_before_checkout_form', 'woocommerce_checkout_coupon_form', 10 );

/**
 * @snippet       Automatically Update Cart on Quantity Change - WooCommerce
 * @how-to        Get CustomizeWoo.com FREE
 * @compatible    Woo 3.5.1
 */

add_action( 'wp_footer', 'wpautomate_cart_refresh_update_qty' );

function wpautomate_cart_refresh_update_qty() {
   if (is_cart()) {
      ?>
      <script type="text/javascript">
		var timeout;

		jQuery( function( $ ) {
		$('.woocommerce').on('change', 'input.qty', function(){

		if ( timeout !== undefined ) {
		clearTimeout( timeout );
		}

		timeout = setTimeout(function() {
		$("[name='update_cart']").trigger("click");
		}, 1000 ); // 1 second delay, half a second (500) seems comfortable too

		});
		} );
      </script>
      <?php
   }
}

/**
 * @snippet       Change return to shop link, send to homepage instead
 * @how-to        Get CustomizeWoo.com FREE
 */

add_filter( 'woocommerce_return_to_shop_redirect', 'wpautomate_change_return_shop_url' );

function wpautomate_change_return_shop_url() {
	$product_url=home_url().'/product/tail-tag/';
	return $product_url;
}

// Display a subscribing email checkbox in checkout and on My account "Edit billing address".
// add_action('woocommerce_billing_fields', 'checkout_email_confirmation_checkbox', 20, 1);
// function checkout_email_confirmation_checkbox ( $fields ) {
//    if( is_checkout() )
//        $label = __(" Keep me up to date on news and exclusive offers");
//    else
//        $label = __("Email subscription");

//    $is_registered = get_user_meta( get_current_user_id(), 'billing_emailing', true );

//    // Avoid displaying the checkbox in checkout when user is already registered
//    if( is_checkout() &&  $is_registered )
//        return $fields; // Exit

//    $fields['billing_emailing'] = array(
//        'type'      => 'checkbox',
//        'class'     => array('form-row-wide'),
//        'label'     => $label,
//        'required'  => false,
//        'clear'     => true
//    );
//    return $fields;
// }
// // Send an email when a customer has subscribed
// add_action( 'woocommerce_checkout_update_order_meta', 'custom_checkout_field_update_order_meta', 20, 2 );
// function custom_checkout_field_update_order_meta( $order_id, $data ) {

//    // Get an instance of the WC_Order Object
//    $order = wc_get_order($order_id);

//    // get user data to check  if user has been already registered
//    $billing_emailing = get_user_meta( $order->get_customer_id(), 'billing_emailing', true );

//    // Checking email registration and sending an email to a specific address
//    if ( $order->get_meta('_billing_emailing') && ! $billing_emailing ) {

//        // User name + email
//        // $first_name  = $order->get_billing_first_name();
//        // $last_name   = $order->get_billing_last_name();
//        // $user_email  = $order->get_billing_email();

//        // $headers .= 'From: ' . $first_name . ' ' . $last_name . ' <' . $user_email . '>\r\n';

//        // HERE set the recipient email address
//        // $to = 'name@email.com';

//        // Here the email subject
//        // $subject = 'Email subscription';

//        // Here the email message
//        // $message = 'First name: ' . $first_name . '\r\n';
//        // $message = 'Last name: ' . $last_name . '\r\n';
//        // $message = 'Email address: ' . $user_email . '\r\n';

//        // Send email:
//        // wp_mail( $to, $subject, $message, $headers );

//        // Update user meta data (to avoid repetitions)
//        update_user_meta( $order->get_customer_id(), 'billing_emailing', true );
//    }
// }


// Add custom checkout field: woocommerce_review_order_before_submit
add_action( 'woocommerce_after_checkout_billing_form', 'my_custom_checkout_field');
function my_custom_checkout_field() {
    echo '<div id="my_custom_checkout_field">';

    woocommerce_form_field( 'my_custom', array(
        'type'      => 'checkbox',
        'class'     => array('input-checkbox'),
        'label'     => __('Keep me up to date on news and exclusive offers'),
		'value'  => true,
		'default' => 1 //This will pre-select the checkbox
    ),  WC()->checkout->get_value( 'my_custom' ) );
    echo '</div>';
}

// Save the custom checkout field in the order meta, when checkbox has been checked
add_action( 'woocommerce_checkout_update_order_meta', 'custom_checkout_field_update_order_meta', 10, 1 );
function custom_checkout_field_update_order_meta( $order_id ) {

    if ( ! empty( $_POST['my_custom'] ) )
        update_post_meta( $order_id, 'my_custom', $_POST['my_custom'] );
}

// Display the custom field result on the order edit page (backend) when checkbox has been checked
add_action( 'woocommerce_admin_order_data_after_billing_address', 'display_custom_field_on_order_edit_pages', 10, 1 );
function display_custom_field_on_order_edit_pages( $order ){
    $my_custom = get_post_meta( $order->get_id(), 'my_custom', true );
    if( $my_custom == 1 )
        echo '<p><strong>My custom field: </strong> <span style="color:red;">Is enabled</span></p>';
}
//setting custom metkey in query
function handle_custom_query_var( $query, $query_vars ) {
	if ( ! empty( $query_vars['my_custom'] ) ) {
		$query['meta_query'][] = array(
			'key' => 'my_custom',
			'value' => esc_attr( $query_vars['my_custom'] ),
		);
	}

	return $query;
}
add_filter( 'woocommerce_order_data_store_cpt_get_orders_query', 'handle_custom_query_var', 10, 2 );

// admin setting page.
function wpautomate_my_admin_menu() {
	add_menu_page(
		__( 'Newsletter Subscription', 'wpautomate' ),
		__( 'Newsletter Subscription', 'wpautomate' ),
		'manage_options',
		'subscription-order-list-page',
		'wpautomate_my_admin_page_contents',
		'dashicons-schedule'
	);
}

add_action( 'admin_menu', 'wpautomate_my_admin_menu' );

function wpautomate_my_admin_page_contents() {
?>
<table class="wp-list-table widefat fixed striped posts">
		<caption style="
    font-size: 35px;
    color: #848484;
    font-family: Arial;
    line-height: 2;
    font-weight: bold;
">Newsletter Subscription List</caption>
		<thead>
		<tr>
			<th>First Name</th>
			<th>Last Name</th>
			<th>Email Address</th>
			<th>Subscription Date </th>
		</tr>

	</thead>
<?php
$orders = wc_get_orders( array(
    'limit' => -1,
    'my_custom'=>1,
) );
foreach($orders as $order){
$orderDetails = wc_get_order( $order );
?>
	<tr>
		<td><?php echo $orderDetails->data['billing']['first_name'] ?></td>
		<td><?php echo $orderDetails->data['billing']['last_name'] ?></td>
		<td><?php echo $orderDetails->data['billing']['email'] ?></td>
		<td><?php  echo $order->get_date_created()->format ('d-m-Y'); ?></td>
	</tr>

	<?php
	}
	?>
	</table>
<?php
}

add_filter('woocommerce_create_account_default_checked', '__return_true');
// remove_action( 'woocommerce_before_main_content', 'wc_add_to_cart_message_html' );
 /*Single Product*/
remove_action( 'woocommerce_before_single_product', 'woocommerce_output_all_notices', 10 );
add_action('woocommerce_single_product_summary', 'woocommerce_output_all_notices',40);
