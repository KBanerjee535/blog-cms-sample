<?php
/*

*/
class ze_video_sidebar_widget extends WP_Widget {

	public function __construct() {
		$widget_ops = array('classname' => 'ibt_video_widget', 'description' => esc_html__( "Youtube & Vimeo Video Sidebar widget.",'ze_widgets') );
		parent::__construct('ibt-video-sidebar', esc_html__('ZE Video Sidebar','ze_widgets'), $widget_ops);
		$this->alt_option_name = 'ibt_video_widget';
	}

	public function widget( $args, $instance ) {
		if ( ! isset( $args['widget_id'] ) ) {
			$args['widget_id'] = $this->id;
		}

		$title = ( ! empty( $instance['title'] ) ) ? $instance['title'] : esc_html__( 'Video Sidebar','ze_widgets' );
		
		$title = apply_filters( 'widget_title', $title, $instance, $this->id_base );
		$video_url = apply_filters('ibt_videos_sidebar', empty($instance['video_url']) ? '' : $instance['video_url'], $instance);
		$video_width = apply_filters('ibt_videos_sidebar', empty($instance['video_width']) ? '' : $instance['video_width'], $instance);
		$show_widget_title = isset( $instance['show_widget_title'] ) ? $instance['show_widget_title'] : false;	
		?>
		<?php 
		$allowed_tags_before_after=array('div' => array('class'=>array(),'id'=>array()),'h3'=>array('class'=>array(),),'span'=>array(),'aside'=>array('class'=>array(),'id'=>array()));  
		echo wp_kses(__($args['before_widget'],'ze_widgets'),$allowed_tags_before_after); 
		 ?>
		
		<?php
		if($show_widget_title)
		 {	
		 	if(trim($title)!='' )
		 		{ ?>
					<h5 class="widget-title"><?php printf(__('%s','ze_widgets'),$title);?> </h5>  
					<?php 
				} 
		}
		if($video_url != '')
		{ 
			?>
		 	<div class="video-sidebar">
					<?php 
					if(isset($video_url)) :
						echo wp_oembed_get( $video_url, array('width'=>$video_width) ); 
					endif;
					?>
			</div>
			<?php 
		}	?>
		<?php echo wp_kses(__($args['after_widget'],'ze_widgets'),$allowed_tags_before_after); ?>
		<?php				
	}

	public function update( $new_instance, $old_instance ) {
		$instance = $old_instance;
		$instance['title'] = sanitize_text_field( $new_instance['title'] );
		$instance['show_widget_title'] = isset( $new_instance['show_widget_title'] ) ? (bool) $new_instance['show_widget_title'] : false;		
		$instance['video_url'] = strip_tags($new_instance['video_url']);
		$instance['video_width'] = strip_tags($new_instance['video_width']);
		return $instance;
	}

	public function flush_widget_cache() {
      wp_cache_delete('ibt_videos_sidebar', 'widget');
  }

	public function form( $instance ) {
		
		$title = isset( $instance['title'] ) ? esc_attr( $instance['title'] ) : '';
		$show_widget_title = isset( $instance['show_widget_title'] ) ? (bool) $instance['show_widget_title'] : true;		
		$video_url = isset( $instance['video_url'] ) ? esc_attr( $instance['video_url'] ) : '';
		$video_width = isset( $instance['video_width'] ) ? esc_attr( $instance['video_width'] ) : '';	
	?>
		<p><label for="<?php echo $this->get_field_id( 'title' ); ?>"><?php esc_html_e( 'Title:','ze_widgets' ); ?></label>
		<input class="widefat" id="<?php echo $this->get_field_id( 'title' ); ?>" name="<?php echo $this->get_field_name( 'title' ); ?>" type="text" value="<?php echo esc_html($title); ?>" /></p>
		<p>
		<input class="checkbox" type="checkbox"<?php checked( $show_widget_title ); ?> id="<?php echo $this->get_field_id( 'show_widget_title' ); ?>" name="<?php echo $this->get_field_name( 'show_widget_title' ); ?>" />
		<label for="<?php echo $this->get_field_id( 'show_widget_title' ); ?>"><?php esc_html_e( 'Display Widget Title','ze_widgets' ); ?></label>
		</p>

	<p>
        <label for="<?php echo esc_attr($this->get_field_id( 'video_url' )); ?>">
            <?php esc_html_e( 'Enter Your Video Url:','ze_widgets' ); ?>
        </label>
        <input class="widefat" id="<?php echo esc_attr($this->get_field_id( 'video_url' )); ?>" name="<?php echo esc_attr($this->get_field_name( 'video_url' )); ?>" type="text" value="<?php printf(__('%s','ze_widgets'),$video_url); ?>" />
    </p> 

    <p>
        <label for="<?php echo esc_attr($this->get_field_id( 'video_width' )); ?>">
            <?php esc_html_e( 'Width :','ze_widgets' ); ?>
        </label>
        <input class="widefat" id="<?php echo esc_attr($this->get_field_id( 'video_width' )); ?>" name="<?php echo esc_attr($this->get_field_name( 'video_width' )); ?>" type="text" value="<?php printf(__('%s','ze_widgets'),$video_width); ?>" />
    </p>

	<?php
		}
}
/*
* Register widget video sidebar 
*/
register_widget('ze_video_sidebar_widget');