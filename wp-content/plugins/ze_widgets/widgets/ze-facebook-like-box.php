<?php
/**
 * Widget API: ze_facebook_like_box
 */
		class ze_facebook_like_box extends WP_Widget{
    function __construct(){
		$widget_ops = array('description' => 'Displays Facebook Like Box');
		$control_ops = array('width' => 400, 'height' => 300);
		parent::__construct(false,$name='ZE Facebook Like box',$widget_ops,$control_ops);
    }

    public function ze_facebook_js() 
    { 
    	$local_langs=get_option('WPLANG');    	
    	?>
				<div id="fb-root"></div>
				<script>(function(d, s, id) {
				  var js, fjs = d.getElementsByTagName(s)[0];
				  if (d.getElementById(id)) return;
				  js = d.createElement(s); js.id = id;
				  js.src = "//connect.facebook.net/<?php echo $local_langs==''?'en_GB': $local_langs;?>/sdk.js#xfbml=1&version=v2.9";
				  fjs.parentNode.insertBefore(js, fjs);
				}(document, 'script', 'facebook-jssdk'));</script>
   		<?php  
 		}

	/* Displays the Widget in the front-end */
    function widget($args, $instance)
	{
		extract($args);
		
		$title = apply_filters( 'widget_title', empty( $instance['title'] ) ? 'Facebook like box' : strip_tags( $instance['title'] ) );
		$facebook_page_name = ( ! empty( $instance['facebook_page_name'] ) ) ? $instance['facebook_page_name'] : 'Itobuz';
		$show_friends_face = isset( $instance['show_friends_face'] ) ? $instance['show_friends_face'] : false;
		$adapt_width = isset( $instance['adapt_width'] ) ? $instance['adapt_width'] : false;
		$use_small_header = isset( $instance['use_small_header'] ) ? $instance['use_small_header'] : false;
		$show_timeline = isset( $instance['show_timeline'] ) ? $instance['show_timeline'] : false;
		$show_messages = isset( $instance['show_messages'] ) ? $instance['show_messages'] : false;
		$show_events = isset( $instance['show_events'] ) ? $instance['show_events'] : false;
		$hide_cover_pic = isset( $instance['hide_cover_pic'] ) ? $instance['hide_cover_pic'] : false;
		 $fbwidth = ( ! empty( $instance['fbwidth'] ) ) ? absint( $instance['fbwidth'] ) : '';
		if ( ! $fbwidth )
		$fbwidth = '';
	 $fbheight = ( ! empty( $instance['fbheight'] ) ) ? absint( $instance['fbheight'] ) : '';
		if ( ! $fbheight )
		$fbheight = '';
		add_action('wp_footer', array(&$this,'ze_facebook_js'));
		?>
		<?php 
		$allowed_tags_before_after=array('div' => array('class'=>array(),'id'=>array()),'h3'=>array('class'=>array(),),'span'=>array(),'aside'=>array('class'=>array(),'id'=>array()));  
		echo wp_kses(__($args['before_widget'],'ze_widgets'),$allowed_tags_before_after); 
		 ?>
		<?php 
		if(trim($title)!='' )
			{ ?>
		 		<h5 class="widget-title"><?php echo esc_html__($title,'ze_widgets');?></h5>  
			 <?php 
		 	} 
		 	
		 	?>
		 	<div class="fb-page" 
		 	data-href="https://www.facebook.com/<?php echo esc_html($facebook_page_name); ?>/" 
		 	data-tabs="<?php echo $show_timeline==1?'timeline':'';?> , <?php echo $show_messages==1?'messages':'';?>,<?php echo $show_events==1?'events':'';?>" 
		 	data-width="<?php echo esc_attr($fbwidth);?>" 
		 	data-height="<?php echo esc_attr($fbheight);?>" 
		 	data-small-header="<?php echo $use_small_header==1?'true':'false';?>" 
		 	data-adapt-container-width="<?php echo $adapt_width==1?'true':'false';?>" 
		 	data-hide-cover="<?php echo $hide_cover_pic==1?'true':'false';?>" 
		 	data-show-facepile="<?php echo $show_friends_face==1?'true':'false'; ?>" >
		 	</div>
		
		<?php 
			echo wp_kses($after_widget,$allowed_tags_before_after);	
		}

  	/*Saves the settings. */
    function update($new_instance, $old_instance){
		$instance = $old_instance;
		$instance['title'] = sanitize_text_field( $new_instance['title'] );
		$instance['facebook_page_name'] = sanitize_text_field( $new_instance['facebook_page_name'] );	
		$instance['show_friends_face'] = isset( $new_instance['show_friends_face'] ) ? (bool) $new_instance['show_friends_face'] : false;	
		$instance['adapt_width'] = isset( $new_instance['adapt_width'] ) ? (bool) $new_instance['adapt_width'] : false;
		$instance['use_small_header'] = isset( $new_instance['use_small_header'] ) ? (bool) $new_instance['use_small_header'] : false;
		$instance['show_timeline'] = isset( $new_instance['show_timeline'] ) ? (bool) $new_instance['show_timeline'] : false;
		$instance['show_messages'] = isset( $new_instance['show_messages'] ) ? (bool) $new_instance['show_messages'] : false;
		$instance['show_events'] = isset( $new_instance['show_events'] ) ? (bool) $new_instance['show_events'] : false;
		$instance['hide_cover_pic'] = isset( $new_instance['hide_cover_pic'] ) ? (bool) $new_instance['hide_cover_pic'] : false;
		$instance['fbwidth'] = (int) $new_instance['fbwidth'];
		$instance['fbheight'] = (int) $new_instance['fbheight'];
		return $instance;
	}

	/*Creates the form for the widget in the back-end. */
	function form($instance){
	$title     = isset( $instance['title'] ) ? esc_attr( $instance['title'] ) : '';
	$facebook_page_name     = isset( $instance['facebook_page_name'] ) ? esc_attr( $instance['facebook_page_name'] ) : 'Itobuz';
	$show_friends_face = isset( $instance['show_friends_face'] ) ? (bool) $instance['show_friends_face'] : true;
	$adapt_width = isset( $instance['adapt_width'] ) ? (bool) $instance['adapt_width'] : true;
	$use_small_header = isset( $instance['use_small_header'] ) ? (bool) $instance['use_small_header'] : false;
	$show_timeline = isset( $instance['show_timeline'] ) ? (bool) $instance['show_timeline'] : true;
	$show_events = isset( $instance['show_events'] ) ? (bool) $instance['show_events'] : false;
	$show_messages = isset( $instance['show_messages'] ) ? (bool) $instance['show_messages'] : false;
	$hide_cover_pic = isset( $instance['hide_cover_pic'] ) ? (bool) $instance['hide_cover_pic'] : false;
	$fbwidth    = isset( $instance['fbwidth'] ) ? absint( $instance['fbwidth'] ) : '';
	$fbheight    = isset( $instance['fbheight'] ) ? absint( $instance['fbheight'] ) : '';
	?>
		<p>
			<label for="<?php echo $this->get_field_id( 'title' ); ?>"><?php esc_html_e( 'Title:','ze_widgets' ); ?></label>
			<input class="widefat" id="<?php echo $this->get_field_id( 'title' ); ?>" name="<?php echo $this->get_field_name( 'title' ); ?>" type="text" value="<?php esc_html_e($title); ?>" />
		</p>
		<p>
		<label for="<?php echo $this->get_field_id( 'facebook_page_name' ); ?>"><?php esc_html_e( 'Facebook Page Name :','ze_widgets' ); ?><?php esc_html_e(' Eg: www.facebook.com/Itobuz/ So your page name would be : ','ze_widgets'); ?><b>Itobuz</b></label>
		<input class="widefat" id="<?php echo $this->get_field_id( 'facebook_page_nam	e' ); ?>" name="<?php echo $this->get_field_name( 'facebook_page_name' ); ?>" type="text" value="<?php esc_html_e($facebook_page_name); ?>" />
	</p>
	<p>
		<input class="checkbox" type="checkbox"<?php checked( $show_friends_face ); ?> id="<?php echo $this->get_field_id( 'show_friends_face' ); ?>" name="<?php echo $this->get_field_name( 'show_friends_face' ); ?>" />
		<label for="<?php echo $this->get_field_id( 'show_friends_face' ); ?>"><?php esc_html_e( 'Show Friends Faces','ze_widgets' ); ?></label>
	</p>
	<p>
			<input class="checkbox" type="checkbox"<?php checked( $adapt_width ); ?> id="<?php echo $this->get_field_id( 'adapt_width' ); ?>" name="<?php echo $this->get_field_name( 'adapt_width' ); ?>" />
			<label for="<?php echo $this->get_field_id( 'adapt_width' ); ?>"><?php esc_html_e( 'Adapt to plugin container width','ze_widgets' ); ?></label>
		</p>
		<p>
			<input class="checkbox" type="checkbox"<?php checked( $use_small_header ); ?> id="<?php echo $this->get_field_id( 'use_small_header' ); ?>" name="<?php echo $this->get_field_name( 'use_small_header' ); ?>" />
			<label for="<?php echo $this->get_field_id( 'use_small_header' ); ?>"><?php esc_html_e( 'Use Small Header','ze_widgets' ); ?></label>
		</p>
		<p>
			<input class="checkbox" type="checkbox"<?php checked( $hide_cover_pic ); ?> id="<?php echo $this->get_field_id( 'hide_cover_pic' ); ?>" name="<?php echo $this->get_field_name( 'hide_cover_pic' ); ?>" />
			<label for="<?php echo $this->get_field_id( 'hide_cover_pic' ); ?>"><?php esc_html_e( 'Hide Cover Photo','ze_widgets' ); ?></label>
		</p>

		<p>
			<label for="<?php echo $this->get_field_id( 'fbwidth' ); ?>"><?php esc_html_e( 'Width:','ze_widgets' ); ?></label>
			<input class="widefat" id="<?php echo $this->get_field_id( 'fbwidth' ); ?>" name="<?php echo $this->get_field_name( 'fbwidth' ); ?>" type="number" step="1" min="1" value="<?php esc_html_e($fbwidth); ?>" size="300" />
		</p>
		<p>
			<label for="<?php echo $this->get_field_id( 'fbheight' ); ?>"><?php esc_html_e( 'Height:','ze_widgets' ); ?></label>
			<input class="widefat" id="<?php echo $this->get_field_id( 'fbheight' ); ?>" name="<?php echo $this->get_field_name( 'fbheight' ); ?>" type="number" step="1" min="1" value="<?php esc_html_e($fbheight); ?>" size="300" />
		</p>
		<p>
		<?php esc_html_e('Select Tabs to be Shown','ze_widgets'); ?><br>
			<input class="checkbox" type="checkbox"<?php checked( $show_timeline ); ?> id="<?php echo $this->get_field_id( 'show_timeline' ); ?>" name="<?php echo $this->get_field_name( 'show_timeline' ); ?>" />
			<label for="<?php echo $this->get_field_id( 'show_timeline' ); ?>"><?php esc_html_e( 'Show Timeline','ze_widgets' ); ?></label>
		</p>
		<p>
			<input class="checkbox" type="checkbox"<?php checked( $show_messages ); ?> id="<?php echo $this->get_field_id( 'show_messages' ); ?>" name="<?php echo $this->get_field_name( 'show_messages' ); ?>" />
			<label for="<?php echo $this->get_field_id( 'show_messages' ); ?>"><?php esc_html_e( 'Show Messages','ze_widgets' ); ?></label>
		</p>
		<p>
			<input class="checkbox" type="checkbox"<?php checked( $show_events ); ?> id="<?php echo $this->get_field_id( 'show_events' ); ?>" name="<?php echo $this->get_field_name( 'show_events' ); ?>" />
			<label for="<?php echo $this->get_field_id( 'show_events' ); ?>"><?php esc_html_e( 'Show Events','ze_widgets' ); ?></label>
		</p>
<?php		
	}			
}
/*
* Register widget facebook like box
*/
register_widget('ze_facebook_like_box');