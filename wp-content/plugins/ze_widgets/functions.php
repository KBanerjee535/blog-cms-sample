<?php
  /*
  * Plugin Name: Ze Widgets
  * Plugin URI: http://www.0efforthemes.com
  * Description: Itobuz common theme Widgets.
  * Version: 1.0
  * Author: 0effortthemes
  * Author URI: http://www.0efforthemes.com
  * Text Domain: ze_widgets
  */

  // Exit if accessed directly
  if ( ! defined( 'ABSPATH' ) ) exit;

  

  /***********************Ze WIDGETS **********************/
  /*
   * Init Widgets
   */
  class Ze_Custom_Widget
  {
    function __construct()
    {
      $this->widget_dir = plugin_dir_path( __FILE__ ).'widgets';
      $this->css_dir = 'css/';
      add_action( 'admin_enqueue_scripts', array($this,'ze_custom_widget_admin_script_styles'));
      add_action('wp_enqueue_scripts', array($this,'ze_custom_widget_script_styles'));
      add_action( 'widgets_init' , array($this,'ze_custom_widget_init'), 50 );      
    }//end of constructor
    function ze_custom_widget_init()
    {
    // Activationg widgets Elements
      foreach(glob($this->widget_dir."/*.php") as $element)
      {
        require_once($element);
    require_once( plugin_dir_path( __FILE__ ) . 'ze_vc_user_meta.php' );

      }
    }//function end
    function ze_custom_widget_admin_script_styles()
    {
      if(!wp_script_is( 'ze-admin-js', 'enqueued' ))
      {
        wp_enqueue_script( 'ze-admin-js', plugin_dir_url( __FILE__ ) . 'assets/js/ze-admin.js' );
        
      }
    }//end of function
    function ze_custom_widget_script_styles() 
    {
      // wp_enqueue_style('font-awesome', plugin_dir_url( __FILE__ ) . 'assets/css/font-awesome.min.css'); 
      // wp_enqueue_style( 'ze-main-style', plugin_dir_url( __FILE__ ) . 'assets/css/ze-main.css' );
      wp_enqueue_script( 'jquery' );
      // if(!wp_script_is( 'calendario-js', 'enqueued' ))
      // {
      //   wp_enqueue_script( 'calendario-js', plugin_dir_url( __FILE__ ) . 'assets/js/jquery.calendario.js' );
      // }
      // if(!wp_script_is( 'slick-main-js', 'enqueued' ))
      // {
      //   wp_enqueue_script( 'slick-main-js', plugin_dir_url( __FILE__ ) . 'assets/js/slick.js' );
      // }
      // wp_enqueue_script( 'vender-js', plugin_dir_url( __FILE__ ) . 'assets/js/plugins.js',array( 'jquery' ) );
      // wp_enqueue_script( 'my_custom_script', plugin_dir_url( __FILE__ ) . 'assets/js/main.js',array( 'jquery' ) );
      
      // if(!wp_style_is( 'slick-main-css', 'enqueued' ))
      // {
      //   wp_enqueue_style( 'slick-main-css', plugin_dir_url( __FILE__ ) . 'assets/css/slick.css' );
      // }
      // if(!wp_style_is( 'slick-main-theme-css', 'enqueued' ))
      // {
      //  wp_enqueue_style( 'slick-main-theme-css', plugin_dir_url( __FILE__ ) . 'assets/css/slick-theme.css' );
      // }
      //  wp_register_script( 'googleplusplatform', plugin_dir_url( __FILE__ ) . 'assets/js/api.platform.js', array ( 'jquery' ), '1.0', true );
    }//end of function

  }//end of class

  new Ze_Custom_Widget;
 /*****************Enqueue Front End Scripts & Styles************************/

/*
Excerpt function
*/
function ze_excerpt($limit) 
{
  $excerpt = explode(' ', get_the_excerpt(), $limit);
  if (count($excerpt)>=$limit) {
    array_pop($excerpt);
    $excerpt = implode(" ",$excerpt).'...';
  } else {
    $excerpt = implode(" ",$excerpt);
  } 
  $excerpt = preg_replace('`[[^]]*]`','',$excerpt);
  return $excerpt;
}
 
function content($limit) 
{
  $content = explode(' ', get_the_content(), $limit);
  if (count($content)>=$limit) {
    array_pop($content);
    $content = implode(" ",$content).'...';
  } else {
    $content = implode(" ",$content);
  } 
  $content = preg_replace('/[.+]/','', $content);
  $content = apply_filters('the_content', $content); 
  $content = str_replace(']]>', ']]&gt;', $content);
  return $content;
}

function zewidget_youtube_frameborder_removed($html,$url,$args)
{
    $url_string = parse_url($url, PHP_URL_QUERY);
    parse_str($url_string, $id);
    htmlentities($html);
    if(strpos($html, 'youtu.be') !== false || strpos($html, 'youtube.com') !== false)
    {
      if (isset($id['v']))
     {
         return '<iframe src="http://www.youtube.com/embed/'.$id['v'].'?rel=0&showinfo=0"  allowfullscreen></iframe>';
     }
    }
    $html=str_replace('frameborder="0"','',$html);
    return $html;
}
add_filter('oembed_result','zewidget_youtube_frameborder_removed',10,3);

add_action('plugins_loaded', 'plugin_init'); 

function plugin_init() {
  load_plugin_textdomain( 'ze_widgets', false, dirname(plugin_basename(__FILE__)).'/languages/' );
}
// $plugin_info = get_option('active_plugins');;

// echo '<pre>';
// print_r($plugin_info);
// echo '</pre>';
function get_theme_fonts()
{
  if(function_exists('wpautomate_google_fonts'))
  {
    $font_url= wpautomate_google_fonts();
    $f=substr(strstr(urldecode($font_url), 'family'),7);
    $arr=explode('|',$f);
    $font_arr=array();
    $i=0;
    foreach($arr as $font_str)
    {
      $ar=explode(':', $font_str);
      $font_arr[$i]['font_name']=$ar[0];
      $font_arr[$i]['font_subsets']=explode(',',$ar[1]);
      $i++;
    }
    return $font_arr;
  }
}//end of function