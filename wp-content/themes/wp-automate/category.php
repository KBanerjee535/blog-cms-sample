<?php
get_header();

/**** SIDEBAR SETTINGS STARTS ******/
$hide_sidebar = wpautomate_get_option('blog-page-sidebar');
$primary_grid_class =  $hide_sidebar==1 ? 'col-md-12' :  'col-md-9';
$sidebar_position_class='';
if($hide_sidebar==2)
{
$sidebar_position_class='sidebar-position-left'; //defined in style.css
}
if($hide_sidebar==3)
{
$sidebar_position_class='sidebar-position-right';
}
/**** SIDEBAR SETTINGS ENDS ******/

?>

<div id="primary" class="content-area container <?php echo esc_attr($primary_grid_class); ?> <?php echo esc_attr($sidebar_position_class); ?>">
<main id="main" class="site-main">
<div class="title-bar clearfix">
	<h1 class="category-title">
		<?php esc_html_e('Category :','wpautomate'); ?>
		<?php  single_cat_title(); ?>
	</h1>
</div>
<div class="<?php echo esc_attr(wpautomate_archive_container_classes()); ?>">
			<?php
				while ( have_posts() ) : the_post();
					if(get_post_format()=='' || get_post_format()=='post-format-0' || get_post_format()=='aside')
					{
						get_template_part( 'template-parts/content');
					}
					else
					{
					 	get_template_part( 'template-parts/post-formats/content', get_post_format() );
					}
				endwhile;
			?>
			</div>
			
		</main><!-- #main -->
</div><!-- #primary -->


<?php get_footer(); ?>
