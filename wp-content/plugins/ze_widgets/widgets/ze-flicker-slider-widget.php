<?php
 /*
*/
if ( ! class_exists( 'ze_flicker_slider_widget') ) :
class ze_flicker_slider_widget extends WP_Widget {

  function __construct() {
    $widget_ops  = array( 'classname' => 'ze-flickr-slider-widget', 'description' =>  esc_html__( 'Display your latest Flickr photos', 'ze_widgets' ) );
    $control_ops = array( 'width' => 200, 'height' => 350, 'id_base' => 'ze-flickr-widget' );
    parent::__construct( 'ze-flickr-widget', esc_html__( 'ZE Flickr Slider Widget', 'ze_widgets' ), $widget_ops, $control_ops );
  }

  function widget( $args, $instance ) {
    extract( $args );
    $flickr_title = apply_filters( 'widget_title', $instance['flickr_title'] );
    $flickr_id    = $instance['flickr_id'];
    $flickr_count = $instance['flickr_count'];
    $flickr_layout = $instance['flickr_layout'];
    $flickr_owl_item = $instance['flickr_owl_item']== ''? 3:$instance['flickr_owl_item'];

    echo wp_kses_post( $before_widget );   

    if ( $flickr_title ) 
    {
       echo $before_title . $flickr_title . $after_title; 
    } 
    ?>
    <div class="flickr-widget">     
      <div class="ze-flickr-wrapper">
        <div id="flickr-<?php echo esc_attr( $args['widget_id'] ); ?>" class="flickr-slick-feeds" data-item="<?php echo esc_attr($flickr_owl_item); ?>">
        <?php

        if ( $flickr_id != '' ) {

          $images      = array();
          $regx        = "/<img(.+)\/>/";
          $rss_url     = 'http://api.flickr.com/services/feeds/photos_public.gne?ids=' . $flickr_id . '&lang=en-us&format=rss_200';
          $flickr_feed = simplexml_load_file( $rss_url );
          
          foreach( $flickr_feed->channel->item as $item ) {
            preg_match( $regx, $item->description, $matches );
            $images[] = array(
              'link'  => $item->link,
              'thumb' => $matches[ 0 ]
            );
          }
          
          $image_count = 0;
          if ( $flickr_count == '' ) $flickr_count = 5;

          foreach( $images as $img ) {
            if ( $image_count < $flickr_count ) {
              $img_tag = str_replace( '_m', '_b', $img[ 'thumb' ] );
              echo '<div class="item"><a href="' . $img[ 'link' ] . '">' . $img_tag . '</a></div>';
              $image_count++;
            }
          }

        }

        ?>
        </div>
      </div>
    </div>

    <?php
    echo wp_kses_post( $after_widget );
  }

  function update( $new_instance, $old_instance ) {
    $instance                 = $old_instance;
    $instance['flickr_title'] = strip_tags( $new_instance['flickr_title'] );
    $instance['flickr_id']    = strip_tags( $new_instance['flickr_id'] );
    $instance['flickr_count'] = strip_tags( $new_instance['flickr_count'] );
    $instance['flickr_layout'] = strip_tags( $new_instance['flickr_layout'] );
    $instance['flickr_owl_item'] = strip_tags( $new_instance['flickr_owl_item'] );
    
    return $instance;
  }

  function form( $instance ) 
  {   
    $flickr_layout=1;
    if(isset($instance['flickr_layout']))
    {
      $flickr_layout=$instance['flickr_layout'];
    }
    ?>

    <p>
      <label for="<?php echo esc_attr( $this->get_field_id( 'title' ) ); ?>"><?php esc_html_e( 'Title:', 'ze_widgets' ); ?></label>
      <input class="widefat" id="<?php echo esc_attr( $this->get_field_id( 'flickr_title' ) ); ?>" name="<?php echo esc_attr( $this->get_field_name( 'flickr_title' ) ); ?>" value="<?php if ( isset( $instance['flickr_title'] ) ) echo esc_attr( $instance['flickr_title'] ); ?>" />
    </p>
    <p>
      <label for="<?php echo esc_attr( $this->get_field_id( 'flickr_id' ) ); ?>"><?php esc_html_e( 'Flickr User ID:', 'ze_widgets' ); ?></label>
      <input class="widefat" id="<?php echo esc_attr( $this->get_field_id( 'flickr_id' ) ); ?>" name="<?php echo esc_attr( $this->get_field_name( 'flickr_id' ) ); ?>" value="<?php if ( isset( $instance['flickr_id'] ) ) echo esc_attr( $instance['flickr_id'] ); ?>" />      
      <small> E.G :137569872@N07, You can get the ID using the service at http://idgettr.com/ </small>
    </p>
    <p>
      <label for="<?php echo esc_attr( $this->get_field_id( 'flickr_count' ) ); ?>"><?php esc_html_e( 'No. of Photos:', 'ze_widgets' ); ?></label>
      <input class="widefat" id="<?php echo esc_attr( $this->get_field_id( 'flickr_count' ) ); ?>" name="<?php echo esc_attr( $this->get_field_name( 'flickr_count' ) ); ?>" value="<?php if ( isset( $instance['flickr_count'] ) ) echo esc_attr( $instance['flickr_count'] ); ?>" />
    </p>

     
      <p class="no-of-owl-item">
        <label for="<?php echo esc_attr( $this->get_field_id( 'flickr_owl_item' ) ); ?>"><?php esc_html_e( 'No. of Items per Slide:', 'ze_widgets' ); ?></label>
        <input class="widefat" id="<?php echo esc_attr( $this->get_field_id( 'flickr_owl_item' ) ); ?>" name="<?php echo esc_attr( $this->get_field_name( 'flickr_owl_item' ) ); ?>" value="<?php if ( isset( $instance['flickr_owl_item'] ) ) echo esc_attr( $instance['flickr_owl_item'] ); ?>" />
      </p>   
    

    <?php
  }
}
endif;
/*
* Widget Register
*/
register_widget('ze_flicker_slider_widget' );
