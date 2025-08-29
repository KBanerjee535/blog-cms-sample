<?php
		get_header();

?>
	<div id="primary" class="content-area container <?php echo esc_attr($primary_grid_class); ?> <?php echo esc_attr($sidebar_position_class); ?>">
	<div class="row">
		<main id="main" class="site-main col-12 col-md-8">
		<?php if ( have_posts() ) : ?>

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
		<?php get_sidebar(); ?>
	</div>


<?php get_footer(); ?>
