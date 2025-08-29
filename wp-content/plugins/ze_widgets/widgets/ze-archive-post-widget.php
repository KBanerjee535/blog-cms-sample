<?php
class ze_archive_widget extends WP_Widget {

	public function __construct() 
	{
		$widget_ops = array('classname' => 'itb_widget_archive', 'description' => esc_attr__( 'Widget to show your site&#8217;s archive Posts with post count.') );
		parent::__construct('ze_archive_post', esc_attr__('ZE Archive'), $widget_ops);
	}
	
	public function widget( $args, $instance ) 
	{	
		
		$title = apply_filters( 'widget_title', empty( $instance['title'] ) ? esc_attr__( 'ZE Archive Posts' ) : $instance['title'], $instance, $this->id_base );
		$number = ( ! empty( $instance['number'] ) ) ? absint( $instance['number'] ) : 6;
    if ( ! $number ) $number = 6;
    $show_post_counts = isset( $instance['show_post_counts'] ) ? $instance['show_post_counts'] : true;
		echo $args['before_widget'];
		if ( $title ) 
		{
			echo $args['before_title'] . $title . $args['after_title'];
		}
		?>
		<ul>
		<?php
				$html=wp_get_archives( apply_filters( 'widget_archives_args', array(
					'type'            => 'monthly',
					'show_post_count' => $show_post_counts,
					'limit' => $number,
					'echo'=>false
				) ) );

				echo $html=str_replace('(','<span class="ze_archive_post_count">',str_replace(')','</span>',$html));
		?>
		</ul>
		
	<?php
		echo $args['after_widget'];
	}
	
	public function update( $new_instance, $old_instance ) {
		$instance = $old_instance;
		$new_instance = wp_parse_args( (array) $new_instance, array( 'title' => '', 'count' => 0, 'dropdown' => '') );
		$instance['title'] = sanitize_text_field( $new_instance['title'] );
		$instance['count'] = $new_instance['count'] ? 1 : 0;		
		$instance['number'] = (int) $new_instance['number'];
		$instance['show_post_counts'] = isset( $new_instance['show_post_counts'] ) ? (bool) $new_instance['show_post_counts'] : false;
		return $instance;
	}

	
	public function form( $instance ) {
		$instance = wp_parse_args( (array) $instance, array( 'title' => '', 'count' => 0, 'dropdown' => '') );
		$title = sanitize_text_field( $instance['title'] );
		$number = isset( $instance['number'] ) ? absint( $instance['number'] ) : 6; 
		$show_post_counts = isset( $instance['show_post_counts'] ) ? (bool) $instance['show_post_counts'] : false;
		?>
		<p>
		<label for="<?php echo $this->get_field_id('title'); ?>"><?php esc_html_e('Title:','ze_widgets'); ?></label> 
		<input class="widefat" id="<?php echo $this->get_field_id('title'); ?>" name="<?php echo $this->get_field_name('title'); ?>" type="text" value="<?php echo esc_attr($title); ?>" />
		</p>
		<p>
      <label for="<?php echo esc_attr($this->get_field_id( 'number' )); ?>">
       <?php esc_html_e( 'Number of Archives : ','ze_widgets' ); ?>
      </label>
      <input id="<?php echo esc_attr($this->get_field_id( 'number' )); ?>" name="<?php echo esc_attr($this->get_field_name( 'number' )); ?>" type="number" value="<?php printf(__('%s','ze_widgets'),$number); ?>" size="6" />
    </p>
		<p>
		<label for="<?php echo $this->get_field_id( 'show_post_counts' ); ?>"><?php esc_html_e( 'Show post counts : ','ze_widgets' ); ?></label>
			<input class="checkbox" type="checkbox"<?php checked( $show_post_counts ); ?> id="<?php echo $this->get_field_id( 'show_post_counts' ); ?>" name="<?php echo $this->get_field_name( 'show_post_counts' ); ?>" vlaue="true" />
			
		</p>

		<?php
	}
}
/*
* Widget Register 
*/
register_widget('ze_archive_widget');