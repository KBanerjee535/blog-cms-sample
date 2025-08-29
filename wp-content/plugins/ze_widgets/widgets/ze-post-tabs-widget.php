<?php
/*

*/
class ze_post_tab_widget extends WP_Widget {

	public function __construct() {
		$widget_ops = array('classname' => 'Ibt_tab_post_widgets', 'description' => esc_html__( "Your site&#8217;s most recent Posts.",'ze_widgets') );
		parent::__construct('ibt-tab-posts', esc_html__('ZE Posts Tabs Widget','ze_widgets'), $widget_ops);
		$this->alt_option_name = 'Ibt_tab_post_widgets';
	}

	public function widget( $args, $instance ) {
		if ( ! isset( $args['widget_id'] ) ) {
			$args['widget_id'] = $this->id;
		}

		$title = apply_filters( 'widget_title', $instance['title'] );
		$recent_commented_title = apply_filters( 'widget_title', $instance['recent_commented_title'] );

		$popular_title = ( ! empty( $instance['popular_title'] ) ) ? $instance['popular_title'] : esc_html__( 'Popular Posts','ze_widgets' );
		$popular_title = apply_filters( 'widget_title', $popular_title, $instance, $this->id_base );

		$imgsize = ( ! empty( $instance['imgsize'] ) ) ? $instance['imgsize'] : esc_html__( 'post-thumb-widget','ze_widgets' );
		$imgsize = apply_filters( 'widget_imgsize', $imgsize, $instance, $this->id_base );
		$number = ( ! empty( $instance['number'] ) ) ? absint( $instance['number'] ) : 5;
		if ( ! $number )
			$number = 5;
		$show_date = isset( $instance['show_date'] ) ? $instance['show_date'] : false;
		$show_excerpt = isset( $instance['show_excerpt'] ) ? $instance['show_excerpt'] : false;
		$show_thumbnail = isset( $instance['show_thumbnail'] ) ? $instance['show_thumbnail'] : false;
		$show_categoriess = isset( $instance['show_categoriess'] ) ? $instance['show_categoriess'] : false;
		$show_comments = isset( $instance['show_comments'] ) ? $instance['show_comments'] : false;

		

		$allowed_tags_before_after=array('div' => array('class'=>array(),'id'=>array()),'h3'=>array('class'=>array(),),'span'=>array(),'aside'=>array('class'=>array(),'id'=>array()));  
		echo wp_kses(__($args['before_widget'],'ze_widgets'),$allowed_tags_before_after); 
		?>
		<div class="news-widget widget" >
			<h4 class="widget-title"> <?php printf(__('%s','ze_widgets'),$popular_title); ?> </h4>
			<!-- <ul class="nav nav-tabs" role="tablist">
			<?php 
				// if(trim($popular_title)!='' )
				// { ?>
				<!-- 	<li role="presentation" class="active">
					  <a href="#popular" aria-controls="popular" role="tab" data-toggle="tab">
					  <?php //printf(__('%s','ze_widgets'),$popular_title);?>
					  </a>
				  </li> -->
					<?php 
				//}
				?>
			<?php 
				// if(trim($title)!='' )
				// { ?>
					<!-- <li role="presentation">
					  <a href="#rcpost" aria-controls="rcpost" role="tab" data-toggle="tab">
					  <?php// printf(__('%s','ze_widgets'),$title);?>
						</a>
					</li>  -->
					<?php 
				//} ?>
		<?php 
				// if(trim($recent_commented_title)!='' )
				// { ?>
					<!-- <li role="presentation">
					  <a href="#commented" aria-controls="commented" role="tab" data-toggle="tab">
					<?php //printf(__('%s','ze_widgets'),$recent_commented_title);?>
						</a>
					</li>  -->
					<?php 
				//} ?>
			<!-- </ul> -->
			<?php 
			/********POPULAR  POST QUERYSTART HERE *******/
			$p = new WP_Query( apply_filters( 'widget_posts_args', array(
				'posts_per_page'      => $number,
				'no_found_rows'       => true,
				'post_status'         => 'publish',
				'orderby' => 'comment_count',
				'ignore_sticky_posts' => true
				) ) );
				if ($p->have_posts()) :
			?>
		<div class="news-list-wrapper clearfix">
      <div  class="tnews-list clearfix" id="popular">
	      <?php while ( $p->have_posts() ) : $p->the_post(); ?>
	      <div class="post-single-row">
	      <?php if ( $show_thumbnail ) : ?>
	      	<?php if (has_post_thumbnail()) : ?>
	      	<div class="news-img">
	           <?php the_post_thumbnail(); ?>
	           </div>
	           <?php endif; ?>	
	           <?php endif; ?>	
	           <div class="post-details">
	            <h4><a class="widget-post-title" href="<?php the_permalink();?>"><?php get_the_title() ? the_title() : the_ID(); ?></a></h4>
				<p class="date"><?php echo get_the_date( 'F d ' ); ?><span><?php echo get_the_date( 'Y' ); ?></span></p>
			   </div>	
	            <?php if($show_comments): ?>
	           <div class="likes-comments clearfix">
              <h5>
              <i class="fa fa-comment"></i>
              <span><?php comments_number( 'no comment', 'one comment', '% comments' ); ?></span>
              <?php echo get_post_meta(get_the_ID(),'wpb_post_views_count',true); ?>
							</h5>
             </div>
           <?php endif; ?>
	       </div>
	       <?php endwhile; 
	        // Reset the global $the_post as this query will have stomped on it
	        endif;
	        wp_reset_postdata(); 
	       ?> 
      </div>
			 <!--  -->
			</div>
	</div>
	<?php 

	echo wp_kses(__($args['after_widget'],'ze_widgets'),$allowed_tags_before_after); 
	//wp_reset_postdata();


}
	public function update( $new_instance, $old_instance ) {
		$instance = $old_instance;
		$instance['title'] = sanitize_text_field( $new_instance['title'] );
		$instance['popular_title'] = sanitize_text_field( $new_instance['popular_title'] );
		$instance['recent_commented_title'] = sanitize_text_field( $new_instance['recent_commented_title'] );
		$instance['imgsize'] = sanitize_text_field( $new_instance['imgsize'] );
		$instance['number'] = (int) $new_instance['number'];
		$instance['show_date'] = isset( $new_instance['show_date'] ) ? (bool) $new_instance['show_date'] : false;
		$instance['show_excerpt'] = isset( $new_instance['show_excerpt'] ) ? (bool) $new_instance['show_excerpt'] : false;
		$instance['show_thumbnail'] = isset( $new_instance['show_thumbnail'] ) ? (bool) $new_instance['show_thumbnail'] : false;
		$instance['show_categoriess'] = isset( $new_instance['show_categoriess'] ) ? (bool) $new_instance['show_categoriess'] : false;
		$instance['show_comments'] = isset( $new_instance['show_comments'] ) ? (bool) $new_instance['show_comments'] : false;
		return $instance;
	}
	public function form( $instance ) {
		$title = isset( $instance['title'] ) ? esc_attr( $instance['title'] ) : '';
		$popular_title = isset( $instance['popular_title'] ) ? esc_attr( $instance['popular_title'] ) : '';
		$recent_commented_title = isset( $instance['recent_commented_title'] ) ? esc_attr( $instance['recent_commented_title'] ) : '';
		$imgsize     = isset( $instance['imgsize'] ) ? esc_attr( $instance['imgsize'] ) : 'post-thumb-widget';
		$number    = isset( $instance['number'] ) ? absint( $instance['number'] ) : 5;
		$show_date = isset( $instance['show_date'] ) ? (bool) $instance['show_date'] : false;
		$show_excerpt = isset( $instance['show_excerpt'] ) ? (bool) $instance['show_excerpt'] : false;
		$show_thumbnail = isset( $instance['show_thumbnail'] ) ? (bool) $instance['show_thumbnail'] : false;
		$show_categoriess = isset( $instance['show_categoriess'] ) ? (bool) $instance['show_categoriess'] : false;
		$show_comments = isset( $instance['show_comments'] ) ? (bool) $instance['show_comments'] : false;

		?>
		<p><label for="<?php echo $this->get_field_id( 'popular_title' ); ?>"><?php esc_html_e( 'Popular Post Title:','ze_widgets' ); ?></label>
			<input class="widefat" id="<?php echo $this->get_field_id( 'popular_title' ); ?>" name="<?php echo $this->get_field_name( 'popular_title' ); ?>" type="text" value="<?php echo esc_html($popular_title); ?>" /></p>

		<p><label for="<?php echo $this->get_field_id( 'title' ); ?>"><?php esc_html_e( 'Recent Post Title:','ze_widgets' ); ?></label>
			<input class="widefat" id="<?php echo $this->get_field_id( 'title' ); ?>" name="<?php echo $this->get_field_name( 'title' ); ?>" type="text" value="<?php echo esc_html($title); ?>" /></p>

		<p><label for="<?php echo $this->get_field_id( 'recent_commented_title' ); ?>"><?php esc_html_e( 'Recent commented Post Title:','ze_widgets' ); ?></label>
			<input class="widefat" id="<?php echo $this->get_field_id( 'recent_commented_title' ); ?>" name="<?php echo $this->get_field_name( 'recent_commented_title' ); ?>" type="text" value="<?php echo esc_html($recent_commented_title); ?>" /></p>

		<p><label for="<?php echo $this->get_field_id( 'imgsize' ); ?>"><?php esc_html_e( 'Images Size:','ze_widgets' ); ?></label>
				<input class="widefat" id="<?php echo $this->get_field_id( 'imgsize' ); ?>" name="<?php echo $this->get_field_name( 'imgsize' ); ?>" type="text" value="<?php echo esc_html($imgsize); ?>" /></p>

				<p><label for="<?php echo $this->get_field_id( 'number' ); ?>"><?php esc_html_e( 'Number of posts to show:','ze_widgets' ); ?></label>
					<input class="tiny-text" id="<?php echo $this->get_field_id( 'number' ); ?>" name="<?php echo $this->get_field_name( 'number' ); ?>" type="number" step="1" min="1" value="<?php echo esc_html($number); ?>" size="3" /></p>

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
									<input class="checkbox" type="checkbox"<?php checked( $show_comments ); ?> id="<?php echo $this->get_field_id( 'show_comments' ); ?>" name="<?php echo $this->get_field_name( 'show_comments' ); ?>" />
									<label for="<?php echo $this->get_field_id( 'show_comments' ); ?>"><?php esc_html_e( 'Display Comment Count','ze_widgets' ); ?></label>
						</p>

								<?php
							}
						}
/*
* Register widget for the post tabs popular , recent and recent commented post .
*/
register_widget('ze_post_tab_widget');