<?php
	class ze_creative_recent_post extends WP_Widget
		{
			function __construct()
			{
				$widget_ops = array('description' => 'Displays Category Images and Additional Information');
				$control_ops = array('width' => 400, 'height' => 600);
				parent::__construct(false,$name='ZE Creative Recent Posts',$widget_ops,$control_ops);
			}
		
			/* Displays the Widget in the front-end */
			function widget($args, $instance)
			{
				extract($args);
				
				$title = apply_filters( 'widget_title', empty( $instance['title'] ) ? 'From the Blog' : esc_html( strip_tags($instance['title']) ) );
				$recentPost = empty($instance['recentPost']) ? '' : strip_tags($instance['recentPost']);
				$no_of_post = empty($instance['no_of_post'])? 0:  strip_tags($instance['no_of_post']);
				$allowed_tags_before_after=array('div' => array('class'=>array(),'id'=>array()),'h3'=>array('class'=>array()),'span'=>array());
				
				echo wp_kses($before_widget,$allowed_tags_before_after);	
				
				if ( $title )
				echo wp_kses($before_title . $title . $after_title,$allowed_tags_before_after);
				
							
				$recent_posts = wp_get_recent_posts(array('post_status'=>'publish','numberposts' =>$no_of_post), OBJECT);					
				if(count($recent_posts) > 0):
		?>
		<ul class="image-stream-wrapper<?php echo ($args['id']!='sidebar-1' ? ' col-md-12' : ''); ?> postthumb">
		<?php
			foreach($recent_posts as $post)
			{						
				if($args['id']=='sidebar-1')
				{
					?>                	
					<li>
						<figure class="<?php echo esc_attr($post->post_title); ?>" data-id="<?php echo esc_attr($post->ID); ?>">
							<?php  
							$format=get_post_format($post->ID );								
							switch($format)
							{
								case 'aside':
								$fa_icon = 'fa-bars';
								break;	
								case 'video':
								$fa_icon = 'fa-caret-square-o-right';
								break;
								case 'image':
								$fa_icon = 'fa-camera';
								break;

								case 'gallery':
								$fa_icon = 'fa-image';
								break;

								case 'audio':
								$fa_icon = 'fa-music';
								break;
								default :
								$fa_icon = 'fa-comment';
								break;
							}
							?>
							<figcaption>
								<a href="<?php echo get_permalink( $post->ID ); ?>"><i class="fa <?php echo esc_attr($fa_icon); ?>"></i> <?php echo esc_html($post->post_title); ?></a>
							</figcaption>
						</figure>                                
					</li>
					<?php		
				}
				else
				{
					/********************  FOR FOOTER *******************/
					?>
					<figure class="<?php echo esc_attr($post->post_title); ?>" data-id="<?php echo esc_attr($post->ID); ?>">
						<a href="<?php echo get_permalink( $post->ID ); ?>"><?php echo esc_html($post->post_title); ?></a>
					</figure>
					<?php		
				}

			}//end of foreach
			?>
		</ul>		
		<?php
				endif;								
				echo wp_kses($after_widget,$allowed_tags_before_after);	
			}
		
	/*Saves the settings. */
	function update($new_instance, $old_instance){
	$instance = $old_instance;
	$instance['title'] = stripslashes($new_instance['title']);
	$instance['no_of_post'] = strip_tags($new_instance['no_of_post']);
	$instance['recentPost'] = sanitize_text_field($new_instance['recentPost']);
	return $instance;
	}

	/*Creates the form for the widget in the back-end. */
	function form($instance){
	//Defaults
	$instance = wp_parse_args( (array) $instance, array( 'title'=>'Recent Post', 'recentPost'=>'' ,'no_of_post'=>'') );
	$recentPost = $instance['recentPost'];
	$title = strip_tags($instance['title']);
	$no_of_post = strip_tags($instance['no_of_post']);
	$args = array(
	'orderby'            => 'name', 
	'order'              => 'ASC',
	'hide_empty'         => 1, 
	'selected'           => $recentPost,
	'name'               => $this->get_field_name('recentPost'),
	'id'                 => $this->get_field_id('recentPost'),
	'class'              => 'postform',
	);

	# Title
	echo '<p><label for="' . esc_attr($this->get_field_id('title')) . '">' . 'Title:' . '</label><input class="widefat" id="' . esc_attr($this->get_field_id('title')) . '" name="' . esc_attr($this->get_field_name('title')) . '" type="text" value="' . esc_html($title) . '" /></p>';
	echo '<p><label for="' . esc_attr($this->get_field_id('no_of_post')) . '">' . 'No of posts to Show:' . '</label><input class="widefat" id="' . esc_attr($this->get_field_id('no_of_post')) . '" name="' . esc_attr($this->get_field_name('no_of_post')) . '" type="text" size="3" value="' . esc_attr($no_of_post) . '" /></p>';

	}			

	}
	/*
	* Widget Register 
	*/
	register_widget('ze_creative_recent_post' );