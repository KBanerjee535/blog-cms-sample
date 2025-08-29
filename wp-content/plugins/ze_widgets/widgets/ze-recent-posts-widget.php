<?php
/*

*/
class ze_recent_post_widget extends WP_Widget {
	public function __construct() {
		$widget_ops = array('classname' => 'ibt_widget_recent_entries', 'description' => esc_html__( "Your site&#8217;s most recent Posts.",'ze_widgets') );
		parent::__construct('ibt-recent-posts', esc_html__('ZE Recent Posts Widget','ze_widgets'), $widget_ops);
		$this->alt_option_name = 'ibt_widget_recent_entries';
	}

	public function widget( $args, $instance ) {
		if ( ! isset( $args['widget_id'] ) ) {
			$args['widget_id'] = $this->id;
		}

		$title = ( ! empty( $instance['title'] ) ) ? $instance['title'] : esc_html__( 'Recent Posts','ze_widgets' );
		$imgsize = ( ! empty( $instance['imgsize'] ) ) ? $instance['imgsize'] : esc_html__( 'post-thumb-widget','ze_widgets' );
		/** This filter is documented in wp-includes/widgets/class-wp-widget-pages.php */
		$title = apply_filters( 'widget_title', $title, $instance, $this->id_base );
		$image_size = empty($instance['image_size']) ? '' : $instance['image_size'];
		$number = ( ! empty( $instance['number'] ) ) ? absint( $instance['number'] ) : 5;
		if ( ! $number )
		$number = 5;
		$excerptlength = ( ! empty( $instance['excerptlength'] ) ) ? absint( $instance['excerptlength'] ) : 10;
		if ( ! $excerptlength )
		$excerptlength = 10;

		$show_date = isset( $instance['show_date'] ) ? $instance['show_date'] : false;
		$show_excerpt = isset( $instance['show_excerpt'] ) ? $instance['show_excerpt'] : false;
		$show_thumbnail = isset( $instance['show_thumbnail'] ) ? $instance['show_thumbnail'] : false;
		$show_categoriess = isset( $instance['show_categoriess'] ) ? $instance['show_categoriess'] : false;
		$show_title = isset( $instance['show_title'] ) ? $instance['show_title'] : false;
		$show_widget_title = isset( $instance['show_widget_title'] ) ? $instance['show_widget_title'] : false;
		$layouts = empty($instance['layouts']) ? '' : $instance['layouts'];
		$date_formats = empty($instance['date_formats']) ? '' : $instance['date_formats'];
		switch($date_formats)
		{
			case 'defaultlayout':
			$date_formats_style = 'M j | Y';
			break;	
			case 'layout-2':
			$date_formats_style = 'F j';
			break;
			case 'layout-3':
			$date_formats_style = 'j F Y';
			break;		
			default :
			$date_formats_style = 'M j | Y';
			break;
		}

		$r = new WP_Query( apply_filters( 'widget_posts_args', array(
		'posts_per_page'      => $number,
		'no_found_rows'       => true,
		'post_status'         => 'publish',
		'ignore_sticky_posts' => true
		) ) );

		if ($r->have_posts()) :		
		$allowed_tags_before_after=array('div' => array('class'=>array(),'id'=>array()),'h3'=>array('class'=>array(),),'span'=>array(),'aside'=>array('class'=>array(),'id'=>array()));  
		echo wp_kses(__($args['before_widget'],'ze_widgets'),$allowed_tags_before_after); 
		if($show_widget_title )
		{
			if(trim($title)!='' )
			{ ?>
				<h5 class="widget-title recent-post-ttile-icon-<?php echo esc_attr($layouts); ?>"><?php echo esc_html__($title,'ze_widgets');?></h5> 			 
			<?php 
			} 
		}
		?>
			<ul class="recent-post-layout-<?php echo esc_attr($layouts); ?>">
				<?php while ( $r->have_posts() ) : $r->the_post(); ?>
					<li id="post-<?php echo get_the_ID(); ?>">
					<?php if($layouts == 'footer-1') { // ================footer layout 1 start================ ?>
					<!--thumbnail-->
						<?php if ( $show_thumbnail ) : ?>
							<?php if (has_post_thumbnail()) : ?>
								<div class="recent-post-thumbnail-<?php echo esc_attr($layouts); ?>">
									<?php the_post_thumbnail($image_size , get_the_ID()); ?>
								</div>	
							<?php endif; ?>	
						<?php endif; ?>	
						<!--thumbnail end-->
						<div class="recent-post-title-date-wrap-<?php echo esc_attr($layouts); ?>">
							<!--Title-->
							<?php if ( $show_title ) : ?>
							<a href="<?php the_permalink(); ?>"><?php get_the_title() ? the_title() : the_ID(); ?></a>
							<?php endif; ?>	
							<!--Title-->
								<!--excerpt-->
							<?php if ( $show_excerpt ) : ?>
								<div class="recent-post-widget_post-excerpt-<?php echo esc_attr($layouts); ?>"> 
									<?php echo ze_excerpt($excerptlength); ?>
								</div>
							<?php endif; ?>
							<!--excerpt-->	
							<!--Date-->
							<?php if ( $show_date ) : ?>
							<span class="recent-post-date-<?php echo esc_attr($layouts); ?>">
							<?php echo get_the_date($date_formats_style);?></span>
							<?php endif; ?>
							<!--Date-->
						</div>

					<?php } // ============footer layout 1 end================== ?>
						
					<?php if($layouts == 'footer-2') { // ===============footer layout 2 start=============== ?>
					<!--thumbnail-->
						<?php if ( $show_thumbnail ) : ?>
							<?php if (has_post_thumbnail()) : ?>
								<div class="recent-post-post-thumbnail-<?php echo esc_attr($layouts); ?>">
									<?php the_post_thumbnail($image_size , get_the_ID()); ?>
								</div>	
							<?php endif; ?>	
						<?php endif; ?>	
						<!--thumbnail end-->
						<div class="recent-post-title-date-wrap-<?php echo esc_attr($layouts); ?>">
							<!--Title-->
							<?php if ( $show_title ) : ?>
							<a href="<?php the_permalink(); ?>"><?php get_the_title() ? the_title() : the_ID(); ?></a>
							<?php endif; ?>	
							<!--Title-->
								<!--excerpt-->
							<?php if ( $show_excerpt ) : ?>
								<div class="recent-post-widget_post-excerpt-<?php echo esc_attr($layouts); ?>"> 
									<?php echo ze_excerpt($excerptlength); ?>
								</div>
							<?php endif; ?>
							<!--excerpt-->	
							<!--Date-->
							<?php if ( $show_date ) : ?>
							<span class="recent-post-date-<?php echo esc_attr($layouts); ?>">
							<?php echo get_the_date($date_formats_style);?></span>
							<?php endif; ?>
							<!--Date-->
						</div>

					<?php } // =====================footer layout 2 end ====================?>


					<?php if($layouts == 'footer-3') { // ============footer layout 3 start========== ?>
					<!--thumbnail-->
						<?php if ( $show_thumbnail ) : ?>
							<?php if (has_post_thumbnail()) : ?>
								<div class="recent-post-thumbnail-<?php echo esc_attr($layouts); ?>">
									<?php the_post_thumbnail($image_size , get_the_ID()); ?>
								</div>	
							<?php endif; ?>	
						<?php endif; ?>	
						<!--thumbnail end-->
						<div class="recent-post-title-date-wrap-<?php echo esc_attr($layouts); ?>">
							<!--Title-->
							<?php if ( $show_title ) : ?>
							<a href="<?php the_permalink(); ?>"><?php get_the_title() ? the_title() : the_ID(); ?></a>
							<?php endif; ?>	
							<!--Title-->
								<!--excerpt-->
							<?php if ( $show_excerpt ) : ?>
								<div class="recent-post-widget_post-excerpt-<?php echo esc_attr($layouts); ?>"> 
									<?php echo ze_excerpt($excerptlength); ?>
								</div>
							<?php endif; ?>
							<!--excerpt-->	
							<!--Date-->
							<?php if ( $show_date ) : ?>
							<span class="recent-post-date-<?php echo esc_attr($layouts); ?>">
							<?php echo get_the_date($date_formats_style);?>								
							</span>
							<?php endif; ?>
							<!--Date-->
						</div>

					<?php } // ==============footer layout 3 end================= ?>

					<?php if($layouts == 'corporate-flooter-1') { //============= Corporate footer start ====== ?>	
						<!--thumbnail-->
						<?php if ( $show_thumbnail ) : ?>
							<?php if (has_post_thumbnail()) : ?>
								<div class="recent-post-thumbnail-<?php echo esc_attr($layouts); ?>">
									<?php the_post_thumbnail($image_size , get_the_ID()); ?>
								</div>	
							<?php endif; ?>	
						<?php endif; ?>	
						<!--thumbnail end-->

						<div class="recent-post-title-date-wrap-<?php echo esc_attr($layouts); ?>">
							<!--Title-->
							<?php if ( $show_title ) : ?>
							<a href="<?php the_permalink(); ?>"><?php get_the_title() ? the_title() : the_ID(); ?></a>
							<?php endif; ?>	
							<!--Title-->
							<!--Date-->
							<?php if ( $show_date ) : ?>
							<span class="recent-post-date-<?php echo esc_attr($layouts); ?>">
							<?php echo get_the_date($date_formats_style);?>
							</span>
							<?php endif; ?>
							<!--Date-->
						</div>
						<!--excerpt-->
						<?php if ( $show_excerpt ) : ?>
							<div class="recent-post-widget_post-excerpt-<?php echo esc_attr($layouts); ?>"> 
								<?php echo ze_excerpt($excerptlength); ?>
							</div>
						<?php endif; ?>
						<!--excerpt-->						
					<?php } //===========Corporate footer End==================== ?>
						
					<?php if($layouts == 'fashion-footer-1') { //==================fashio footer -1 start ======= ?>
					<!--Title-->
					<?php if ( $show_title ) : ?>
					<a href="<?php the_permalink(); ?>"><?php get_the_title() ? the_title() : the_ID(); ?></a>
					<?php endif; ?>	
					<!--Title-->	
					<?php } // ============fashio footer -1 end========================== ?>

					<?php if($layouts == 'salon-footer-1') { //===========salon footer -1 start ========== ?>
					<!--Date-->
					<?php if ( $show_date ) : ?>
					<span class="post-date-<?php echo esc_attr($layouts); ?>">
					<?php echo get_the_date($date_formats_style);?>						
					</span>
					<?php endif; ?>
					<!--Date-->							
					<!--Title-->
					<?php if ( $show_title ) : ?>
						<a href="<?php the_permalink(); ?>"><?php get_the_title() ? the_title() : the_ID(); ?></a>
					<?php endif; ?>	
					<!--Title-->	
					<?php } // ==============salon footer -1 end ===================== ?>
					
					<?php if($layouts == 'defaultlayout') {  // ===========default layout start========== ?>
					<!--Title-->
					<?php if ( $show_title ) : ?>
					<a href="<?php the_permalink(); ?>"><?php get_the_title() ? the_title() : the_ID(); ?></a>
					<?php endif; ?>	
					<!--Title-->
					<?php if ( $show_thumbnail ) : ?>
					<?php if (has_post_thumbnail()) : ?>
					<div class="recent-post-thumbnail-<?php echo esc_attr($layouts); ?>">
					<?php the_post_thumbnail($image_size , get_the_ID()); ?>
					</div>	
					<?php endif; ?>	
					<?php endif; ?>	

					<!--excerpt-->
					<?php if ( $show_excerpt ) : ?>
						<div class="recent-post-widget_post-excerpt-<?php echo esc_attr($layouts); ?>"> 
							<?php echo ze_excerpt($excerptlength); ?>
						</div>
					<?php endif; ?>
					<!--excerpt-->
					<!--Date-->
					<?php if ( $show_date ) : ?>
						<span class="recent-post-date-<?php echo esc_attr($layouts); ?>">
							<?php echo get_the_date($date_formats_style);?>							
						</span>
					<?php endif; ?>
					<!--Date-->
						
					<!--category-->
					<?php $category = get_the_category(get_the_ID());?>
					<?php if ( $show_categoriess ) : ?>
					 <span class="recent-post-category-<?php echo esc_attr($layouts); ?>"><?php echo esc_html__($category[0]->cat_name,'ze_widgets'); ?> </span>
					<?php endif; ?>
						<!--category-->
					<?php } // ===============default layout end================== ?>
						
					</li>
					<?php endwhile; ?>
			</ul>
			<?php echo wp_kses(__($args['after_widget'],'ze_widgets'),$allowed_tags_before_after); ?>
			<?php
			// Reset the global $the_post as this query will have stomped on it
			wp_reset_postdata();
		endif;
	}
	public function update( $new_instance, $old_instance ) {
		$instance = $old_instance;
		$instance['title'] = sanitize_text_field( $new_instance['title'] );
		$instance['image_size'] = $new_instance['image_size'];
		$instance['number'] = (int) $new_instance['number'];
		$instance['excerptlength'] = (int) $new_instance['excerptlength'];
		$instance['show_date'] = isset( $new_instance['show_date'] ) ? (bool) $new_instance['show_date'] : false;
		$instance['show_excerpt'] = isset( $new_instance['show_excerpt'] ) ? (bool) $new_instance['show_excerpt'] : false;
		$instance['show_thumbnail'] = isset( $new_instance['show_thumbnail'] ) ? (bool) $new_instance['show_thumbnail'] : false;
		$instance['show_categoriess'] = isset( $new_instance['show_categoriess'] ) ? (bool) $new_instance['show_categoriess'] : false;
		$instance['show_title'] = isset( $new_instance['show_title'] ) ? (bool) $new_instance['show_title'] : false;
		$instance['show_widget_title'] = isset( $new_instance['show_widget_title'] ) ? (bool) $new_instance['show_widget_title'] : false;
		$instance['layouts'] = $new_instance['layouts'];
		$instance['date_formats'] = $new_instance['date_formats'];
		return $instance;
	}
	public function form( $instance ) {		
	$instance = wp_parse_args( (array) $instance, array( 'title' => '', 'layouts'=>'defaultlayout','date_formats' =>'defaultlayout' ) );
	$title     = isset( $instance['title'] ) ? esc_attr( $instance['title'] ) : '';
	$image_size = isset( $instance['image_size'] ) ? esc_attr( $instance['image_size'] ) : 'thumbnail'; 
	$number    = isset( $instance['number'] ) ? absint( $instance['number'] ) : 5;
	$excerptlength    = isset( $instance['excerptlength'] ) ? absint( $instance['excerptlength'] ) : 10;
	$show_date = isset( $instance['show_date'] ) ? (bool) $instance['show_date'] : false;
	$show_excerpt = isset( $instance['show_excerpt'] ) ? (bool) $instance['show_excerpt'] : false;
	$show_thumbnail = isset( $instance['show_thumbnail'] ) ? (bool) $instance['show_thumbnail'] : false;
	$show_categoriess = isset( $instance['show_categoriess'] ) ? (bool) $instance['show_categoriess'] : false;
	$show_title = isset( $instance['show_title'] ) ? (bool) $instance['show_title'] : true;
	$show_widget_title = isset( $instance['show_widget_title'] ) ? (bool) $instance['show_widget_title'] : true;
	$layouts = $instance['layouts'];   
	$date_formats = $instance['date_formats'];   
		?>
		<p><label for="<?php echo $this->get_field_id( 'title' ); ?>"><?php esc_html_e( 'Title:','ze_widgets' ); ?></label>
		<input class="widefat" id="<?php echo $this->get_field_id( 'title' ); ?>" name="<?php echo $this->get_field_name( 'title' ); ?>" type="text" value="<?php echo esc_html($title); ?>" /></p>

		<p>
		<input class="checkbox" type="checkbox"<?php checked( $show_widget_title ); ?> id="<?php echo $this->get_field_id( 'show_widget_title' ); ?>" name="<?php echo $this->get_field_name( 'show_widget_title' ); ?>" />
		<label for="<?php echo $this->get_field_id( 'show_widget_title' ); ?>"><?php esc_html_e( 'Display Widget Title','ze_widgets' ); ?></label>
		</p>

		<p>
		<label for="<?php echo $this->get_field_id( 'title' ); ?>"><?php esc_html_e( 'Select Image Size :','ze_widgets' ); ?></label>
		<?php 
		$image_sizes = get_intermediate_image_sizes();

		?>
		<select class='widefat' id="<?php echo $this->get_field_id( 'image_size' ); ?>" name="<?php echo $this->get_field_name('image_size'); ?>" type="text">
		<?php 

		foreach ($image_sizes as $size_name): 
		?>
		<option <?php selected($size_name,  $image_size); ?> value="<?php printf(__( '%s', 'ze_widgets' ),$size_name); ?>" ><?php printf(__( '%s', 'ze_widgets' ),$size_name); ?></option>
		<?php endforeach; ?>
		</select>
		</p>

		<p>
		<label for="<?php echo $this->get_field_id( 'number' ); ?>"><?php esc_html_e( 'Number of posts to show:','ze_widgets' ); ?></label>
		<input class="tiny-text" id="<?php echo $this->get_field_id( 'number' ); ?>" name="<?php echo $this->get_field_name( 'number' ); ?>" type="number" step="1" min="1" value="<?php echo esc_html($number); ?>" size="3" />
		</p>

		<p>
		<input class="checkbox" type="checkbox"<?php checked( $show_title ); ?> id="<?php echo $this->get_field_id( 'show_title' ); ?>" name="<?php echo $this->get_field_name( 'show_title' ); ?>" />
		<label for="<?php echo $this->get_field_id( 'show_title' ); ?>"><?php esc_html_e( 'Display Title','ze_widgets' ); ?></label>
		</p>
		<p><input class="checkbox" type="checkbox"<?php checked( $show_date ); ?> id="<?php echo $this->get_field_id( 'show_date' ); ?>" name="<?php echo $this->get_field_name( 'show_date' ); ?>" />
		<label for="<?php echo $this->get_field_id( 'show_date' ); ?>"><?php esc_html_e( 'Display post date?','ze_widgets' ); ?></label></p>

		<p><input class="checkbox" type="checkbox"<?php checked( $show_excerpt ); ?> id="<?php echo $this->get_field_id( 'show_excerpt' ); ?>" name="<?php echo $this->get_field_name( 'show_excerpt' ); ?>" />
		<label for="<?php echo $this->get_field_id( 'show_excerpt' ); ?>"><?php esc_html_e( 'Display Excerpt','ze_widgets' ); ?></label></p>

		<p><input class="checkbox" type="checkbox"<?php checked( $show_thumbnail ); ?> id="<?php echo $this->get_field_id( 'show_thumbnail' ); ?>" name="<?php echo $this->get_field_name( 'show_thumbnail' ); ?>" />
		<label for="<?php echo $this->get_field_id( 'show_thumbnail' ); ?>"><?php esc_html_e( 'Display Thumbanil','ze_widgets' ); ?></label></p>

		<p>
		<input class="checkbox" type="checkbox"<?php checked( $show_categoriess ); ?> id="<?php echo $this->get_field_id( 'show_categoriess' ); ?>" name="<?php echo $this->get_field_name( 'show_categoriess' ); ?>" />
		<label for="<?php echo $this->get_field_id( 'show_categoriess' ); ?>"><?php esc_html_e( 'Display Post Category','ze_widgets' ); ?></label>
		</p>
		<p>
		<label for="<?php echo $this->get_field_id( 'excerptlength' ); ?>"><?php esc_html_e( 'Excerpt Lenght:','ze_widgets' ); ?></label>
		<input class="tiny-text" id="<?php echo $this->get_field_id( 'excerptlength' ); ?>" name="<?php echo $this->get_field_name( 'excerptlength' ); ?>" type="excerptlength" step="1" min="1" value="<?php echo esc_html($excerptlength); ?>" size="3" />
		</p>
		<p>
		<label for="<?php echo $this->get_field_id('text'); ?>"><?php esc_html_e('Layout','ze_widgets'); ?> 

		<select class='widefat' id="<?php echo $this->get_field_id('layouts'); ?>"
		name="<?php echo $this->get_field_name('layouts'); ?>" type="text">

		<option value='defaultlayout'<?php echo ($layouts=='defaultlayout')?'selected':''; ?>>
		<?php esc_html_e('Default Layout','ze_widgets'); ?>
		</option>

		<option value='corporate-flooter-1'<?php echo ($layouts=='corporate-flooter-1')?'selected':''; ?>>
		<?php esc_html_e('Corporate flooter 1','ze_widgets'); ?>
		</option>

		<option value='fashion-footer-1'<?php echo ($layouts=='fashion-footer-1')?'selected':''; ?>>
		<?php esc_html_e('Fashion footer 1','ze_widgets'); ?>
		</option> 

		<option value='salon-footer-1'<?php echo ($layouts=='salon-footer-1')?'selected':''; ?>>
		<?php esc_html_e('Salon footer 1','ze_widgets'); ?>
		</option> 

		<option value='footer-1'<?php echo ($layouts=='footer-1')?'selected':''; ?>>
		<?php esc_html_e('Footer layout 1','ze_widgets'); ?>
		</option> 

		<option value='footer-2'<?php echo ($layouts=='footer-2')?'selected':''; ?>>
		<?php esc_html_e('Footer layout 2','ze_widgets'); ?>
		</option> 

		<option value='footer-3'<?php echo ($layouts=='footer-3')?'selected':''; ?>>
		<?php esc_html_e('Footer layout 3','ze_widgets'); ?>
		</option> 

		</select>                
		</label>
		</p>

		<p>
		<label for="<?php echo $this->get_field_id('text'); ?>"><?php esc_html_e('Date formats','ze_widgets'); ?> 

		<select class='widefat' id="<?php echo $this->get_field_id('date_formats'); ?>"
		name="<?php echo $this->get_field_name('date_formats'); ?>" type="text">

		<option value='defaultlayout'<?php echo ($date_formats=='defaultlayout')?'selected':''; ?>>
		<?php esc_html_e('Layout (Aug 12 | 2017)','ze_widgets'); ?>
		</option>

		<option value='layout-2'<?php echo ($date_formats=='layout-2')?'selected':''; ?>>
		<?php esc_html_e('Layout (August 12)','ze_widgets'); ?>
		</option>

		<option value='layout-3'<?php echo ($date_formats=='layout-3')?'selected':''; ?>>
		<?php esc_html_e('Layout (12 August 2017)','ze_widgets'); ?>
		</option>

		</select>                
		</label>
		</p>


<?php
	}
}
register_widget('ze_recent_post_widget');