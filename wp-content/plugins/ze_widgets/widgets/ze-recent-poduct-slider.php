<?php
/*

*/
if (!class_exists( 'WooCommerce' ) ) {
	return;
}
class ze_recent_product_slider extends WP_Widget {

	/**
	 * Sets up a new woocommerce Product widget instance.
	 */
	public function __construct() {
		$widget_ops = array(
			'classname' => 'widget_product_sider_entries',
			'description' => __( 'woocommerce Product Slider' ),
			'customize_selective_refresh' => true,
		);
		parent::__construct( 'recent-product-slide', __( 'ZE Recent Product Slider' ), $widget_ops );
		$this->alt_option_name = 'widget_product_sider_entries';
	}

	/**
	 * Outputs the content for the current woocommerce Product widget instance.
	 */
	public function widget( $args, $instance ) {
		if ( ! isset( $args['widget_id'] ) ) {
			$args['widget_id'] = $this->id;
		}

		$title = ( ! empty( $instance['title'] ) ) ? $instance['title'] : __( 'Recent Posts' );

		/** This filter is documented in wp-includes/widgets/class-wp-widget-pages.php */
		$title = apply_filters( 'widget_title', $title, $instance, $this->id_base );
		$number = ( ! empty( $instance['number'] ) ) ? absint( $instance['number'] ) : 5;
		if ( ! $number )
			$number = 5;
		$number_product_per_slide = ( ! empty( $instance['number_product_per_slide'] ) ) ? absint( $instance['number_product_per_slide'] ) : 1;
		if ( ! $number_product_per_slide )
			$number_product_per_slide = 1;
		$show_product_thumbnail = isset( $instance['show_product_thumbnail'] ) ? $instance['show_product_thumbnail'] : false;
		$show_product_rating = isset( $instance['show_product_rating'] ) ? $instance['show_product_rating'] : false;
		$show_product_review_count = isset( $instance['show_product_review_count'] ) ? $instance['show_product_review_count'] : false;
		$show_product_sale_badge = isset( $instance['show_product_sale_badge'] ) ? $instance['show_product_sale_badge'] : false;
		$ibtcatname = empty($instance['ibtcatname']) ? '' : $instance['ibtcatname'];
		$image_size = empty($instance['image_size']) ? '' : $instance['image_size'];
		$select_pagination = empty($instance['select_pagination']) ? '' : $instance['select_pagination'];
		/**
		 * Filter the arguments for the woocommerce Product widget.
		 * array $args An array of arguments used to retrieve the woocommerce Product.
		 */
			global $post;
			$query_args = array( 'post__not_in' => array( $post->ID ), 'posts_per_page' => $number, 'no_found_rows' => 1, 'post_status' => 'publish', 'post_type' => 'product', 'tax_query' => array( 
			array(
			'taxonomy' => 'product_cat',
			'field' => 'id',
			'terms' => $ibtcatname
			)));
			$r = new WP_Query($query_args);
			if ($r->have_posts()):
			?>
			<?php 
			$allowed_tags_before_after=array('div' => array('class'=>array(),'id'=>array()),'h3'=>array('class'=>array(),),'span'=>array(),'aside'=>array('class'=>array(),'id'=>array()));  
	    echo wp_kses(__($args['before_widget'],'ze_widgets'),$allowed_tags_before_after);  
     	if ( $title ) 
			{ ?>
				<h2 class="widget-title"><?php printf(__('%s','ze_widgets'),$title); ?></h2>  
				<?php 
			} 
   		?>
			<div id="product-<?php echo esc_attr( $args['widget_id'] ); ?>" class="widget-product-slick-slider" data-slidepagenation='<?php echo esc_attr($select_pagination); ?>' data-item="<?php echo esc_attr($number_product_per_slide); ?>">
				<?php while ($r->have_posts()) : $r->the_post(); global $product; ?>
				<div class="item">
					<!---Sale Badge start-->
					<?php if($show_product_sale_badge)
					{
						if($product->is_on_sale() == 1) 
						{ ?>
							<span class="onsale"><?php esc_html_e('Sale!','ze_widgets'); ?></span>
							<?php 
						} 
					} ?>
				<!---Sale Badge end-->
				<a href="<?php the_permalink() ?>" title="<?php echo esc_attr(get_the_title() ? get_the_title() : get_the_ID()); ?>">
				
					<!---Sale image start-->
						<?php if (has_post_thumbnail()) the_post_thumbnail($image_size); else echo '<img src="'. woocommerce_placeholder_img_src() .'" alt="Placeholder" width="'.$woocommerce->get_image_size('shop_thumbnail_image_width').'" height="'.$woocommerce->get_image_size('shop_thumbnail_image_height').'" />'; ?>
					<!---Sale image end-->

					<!---Sale title start-->	
						<?php if ( get_the_title() ) the_title(); else the_ID(); ?>
					<!---Sale title end-->
				</a> 
				<!---Sale price start-->
					<?php echo $product->get_price_html(); ?>
				<!---Sale price end-->
				
				<!---Sale rating start-->
				<?php 
				if ( get_option( 'woocommerce_enable_review_rating' ) === 'no' ) {
				return;
				}
				if($show_product_rating)
				{
					echo wc_get_rating_html( $product->get_average_rating() );
				}
				/*----------Review count-----------*/
				if($show_product_review_count){


					$review_count = $product->get_review_count();
					if($review_count > 0)
					{ ?>
						<div class="review_count">
							<span class="review_counts">
								<?php echo esc_html('('.$review_count.')'); ?>
							</span>
						</div>
						<?php
					}
				}
				/*----------Review count-----------*/
				?>
				<!---Sale rating end-->
				</div>
				 <?php endwhile; ?>		  	
  		</div>
		<?php echo $args['after_widget']; ?>
		<?php
		endif;
		// Reset the global $the_post as this query will have stomped on it
		wp_reset_postdata();

		
	}

