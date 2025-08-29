<?php
/**
 * The template for displaying all pages.
 *
 * This is the template that displays all pages by default.
 * Please note that this is the WordPress construct of pages
 * and that other 'pages' on your WordPress site may use a
 * different template.
 *
 * @link https://codex.wordpress.org/Template_Hierarchy
 *
 * @package wpautomate
 */

 if(is_page())
 {
	get_header('inner');
 }
 else{
	get_header();
 }

// Grab the metadata from the database
$prefix = '_wpautomate_page_';
$hide_sidebar =0;
if(get_post_meta( get_the_ID(), $prefix . 'main_layout', true )=='full_width')
{
	$hide_sidebar =1;
}
$main_layout=get_post_meta( get_the_ID(), $prefix . 'main_layout', true );
switch($main_layout)
{

	case 'left_sidebar':
										$hide_sidebar =0;
										$sidebar_position_class = 'sidebar-position-left';
										$primary_grid_class='col-xs-12 col-md-9';
										break;
	default:
	case 'right_sidebar':
										$hide_sidebar =0;
										$sidebar_position_class = 'sidebar-position-right';
										$primary_grid_class='col-xs-12 col-md-9';
										break;
	case 'full_width':
										$hide_sidebar =1;
										$sidebar_position_class = '';
										$primary_grid_class='col-xs-12 col-md-12';
										break;


}


$classes = get_body_class();
if ( class_exists( 'WooCommerce' ) )
{
	if(is_cart())
	{
		$hide_sidebar = wpautomate_get_option('opt-cart-sidebar');
		$primary_grid_class =  $hide_sidebar ? 'col-xs-12 col-md-12 col-shop-4' :  'col-xs-12 col-md-8 col-shop-4';
	}
	if (is_account_page() || is_checkout())
	{
		$hide_sidebar = wpautomate_get_option('opt-woocommerce-sidebar');
		$primary_grid_class =  $hide_sidebar ? 'col-xs-12 col-md-12' :  'col-xs-12 col-md-8';
	}
}

?>


	<div id="primary" class="content-area <?php echo esc_attr($primary_grid_class); ?> <?php echo esc_attr($sidebar_position_class); ?>">

		<main id="main" class="site-main">

			<?php while ( have_posts() ) : the_post(); 	?>


				<?php get_template_part( 'template-parts/content', 'page' ); ?>

				<?php

						if(wpautomate_get_option('opt-page-comments')==1)
						{
							// If comments are open or we have at least one comment, load up the comment template.
							if ( comments_open() || get_comments_number() ) :
								comments_template();
							endif;
						}
				?>

			<?php endwhile; // End of the loop. ?>

		</main><!-- #main -->
	</div><!-- #primary -->
	<?php $hide_sidebar ?  '' :  get_sidebar(); ?>
<?php get_footer(); ?>
