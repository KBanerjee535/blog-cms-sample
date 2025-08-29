<?php
/*

*/
class ze_social_links_widget extends WP_Widget {
	public function __construct() {
		$widget_ops = array(
			'classname' => 'widget_social_url_entries',
			'description' => __( 'Your Social Site URL.' ),
			'customize_selective_refresh' => true,
		);
		parent::__construct( 'social-links', esc_html__( 'ZE Social Links','ze_widgets' ), $widget_ops );
		$this->alt_option_name = 'widget_social_url_entries';
	}

	public function widget( $args, $instance ) {
		if ( ! isset( $args['widget_id'] ) ) {
			$args['widget_id'] = $this->id;
		}

		$title = ( ! empty( $instance['title'] ) ) ? $instance['title'] : esc_html__( 'ZE Social Links','ze_widgets' );
		$title = apply_filters( 'widget_title', $title, $instance, $this->id_base );

		$widget_text = ! empty( $instance['text'] ) ? $instance['text'] : '';
		$text = apply_filters( 'widget_text', $widget_text, $instance, $this );

		$itb_fburl = apply_filters('ze_widgets', empty($instance['itb_fburl']) ? '' : $instance['itb_fburl'], $instance); 
		$itb_twturl = apply_filters('ze_widgets', empty($instance['itb_twturl']) ? '' : $instance['itb_twturl'], $instance);
		$itb_insurl = apply_filters('ze_widgets', empty($instance['itb_insurl']) ? '' : $instance['itb_insurl'], $instance);
		$itb_glpurl = apply_filters('ze_widgets', empty($instance['itb_glpurl']) ? '' : $instance['itb_glpurl'], $instance);
		$itb_ytburl = apply_filters('ze_widgets', empty($instance['itb_ytburl']) ? '' : $instance['itb_ytburl'], $instance);
		$itb_lkdurl = apply_filters('ze_widgets', empty($instance['itb_lkdurl']) ? '' : $instance['itb_lkdurl'], $instance);
		$itb_vimurl = apply_filters('ze_widgets', empty($instance['itb_vimurl']) ? '' : $instance['itb_vimurl'], $instance);
		$itb_behurl = apply_filters('ze_widgets', empty($instance['itb_behurl']) ? '' : $instance['itb_behurl'], $instance);
		$itb_flkurl = apply_filters('ze_widgets', empty($instance['itb_flkurl']) ? '' : $instance['itb_flkurl'], $instance); 
		$itb_pinurl = apply_filters('ze_widgets', empty($instance['itb_pinurl']) ? '' : $instance['itb_pinurl'], $instance); 
		$itb_drburl = apply_filters('ze_widgets', empty($instance['itb_drburl']) ? '' : $instance['itb_drburl'], $instance);
		$itb_rssfeed = apply_filters('ze_widgets', empty($instance['itb_rssfeed']) ? '' : $instance['itb_rssfeed'], $instance);
		$show_widget_title = isset( $instance['show_widget_title'] ) ? $instance['show_widget_title'] : false;		
		$ibt_custom_class = apply_filters('ze_widgets', empty($instance['ibt_custom_class']) ? '' : $instance['ibt_custom_class'], $instance);
		?>
		<?php 
		$allowed_tags_before_after=array('div' => array('class'=>array(),'id'=>array()),'h3'=>array('class'=>array(),),'span'=>array(),'aside'=>array('class'=>array(),'id'=>array()));  
		echo wp_kses(__($args['before_widget'],'ze_widgets'),$allowed_tags_before_after); 
		 ?>
		 <div class="ze-social-linkss">
			<?php 
			if($show_widget_title)
			{ 
				if(trim($title)!='' ) 
				{ 
					?>
					<h2 class="widget-title widgeticon<?php echo esc_attr($ibt_custom_class); ?>"><?php printf(__('%s','ze_widgets'),$title); ?></h2>  
					<?php 
				}

			} ?>			
		
			<ul class="solcial-widget-icon-<?php echo esc_attr($ibt_custom_class==''?'noraml-layout': $ibt_custom_class);?>">
				<?php  if(($itb_fburl) <> '' )
				{  ?>
					<li class="social-fb"><a href="<?php echo esc_url($itb_fburl); ?>"><i class="fa fa-facebook" aria-hidden="true"></i></a></li>
					<?php 
				} ?>
				<?php  if(($itb_twturl) <> '' )
				{  ?>
					<li class="social-twit"><a href="<?php echo esc_url($itb_twturl); ?>"><i class="fa fa-twitter" aria-hidden="true"></i></a></li>
				<?php 
				} ?>
				<?php  if(($itb_insurl) <> '' )
				{  ?>
					<li class="social-insta"><a href="<?php echo esc_url($itb_insurl); ?>"><i class="fa fa-instagram" aria-hidden="true"></i></a></li>
				<?php 
				} ?>
				<?php  if(($itb_glpurl) <> '' )
				{  ?>
					<li class="social-gplus"><a href="<?php echo esc_url($itb_glpurl); ?>"><i class="fa fa-google-plus" aria-hidden="true"></i></a></li>
					<?php 
				} ?>

				<?php  if(($itb_ytburl) <> '' )
				{  ?>
					<li class="social-youtub"><a href="<?php echo esc_url($itb_ytburl); ?>"><i class="fa fa-youtube-play" aria-hidden="true"></i></a></li>
					<?php 
				} ?>
				<?php  if(($itb_lkdurl) <> '' )
				{  ?>
					<li class="social-linedin"><a href="<?php echo esc_url($itb_lkdurl); ?>"><i class="fa fa-linkedin" aria-hidden="true"></i></a></li>
					<?php 
				} ?>
				<?php  if(($itb_vimurl) <> '' )
				{  ?>
					<li class="social-vimeo"><a href="<?php echo esc_url($itb_vimurl); ?>"><i class="fa fa-vimeo" aria-hidden="true"></i></a></li>
					<?php 
				} ?>
				<?php  if(($itb_behurl) <> '' )
				{  ?>
					<li class="social-behance"><a href="<?php echo esc_url($itb_behurl); ?>"><i class="fa fa-behance" aria-hidden="true"></i></a></li>
					<?php 
				} ?>
				<?php  if(($itb_flkurl) <> '' )
				{  ?>
					<li class="social-flicker"><a href="<?php echo esc_url($itb_flkurl); ?>"><i class="fa fa-flickr" aria-hidden="true"></i></a></li>
					<?php 
				} ?>
				<?php  if(($itb_pinurl) <> '' )
				{  ?>
					<li class="social-pinterst"><a href="<?php echo esc_url($itb_pinurl); ?>"><i class="fa fa-pinterest" aria-hidden="true"></i></a></li>
					<?php 
				} ?>
				<?php  if(($itb_drburl) <> '' )
				{  ?>
					<li class="social-dribble"><a href="<?php echo esc_url($itb_drburl); ?>"><i class="fa fa-dribbble" aria-hidden="true"></i></a></li>
					<?php 
				} ?>
				<?php  if(($itb_rssfeed) <> '' )
				{  ?>
					<li class="social-rssfeed"><a href="<?php echo esc_url($itb_rssfeed); ?>"><i class="fa fa-rss" aria-hidden="true"></i></a></li>
					<?php 
				} ?>
			</ul>
			<div class="textwidget custom-text"><?php echo !empty( $instance['filter'] ) ? wpautop( $text ) : $text; ?></div>
		</div>
	<?php echo wp_kses(__($args['after_widget'],'ze_widgets'),$allowed_tags_before_after); ?>
		<?php
		wp_reset_postdata();
	}
	public function update( $new_instance, $old_instance ) {
		$instance = $old_instance;
		$instance['title'] = sanitize_text_field( $new_instance['title'] );

		if ( current_user_can( 'unfiltered_html' ) ) {
			$instance['text'] = $new_instance['text'];
		} else {
			$instance['text'] = wp_kses_post( $new_instance['text'] );
		}
		$instance['show_widget_title'] = isset( $new_instance['show_widget_title'] ) ? (bool) $new_instance['show_widget_title'] : false;
		$instance['itb_fburl'] 		= sanitize_text_field( $new_instance['itb_fburl'] );
		$instance['itb_twturl'] 	= sanitize_text_field( $new_instance['itb_twturl'] );
		$instance['itb_insurl'] 	= sanitize_text_field( $new_instance['itb_insurl'] );
		$instance['itb_glpurl'] 	= sanitize_text_field( $new_instance['itb_glpurl'] );
		$instance['itb_ytburl'] 	= sanitize_text_field( $new_instance['itb_ytburl'] );
		$instance['itb_lkdurl'] 	= sanitize_text_field( $new_instance['itb_lkdurl'] );
		$instance['itb_vimurl'] 	= sanitize_text_field( $new_instance['itb_vimurl'] );
		$instance['itb_behurl'] 	= sanitize_text_field( $new_instance['itb_behurl'] );
		$instance['itb_flkurl'] 	= sanitize_text_field( $new_instance['itb_flkurl'] );
		$instance['itb_pinurl'] 	= sanitize_text_field( $new_instance['itb_pinurl'] );
		$instance['itb_drburl'] 	= sanitize_text_field( $new_instance['itb_drburl'] );
		$instance['itb_rssfeed'] 	= sanitize_text_field( $new_instance['itb_rssfeed'] );
		$instance['ibt_custom_class'] 	= sanitize_text_field( $new_instance['ibt_custom_class'] );

		return $instance;
	}
	public function form( $instance ) {
		$title     = isset( $instance['title'] ) ? esc_attr( $instance['title'] ) : '';

		$instance = wp_parse_args( (array) $instance, array( 'title' => '', 'text' => '' ) );
		$show_widget_title = isset( $instance['show_widget_title'] ) ? (bool) $instance['show_widget_title'] : true;
		$filter = isset( $instance['filter'] ) ? $instance['filter'] : 0;
		$itb_fburl     		= isset( $instance['itb_fburl'] ) ? esc_attr( $instance['itb_fburl'] ) : '';
		$itb_twturl     	= isset( $instance['itb_twturl'] ) ? esc_attr( $instance['itb_twturl'] ) : '';
		$itb_insurl     	= isset( $instance['itb_insurl'] ) ? esc_attr( $instance['itb_insurl'] ) : '';
		$itb_glpurl     	= isset( $instance['itb_glpurl'] ) ? esc_attr( $instance['itb_glpurl'] ) : '';
		$itb_ytburl     	= isset( $instance['itb_ytburl'] ) ? esc_attr( $instance['itb_ytburl'] ) : '';
		$itb_lkdurl     	= isset( $instance['itb_lkdurl'] ) ? esc_attr( $instance['itb_lkdurl'] ) : '';
		$itb_vimurl     	= isset( $instance['itb_vimurl'] ) ? esc_attr( $instance['itb_vimurl'] ) : '';
		$itb_behurl     	= isset( $instance['itb_behurl'] ) ? esc_attr( $instance['itb_behurl'] ) : '';
		$itb_flkurl     	= isset( $instance['itb_flkurl'] ) ? esc_attr( $instance['itb_flkurl'] ) : '';
		$itb_pinurl     	= isset( $instance['itb_pinurl'] ) ? esc_attr( $instance['itb_pinurl'] ) : '';
		$itb_drburl     	= isset( $instance['itb_drburl'] ) ? esc_attr( $instance['itb_drburl'] ) : ''; 
		$itb_rssfeed     	= isset( $instance['itb_rssfeed'] ) ? esc_attr( $instance['itb_rssfeed'] ) : ''; 
		$ibt_custom_class     	= isset( $instance['ibt_custom_class'] ) ? esc_attr( $instance['ibt_custom_class'] ) : '';
?>
		<p><label for="<?php echo $this->get_field_id( 'title' ); ?>"><?php esc_html_e( 'Title:','ze_widgets' ); ?></label>
		<input class="widefat" id="<?php echo esc_attr($this->get_field_id('title')); ?>" name="<?php echo esc_attr($this->get_field_name( 'title')); ?>" type="text" value="<?php printf(__('%s','ze_widgets'),$title); ?>" /></p>
		<p>
		<input class="checkbox" type="checkbox"<?php checked( $show_widget_title ); ?> id="<?php echo $this->get_field_id( 'show_widget_title' ); ?>" name="<?php echo $this->get_field_name( 'show_widget_title' ); ?>" />
		<label for="<?php echo $this->get_field_id( 'show_widget_title' ); ?>"><?php esc_html_e( 'Display Widget Title','ze_widgets' ); ?></label>
		</p>

		<p>
		<label for="<?php echo $this->get_field_id( 'ibt_custom_class' ); ?>"><?php esc_html_e( 'Enter custom class','ze_widgets' ); ?>
		</label>
		<input class="widefat" id="<?php echo esc_attr($this->get_field_id('ibt_custom_class')); ?>" name="<?php echo esc_attr($this->get_field_name( 'ibt_custom_class')); ?>" type="text" value="<?php printf(__('%s','ze_widgets'),$ibt_custom_class); ?>" />
		</p>

		<p><label for="<?php echo esc_attr($this->get_field_id( 'text' )); ?>"><?php esc_html_e( 'Short Discrption:' ,'ze_widgets' ); ?></label>
		<textarea class="widefat" rows="16" cols="20" id="<?php echo esc_attr($this->get_field_id('text')); ?>" name="<?php echo esc_attr($this->get_field_name('text')); ?>"><?php echo esc_textarea( $instance['text'] ); ?></textarea></p>


		<p><label for="<?php echo $this->get_field_id( 'itb_fburl' ); ?>"><?php esc_html_e( 'Enter Facebook Profile Link:','ze_widgets' ); ?></label>
		<input class="widefat" id="<?php echo esc_attr($this->get_field_id('itb_fburl')); ?>" name="<?php echo esc_attr($this->get_field_name( 'itb_fburl')); ?>" type="text" value="<?php printf(__('%s','ze_widgets'),$itb_fburl); ?>" /></p>

		<p><label for="<?php echo $this->get_field_id( 'itb_twturl' ); ?>"><?php esc_html_e( 'Enter Twitter Profile Link:','ze_widgets' ); ?></label>
		<input class="widefat" id="<?php echo esc_attr($this->get_field_id('itb_twturl')); ?>" name="<?php echo esc_attr($this->get_field_name( 'itb_twturl')); ?>" type="text" value="<?php printf(__('%s','ze_widgets'),$itb_twturl); ?>" /></p>

		<p><label for="<?php echo $this->get_field_id( 'itb_insurl' ); ?>"><?php esc_html_e( 'Enter Instagram  Profile Link:','ze_widgets' ); ?></label>
		<input class="widefat" id="<?php echo esc_attr($this->get_field_id('itb_insurl')); ?>" name="<?php echo esc_attr($this->get_field_name( 'itb_insurl')); ?>" type="text" value="<?php printf(__('%s','ze_widgets'),$itb_insurl); ?>" /></p>

		<p><label for="<?php echo $this->get_field_id( 'itb_glpurl' ); ?>"><?php esc_html_e( 'Enter Google Plus Profile Link:','ze_widgets' ); ?>
		</label>
		<input class="widefat" id="<?php echo esc_attr($this->get_field_id('itb_glpurl')); ?>" name="<?php echo esc_attr($this->get_field_name( 'itb_glpurl')); ?>" type="text" value="<?php printf(__('%s','ze_widgets'),$itb_glpurl); ?>" /></p>

		<p><label for="<?php echo $this->get_field_id( 'itb_ytburl' ); ?>"><?php esc_html_e( 'Enter Youtube Link:','ze_widgets' ); ?>
		</label>
		<input class="widefat" id="<?php echo esc_attr($this->get_field_id('itb_ytburl')); ?>" name="<?php echo esc_attr($this->get_field_name( 'itb_ytburl')); ?>" type="text" value="<?php printf(__('%s','ze_widgets'),$itb_ytburl); ?>" /></p>

		<p><label for="<?php echo $this->get_field_id( 'itb_lkdurl' ); ?>"><?php esc_html_e( 'Enter Linkdin Link:','ze_widgets' ); ?>
		</label>
		<input class="widefat" id="<?php echo esc_attr($this->get_field_id('itb_lkdurl')); ?>" name="<?php echo esc_attr($this->get_field_name( 'itb_lkdurl')); ?>" type="text" value="<?php printf(__('%s','ze_widgets'),$itb_lkdurl); ?>" /></p>

		<p><label for="<?php echo $this->get_field_id( 'itb_vimurl' ); ?>"><?php esc_html_e( 'Enter Vimeo Link:','ze_widgets' ); ?>
		</label>
		<input class="widefat" id="<?php echo esc_attr($this->get_field_id('itb_vimurl')); ?>" name="<?php echo esc_attr($this->get_field_name( 'itb_vimurl')); ?>" type="text" value="<?php printf(__('%s','ze_widgets'),$itb_vimurl); ?>" /></p>

		<p><label for="<?php echo $this->get_field_id( 'itb_behurl' ); ?>"><?php esc_html_e( 'Enter Behance Link:','ze_widgets' ); ?>
		</label>
		<input class="widefat" id="<?php echo esc_attr($this->get_field_id('itb_behurl')); ?>" name="<?php echo esc_attr($this->get_field_name( 'itb_behurl')); ?>" type="text" value="<?php printf(__('%s','ze_widgets'),$itb_behurl); ?>" /></p>

		<p><label for="<?php echo $this->get_field_id( 'itb_flkurl' ); ?>"><?php esc_html_e( 'Enter Flicker Link:','ze_widgets' ); ?>
		</label>
		<input class="widefat" id="<?php echo esc_attr($this->get_field_id('itb_flkurl')); ?>" name="<?php echo esc_attr($this->get_field_name( 'itb_flkurl')); ?>" type="text" value="<?php printf(__('%s','ze_widgets'),$itb_flkurl); ?>" /></p>

		<p><label for="<?php echo $this->get_field_id( 'itb_pinurl' ); ?>"><?php esc_html_e( 'Enter Pinterest Link:','ze_widgets' ); ?>
		</label>
		<input class="widefat" id="<?php echo esc_attr($this->get_field_id('itb_pinurl')); ?>" name="<?php echo esc_attr($this->get_field_name( 'itb_pinurl')); ?>" type="text" value="<?php printf(__('%s','ze_widgets'),$itb_pinurl); ?>" /></p>

		<p><label for="<?php echo $this->get_field_id( 'itb_drburl' ); ?>"><?php esc_html_e( 'Enter Dribbble Link:','ze_widgets' ); ?>
		</label>
		<input class="widefat" id="<?php echo esc_attr($this->get_field_id('itb_drburl')); ?>" name="<?php echo esc_attr($this->get_field_name( 'itb_drburl')); ?>" type="text" value="<?php printf(__('%s','ze_widgets'),$itb_drburl); ?>" /></p>
	
	<p><label for="<?php echo $this->get_field_id( 'itb_rssfeed' ); ?>"><?php esc_html_e( 'Enter Rss Feed Link:','ze_widgets' ); ?>
		</label>
		<input class="widefat" id="<?php echo esc_attr($this->get_field_id('itb_rssfeed')); ?>" name="<?php echo esc_attr($this->get_field_name( 'itb_rssfeed')); ?>" type="text" value="<?php printf(__('%s','ze_widgets'),$itb_rssfeed); ?>" /></p>
		
<?php
	}
}
register_widget('ze_social_links_widget');