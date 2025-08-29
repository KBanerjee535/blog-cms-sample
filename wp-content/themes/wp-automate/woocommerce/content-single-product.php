<?php
/**
 * The template for displaying product content in the single-product.php template
 *
 * This template can be overridden by copying it to yourtheme/woocommerce/content-single-product.php.
 *
 * HOWEVER, on occasion WooCommerce will need to update template files and you
 * (the theme developer) will need to copy the new files to your theme to
 * maintain compatibility. We try to do this as little as possible, but it does
 * happen. When this occurs the version of the template file will be bumped and
 * the readme will list any important changes.
 *
 * @see     https://docs.woocommerce.com/document/template-structure/
 * @package WooCommerce/Templates
 * @version 3.6.0
 */

defined( 'ABSPATH' ) || exit;

global $product;

/**
 * Hook: woocommerce_before_single_product.
 *
 * @hooked wc_print_notices - 10
 */
do_action( 'woocommerce_before_single_product' );

if ( post_password_required() ) {
	echo get_the_password_form(); // WPCS: XSS ok.
	return;
}
?>
<div class="product-details clearfix">
	<div class="container">
<div id="product-<?php the_ID(); ?>" <?php wc_product_class( '', $product ); ?>>

	<?php
	/**
	 * Hook: woocommerce_before_single_product_summary.
	 *
	 * @hooked woocommerce_show_product_sale_flash - 10
	 * @hooked woocommerce_show_product_images - 20
	 */
	do_action( 'woocommerce_before_single_product_summary' );
	?>

	<div class="summary entry-summary">
		<?php
		/**
		 * Hook: woocommerce_single_product_summary.
		 *
		 * @hooked woocommerce_template_single_title - 5
		 * @hooked woocommerce_template_single_rating - 10
		 * @hooked woocommerce_template_single_price - 10
		 * @hooked woocommerce_template_single_excerpt - 20
		 * @hooked woocommerce_template_single_add_to_cart - 30
		 * @hooked woocommerce_template_single_meta - 40
		 * @hooked woocommerce_template_single_sharing - 50
		 * @hooked WC_Structured_Data::generate_product_data() - 60
		 */
		do_action( 'woocommerce_single_product_summary' );
		?>
	</div>

	<?php
	/**
	 * Hook: woocommerce_after_single_product_summary.
	 *
	 * @hooked woocommerce_output_product_data_tabs - 10
	 * @hooked woocommerce_upsell_display - 15
	 * @hooked woocommerce_output_related_products - 20
	 */
	do_action( 'woocommerce_after_single_product_summary' );
	?>
</div>

<?php do_action( 'woocommerce_after_single_product' ); ?>
<section class="built-with-best-features">
	 <div class="container">
	<h4 class="section-tile"><?php echo get_post_meta(get_the_ID(),'_wpautomate_product_section_title',true); ?></h4>
	<div class="row">
	<?php 
	$entries = get_post_meta( get_the_ID(), '_wpautomate_product_icon_repeat_group', true );
	
	foreach ( (array) $entries as $key => $entry ) 
	{
		$img = $title =  '';
		?>
		<div class="best-features-wrap col col-6 col-sm-4 col-md-2">
			<?php if ( isset( $entry['_wpautomate_product_image_icon_id'] ) ) { ?>
			<div class="best-features-img">			
			<?php 
				echo $img = wp_get_attachment_image( $entry['_wpautomate_product_image_icon_id'], 'share-pick', null, array(
					'class' => 'thumb',
				) ); 
			?>	 
			</div>
			<?php } ?>

			<?php if ( isset( $entry['_wpautomate_product_icontitle'] ) ) { ?>
				<div class="best-features-title">
					<?php echo $title = esc_html( $entry['_wpautomate_product_icontitle'] ); ?>
				</div>
			
			<?php }	?>
		</div>
		<?php 
	} 
	?>
	</div>
</div>
</section>
</div>
</div>
<section class="accordion-tags clearfix">
	<div class="container">
		<?php echo do_shortcode(get_post_meta(get_the_ID(),'_wpautomate_product_moreabutpets',true)); 
		  //echo get_the_content();
		?>
	</div>
</section>
<section class="product-specification-list clearfix">
	<div class="container">
		<?php echo do_shortcode(get_post_meta(get_the_ID(),'_wpautomate_product_productspecificationlist',true)); ?>
	</div>
</section>
<section class="technical-specification-list clearfix">
	<div class="container">
		<?php echo do_shortcode(get_post_meta(get_the_ID(),'_wpautomate_product_technicalspecification',true)); ?>
	</div>
</section>
<section class="product-getting-started clearfix">
	<div class="container">
	<?php echo do_shortcode(get_post_meta(get_the_ID(),'_wpautomate_product_gettingstarted',true)); ?>
	</div>
</section>
<section class="product-subscription-plan clearfix">
	<div class="container">
		<?php echo do_shortcode(get_post_meta(get_the_ID(),'_wpautomate_product_subscriptionplan',true)); ?>
	</div>
</section>
