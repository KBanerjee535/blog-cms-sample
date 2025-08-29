<?php 

  class ze_category_widget extends WP_Widget {

  public function __construct() {
  $widget_ops = array( 'classname' => 'widget_categories', 'description' => esc_attr__( "A list or dropdown of categories.",'ze_widgets' ) );
  parent::__construct('ibt-categories', esc_attr__('ZE Categories','ze_widgets'), $widget_ops);
  }
  public function widget( $args, $instance ) {
  static $first_dropdown = true;
  $title = apply_filters( 'widget_title', empty( $instance['title'] ) ? esc_attr__( 'Categories','ze_widgets') : $instance['title'], $instance, $this->id_base );

  $c = ! empty( $instance['count'] ) ? '1' : '0';
  $h = ! empty( $instance['hierarchical'] ) ? '1' : '0';
  $d = ! empty( $instance['dropdown'] ) ? '1' : '0';
  $number = ( ! empty( $instance['number'] ) ) ? absint( $instance['number'] ) : 6;
  if ( ! $number ) $number = 6;

  wp_enqueue_style('font-awesome', '//maxcdn.bootstrapcdn.com/font-awesome/4.3.0/css/font-awesome.min.css'); 
  $allowed_tags_before_after=array('div' => array('class'=>array(),'id'=>array()),'h3'=>array('class'=>array(),),'span'=>array(),'aside'=>array('class'=>array(),'id'=>array()));  
  echo wp_kses($args['before_widget'],$allowed_tags_before_after); ?>
  <div class="blog-titlebarWrap">
  <div class="post-dtl clearfix">
  <?php
  if ( $title ) {
  echo '<div class="category-widget widget"><h3 class="widget-heading">';
  echo esc_html($title);
  echo '</h3>';
  }
  $cat_args = array(
  'orderby'      => 'name',
  'show_count'   => $c,
  'hierarchical' => $h,
  'number'=> $number
  );

  if ( $d ) {
  $dropdown_id = ( $first_dropdown ) ? 'cat' : "{$this->id_base}-dropdown-{$this->number}";
  $first_dropdown = false;
  echo '<label class="screen-reader-text" for="' . esc_attr( $dropdown_id ) . '">' . $title . '</label>';
  $cat_args['show_option_none'] = esc_attr__( 'Select Category','ze_widgets' );
  $cat_args['id'] = $dropdown_id;
  wp_dropdown_categories( apply_filters( 'widget_categories_dropdown_args', $cat_args ) );
  ?>

  <script type='text/javascript'>
  /* <![CDATA[ */
  (function() {
  var dropdown = document.getElementById( "<?php echo esc_js( $dropdown_id ); ?>" );
  function onCatChange() {
  if ( dropdown.options[ dropdown.selectedIndex ].value > 0 ) {
  location.href = "<?php echo home_url(); ?>/?cat=" + dropdown.options[ dropdown.selectedIndex ].value;
  }
  }
  dropdown.onchange = onCatChange;
  })();
  /* ]]> */
  </script>
  <?php
  } else {
  ?>
  <div class="panel-group" id="accordion">
  <?php $cat_args['title_li'] = '';
  $category_args_query = array(
  'orderby' => 'name',
  'parent' => 0,
  'hierarchical'  => 1,
  'number'=> $number
  );
  $categories = get_categories( $category_args_query );
  $i=0;
  $str='';
  foreach ( $categories as $category ) 
  {
  $childcats= get_categories('child_of='.$category->cat_ID);
  $str.='<div class="panel panel-default">
  <div class="panel-heading">
  <h4 class="panel-title">
  <a data-toggle="collapse" data-parent="#accordion" href="#collapseOne'.$i.'" class="collapsed">';       
  if(!empty($childcats))		
  {          
  $str.='<i class="fa fa-plus"></i><i class="fa fa-minus"></i>';
  }
  $str.='<a href="' . get_category_link( $category->term_id ) . '">' . $category->name . '</a>';
  if($c == 1)
  {
  $str.='<span class="count">'.$category->count.'</span>';
  }
  $str.='</h4>';
  $str.='</div>';
  if(!empty($childcats))
  {
  $str.='<div id="collapseOne'.$i.'" class="panel-collapse collapse"><ul class="inner-list-items">';
  foreach($childcats as $child)
  {
  $str.='<li><a href="'. get_category_link( $child->term_id ) . '">'.$child->name.'</a><span class="count">'.$category->count.'</span></li>';                       
  }
  $str.='</ul></div>';
  }
  $str.='</div>';
  $i++;
  }
  printf('%s',$str);
  ?>
  </div>
  </div>
  </div>
  </div>
  <?php
  }


  echo wp_kses($args['after_widget'],$allowed_tags_before_after); 

  }
  public function update( $new_instance, $old_instance ) {
  $instance = $old_instance;
  $instance['title'] = strip_tags($new_instance['title']);
  $instance['count'] = !empty($new_instance['count']) ? 1 : 0;
  $instance['hierarchical'] = !empty($new_instance['hierarchical']) ? 1 : 0;
  $instance['dropdown'] = !empty($new_instance['dropdown']) ? 1 : 0;
  $instance['number'] = (int) $new_instance['number'];
  return $instance;
  }

  /**
  * @param array $instance
  */
  public function form( $instance ) 
  {
  //Defaults
  $instance = wp_parse_args( (array) $instance, array( 'title' => '') );
  $title = esc_attr( $instance['title'] );
  $count = isset($instance['count']) ? (bool) $instance['count'] :false;
  $hierarchical = isset( $instance['hierarchical'] ) ? (bool) $instance['hierarchical'] : false;
  $dropdown = isset( $instance['dropdown'] ) ? (bool) $instance['dropdown'] : false;
  $number = isset( $instance['number'] ) ? absint( $instance['number'] ) : 6; 
  ?>
  <p><label for="<?php echo esc_attr($this->get_field_id('title')); ?>"><?php esc_html_e( 'Title:','ze_widgets' ); ?></label>
  <input class="widefat" id="<?php echo esc_attr($this->get_field_id('title')); ?>" name="<?php echo esc_attr($this->get_field_name('title')); ?>" type="text" value="<?php printf('%s',$title); ?>" /></p>
  <p>
  <label for="<?php echo esc_attr($this->get_field_id( 'number' )); ?>">
  <?php esc_html_e( 'Number of Categories : ','ze_widgets' ); ?>
  </label>
  <input id="<?php echo esc_attr($this->get_field_id( 'number' )); ?>" name="<?php echo esc_attr($this->get_field_name( 'number' )); ?>" type="number" value="<?php printf(__('%s','ze_widgets'),$number); ?>" size="6" />
  </p>
  <p><input type="checkbox" class="checkbox" id="<?php echo $this->get_field_id('dropdown'); ?>" name="<?php echo $this->get_field_name('dropdown'); ?>"<?php checked( $dropdown ); ?> />
  <label for="<?php echo $this->get_field_id('dropdown'); ?>"><?php esc_html_e( 'Display as dropdown' ,'ze_widgets' ); ?></label><br />

  <input type="checkbox" class="checkbox" id="<?php echo $this->get_field_id('count'); ?>" name="<?php echo $this->get_field_name('count'); ?>"<?php checked( $count ); ?> />
  <label for="<?php echo $this->get_field_id('count'); ?>"><?php esc_html_e( 'Show post counts' ,'ze_widgets' ); ?></label><br />

  <input type="checkbox" class="checkbox" id="<?php echo $this->get_field_id('hierarchical'); ?>" name="<?php echo $this->get_field_name('hierarchical'); ?>"<?php checked( $hierarchical ); ?> />
  <label for="<?php echo $this->get_field_id('hierarchical'); ?>"><?php esc_html_e( 'Show hierarchy' ,'ze_widgets'  ); ?></label></p>
  <?php
  }

  }
  register_widget('ze_category_widget'); 