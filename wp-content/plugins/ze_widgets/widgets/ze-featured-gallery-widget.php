<?php
/**
 * Widget API: ze_post_featured_gallery
 */
		class ze_post_featured_gallery extends WP_Widget{
    function __construct(){
		$widget_ops = array('description' => 'Displays Category Images and Additional Information');
		$control_ops = array('width' => 400, 'height' => 300);
		parent::__construct(false,$name='ZE Post Image Gallery',$widget_ops,$control_ops);
    }

	/* Displays the Widget in the front-end */
    function widget($args, $instance)
	{
		extract($args);
		
		$title = apply_filters( 'widget_title', empty( $instance['title'] ) ? 'From the Blog' : strip_tags( $instance['title'] ) );
		$texttolink = apply_filters('ibt_text_Widget', empty($instance['texttolink']) ? '' : $instance['texttolink'], $instance);
    $customlink = apply_filters('ibt_text_Widget', empty($instance['customlink']) ? '' : $instance['customlink'], $instance);

		$streamImagesCat = empty($instance['streamImagesCat'] )? '' : strip_tags($instance['streamImagesCat']);
		$no_of_post = strip_tags($instance['no_of_post']);
		 $image_size = empty($instance['image_size']) ? '' : $instance['image_size'];
		 $slider_radio_buttons = empty($instance['slider_radio_buttons']) ? '' : $instance['slider_radio_buttons'];
		 $excerptlength = ( ! empty( $instance['excerptlength'] ) ) ? absint( $instance['excerptlength'] ) : 10;
		if ( ! $excerptlength )
		$excerptlength = 10;
		$show_post_title = isset( $instance['show_post_title'] ) ? $instance['show_post_title'] : false;
		$show_post_author_name = isset( $instance['show_post_author_name'] ) ? $instance['show_post_author_name'] : false;
		$show_date = isset( $instance['show_date'] ) ? $instance['show_date'] : false;
		$show_post_thumbnail = isset( $instance['show_post_thumbnail'] ) ? $instance['show_post_thumbnail'] : false;
		$show_post_excerpt = isset( $instance['show_post_excerpt'] ) ? $instance['show_post_excerpt'] : false;
		$show_widget_title = isset( $instance['show_widget_title'] ) ? $instance['show_widget_title'] : false;		
		$ibt_custom_class = apply_filters('ze_widgets', empty($instance['ibt_custom_class']) ? '' : $instance['ibt_custom_class'], $instance);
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
				<h5 class="widget-title"><?php echo esc_html__($title,'ze_widgets');?></h5>  
				<?php 
			} 
		}
		 	//echo $slider_radio_buttons;
		if(empty($no_of_post ) || $no_of_post=='')
		{
			$no_of_post=6;
		}	
		$slider_class='';	
		if($slider_radio_buttons == 'slider_radio_buttons_on')
		{
			$slider_class ='post-fratured-gallery-slider slider';
		}
		
		$catquery = new WP_Query('cat='.$streamImagesCat.'&posts_per_page='.$no_of_post);
		if(count($catquery->posts) > 0):
		?>
		<div class="<?php echo esc_attr($slider_class); ?> <?php echo esc_attr($ibt_custom_class); ?>">
					<?php
						while($catquery->have_posts()) : $catquery->the_post();
						?> 
						<div class="item" data-id="<?php echo get_the_ID(); ?>">
			             <?php 
									if (has_post_thumbnail())
									{ ?>
										<?php if ( $show_post_thumbnail )
										{ ?>
											<a href="<?php the_permalink(); ?>">
											<?php the_post_thumbnail($image_size , get_the_ID());?>
											</a>
											<?php 
										}
									} ?>
									<?php 
									if($show_post_title) :
										the_title( '<h3 class="entry-title"><a href="' . get_the_permalink() . '">', '</a></h3>' );
									endif;
									?>
									<?php if($show_post_author_name): ?>	
										<a href="<?php echo get_author_posts_url(get_the_author_meta('ID')); ?>">		            
											<?php echo get_the_author(); ?>
										</a>
									<?php endif; ?>

									<?php if($show_date): ?>
									<span class="post-date"><?php echo get_the_date('F j Y'); ?></span>
									<?php endif; ?>

									<?php if($show_post_excerpt) : ?>
									<?php echo ze_excerpt($excerptlength); ?>
									<?php endif; ?>			            
			            </div>				       
			        	<?php		
			        
						endwhile;			
			    ?>
			    <?php  if($texttolink != '' )
  					{  ?>
			        <div class="custmlink">
			          <a href="<?php echo esc_url($customlink); ?>"><?php printf(__('%s','ze_widgets'),$texttolink);?></a>
			        </div>
			        <?php 
			      }
					?>
		  </div>

			<?php
			endif;		
			echo wp_kses($after_widget,$allowed_tags_before_after);	
		}

  	/*Saves the settings. */
    function update($new_instance, $old_instance){
		$instance = $old_instance;
		$instance['title'] = strip_tags($new_instance['title']);
		$instance['image_size'] = $new_instance['image_size'];
		$instance['slider_radio_buttons'] = $new_instance['slider_radio_buttons'];
		$instance['texttolink'] = strip_tags($new_instance['texttolink']);
    $instance['customlink'] = strip_tags($new_instance['customlink']);
		$instance['no_of_post'] = strip_tags($new_instance['no_of_post']);
		$instance['streamImagesCat'] = strip_tags($new_instance['streamImagesCat']);
		$instance['excerptlength'] = (int) $new_instance['excerptlength'];
		$instance['show_post_title'] = isset( $new_instance['show_post_title'] ) ? (bool) $new_instance['show_post_title'] : false;
		$instance['show_post_author_name'] = isset( $new_instance['show_post_author_name'] ) ? (bool) $new_instance['show_post_author_name'] : false;
		$instance['show_date'] = isset( $new_instance['show_date'] ) ? (bool) $new_instance['show_date'] : false;
		$instance['show_post_thumbnail'] = isset( $new_instance['show_post_thumbnail'] ) ? (bool) $new_instance['show_post_thumbnail'] : false;
		$instance['show_post_excerpt'] = isset( $new_instance['show_post_excerpt'] ) ? (bool) $new_instance['show_post_excerpt'] : false;
		$instance['show_widget_title'] = isset( $new_instance['show_widget_title'] ) ? (bool) $new_instance['show_widget_title'] : false;
		$instance['ibt_custom_class'] 	= sanitize_text_field( $new_instance['ibt_custom_class'] );
		return $instance;
	}

	/*Creates the form for the widget in the back-end. */
	function form($instance){
	//Defaults
	$instance = wp_parse_args( (array) $instance, array( 'title'=> esc_html__('From the Blog','ze_widgets'), 'streamImagesCat'=>'','no_of_post'=>'' ) );
	$streamImagesCat = $instance['streamImagesCat'];
	$title = strip_tags($instance['title']);
	$image_size = isset( $instance['image_size'] ) ? esc_attr( $instance['image_size'] ) : 'thumbnail'; 
	$slider_radio_buttons = isset( $instance['slider_radio_buttons'] ) ? esc_attr( $instance['slider_radio_buttons'] ) : 'slider_radio_buttons_on'; 
	$texttolink     = isset( $instance['texttolink'] ) ? esc_attr( $instance['texttolink'] ) : ''; 
	$customlink     = isset( $instance['customlink'] ) ? esc_attr( $instance['customlink'] ) : ''; 
	$no_of_post = strip_tags($instance['no_of_post']);
	$excerptlength    = isset( $instance['excerptlength'] ) ? absint( $instance['excerptlength'] ) : 10;
	$show_post_title = isset( $instance['show_post_title'] ) ? (bool) $instance['show_post_title'] : true;
	$show_post_author_name = isset( $instance['show_post_author_name'] ) ? (bool) $instance['show_post_author_name'] : true;
	$show_date = isset( $instance['show_date'] ) ? (bool) $instance['show_date'] : true;
	$show_post_thumbnail = isset( $instance['show_post_thumbnail'] ) ? (bool) $instance['show_post_thumbnail'] : true;
	$show_widget_title = isset( $instance['show_widget_title'] ) ? (bool) $instance['show_widget_title'] : true;
	$show_post_excerpt = isset( $instance['show_post_excerpt'] ) ? (bool) $instance['show_post_excerpt'] : false;
	$ibt_custom_class     	= isset( $instance['ibt_custom_class'] ) ? esc_attr( $instance['ibt_custom_class'] ) : '';
	$args = array(
				'orderby'            => 'name', 
				'order'              => 'ASC',
				'hide_empty'         => 1, 
				'selected'           => $streamImagesCat,
				'name'               => $this->get_field_name('streamImagesCat'),
				'id'                 => $this->get_field_id('streamImagesCat'),
				'class'              => 'widefat',
			);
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
		<input class="checkbox" type="checkbox"<?php checked( $show_post_title ); ?> id="<?php echo $this->get_field_id( 'show_post_title' ); ?>" name="<?php echo $this->get_field_name( 'show_post_title' ); ?>" />
		<label for="<?php echo $this->get_field_id( 'show_post_title' ); ?>"><?php esc_html_e( 'Display post Title','ze_widgets' ); ?></label>
		</p>
		<p>
		<input class="checkbox" type="checkbox"<?php checked( $show_post_thumbnail ); ?> id="<?php echo $this->get_field_id( 'show_post_thumbnail' ); ?>" name="<?php echo $this->get_field_name( 'show_post_thumbnail' ); ?>" />
		<label for="<?php echo $this->get_field_id( 'show_post_thumbnail' ); ?>"><?php esc_html_e( 'Display post Thumbnail?','ze_widgets' ); ?></label>
		</p>

		<p>
		<input class="checkbox" type="checkbox"<?php checked( $show_post_author_name ); ?> id="<?php echo $this->get_field_id( 'show_post_author_name' ); ?>" name="<?php echo $this->get_field_name( 'show_post_author_name' ); ?>" />
		<label for="<?php echo $this->get_field_id( 'show_post_author_name' ); ?>"><?php esc_html_e( 'Display post author Name','ze_widgets' ); ?></label>
		</p>
		<p>
		<input class="checkbox" type="checkbox"<?php checked( $show_date ); ?> id="<?php echo $this->get_field_id( 'show_date' ); ?>" name="<?php echo $this->get_field_name( 'show_date' ); ?>" />
		<label for="<?php echo $this->get_field_id( 'show_date' ); ?>"><?php esc_html_e( 'Display post date?','ze_widgets' ); ?></label>
		</p>
		<p>
		<input class="checkbox" type="checkbox"<?php checked( $show_post_excerpt); ?> id="<?php echo $this->get_field_id( 'show_post_excerpt' ); ?>" name="<?php echo $this->get_field_name( 'show_post_excerpt' ); ?>" />
		<label for="<?php echo $this->get_field_id( 'show_post_excerpt' ); ?>"><?php esc_html_e( 'Display post excerpt','ze_widgets' ); ?></label>
		</p>	
		<p>
			<label for="<?php echo $this->get_field_id('slider_radio_buttons'); ?>">
				<?php esc_html_e('Slider ON :','ze_widgets'); ?>
				<input class="" id="<?php echo $this->get_field_id('slider_radio_buttons_on'); ?>" name="<?php echo $this->get_field_name('slider_radio_buttons'); ?>" type="radio" value="slider_radio_buttons_on" <?php if($slider_radio_buttons === 'slider_radio_buttons_on'){ echo 'checked="checked"'; } ?> />
			</label><br>
			<label for="<?php echo $this->get_field_id('slider_radio_buttons'); ?>">
				<?php esc_html_e('Slider OFF :','ze_widgets'); ?>
				<input class="" id="<?php echo $this->get_field_id('slider_radio_buttons_off'); ?>" name="<?php echo $this->get_field_name('slider_radio_buttons'); ?>" type="radio" value="slider_radio_buttons_off" <?php if($slider_radio_buttons === 'slider_radio_buttons_off'){ echo 'checked="checked"'; } ?> />
			</label>
		</p>
		<p>
			<label for="<?php echo $this->get_field_id( 'title' ); ?>"><?php echo esc_html( 'Select Image Size :','ze_widgets' ); ?></label>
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
			<label for="<?php echo $this->get_field_id( 'no_of_post' ); ?>"><?php esc_html_e( 'Number of posts to show:','ze_widgets' ); ?></label>
			<input class="tiny-text" id="<?php echo $this->get_field_id( 'no_of_post' ); ?>" name="<?php echo $this->get_field_name( 'no_of_post' ); ?>" type="no_of_post" step="1" min="1" value="<?php echo esc_html($no_of_post); ?>" size="3" />
		</p>
		<p>
			<label for="<?php esc_attr($this->get_field_id('streamImagesCat'));?> "> <?php esc_html_e( 'Category:','ze_widgets' ); ?></label><br> <?php wp_dropdown_categories($args); ?>
		</p>
		<p>
		<label for="<?php echo $this->get_field_id( 'excerptlength' ); ?>"><?php esc_html_e( 'Excerpt Lenght:','ze_widgets' ); ?></label>
		<input class="tiny-text" id="<?php echo $this->get_field_id( 'excerptlength' ); ?>" name="<?php echo $this->get_field_name( 'excerptlength' ); ?>" type="excerptlength" step="1" min="1" value="<?php echo esc_html($excerptlength); ?>" size="3" />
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
			<input class="widefat" id="<?php echo esc_attr($this->get_field_id( 'customlink' )); ?>" name="<?php echo esc_attr($this->get_field_name( 'customlink' )); ?>" type="text" value="<?php printf(__('%s','ze_widgets'),$customlink); ?>" />
		</p>
		<p>
		<label for="<?php echo $this->get_field_id( 'ibt_custom_class' ); ?>"><?php esc_html_e( 'Enter custom class','ze_widgets' ); ?>
		</label>
		<input class="widefat" id="<?php echo esc_attr($this->get_field_id('ibt_custom_class')); ?>" name="<?php echo esc_attr($this->get_field_name( 'ibt_custom_class')); ?>" type="text" value="<?php printf(__('%s','ze_widgets'),$ibt_custom_class); ?>" />
		</p>
<?php		
	}			
}
/*
* Register widget video sidebar 
*/
register_widget('ze_post_featured_gallery');