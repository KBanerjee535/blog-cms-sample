<?php

class ze_category_lists_widgets extends WP_Widget {
	public function __construct() {
		$widget_ops = array('classname' => 'ze_category_lists_widgets', 'description' => esc_html__( "Your Category List",'ze_widgets') );
		parent::__construct('ze-category_list', esc_html__('ZE Category List Widget','ze_widgets'), $widget_ops);
		$this->alt_option_name = 'ze_category_lists_widgets';
	}

	public function widget( $args, $instance ) {
		if ( ! isset( $args['widget_id'] ) ) {
			$args['widget_id'] = $this->id;
		}

		$title = ( ! empty( $instance['title'] ) ) ? $instance['title'] : esc_html__( 'Category List','ze_widgets' );
		$title = apply_filters( 'widget_title', $title, $instance, $this->id_base );
		$number = ( ! empty( $instance['number'] ) ) ? absint( $instance['number'] ) : 5;
		if ( ! $number )
		$number = 5;
	$show_post_count = isset( $instance['show_post_count'] ) ? $instance['show_post_count'] : false;
		?>
		<?php 
		$allowed_tags_before_after=array('div' => array('class'=>array(),'id'=>array()),'h3'=>array('class'=>array(),),'span'=>array(),'aside'=>array('class'=>array(),'id'=>array()));  
		echo wp_kses(__($args['before_widget'],'ze_widgets'),$allowed_tags_before_after); 
		 ?>
		
		<?php 
		if(trim($title)!='' )
			{ ?>
		 		<h2 class="widget-title"><?php printf(__('%s','ze_widgets'),$title);?></h2>   
				<?php 
		 	} ?>
		 	<?php 
		 $cat_args = array(
        'orderby'   	=> 'name',
        'order'     	=> 'ASC',
        'hide_empty'  => '0',
        'number'   		=>	$number
  			);

	$categories = get_categories($cat_args);
	?>
	<div class="row category-list">
	

			<?php 
				foreach( $categories as $category ) 
				{ 
					$cat_ID = $category->term_id;
			    $cat_name = $category->name;
			    $cat_count = $category->count;
			   ?>
		  		<div class="col-md-6 col-xs-12	 bulletss">
			   <a href="<?php echo get_category_link( $cat_ID ); ?>"><?php printf(__('%s','ze_widgets'),$cat_name);?></a> 
			   <?php if ( $show_post_count ) : ?>
			   <span class="count"><?php printf(__('%s','ze_widgets'),$cat_count);?></span>
			 <?php endif; ?>
		   </div>
		<?php } ?>

</div>
		<?php echo wp_kses(__($args['after_widget'],'ze_widgets'),$allowed_tags_before_after); ?>
		<?php
		// Reset the global $the_post as this query will have stomped on it
		wp_reset_postdata();
	}
	public function update( $new_instance, $old_instance ) {
		$instance = $old_instance;
		$instance['title'] = sanitize_text_field( $new_instance['title'] );
		$instance['number'] = (int) $new_instance['number'];
		$instance['show_post_count'] = isset( $new_instance['show_post_count'] ) ? (bool) $new_instance['show_post_count'] : false;

		return $instance;
	}
	public function form( $instance ) {
	$title     = isset( $instance['title'] ) ? esc_attr( $instance['title'] ) : '';
	$number    = isset( $instance['number'] ) ? absint( $instance['number'] ) : 5;
	$show_post_count = isset( $instance['show_post_count'] ) ? (bool) $instance['show_post_count'] : false;
?>
		<p><label for="<?php echo $this->get_field_id( 'title' ); ?>"><?php esc_html_e( 'Title:','ze_widgets' ); ?></label>
		<input class="widefat" id="<?php echo $this->get_field_id( 'title' ); ?>" name="<?php echo $this->get_field_name( 'title' ); ?>" type="text" value="<?php echo esc_html($title); ?>" /></p>

		<p><label for="<?php echo $this->get_field_id( 'number' ); ?>"><?php esc_html_e( 'Number of category to show:','ze_widgets' ); ?></label>
		<input class="tiny-text" id="<?php echo $this->get_field_id( 'number' ); ?>" name="<?php echo $this->get_field_name( 'number' ); ?>" type="number" step="1" min="1" value="<?php echo esc_html($number); ?>" size="3" /></p>

		<p><input class="checkbox" type="checkbox"<?php checked( $show_post_count ); ?> id="<?php echo $this->get_field_id( 'show_post_count' ); ?>" name="<?php echo $this->get_field_name( 'show_post_count' ); ?>" />
		<label for="<?php echo $this->get_field_id( 'show_post_count' ); ?>"><?php esc_html_e( 'Display Post Count','ze_widgets' ); ?></label></p>

<?php
	}
}
/*
* Register widget for the category 
*/
register_widget('ze_category_lists_widgets');