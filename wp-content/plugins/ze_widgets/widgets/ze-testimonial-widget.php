<?php
/*

*/
class ze_widgets_Testimonials_Slider_Sidebar_Wp_Widget extends WP_Widget
{
  public function __construct() 
  {
    $widget_ops = array(
      'classname' => 'widget_testimonials_slider',
      'description' => __("Your Latest Testimonial")
    );
    parent::__construct('testimonial-recent-posts', esc_html__('Testimonial Slider For Sidebar ','ze_widgets') , $widget_ops);
    $this->alt_option_name = 'widget_testimonials_slider';
  }
  
  public function widget($args, $instance) 
  {
    wp_enqueue_script( 'flexslider' );
    wp_enqueue_style( 'flexslider' );
    if (!isset($args['widget_id'])) 
    {
      $args['widget_id'] = $this->id;
    }
    
    $title = (!empty($instance['title'])) ? $instance['title'] : esc_html__('Testimonial Slider','ze_widgets');
    /** This filter is documented in wp-includes/widgets/class-wp-widget-pages.php */
    $title = apply_filters('widget_title', $title, $instance, $this->id_base);
    
    $number = (!empty($instance['number'])) ? absint($instance['number']) : 5;
    if (!$number) $number = 5;
    $show_desig = isset($instance['show_desig']) ? $instance['show_desig'] : false;
    
    $r = new WP_Query(apply_filters('widget_posts_args', array(
      'posts_per_page' => $number,
      'no_found_rows' => true,
      'post_status' => 'publish',
      'ignore_sticky_posts' => true,
      'post_type' => 'testimonials'
    )));
    
    if ($r->have_posts()):
?>
    <?php
      $allowed_tags_before_after = array(
        'div' => array(
          'class' => array() ,
          'id' => array()
        ) ,
        'h3' => array(
          'class' => array() ,
        ) ,
        'span' => array() ,
        'aside' => array(
          'class' => array() ,
          'id' => array()
        )
      );
      echo wp_kses(__($args['before_widget'], 'ze_widgets') , $allowed_tags_before_after);
?>
    
    <?php
      if (trim($title) != '') 
      { ?>
     
        <h5 class="widget-title"><?php
        echo esc_html($title, 'ze_widgets'); ?></h5>  
       
     <?php
      } ?>
     <div class="testimonials_slider">
      <ul class="slides">
    <?php
      while ($r->have_posts()):
        $r->the_post(); ?>
      <li>
          <div class="testimonial-text">
            <div class="testimonial-excerpt">
              <?php
        the_content(); ?>
            </div>
            <h6><?php
        the_title(); ?></h6>
          <?php
        if ($show_desig): ?>
          <span class="testimonial-meta"><?php
          echo get_post_meta(get_the_ID() , 'testi_designation', true); ?></span>
          <?php
        endif; ?>
          </div>
      </li>
    <?php
      endwhile; ?>
    </ul>
    </div>
    <?php
      echo wp_kses(__($args['after_widget'], 'ze_widgets') , $allowed_tags_before_after); ?>
    <?php // Reset the global $the_post as this query will have stomped on it
      wp_reset_postdata();
    endif;
  }
 
  public function update($new_instance, $old_instance) 
  {
    $instance = $old_instance;
    $instance['title'] = sanitize_text_field($new_instance['title']);
    $instance['number'] = (int)$new_instance['number'];
    $instance['show_desig'] = isset($new_instance['show_desig']) ? (bool)$new_instance['show_desig'] : false;
    return $instance;
  }
  
  public function form($instance) 
  {
    $title = isset($instance['title']) ? esc_attr($instance['title']) : '';
    $number = isset($instance['number']) ? absint($instance['number']) : 5;
    $show_desig = isset($instance['show_desig']) ? (bool)$instance['show_desig'] : false;
?>
    <p><label for="<?php
    echo $this->get_field_id('title'); ?>"><?php
    esc_html_e('Title:', 'ze_widgets'); ?></label>
    <input class="widefat" id="<?php
    echo $this->get_field_id('title'); ?>" name="<?php
    echo $this->get_field_name('title'); ?>" type="text" value="<?php
    echo $title; ?>" /></p>

    <p><label for="<?php
    echo $this->get_field_id('number'); ?>"><?php
    esc_html_e('Number of Testimonial to show:', 'ze_widgets'); ?></label>
    <input class="tiny-text" id="<?php
    echo $this->get_field_id('number'); ?>" name="<?php
    echo $this->get_field_name('number'); ?>" type="number" step="1" min="1" value="<?php
    echo $number; ?>" size="3" /></p>

    <p><input class="checkbox" type="checkbox"<?php
    checked($show_desig); ?> id="<?php
    echo $this->get_field_id('show_desig'); ?>" name="<?php
    echo $this->get_field_name('show_desig'); ?>" />
    <label for="<?php
    echo $this->get_field_id('show_desig'); ?>"><?php
    esc_html_e('Display Designation', 'ze_widgets'); ?></label></p>
<?php
  }
}
