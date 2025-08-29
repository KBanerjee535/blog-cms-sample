<?php
		/**** CALLED BY HOOK PAGINATION BLOCK *****/
		$allowed_tags_before_after=array('i'=>array('class'=>array()));
		$result=wpautomate_pagination_class();
?>
<div class="pagination-block clearfix <?php echo esc_attr($result['pagi_class']); ?>">
    <?php

		    if($result['style']==1)
		    {
    			wpautomate_pagination();
    		}
    		if($result['style']==5)
    		{
    ?>
					<span class="pagination-info">
					<?php
						echo wp_kses(sprintf(esc_html__('%s','wpautomate' ),wpautomate_get_option('shapes-more-text')),$allowed_tags_before_after);
					?>
					</span>
    <?php
    			wpautomate_pagination();
    		}
			  if($result['style']==2)
			  {
    			$older_text = wp_kses(sprintf(esc_html__('%s','wpautomate' ),wpautomate_get_option('older-text')),$allowed_tags_before_after);
    			$newer_text = wp_kses(sprintf(esc_html__('%s','wpautomate' ),wpautomate_get_option('newer-text')),$allowed_tags_before_after);

		    	echo next_posts_link($older_text);
		    	echo previous_posts_link($newer_text);
		    }
		    if($result['style']==3)
		    {
		    	$posts_per_page=wpautomate_get_option('blog-page-no-posts')==0?get_option('posts_per_page'):wpautomate_get_option('blog-page-no-posts');
		?>
				<div class="load-more-wrapper">
					<a href="#" class="wpautomate-ajax-loadmore" data-per-page="<?php echo esc_attr($posts_per_page); ?>" data-offset="<?php echo esc_attr($posts_per_page); ?>">
						<div class="load-more load-more-text">
						<?php
    						$load_more = wp_kses(sprintf(esc_html__('%s','wpautomate' ),wpautomate_get_option('load-more-text')),$allowed_tags_before_after);
    						printf(__('%s','wpautomate'),$load_more);
    				?>
						</div>
						<div class="load-more load-more-spinner sk-wave">
						    <div class="sk-rect sk-rect1"></div>
						    <div class="sk-rect sk-rect2"></div>
						    <div class="sk-rect sk-rect3"></div>
						    <div class="sk-rect sk-rect4"></div>
						    <div class="sk-rect sk-rect5"></div>
						</div>
					</a>
				</div>
		<?php
		    }
		    if($result['style']==4)
		    {
		    	$posts_per_page=wpautomate_get_option('blog-page-no-posts')==0?get_option('posts_per_page'):wpautomate_get_option('blog-page-no-posts');
		?>
		    	<a href="#" class="wpautomate-ajax-infinite" data-per-page="<?php echo esc_attr($posts_per_page); ?>" data-offset="<?php echo esc_attr($posts_per_page); ?>"></a>
		    	<div class="infinite-load load-more-spinner sk-wave">
						    <div class="sk-rect sk-rect1"></div>
						    <div class="sk-rect sk-rect2"></div>
						    <div class="sk-rect sk-rect3"></div>
						    <div class="sk-rect sk-rect4"></div>
						    <div class="sk-rect sk-rect5"></div>
					</div>
		<?php
				}
    ?>
</div>
