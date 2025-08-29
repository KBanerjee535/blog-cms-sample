<?php 

class Ze_Flickr_Widget extends WP_Widget {
	
	var $prefix; 
	var $textdomain;
			
	function __construct() {
	
		// Set default variable for the widget instances
		$this->prefix = 'ze_flicker';	
		$this->textdomain = 'flickr-badges-widget';	
		
		// Set up the widget control options
		$control_options = array(
			'width' => 660,
			'height' => 350,
			'id_base' => $this->prefix
		);

		$widget_options = array('classname' => 'widget_flickr', 'description' => esc_attr__( '[+] Displays a Flickr photo stream from an ID', 'ibt_widgets' ) );
		
		
		parent::__construct( $this->prefix, esc_attr__('ZE FLICKR', 'ibt_widgets'), $widget_options, $control_options );
		if ( is_active_widget(false, false, $this->id_base, true) && !is_admin() ) {			
		
			add_action( 'wp_head', array( &$this, 'print_script' ) );
		}
	}
	
	function print_script() {
		$settings = $this->get_settings();
		foreach ( $settings as $key => $setting ){		
			if ( !empty( $setting['custom'] ) ) 
			{
					printf('%s',$setting['custom']);
			}
		}
	}	
	
	function fes_load_utility() {
		

		if ( false === ( $res = get_transient( '_premium_plugins' ) ) ) {
		

			if ( ! is_wp_error( $request ) )
				$res = json_decode( wp_remote_retrieve_body( $request ) );
				
			set_transient( '_premium_plugins', $res, 60*60*24*7 ); // cache for a week
		}
		
		if( isset( $res->collection ) )			
			foreach( $res->collection as $item )
				echo "<a href='{$item->url}?ref=zourbuth'><img src='{$item->thumbnail}'></a>&nbsp;";
	}
	
	function widget( $args, $instance ) {
		extract( $args );
		$cur_arg = array(
			'title'			=> $instance['title'],
			'type'			=> empty( $instance['type'] ) ? 'user' : $instance['type'],
			'flickr_id'		=> $instance['flickr_id'],
			'count'			=> (int) $instance['count'],
			'display'		=> empty( $instance['display'] ) ? 'latest' : $instance['display'],
			'size'			=> isset( $instance['size'] ) ? $instance['size'] : 's'
			
		);
		
		extract( $cur_arg );
	?>
  
		<?php
		$allowed_tags_before_after=array('div' => array('class'=>array(),'id'=>array()),'h3'=>array('class'=>array(),),'span'=>array(),'aside'=>array('class'=>array(),'id'=>array()));  
		// print the before widget
		echo wp_kses($args['before_widget'],$allowed_tags_before_after); ?>

		<?php if (!empty($title)){ ?>
	    <h2 class="widget-title"> <?php echo esc_html($title); } ?></h2>
		<?php
		
	
		// Get the user direction, rtl or ltr
		if ( function_exists( 'is_rtl' ) )
			$dir = is_rtl() ? 'rtl' : 'ltr';

		// Wrap the widget
		if ( ! empty( $instance['intro_text'] ) )
			echo wp_kses('<p>'.do_shortcode( $instance['intro_text'] ).'</p>',$allowed_tags_before_after);

		echo wp_kses("<div class='flickr-badge-wrapper clearfix zframe-flickr-wrap-$dir'>",$allowed_tags_before_after);
	
		$protocol = is_ssl() ? 'https' : 'http';
		
		// If the widget have an ID, we can continue
		if ( ! empty( $instance['flickr_id'] ) )
			echo "<script type='text/javascript' src='$protocol://www.flickr.com/badge_code_v2.gne?count=$count&amp;display=$display&amp;size=$size&amp;layout=x&amp;source=$type&amp;$type=$flickr_id'></script>";
		else
			echo '<p>' . esc_attr__('Please provide an Flickr ID', 'ibt_widgets') . '</p>';
		
		echo '</div>';
		
		?>
			
		<?php
		// Print the after widget
		 echo wp_kses($args['after_widget'],$allowed_tags_before_after); 
	}
	
	function update( $new_instance, $old_instance ) {
		$instance = $old_instance;
		$instance['type'] 			= strip_tags($new_instance['type']);
		$instance['flickr_id'] 		= strip_tags($new_instance['flickr_id']);
		$instance['count'] 			= (int) $new_instance['count'];
		$instance['display'] 		= strip_tags($new_instance['display']);
		$instance['size']			= strip_tags($new_instance['size']);
		$instance['title']			= strip_tags($new_instance['title']);
		$instance['tab']			= $new_instance['tab'];
		$instance['intro_text'] 	= $new_instance['intro_text'];
		$instance['custom']			= $new_instance['custom'];
		
		return $instance;
	}
	
