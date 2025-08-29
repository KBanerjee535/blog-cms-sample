<?php
	$flag=1;
	if(is_page() || (is_single() && !class_exists('WooCommerce'))||(is_singular('post') && is_plugin_active( 'Ze_single_post_layouts/single-post-layouts.php' )) || is_singular('product') || is_shop())
	{
		$id = get_the_ID();
		if(is_singular('product')){
			$id  = get_post_meta(get_the_ID(),'_product_layout',true);
		}
		if(is_cart() || is_singular('product') || is_checkout() || is_shop()){
			$flag=0;
		}
		if(get_post_meta($id,'_wpautomate_page_footer_copy',true)=='on')
		{
			$flag=0;
		}
	}
	else
	{
		if(wpautomate_get_option('copyright-section')==0)
		{
			$flag=0;
		}
		else
		{
			if(is_tax( 'ze_questions_category' ) )
				{
					$flag=0;
				}
		}
	}
	if($flag==1)
	{
?>
<div class="footer-copyright">
	<div class="<?php echo esc_attr(wpautomate_layout_settings()); ?>">
		<div class="row">
		 
		 <div class="bottomMenu col-xs-12 col-md-5 col-lg-5">
              		<?php wp_nav_menu( array( 'theme_location' => 'footer' ) ); ?>  
    			</div>	
		 <div class="newsletter col-xs-12 col-md-4 col-lg-5">
              		<?php echo do_shortcode( '[email-subscribers-form id="1"]' ); ?>  
    			</div>	
		 	<div class="copyright-text col-xs-12 col-md-3 col-lg-2">
		 		<?php 
		 			if(wpautomate_get_option('footer-copyright-text')=='')
		 			{
		 		?>			
		 		<a href="<?php echo esc_url( __( 'https://wordpress.org/', 'wpautomate' ) ); ?>">
		 			<?php printf( esc_html__( 'Proudly powered by %s', 'wpautomate' ), 'WordPress' ); ?>
		 		</a>
		 		<span class="sep"> | </span>
		 		<a href="<?php esc_html_e( 'http://','wpautomate' ); ?>www.0effortthemes.com">
		 			<?php esc_html_e( '0Effort Theme','wpautomate'); ?>
		 		</a>
		 		<?php
		 			}
		 			else
		 			{
		 				$allowed_tags_before_after=array('span' => array('class'=>array(),'style'=>array()),'i'=>array('class'=>array()),'a'=>array('class'=>array(),'href'=>array(),'style'=>array()));
		 				$copyright = wp_kses(sprintf(esc_html_x( '%s', 'author', 'wpautomate' ),wpautomate_get_option('footer-copyright-text')),$allowed_tags_before_after);
		 				printf(__('%s','wpautomate'),$copyright);

		 			}

		 		?>
		 	</div>
		 			
			


		 </div>

	</div>
</div><!-- .site-info -->
<?php
	}
?>
