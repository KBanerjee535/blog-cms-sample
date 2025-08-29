<?php
	if(get_post_meta(get_the_ID(),'_wpautomate_itb-video-option',true)=='upload_video')
	{
		$sc_video_url = get_post_meta(get_the_ID(),'_wpautomate_video_url',true);
?>
	<div class="responsive-video">
 		<video width="320" height="240" controls>
 		  <source src="<?php echo esc_url($sc_video_url);  ?>" type="video/mp4">
 		  <source src="<?php echo esc_url($sc_video_url);  ?>" type="video/ogg">
 		  Your browser does not support the video tag.
 		</video>
 	</div>
<?php

	}
	elseif(get_post_meta(get_the_ID(),'_wpautomate_itb-video-option',true)=='embed_video')
	{
		$sc_video_embed = esc_url(get_post_meta(get_the_ID(),'_wpautomate_emb_video',true));
	?>
	<div class="responsive-video">
		<?php printf('%s',wp_oembed_get($sc_video_embed)); ?>
	</div>
	<?php
	}
	else
	{
		if (has_post_thumbnail())
		{
?>
		<div class="responsive-video">
			<div class="wpautomate_post_featured_image">
				<?php	 the_post_thumbnail('thumbnail'); ?>
			</div>
		</div>
<?php
		}
	}
?>


<header class="entry-header singles">
 <span class="dashicons wpautomate-video"></span>
	<?php the_title( '<h1 class="entry-title">', '</h1>' ); ?>
</header><!-- .entry-header -->