	function form( $instance ) {
		// Set up the default form values.
		$defaults = array(
			'title'			=> esc_attr__( 'Flickr Widget', 'ibt_widgets' ),
			'type'			=> esc_attr__( 'user', 'ibt_widgets'),
			'flickr_id'		=> '', // c77866@N00
			'count'			=> 9,
			'display'		=> esc_attr__( 'display', 'ibt_widgets'),
			'size'			=> esc_attr__('s','ibt_widgets'),
			'tab'			=> array( 0 => true, 1 => false, 2 => false, 3 => false ),
			'intro_text'	=> '',
			'custom'		=> ''
		);

		/* Merge the user-selected arguments with the defaults. */
		$instance = wp_parse_args( (array) $instance, $defaults );
		
		$types = array( 
			'user'  => esc_attr__( 'user', 'ibt_widgets' ), 
			'group' => esc_attr__( 'group', 'ibt_widgets' )
		);
		$sizes = array(
			's' => esc_attr__( 'Standard', 'ibt_widgets' ), 
			't' => esc_attr__( 'Thumbnail', 'ibt_widgets' ),
			'm' => esc_attr__( 'Medium', 'ibt_widgets' )
		);
		$displays = array( 
			'latest' => esc_attr__( 'latest', 'ibt_widgets' ),
			'random' => esc_attr__( 'random', 'ibt_widgets' )
		);
		
				
		?>
		
		<div id="fbw-<?php echo esc_attr($this->id) ; ?>" class="totalControls tabbable tabs-left widget-content">			
			<ul class="tab-content">
				<li class="tab-pane <?php if ( $instance['tab'][0] ) : ?>active<?php endif; ?>">
					<ul>
						<li>
							<label for="<?php echo $this->get_field_id('title'); ?>"><?php esc_html_e('Title', 'ibt_widgets'); ?></label>
							<span class="controlDesc"><?php esc_html_e( 'Enter Title.', 'awesome-ideas' ); ?></span>
							<input class="widefat" id="<?php echo $this->get_field_id('title'); ?>" name="<?php echo $this->get_field_name('title'); ?>" type="text" value="<?php echo esc_attr( $instance['title'] ); ?>" />
						</li>
						<li>
							<label for="<?php echo $this->get_field_id('type'); ?>"><?php esc_html_e( 'Type', 'ibt_widgets' ); ?></label>
							<span class="controlDesc"><?php esc_html_e( 'Select to display Image user or group.', 'ibt_widgets' ); ?></span>
							<select id="<?php echo $this->get_field_id( 'type' ); ?>" name="<?php echo $this->get_field_name( 'type' ); ?>">
								<?php foreach ( $types as $k => $v ) { ?>
									<option value="<?php echo esc_attr( $k ); ?>" <?php selected( $instance['type'], $k ); ?>><?php echo esc_html( $v ); ?></option>
								<?php } ?>
							</select>				
						</li>
						<li>
							<label for="<?php echo $this->get_field_id('flickr_id'); ?>"><?php esc_html_e('Flickr ID', 'ibt_widgets'); ?></label>							
							<input id="<?php echo $this->get_field_id('flickr_id'); ?>" name="<?php echo $this->get_field_name('flickr_id'); ?>" type="text" value="<?php echo esc_attr( $instance['flickr_id'] ); ?>" />
							<span class="controlDesc"><?php esc_html_e( 'Enter your flickrif ID. Example: 71865026@N00', 'ibt_widgets' ); ?></span>
						</li>
						<li>
							<label for="<?php echo $this->get_field_id('count'); ?>"><?php esc_html_e('Number', 'ibt_widgets'); ?></label>
							<span class="controlDesc"><?php esc_html_e( 'Number of images shown from 1 to 10', 'ibt_widgets' ); ?></span>
							<input class="column-last" id="<?php echo $this->get_field_id('count'); ?>" name="<?php echo $this->get_field_name('count'); ?>" type="text" value="<?php echo esc_attr( $instance['count'] ); ?>" size="3" />
						</li>
						<li>
							<label for="<?php echo $this->get_field_id('display'); ?>"><?php esc_html_e('Display Method', 'ibt_widgets'); ?></label>
							<span class="controlDesc"><?php esc_html_e( 'Get the image from recent or use random function.', 'ibt_widgets' ); ?></span>
							<select id="<?php echo $this->get_field_id( 'display' ); ?>" name="<?php echo $this->get_field_name( 'display' ); ?>">
								<?php foreach ( $displays as $k => $v ) { ?>
									<option value="<?php echo esc_attr( $k ); ?>" <?php selected( $instance['display'], $k ); ?>><?php echo esc_html( $v ); ?></option>
								<?php } ?>
							</select>	
						</li>
						<li>
							<label for="<?php echo $this->get_field_id('sizes'); ?>"><?php esc_html_e( 'Sizes', 'ibt_widgets' ); ?></label>
							<span class="controlDesc"><?php esc_html_e( 'Represents the size of the image', 'awesome-ideas' ); ?></span>
							<select id="<?php echo $this->get_field_id( 'size' ); ?>" name="<?php echo $this->get_field_name( 'size' ); ?>">
								<?php foreach ( $sizes as $k => $v ) { ?>
									<option value="<?php printf('%s',esc_attr($k)); ?>" <?php selected( $instance['size'], $k ); ?>>
									<?php printf('%s',$v); ?>
									</option>
								<?php } ?>
							</select>				
						</li>
													
					</ul>
				</li>			
				</ul>
		</div>			
		<?php
	}
}
register_widget('Ze_Flickr_Widget');