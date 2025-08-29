<?php
		if (has_post_thumbnail())
		{
			$large_image_url = wp_get_attachment_image_src( get_post_thumbnail_id() );
?>
			<!-- <div class="wpautomate_post_featured_image">
				<?php	// the_post_thumbnail('large'); ?>
			</div> -->
<?php
		}//if end
?>

<header class="entry-header singles">
 <span class="dashicons wpautomate-document"></span>
	<?php the_title( '<h1 class="entry-title">', '</h1>' ); ?>
</header><!-- .entry-header -->

