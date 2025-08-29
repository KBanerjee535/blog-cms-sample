<?php
/**
 * The sidebar containing the main widget area.
 *
 * @link https://developer.wordpress.org/themes/basics/template-files/#template-partials
 *
 * @package wpautomate
 */
?>

<div id="secondary" class="widget-area col-xs-12 col-md-4">
<?php
	if ( class_exists( 'woocommerce' ) )
	{
		if (is_shop() || is_singular('product') || is_product_category())
		{
			if (is_active_sidebar('woocom-sidebar'))
			{
				dynamic_sidebar('woocom-sidebar');
			}
		}
		else
		{
			if(is_page())
			{
				if(get_post_meta(get_the_ID(),'_wpautomate_page_sidebar',true)=='' || get_post_meta(get_the_ID(),'_wpautomate_page_sidebar',true)=='no-sidebar')
				{
					if (is_active_sidebar('sidebar-1'))
					{
						dynamic_sidebar( 'sidebar-1' );
					}
				}
				else
				{
					$sidebar_id=get_post_meta(get_the_ID(),'_wpautomate_page_sidebar',true);
					dynamic_sidebar($sidebar_id);
				}
			}
			else
			{
				$flag=1;
				$sidebar_id='sidebar-1';
				$body_class=get_body_class();
				if(in_array('single-post-layout',$body_class))
				{
					if(is_single())
					{
						if(get_post_meta(get_the_ID(),'_wpautomate_post_sidebar',true)!='' && get_post_meta(get_the_ID(),'_wpautomate_post_sidebar',true)!='no-sidebar')
						{
							$sidebar_id=get_post_meta(get_the_ID(),'_wpautomate_post_sidebar',true);
						}
					}
				}

				if (is_active_sidebar($sidebar_id) && $flag==1)
				{
					dynamic_sidebar( $sidebar_id );
				}

			}
		}
	}
	else
	{
		if (is_active_sidebar('sidebar-1'))
		{
			dynamic_sidebar( 'sidebar-1' );
		}
	}
?>
</div><!-- #secondary -->