	/**
	 * Handles updating the settings for the current Recent Product widget instance.
	 */
	public function update( $new_instance, $old_instance ) {
		$instance = $old_instance;
		$instance['title'] = sanitize_text_field( $new_instance['title'] );
		$instance['image_size'] = $new_instance['image_size'];
		$instance['number'] = (int) $new_instance['number'];
		$instance['number_product_per_slide'] = (int) $new_instance['number_product_per_slide'];
		$instance['show_product_thumbnail'] = isset( $new_instance['show_product_thumbnail'] ) ? (bool) $new_instance['show_product_thumbnail'] : false;
		$instance['show_product_rating'] = isset( $new_instance['show_product_rating'] ) ? (bool) $new_instance['show_product_rating'] : false;
		$instance['show_product_review_count'] = isset( $new_instance['show_product_review_count'] ) ? (bool) $new_instance['show_product_review_count'] : false;
		$instance['show_product_sale_badge'] = isset( $new_instance['show_product_sale_badge'] ) ? (bool) $new_instance['show_product_sale_badge'] : false;
		$instance['ibtcatname'] = $new_instance['ibtcatname'];
		$instance['select_pagination'] = $new_instance['select_pagination'];
		return $instance;
	}

	/**
	 * Outputs the settings form for the woocommerce Product widget.
	 */
	public function form( $instance ) {
		
		$instance = wp_parse_args( (array) $instance, array( 'title' => '', 'ibtcatname'=>'','select_pagination' =>'arrow' ));
		$title     = isset( $instance['title'] ) ? esc_attr( $instance['title'] ) : '';
		$number    = isset( $instance['number'] ) ? absint( $instance['number'] ) : 5;
		$number_product_per_slide    = isset( $instance['number_product_per_slide'] ) ? absint( $instance['number_product_per_slide'] ) : 1;
		$show_product_thumbnail = isset( $instance['show_product_thumbnail'] ) ? (bool) $instance['show_product_thumbnail'] : true;
		$show_product_rating = isset( $instance['show_product_rating'] ) ? (bool) $instance['show_product_rating'] : true;
		$show_product_review_count = isset( $instance['show_product_review_count'] ) ? (bool) $instance['show_product_review_count'] : true;
		$show_product_sale_badge = isset( $instance['show_product_sale_badge'] ) ? (bool) $instance['show_product_sale_badge'] : true;
		$ibtcatname =  (array) $instance['ibtcatname'];  
		$image_size = isset( $instance['image_size'] ) ? esc_attr( $instance['image_size'] ) : 'thumbnail';
		$select_pagination = $instance['select_pagination'];  

	?>
	<p>
		<label for="<?php echo $this->get_field_id( 'title' ); ?>">
			<?php esc_html_e( 'Title:','ze_widgets' ); ?>			
		</label>
		<input class="widefat" id="<?php echo $this->get_field_id( 'title' ); ?>" name="<?php echo $this->get_field_name( 'title' ); ?>" type="text" value="<?php echo $title; ?>" />
	</p>

	<p>
		<label for="<?php echo $this->get_field_id( 'number' ); ?>">
			<?php esc_html_e( 'Number of Product to show:','ze_widgets' ); ?>			
		</label>
		<input class="tiny-text" id="<?php echo $this->get_field_id( 'number' ); ?>" name="<?php echo $this->get_field_name( 'number' ); ?>" type="number" step="1" min="1" value="<?php echo $number; ?>" size="3" />
	</p>
	<p>
	<label for="<?php echo $this->get_field_id('text'); ?>"><?php esc_html_e('Select pagination','ze_widgets'); ?> 

	<select class='widefat' id="<?php echo $this->get_field_id('select_pagination'); ?>"
	name="<?php echo $this->get_field_name('select_pagination'); ?>" type="text">

	<option value='arrow'<?php echo ($select_pagination=='arrow')?'selected':''; ?>>
	<?php esc_html_e('ARROW','ze_widgets'); ?>
	</option>

	<option value='dots'<?php echo ($select_pagination=='dots')?'selected':''; ?>>
	<?php esc_html_e('DOTS','ze_widgets'); ?>
	</option>

	</select>                
	</label>
	</p>

	<p>
		<label for="<?php echo $this->get_field_id( 'number_product_per_slide' ); ?>">
			<?php esc_html_e( 'Number of Product Per Slide:','ze_widgets' ); ?>			
		</label>
		<input class="tiny-text" id="<?php echo $this->get_field_id( 'number_product_per_slide' ); ?>" name="<?php echo $this->get_field_name( 'number_product_per_slide' ); ?>" type="number" step="1" min="1" value="<?php echo $number_product_per_slide; ?>" size="3" />
	</p>
	<p>
		<input class="checkbox" type="checkbox"<?php checked( $show_product_rating ); ?> id="<?php echo $this->get_field_id( 'show_product_rating' ); ?>" name="<?php echo $this->get_field_name( 'show_product_rating' ); ?>" />
		<label for="<?php echo $this->get_field_id( 'show_product_rating' ); ?>">
			<?php esc_html_e( 'Display Product rating','ze_widgets' ); ?> 
		</label>
	</p>
	<p>
		<input class="checkbox" type="checkbox"<?php checked( $show_product_review_count ); ?> id="<?php echo $this->get_field_id( 'show_product_review_count' ); ?>" name="<?php echo $this->get_field_name( 'show_product_review_count' ); ?>" />
		<label for="<?php echo $this->get_field_id( 'show_product_review_count' ); ?>">
			<?php esc_html_e( 'Display Product review count.','ze_widgets' ); ?> 
		</label>
	</p>
	<p>
		<input class="checkbox" type="checkbox"<?php checked( $show_product_sale_badge ); ?> id="<?php echo $this->get_field_id( 'show_product_sale_badge' ); ?>" name="<?php echo $this->get_field_name( 'show_product_sale_badge' ); ?>" />
		<label for="<?php echo $this->get_field_id( 'show_product_sale_badge' ); ?>">
			<?php esc_html_e( 'Display Product Sale Badge','ze_widgets' ); ?> 
		</label>
	</p>
	<p>
		<input class="checkbox" type="checkbox"<?php checked( $show_product_thumbnail ); ?> id="<?php echo $this->get_field_id( 'show_product_thumbnail' ); ?>" name="<?php echo $this->get_field_name( 'show_product_thumbnail' ); ?>" />
		<label for="<?php echo $this->get_field_id( 'show_product_thumbnail' ); ?>">
			<?php esc_html_e( 'Display Product Image ?','ze_widgets' ); ?> 
		</label>
	</p>
	
	<p>
		<label for="<?php echo $this->get_field_id( 'title' ); ?>">
			<?php echo esc_html( 'Select Image Size :','ze_widgets' ); ?>
		</label>
		<?php $image_sizes = get_intermediate_image_sizes(); 
		?>
		<select class='widefat' id="<?php echo $this->get_field_id( 'image_size' ); ?>" name="<?php echo $this->get_field_name('image_size'); ?>" type="text">
			<?php foreach ($image_sizes as $size_name): ?>
				<option <?php selected($size_name,  $image_size, true); ?> value="<?php printf(__( '%s', 'ze_widgets' ),$size_name); ?>" >
					<?php printf(__( '%s', 'ze_widgets' ),$size_name); ?>
				</option>
			<?php endforeach; ?>
		</select>
	</p>
	<p> 
		<?php 
		// Product Category List. 
		$term = get_queried_object();
		$termid = get_term($term, 'product_cat' );
		$ibt_prod_cat = array('orderby' => 'slug', 'order'  => 'ASC', 'hide_empty' => true, 'child_of' => $term); 
		$subproducts = get_terms( 'product_cat', $ibt_prod_cat);
		$checked="";
		foreach ($subproducts as $subproduct) 
		{ ?>
			<label><input id="<?php echo $this->get_field_id( 'ibtcatname' ) . $subproduct->term_id; ?>" name="<?php echo $this->get_field_name('ibtcatname'); ?>[]" type="checkbox" value="<?php echo $subproduct->term_id; ?>"<?php //checked('1', $subproduct->term_id); ?> <?php foreach ( $ibtcatname as $checked ) { checked( $checked, $subproduct->term_id, true ); } ?>><?php echo $subproduct->name; ?></label><br>
			<?php 
		} ?>
	</p>

<?php
	}
}
register_widget('ze_recent_product_slider');