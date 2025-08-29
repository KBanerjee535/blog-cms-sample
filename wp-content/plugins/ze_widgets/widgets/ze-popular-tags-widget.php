<?php
/*

*/
class ze_popular_tags extends WP_Widget {
  public function __construct() {
    $widget_ops = array(
      'description' => __( 'A cloud of your most used tags.' ),
      'customize_selective_refresh' => true,
    );
    parent::__construct( 'itb_tag_cloud', esc_html__( 'ZE Tag Cloud','ze_widgets'), $widget_ops );
  }
  public function widget( $args, $instance ) {
    $current_taxonomy = $this->_get_current_taxonomy($instance);
    if ( !empty($instance['title']) ) {
      $title = $instance['title'];
    } else {
      if ( 'post_tag' == $current_taxonomy ) {
        $title = esc_html__('ZE Tags','ze_widgets');
      } else {
        $tax = get_taxonomy($current_taxonomy);
        $title = $tax->labels->name;
      }
    }
    $texttolink = apply_filters('ibt_text_Widget', empty($instance['texttolink']) ? '' : $instance['texttolink'], $instance);
    $customlink = apply_filters('ibt_text_Widget', empty($instance['customlink']) ? '' : $instance['customlink'], $instance);
    $number = ( ! empty( $instance['number'] ) ) ? absint( $instance['number'] ) : 6;
    if ( ! $number ) $number = 6;
    $show_post_count = isset( $instance['show_post_count'] ) ? $instance['show_post_count'] : false;
    $tag_cloud = wp_tag_cloud( apply_filters( 'widget_tag_cloud_args', array(
      'taxonomy' => $current_taxonomy,
      'echo' => false,
      'number' => $number,
      'show_count'=> $show_post_count
    ) ) );

    if ( empty( $tag_cloud ) ) {
      return;
    }
    $title = apply_filters( 'widget_title', $title, $instance, $this->id_base );

   $allowed_tags_before_after=array('div' => array('class'=>array(),'id'=>array()),'h3'=>array('class'=>array(),),'span'=>array(),'aside'=>array('class'=>array(),'id'=>array()));  
    echo wp_kses(__($args['before_widget'],'ze_widgets'),$allowed_tags_before_after); ?>

    <h5 class="widget-title"><?php printf(__('%s','ze_widgets'),$title);?></h5> 
     
   <div class="tagcloud">
      <?php printf(__('%s','ze_widgets'),$tag_cloud);?>
  </div>
  <?php  if(($customlink) <> '' )
      {  ?>
        <div class="custmlink">
          <a href="<?php echo esc_url($customlink); ?>"><?php printf(__('%s','ze_widgets'),$texttolink);?></a>
        </div>
        <?php 
      }
    ?>
   <?php echo wp_kses(__($args['after_widget'],'ze_widgets'),$allowed_tags_before_after);?>
  <?php }
  public function update( $new_instance, $old_instance ) {
    $instance = array();
    $instance['title'] = sanitize_text_field( $new_instance['title'] );
    $instance['texttolink'] = strip_tags($new_instance['texttolink']);
    $instance['customlink'] = strip_tags($new_instance['customlink']);
    $instance['number'] = (int) $new_instance['number'];
    $instance['taxonomy'] = stripslashes($new_instance['taxonomy']);
    $instance['show_post_count'] = isset( $new_instance['show_post_count'] ) ? (bool) $new_instance['show_post_count'] : false;
    return $instance;
  }
  public function form( $instance ) {
    $current_taxonomy = $this->_get_current_taxonomy($instance);
    $title_id = $this->get_field_id( 'title' );
    $instance['title'] = ! empty( $instance['title'] ) ? esc_attr( $instance['title'] ) : '';
    $texttolink     = isset( $instance['texttolink'] ) ? esc_attr( $instance['texttolink'] ) : ''; 
    $customlink     = isset( $instance['customlink'] ) ? esc_attr( $instance['customlink'] ) : ''; 
    $number    = isset( $instance['number'] ) ? absint( $instance['number'] ) : 6; 
    $show_post_count = isset( $instance['show_post_count'] ) ? (bool) $instance['show_post_count'] : false;

    echo '<p><label for="' . $title_id .'">' . __( 'Title:' ) . '</label>
      <input type="text" class="widefat" id="' . $title_id .'" name="' . $this->get_field_name( 'title' ) .'" value="' . $instance['title'] .'" />
    </p>';

    $taxonomies = get_taxonomies( array( 'show_tagcloud' => true ), 'object' );
    $id = $this->get_field_id( 'taxonomy' );
    $name = $this->get_field_name( 'taxonomy' );
    $input = '<input type="hidden" id="' . $id . '" name="' . $name . '" value="%s" />';

    switch ( count( $taxonomies ) ) {

    // No tag cloud supporting taxonomies found, display error message
    case 0:
      echo '<p>' . __( 'The tag cloud will not be displayed since there are no taxonomies that support the tag cloud widget.' ) . '</p>';
      printf( $input, '' );
      break;

    // Just a single tag cloud supporting taxonomy found, no need to display options
    case 1:
      $keys = array_keys( $taxonomies );
      $taxonomy = reset( $keys );
      printf( $input, esc_attr( $taxonomy ) );
      break;

    // More than one tag cloud supporting taxonomy found, display options
    default:
      printf(
        '<p><label for="%1$s">%2$s</label>' .
        '<select class="widefat" id="%1$s" name="%3$s">',
        $id,
        __( 'Taxonomy:' ),
        $name
      );

      foreach ( $taxonomies as $taxonomy => $tax ) {
        printf(
          '<option value="%s"%s>%s</option>',
          esc_attr( $taxonomy ),
          selected( $taxonomy, $current_taxonomy, false ),
          $tax->labels->name
        );
      }

      echo '</select></p>';
    } ?>
    <p>
        <label for="<?php echo esc_attr($this->get_field_id( 'number' )); ?>">
            <?php esc_html_e( 'Number of Tag show:','ze_widgets' ); ?>
        </label>
        <input id="<?php echo esc_attr($this->get_field_id( 'number' )); ?>" name="<?php echo esc_attr($this->get_field_name( 'number' )); ?>" type="number" value="<?php printf(__('%s','ze_widgets'),$number); ?>" size="6" />
    </p>
    <p>
        <label for="<?php echo esc_attr($this->get_field_id( 'texttolink' )); ?>">
            <?php esc_html_e( 'Entet text to be link:','ze_widgets' ); ?>
        </label>
        <input class="widefat" id="<?php echo esc_attr($this->get_field_id( 'texttolink' )); ?>" name="<?php echo esc_attr($this->get_field_name( 'texttolink' )); ?>" type="text" value="<?php printf(__('%s','ze_widgets'),$texttolink); ?>" />
    </p>

    <p>
        <label for="<?php echo esc_attr($this->get_field_id( 'customlink' )); ?>">
            <?php esc_html_e( 'Enter Custom link:','ze_widgets' ); ?>
        </label>
        <input class="widefat" id="<?php echo esc_attr($this->get_field_id( 'customlink' )); ?>" name="<?php echo esc_attr($this->get_field_name( 'customlink' )); ?>" type="url" value="<?php printf(__('%s','ze_widgets'),$customlink); ?>" />
    </p>
    <p>
      <input class="checkbox" type="checkbox"<?php checked( $show_post_count ); ?> id="<?php echo $this->get_field_id( 'show_post_count' ); ?>" name="<?php echo $this->get_field_name( 'show_post_count' ); ?>" />
      <label for="<?php echo $this->get_field_id( 'show_post_count' ); ?>"><?php esc_html_e( 'Display Post count','ze_widgets' ); ?></label>
    </p>


  <?php 
}
  public function _get_current_taxonomy($instance) {
    if ( !empty($instance['taxonomy']) && taxonomy_exists($instance['taxonomy']) )
    return $instance['taxonomy'];
    return 'post_tag';
  }
}
/*
* Register Widget for the Popular 
*/
register_widget('ze_popular_tags');
