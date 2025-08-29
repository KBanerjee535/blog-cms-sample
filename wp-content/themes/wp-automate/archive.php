<?php

		/******* Archive Page ***/
		get_header();

		/**** SIDEBAR SETTINGS STARTS ******/
		$hide_sidebar = wpautomate_get_option('blog-page-sidebar');
		$primary_grid_class =  $hide_sidebar==1 ? 'col-md-12' :  'col-md-8';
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
	<div id="primary" class="content-area  container <?php echo esc_attr($sidebar_position_class); ?>">
	<div class="title-bar clearfix">
		<?php the_archive_title( '<h1 class="category-title">', '</h1>' ); ?>
</div>
	<div class="row">
		<main id="main" class="site-main col-12 <?php echo esc_attr($primary_grid_class); ?>">
		<?php if ( have_posts() ) : ?>

			<?php if ( is_home() && ! is_front_page() ) : ?>
				<header>
					<h1 class="page-title screen-reader-text"><?php single_post_title(); ?></h1>
				</header>
			<?php endif; ?>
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
			<!-- PAGINATION BLOCK -->
			<?php do_action('wpautomate_pagination_block'); ?>
			<!-- PAGINATION BLOCK -->
		<?php else : ?>
			<?php get_template_part( 'template-parts/content', 'none' ); ?>
		<?php endif; ?>

		</main><!-- #main -->

</div>
	</div><!-- #primary -->

<?php get_footer(); ?>
