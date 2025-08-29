<?php
/**
 * The header for our theme.
 *
 * This is the template that displays all of the <head> section and everything up until <div id="content">
 *
 * @link https://developer.wordpress.org/themes/basics/template-files/#template-partials
 *
 * @package wpautomate
 */

?><!DOCTYPE html>
<html <?php language_attributes(); ?>>
<head>
<meta charset="<?php bloginfo( 'charset' ); ?>">
<meta name="viewport" content="width=device-width, initial-scale=1">
<link rel="profile" href="http://gmpg.org/xfn/11">
<link rel="pingback" href="<?php bloginfo( 'pingback_url' ); ?>">

<?php
	wpautomate_get_favicon();
	wp_head();
?>

<script>
	var theme_url = "<?php echo get_template_directory_uri(); ?>";
</script>

</head>
<body <?php body_class(); ?>>
<div class="hidden" hidden>
	<?php //get_template_part( 'css/svg-sprite/sprite.svg.php' );
	 echo file_get_contents(get_theme_file_uri("css/svg-sprite/sprite.svg"));
	?>
</div>
<?php
	/****** LOADER OPTION STARTS ***/
	$row_class='row';
	if(wpautomate_get_option('site-loader')==1)
	{
		printf(__('%s','wpautomate'),wpautomate_site_loader());
	}
	if ( class_exists( 'WooCommerce' ) )
	{
		if(!is_cart() && !is_checkout())
		{
			printf(__('%s','wpautomate'),wpautomate_side_cart());
		}
	}
	/****** LOADER OPTION ENDS ***/

?>

<div id="page" class="hfeed site">
	<a class="skip-link screen-reader-text hidden" href="#content"><?php esc_html_e( 'Skip to content', 'wpautomate' ); ?></a>

		<?php
			$id = get_the_ID();


			if(!wpautomate_is_no_header_footer() && !is_404()){


		    	$header_class = '';
		    	if(get_post_meta($id,'_wpautomate_overlap_header',true)){
		    		$header_class .= 'overlapped-header';
		    	}
		    	if(get_post_meta($id,'_wpautomate_hanging_header',true)){
		    		$header_class .= ' hanging_header';
		    	}
    	?>
					<header id="masthead" class="site-header predefine-header-layout <?php echo esc_attr(wpautomate_menu_class()); ?> <?php printf('%s',$header_class);?>" >
						<div class="<?php echo esc_attr(wpautomate_layout_settings()); ?>"><!-- container start-->
								<?php
									do_action('wpautomate_header_block_action');
									 ?>
						</div> <!-- container end -->
					</header><!-- #masthead -->
		<?php
			} ?>


		<?php	//check remove padding of content
			$id = get_the_ID();
			if(is_singular('product')){
				$id  = get_post_meta(get_the_ID(),'_product_layout',true);
			}
			$content_class = '';
			if(get_post_meta($id,'_wpautomate_page_remove_top_bottom_padding',true) || get_post_meta($id,'_wpautomate_post_remove_top_bottom_padding',true)){
				$content_class = 'remove-padding';
			}
		?>
		<?php if(is_home()){ do_action('wpautomate_blog_banner_action'); } ?>
<div id="content" class="site-content <?php printf('%s',$content_class);?>">
				<?php
					if(is_single()){

						if(wp_get_attachment_url(get_post_meta( get_the_id(), '_wpautomate_post_banner-image_id', true ))){ ?>
									<div class="banner" style="background-image:url('<?php echo wp_get_attachment_url(get_post_meta( get_the_id(), '_wpautomate_post_banner-image_id', true )); ?>');background-position:center top;">  </div>
				<?php }

						} ?>

	<div class="remove-container <?php echo esc_attr(wpautomate_layout_settings()); ?>"><!-- container start-->
		<div class="<?php echo esc_attr($row_class); ?>">
		<?php
					if (function_exists('wpautomate_custom_breadcrumbs'))
					{
							wpautomate_custom_breadcrumbs();
					}


		?>
<!--  <div class="wrapper">
    <button class="modal-toggle modal-button"><i class="fa fa-envelope"></i>JOIN THE COMMUNITY</button>
  </div> -->

  <div class="modals">
    <div class="modal-overlay modal-toggle"></div>
    <div class="modal-wrapper modal-transition">

      <div class="modal-body">
		  <div class="mod-head">Subscribe Us</div>
        <div class="modal-content">
		<?php echo do_shortcode( '[email-subscribers-form id="2"]' );?>
		<button class="modal-toggle cross">X</button>
        </div>
      </div>
    </div>
  </div>
  <?php
// if (is_page( 'ABOUT US' ) ):
//   print_r('about');
// endif;
?>
