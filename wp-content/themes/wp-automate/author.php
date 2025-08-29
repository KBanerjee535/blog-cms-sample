<?php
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

<div id="primary" class="content-area container">
<div class="title-bar clearfix">
		<?php the_archive_title( '<h1 class="category-title">', '</h1>' ); ?>
</div>
 <div class="row">
  
	<main id="main" class="site-main col col-12 <?php echo esc_attr($primary_grid_class); ?> <?php echo esc_attr($sidebar_position_class); ?>">

<?php if ( have_posts() ) : ?>


	<div class="clearfix tabbed-category ze-vc-elements-main-wrapper">
	

	<div id="exTab2" class="exTab2">	

		<div class="tab-content ">

			<div class="right-section">
				<div class="masonry bordered grid">
						<?php while ( have_posts() ) : the_post(); 	?>
							<div class="brick item" id="post-<?php echo get_the_ID(); ?>" >
								<div class="content">

									<div class="image-wrapper">

										<div class="post-feature-image">
											<img src="<?php echo get_the_post_thumbnail_url($allpost->ID,'full'); ?>">
										</div> 
										<div class="social_share">
											<?php printf(__('%s','wpautomate'),wpautomate_SocialMeta(get_the_permalink(get_the_ID()))); ?>
										</div>
									</div>


									<div class="post-content-area">
										<?php the_title('<h2 class="post-title"><a href="'.get_the_permalink(get_the_ID()).'">','</a></h2>'); ?>
										<div class="posted-by">
											<div class="post-author"> 
												<a href="<?php echo get_author_posts_url( get_the_author_meta( 'ID' ) ); ?>"><?php esc_html_e('by ','wpautomate'); echo get_the_author(); ?></a>
											</div>
											<div class="post-date"><?php echo human_time_diff(get_the_time('U',get_the_ID()),current_time('U')); ?> ago</div>
										</div>
										<div class="post-excerpt"><?php echo  get_the_excerpt(get_the_ID(),100) ?></div>
										<div class="post-read-more">
											<a href="<?php the_permalink(); ?>"><?php esc_html_e('Read more...','wpautomate'); ?></a>
										</div>
									</div>
								</div>
							</div>
						<?php endwhile; ?>
					</div>
				</div>


		</main><!-- #main -->
	<?php endif; ?>
	<?php get_sidebar(); ?>
	</div>
</div><!-- #primary -->

<?php //$hide_sidebar==1?'':get_sidebar(); ?>
<?php get_footer(); ?>
