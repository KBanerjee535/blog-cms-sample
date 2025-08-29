<?php
			$post_classes=wpautomate_post_item_classes();
			$post_item_class=$post_classes['post_item_class'].' '.$post_classes['col_class'];
?>
<article id="post-<?php the_ID(); ?>" <?php post_class($post_item_class); ?>>
	<div class="post-wrapper">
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
				<?php echo wp_oembed_get($sc_video_embed); ?>
			</div>
		<?php
			}
			else
			{
				if (has_post_thumbnail())
				{
		?>
					<div class="wpautomate_post_featured_image responsive-video">
						<?php	 the_post_thumbnail('thumbnail'); ?>
					</div>
		<?php
				}
			}
		?>
		<div class="entry-content">
			<header class="entry-header">
				<?php the_title( sprintf( '<h2 class="entry-title"><a href="%s" rel="bookmark">', esc_url( get_permalink() ) ), '</a></h2>' ); ?>
				<span class="dashicons wpautomate-video"></span>
				<?php if ( 'post' === get_post_type() ) : ?>
				<div class="entry-meta">
					<?php wpautomate_posted_on(); ?>
				</div><!-- .entry-meta -->
				<?php endif; ?>
			</header><!-- .entry-header -->

			<div class="wpautomate_post_content">
				<?php	the_excerpt();	?>
			</div>
		</div><!-- .entry-content -->
		<footer class="entry-footer">
			<?php wpautomate_entry_footer(); ?>
		</footer><!-- .entry-footer -->
	</div>
</article><!-- #post-## -->
