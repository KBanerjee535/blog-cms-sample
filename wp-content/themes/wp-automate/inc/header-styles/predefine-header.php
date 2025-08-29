<!--   FOR PREDEFINED header : CUSTOM FOOTER POST TYPE        -->
<div class="predefined-header-area clearfix ">
				<?php
						$args=array();
						$args['p']=$header_post_id;
						$args['post_type']='ze_chf_headers';
						$shortcodes_custom_css = get_post_meta( $header_post_id, '_wpb_shortcodes_custom_css', true );
						$headers=new WP_Query($args);
						if ( $headers->have_posts() ) : while ( $headers->have_posts() ) : $headers->the_post();
							the_content();
						endwhile; endif;
						wp_reset_postdata();

				?>
</div>

