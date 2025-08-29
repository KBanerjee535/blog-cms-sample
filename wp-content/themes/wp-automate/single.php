<?php
/**
 * The template for displaying all single posts.
 *
 * @link https://developer.wordpress.org/themes/basics/template-hierarchy/#single-post
 *
 * @package primestudio
 */
//_primestudio_post_sidebar_position
$prefix = '_primestudio_post_';
$hide_sidebar =0;
$primary_grid_class='col-xs-12 col-md-8';
$sidebar_position_class = 'sidebar-position-right';
if(get_post_meta( get_the_ID(), $prefix . 'hide_sidebar', true ))
{
	$hide_sidebar =1;
	$primary_grid_class='col-xs-12 col-md-12';
	$sidebar_position_class = '';
}
else
{
	$sidebar_position_class = 'sidebar-position-'.get_post_meta( get_the_ID(), $prefix . 'sidebar_position', true );
}
get_header(); ?>
	<div id="primary" class="content-area container <?php echo esc_attr($sidebar_position_class); ?>">
		<main id="main" class="site-main row">

		<?php while ( have_posts() ) : the_post(); ?>

			<?php get_template_part( 'template-parts/content', 'single' ); ?>

			<?php
				// If comments are open or we have at least one comment, load up the comment template.
				if ( comments_open() || get_comments_number() ) :
					comments_template();
				endif;
			?>

		<?php endwhile; // End of the loop. ?>

		</main><!-- #main -->
	</div><!-- #primary -->


	<div class="related-post container">
		<div class="row">
			<div class="related-heading col col-12 col-sm-12"><h2><span>RECOMMENDED ARTICLE</span></h2></div>
	<?php	$related = new WP_Query(
		array(
			'category__in'   => wp_get_post_categories( $id ),
			'posts_per_page' => 4,
			'post__not_in'   => array( $id )
		)
	);
	foreach($related->posts as $relate ){?>
			<div class="col col-12 col-md-3">
			<div class="wpautomate_post_featured_image">
					<a href="<?php echo get_post_permalink($relate->ID);?>">	<?php	echo get_the_post_thumbnail($relate->ID,'large'); ?> </a>
					</div>
			<h3 class="post-title"><a href="<?php echo get_post_permalink($relate->ID);?>"><?php echo	 the_title() ;?> </a> </h3>
			<div class="post-author"> <a href="<?php echo get_author_posts_url($relate->post_author);?>">By <?php echo get_the_author(); ?></a></div>
			<?php $posted = get_the_time('U',$relate->ID); ?>
			<div class="post-suthor"><?php echo human_time_diff($posted,current_time('U')); ?> ago</div>
			</div>
	<?php }
 ?>
    </div>
	</div>

<?php get_footer(); ?>