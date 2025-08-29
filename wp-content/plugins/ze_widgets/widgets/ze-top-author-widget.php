<?php
/*

*/
class ze_top_authors_widget extends WP_Widget {

	public function __construct() {
		$widget_ops = array('classname' => 'ze_top_authors_widget', 'description' => esc_html__( "ZE Top Authors.",'ze_widgets') );
		parent::__construct('ze-top-author', esc_html__('ZE Top Author','ze_widgets'), $widget_ops);
		$this->alt_option_name = 'ze_top_authors_widget';
	}

	public function widget( $args, $instance ) {
		if ( ! isset( $args['widget_id'] ) ) {
			$args['widget_id'] = $this->id;
		}

		$title = ( ! empty( $instance['title'] ) ) ? $instance['title'] : esc_html__( 'Top Author','ze_widgets' );
		
		$title = apply_filters( 'widget_title', $title, $instance, $this->id_base );

		$number = ( ! empty( $instance['number'] ) ) ? absint( $instance['number'] ) : 5;
		if ( ! $number )
		$number = 5;
		$show_auth_desg = isset( $instance['show_auth_desg'] ) ? $instance['show_auth_desg'] : false;
		$show_auth_image = isset( $instance['show_auth_image'] ) ? $instance['show_auth_image'] : false;
		$show_auth_post_count = isset( $instance['show_auth_post_count'] ) ? $instance['show_auth_post_count'] : false;

		$allowed_tags_before_after=array('div' => array('class'=>array(),'id'=>array()),'h3'=>array('class'=>array(),),'span'=>array(),'aside'=>array('class'=>array(),'id'=>array()));  
		echo wp_kses(__($args['before_widget'],'ze_widgets'),$allowed_tags_before_after); 
		 ?>
		
		<?php 
		if(trim($title)!='' )

			{ ?>
		 
			  <h5 class="widget-title"><?php printf(__('%s','ze_widgets'),$title);?> </h5>  
			 
		 	<?php 
		 } ?>
		 	<div class="maindiv">
		 		
				<?php
					$user_args =array ( 'orderby' => 'post_count', 'order' => 'DESC', 'number'=> $number ) ;
					$user_query = new WP_User_Query($user_args);
					
					if ( ! empty( $user_query->results ) ) 
						{
							foreach ( $user_query->results as $user ) 
						    { ?>
						  		<?php if( $show_auth_image ) : ?>
						  		<div class="avtatimg"><?php echo get_avatar( $user->ID); ?></div>
						  	<?php endif; ?>
						        <h2> <?php echo get_the_author_meta( 'first_name', $user->ID ); ?> <?php get_the_author_meta( 'last_name', $user->ID ); ?></h2>
								<p class="author-description"><?php echo get_the_author_meta('description',$user->ID );?> </p>
								<div class="social-icons"> <?php $link_array = explode('/',get_the_author_meta('twitterlink'));?>
								<a href="<?php echo get_the_author_meta('twitterlink'); ?>" title="Twitter" target="_blank" id="twitter"><span><i class="fa fa-twitter" aria-hidden="true"></i> Follow @<?php echo end($link_array); ?> </span>
								</a>

							<!-- 	<a href="<?php echo get_the_author_meta('facebook',$user->ID); ?>" title="Facebook" target="_blank" id="facebook"><i class="fa fa-facebook" aria-hidden="true"></i>
								</a>
								<a href="<?php echo get_the_author_meta('instagram',$user->ID); ?>" title="Instagram" target="_blank" id="instagram"><i class="fa fa-instagram" aria-hidden="true"></i> -->
								<!-- </a> -->
							</div>
						<?php
						    }


						} else {
						    			esc_html_e('No users found.','ze_widgets');
						  			}
					?>
				

		</div>
		<?php echo wp_kses(__($args['after_widget'],'ze_widgets'),$allowed_tags_before_after); ?>
		<?php
	
		wp_reset_postdata();


	}

	public function update( $new_instance, $old_instance ) {
		$instance = $old_instance;
		$instance['title'] = sanitize_text_field( $new_instance['title'] );
		$instance['number'] = (int) $new_instance['number'];
		$instance['show_auth_image'] = isset( $new_instance['show_auth_image'] ) ? (bool) $new_instance['show_auth_image'] : false;
		$instance['show_auth_desg'] = isset( $new_instance['show_auth_desg'] ) ? (bool) $new_instance['show_auth_desg'] : false;
		$instance['show_auth_post_count'] = isset( $new_instance['show_auth_post_count'] ) ? (bool) $new_instance['show_auth_post_count'] : false;
		return $instance;
	}

	public function form( $instance ) {
		$title     = isset( $instance['title'] ) ? esc_attr( $instance['title'] ) : '';
		$number    = isset( $instance['number'] ) ? absint( $instance['number'] ) : 5;
		$show_auth_image = isset( $instance['show_auth_image'] ) ? (bool) $instance['show_auth_image'] : false;
		$show_auth_desg = isset( $instance['show_auth_desg'] ) ? (bool) $instance['show_auth_desg'] : false;
		$show_auth_post_count = isset( $instance['show_auth_post_count'] ) ? (bool) $instance['show_auth_post_count'] : false;
	?>
		<p><label for="<?php echo $this->get_field_id( 'title' ); ?>"><?php esc_html_e( 'Title:','ze_widgets' ); ?></label>
		<input class="widefat" id="<?php echo $this->get_field_id( 'title' ); ?>" name="<?php echo $this->get_field_name( 'title' ); ?>" type="text" value="<?php echo esc_html($title); ?>" /></p>

		<p><label for="<?php echo $this->get_field_id( 'number' ); ?>"><?php esc_html_e( 'Number of author to show:','ze_widgets' ); ?></label>
		<input class="tiny-text" id="<?php echo $this->get_field_id( 'number' ); ?>" name="<?php echo $this->get_field_name( 'number' ); ?>" type="number" step="1" min="1" value="<?php echo esc_html($number); ?>" size="3" /></p>
		<p>
			<input class="checkbox" type="checkbox"<?php checked( $show_auth_desg ); ?> id="<?php echo $this->get_field_id( 'show_auth_desg' ); ?>" name="<?php echo $this->get_field_name( 'show_auth_desg' ); ?>" />
			<label for="<?php echo $this->get_field_id( 'show_auth_desg' ); ?>"><?php esc_html_e( 'Display Author Designation','ze_widgets' ); ?></label>
		</p>
		<p>
			<input class="checkbox" type="checkbox"<?php checked( $show_auth_image ); ?> id="<?php echo $this->get_field_id( 'show_auth_image' ); ?>" name="<?php echo $this->get_field_name( 'show_auth_image' ); ?>" />
			<label for="<?php echo $this->get_field_id( 'show_auth_image' ); ?>"><?php esc_html_e( 'Display Author Image','ze_widgets' ); ?></label>
		</p>
	
		<p>
			<input class="checkbox" type="checkbox"<?php checked( $show_auth_post_count ); ?> id="<?php echo $this->get_field_id( 'show_auth_post_count' ); ?>" name="<?php echo $this->get_field_name( 'show_auth_post_count' ); ?>" />
			<label for="<?php echo $this->get_field_id( 'show_auth_post_count' ); ?>"><?php esc_html_e( 'Display Post Count','ze_widgets' ); ?></label>
		</p>

	<?php
		}
}
/*
* Register widget for top most article posted
*/
register_widget('ze_top_authors_widget');