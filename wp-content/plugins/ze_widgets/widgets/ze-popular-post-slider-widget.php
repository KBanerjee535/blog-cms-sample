<?php
/*

*/
class ze_popular_post_slider extends WP_Widget {
	public function __construct() {
		$widget_ops = array('classname' => 'ibt_popular_post_slider', 'description' => esc_html__( "Your site&#8217;s most recent Posts.",'ze_widgets') );
		parent::__construct('ibt-popular-post-slider', esc_html__('ZE Popular Post Slider','ze_widgets'), $widget_ops);
		$this->alt_option_name = 'ibt_popular_post_slider';
	}
	public function widget( $args, $instance ) {
		if ( ! isset( $args['widget_id'] ) ) {
			$args['widget_id'] = $this->id;
		}

		$title = ( ! empty( $instance['title'] ) ) ? $instance['title'] : esc_html__( 'Popular Artciles Slider','ze_widgets' );
		/** This filter is documented in wp-includes/widgets/class-wp-widget-pages.php */
		$title = apply_filters( 'widget_title', $title, $instance, $this->id_base );
		$number = ( ! empty( $instance['number'] ) ) ? absint( $instance['number'] ) : 5;
		if ( ! $number )
		$number = 5;
		$number_slide = ( ! empty( $instance['number_slide'] ) ) ? absint( $instance['number_slide'] ) : 5;
		if ( ! $number_slide )
		$number_slide = 1;
		$show_date = isset( $instance['show_date'] ) ? $instance['show_date'] : false;
		$show_categoriess = isset( $instance['show_categoriess'] ) ? $instance['show_categoriess'] : false;
		$post_title = isset( $instance['post_title'] ) ? $instance['post_title'] : false;
		$excerptlength = ( ! empty( $instance['excerptlength'] ) ) ? absint( $instance['excerptlength'] ) : 10;
		if ( ! $excerptlength )
		$excerptlength = 10;
		$show_excerpt = isset( $instance['show_excerpt'] ) ? $instance['show_excerpt'] : false;
		$image_size = empty($instance['image_size']) ? '' : $instance['image_size'];
		$show_widget_title = isset( $instance['show_widget_title'] ) ? $instance['show_widget_title'] : false;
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
		$popular = new WP_Query( apply_filters( 'widget_posts_args', array(
			'posts_per_page'      => $number,
			'no_found_rows'       => true,
			'post_status'         => 'publish',
			'ignore_sticky_posts' => true,
			'orderby' 						=> 'comment_count'
		) ) );
		if ($popular->have_posts()) :

		$allowed_tags_before_after=array('div' => array('class'=>array(),'id'=>array()),'h3'=>array('class'=>array(),),'span'=>array(),'aside'=>array('class'=>array(),'id'=>array()));  
		echo wp_kses(__($args['before_widget'],'ze_widgets'),$allowed_tags_before_after); 

		/*------widget title -----------*/
		if($show_widget_title )
		{
			if(trim($title)!='' )
			{ ?>		 
				<h5 class="widget-title"><?php echo esc_html__($title,'ze_widgets');?></h5>		 
			 		<?php 
			}
		} 
		/*------widget title -----------*/
		?>
		<div id="" class="slick-popular-articles" data-item="<?php echo esc_attr($number_slide); ?>">
			<?php while ( $popular->have_posts() ) : $popular->the_post(); ?>
				<div class="item">
					<!--tile-->
					<?php if($post_title) { ?>
						<a href="<?php the_permalink(); ?>"><?php get_the_title() ? the_title() : the_ID(); ?></a>
					<?php } ?>
					<!--tile-->

					<!--thumbnail-->
					<?php if (has_post_thumbnail()) : ?>
						<div class="post-thumbnail">
							<?php the_post_thumbnail($image_size , get_the_ID()); ?>
						</div>	
					<?php endif; ?>	
					<!--thumbnail-->

					<!--excerpt-->
					<?php if ( $show_excerpt ) : ?>
						<div class="widget_post-excerpt"> 
							<?php echo ze_excerpt($excerptlength); ?>
						</div>
					<?php endif; ?>
					<!--excerpt-->

					<!--date-->
					<?php if ( $show_date ) : ?>
					<span class="post-date"><?php echo get_the_date($date_formats_style);?></span>
					<?php endif; ?>
					<!--date-->
					<!--category-->
					<?php $category = get_the_category(get_the_ID());
					
					?>
					<?php if ( $show_categoriess ) : ?>
				        <span class="post-category">
					        <a href="<?php echo esc_url(get_category_link($category[0]->cat_ID)); ?>">
					        	<?php echo esc_html__($category[0]->cat_name,'ze_widgets'); ?> 
					        </a>
				        </span>
			        <?php endif; ?>    
			        <!--category-->
				
				</div>
			<?php endwhile; ?> <!--loop end-->
		</div>
			<?php echo wp_kses(__($args['after_widget'],'ze_widgets'),$allowed_tags_before_after); 
			wp_reset_postdata();
			endif; 
		}
	public function update( $new_instance, $old_instance ) {
		$instance = $old_instance;
		$instance['title'] = sanitize_text_field( $new_instance['title'] );
		$instance['number'] = (int) $new_instance['number'];
		$instance['number_slide'] = (int) $new_instance['number_slide'];
		$instance['show_date'] = isset( $new_instance['show_date'] ) ? (bool) $new_instance['show_date'] : false;
		$instance['show_categoriess'] = isset( $new_instance['show_categoriess'] ) ? (bool) $new_instance['show_categoriess'] : false;
		$instance['post_title'] = isset($new_instance['post_title']) ? (bool) $new_instance['post_title'] : false; 
		$instance['excerptlength'] = (int) $new_instance['excerptlength'];
		$instance['show_excerpt'] = isset( $new_instance['show_excerpt'] ) ? (bool) $new_instance['show_excerpt'] : false;
		$instance['image_size'] = $new_instance['image_size'];
		$instance['show_widget_title'] = isset( $new_instance['show_widget_title'] ) ? (bool) $new_instance['show_widget_title'] : false;
		$instance['date_formats'] = $new_instance['date_formats'];
		return $instance;
	} 
	public function form( $instance ) {
		$instance = wp_parse_args( (array) $instance, array( 'title' => '','date_formats' =>'defaultlayout' ) );
		$title     = isset( $instance['title'] ) ? esc_attr( $instance['title'] ) : '';
		$number    = isset( $instance['number'] ) ? absint( $instance['number'] ) : 5;
		$number_slide    = isset( $instance['number_slide'] ) ? absint( $instance['number_slide'] ) : 1;
		$show_date = isset( $instance['show_date'] ) ? (bool) $instance['show_date'] : false;
		$show_categoriess = isset( $instance['show_categoriess'] ) ? (bool) $instance['show_categoriess'] : false;
		$post_title = isset( $instance['post_title']) ? (bool) $instance['post_title'] : false;
		$excerptlength    = isset( $instance['excerptlength'] ) ? absint( $instance['excerptlength'] ) : 10;
		$show_excerpt = isset( $instance['show_excerpt'] ) ? (bool) $instance['show_excerpt'] : false;
		$image_size = isset( $instance['image_size'] ) ? esc_attr( $instance['image_size'] ) : 'thumbnail';
		$show_widget_title = isset( $instance['show_widget_title'] ) ? (bool) $instance['show_widget_title'] : true;
		$date_formats = $instance['date_formats']; 
	?>
		<p>
		<label for="<?php echo $this->get_field_id( 'title' ); ?>"><?php esc_html_e( 'Title:','ze_widgets' ); ?></label>
		<input class="widefat" id="<?php echo $this->get_field_id( 'title' ); ?>" name="<?php echo $this->get_field_name( 'title' ); ?>" type="text" value="<?php echo esc_html($title); ?>" />
		</p>
		<p>
		<input class="checkbox" type="checkbox"<?php checked( $show_widget_title ); ?> id="<?php echo $this->get_field_id( 'show_widget_title' ); ?>" name="<?php echo $this->get_field_name( 'show_widget_title' ); ?>" />
		<label for="<?php echo $this->get_field_id( 'show_widget_title' ); ?>"><?php esc_html_e( 'Display Widget Title','ze_widgets' ); ?></label>
		</p>		
		<p>
		<label for="<?php echo $this->get_field_id( 'number' ); ?>"><?php esc_html_e( 'Number of posts to show:','ze_widgets' ); ?></label>
		<input class="tiny-text" id="<?php echo $this->get_field_id( 'number' ); ?>" name="<?php echo $this->get_field_name( 'number' ); ?>" type="number" step="1" min="1" value="<?php echo esc_html($number); ?>" size="3" />
		</p>

		<p>
		<label for="<?php echo $this->get_field_id( 'number_slide' ); ?>"><?php esc_html_e( 'Number of slide to show:','ze_widgets' ); ?></label>
		<input class="tiny-text" id="<?php echo $this->get_field_id( 'number_slide' ); ?>" name="<?php echo $this->get_field_name( 'number_slide' ); ?>" type="number" step="1" min="1" value="<?php echo esc_html($number_slide); ?>" size="3" />
		</p>

		<p>
		<label for="<?php echo $this->get_field_id( 'excerptlength' ); ?>"><?php esc_html_e( 'Excerpt Lenght:','ze_widgets' ); ?></label>
		<input class="tiny-text" id="<?php echo $this->get_field_id( 'excerptlength' ); ?>" name="<?php echo $this->get_field_name( 'excerptlength' ); ?>" type="excerptlength" step="1" min="1" value="<?php echo esc_html($excerptlength); ?>" size="3" />
		</p>
		<p>
			<input class="checkbox" type="checkbox"<?php checked( $post_title ); ?> id="<?php echo $this->get_field_id( 'post_title' ); ?>" name="<?php echo $this->get_field_name( 'post_title' ); ?>" />
			<label for="<?php echo $this->get_field_id( 'post_title' ); ?>"><?php esc_html_e( 'Display Post Title','ze_widgets' ); ?></label>
		</p>
		<p>
		<input class="checkbox" type="checkbox"<?php checked( $show_date ); ?> id="<?php echo $this->get_field_id( 'show_date' ); ?>" name="<?php echo $this->get_field_name( 'show_date' ); ?>" />
		<label for="<?php echo $this->get_field_id( 'show_date' ); ?>"><?php esc_html_e( 'Display post date?','ze_widgets' ); ?></label>
		</p>
		<p>
			<input class="checkbox" type="checkbox"<?php checked( $show_categoriess ); ?> id="<?php echo $this->get_field_id( 'show_categoriess' ); ?>" name="<?php echo $this->get_field_name( 'show_categoriess' ); ?>" />
			<label for="<?php echo $this->get_field_id( 'show_categoriess' ); ?>"><?php esc_html_e( 'Display Post Category','ze_widgets' ); ?></label>
		</p>
		<p>
		<input class="checkbox" type="checkbox"<?php checked( $show_excerpt ); ?> id="<?php echo $this->get_field_id( 'show_excerpt' ); ?>" name="<?php echo $this->get_field_name( 'show_excerpt' ); ?>" />
		<label for="<?php echo $this->get_field_id( 'show_excerpt' ); ?>"><?php esc_html_e( 'Display Excerpt','ze_widgets' ); ?></label>
		</p>
		<p>
		<label for="<?php echo $this->get_field_id( 'title' ); ?>"><?php esc_html_e( 'Select Image Size :','ze_widgets' ); ?></label>
		<?php $image_sizes = get_intermediate_image_sizes(); 
		?>
		<select class='widefat' id="<?php echo $this->get_field_id( 'image_size' ); ?>" name="<?php echo $this->get_field_name('image_size'); ?>" type="text">
		<?php foreach ($image_sizes as $size_name): ?>
		<option <?php selected($size_name,  $image_size, true); ?> value="<?php printf(__( '%s', 'ze_widgets' ),$size_name); ?>" ><?php printf(__( '%s', 'ze_widgets' ),$size_name); ?></option>
		<?php endforeach; ?>
		</select>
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
/*
* Register widget 
*/
register_widget('ze_popular_post_slider');