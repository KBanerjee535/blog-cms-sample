<!--   FOR PREDEFINED FOOTER : CUSTOM FOOTER POST TYPE        -->
<div class="widget-footer-wrapper predefined-footer-area clearfix ">
				<div class="container-fluid">
					<?php
							$args=array();
							$args['p']=$footer_post_id;
							$args['post_type']='ze_chf_footers';
							$shortcodes_custom_css = get_post_meta( $footer_post_id, '_wpb_shortcodes_custom_css', true );
							$footer_widget_area=new WP_Query($args);
							if ( $footer_widget_area->have_posts() ) : while ( $footer_widget_area->have_posts() ) : $footer_widget_area->the_post();
								the_content();
							endwhile; endif;
							wp_reset_postdata();

					?>
				</div>
</div>

