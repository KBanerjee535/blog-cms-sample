<?php
/**
 * The template for displaying all single posts.
 *
 * @link https://developer.wordpress.org/themes/basics/template-hierarchy/#single-post
 *
 * @package wpautomate
 */
//_wpautomate_post_sidebar_position
$prefix = '_wpautomate_post_';
$hide_sidebar =0;
$primary_grid_class='col-12 col-md-12';

get_header(); ?>
	<div id="primary" class="content-area <?php echo esc_attr($primary_grid_class); ?> <?php echo esc_attr($sidebar_position_class); ?>">
		<main id="main" class="site-main">

		<?php while ( have_posts() ) : the_post(); ?>

            <?php 
                require_once ZE_CPT_TEMPLATE_DIR.'templates/questions_layouts/single-questions.php';
			?>

		<?php endwhile; // End of the loop. ?>

		</main><!-- #main -->
	</div><!-- #primary -->

<?php get_footer(); ?>