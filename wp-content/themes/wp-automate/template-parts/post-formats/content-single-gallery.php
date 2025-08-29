<?php
	$gallery_images_files = get_post_meta( get_the_ID(), '_wpautomate_itb-gallery-format',true);

	if($gallery_images_files)
	{
?>
		<div class="single-wpautomate-gallery-format">
		<?php
				foreach ($gallery_images_files as $attachment_id => $attachment_url )
				{
					 $thumb= wp_get_attachment_image($attachment_id,'large');
		?>
			<div class="wpautomate-gallery-image-item">
				<?php printf('%s',$thumb); ?>
			</div>
		<?php
				}
		?>
		</div>
<?php
	}
	else
	{
		if (has_post_thumbnail())
		{
			$large_image_url = wp_get_attachment_image_src( get_post_thumbnail_id() );
?>
			<div class="wpautomate_post_featured_image">
				<?php	 the_post_thumbnail('large'); ?>
			</div>
<?php
		}//if end
	}//if end
?>

<header class="entry-header singles">
<span class="dashicons wpautomate-gallery"></span>
	<?php the_title( '<h1 class="entry-title">', '</h1>' ); ?>
</header><!-- .entry-header -->

