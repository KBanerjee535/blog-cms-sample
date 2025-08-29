<?php
			$post_classes=wpautomate_post_item_classes();
			$post_item_class=$post_classes['post_item_class'].' '.$post_classes['col_class'];
?>
<article id="post-<?php the_ID(); ?>" <?php post_class($post_item_class); ?>>
	<div class="post-wrapper">
		<?php
			if(get_post_meta(get_the_ID(),'_wpautomate_itb-audio-option',true)=='upload_mp3')
			{
				$sc_audio_url = get_post_meta(get_the_ID(),'_wpautomate_audio_url',true);
				if (has_post_thumbnail())
				{
		?>
				<div class="wpautomate_post_featured_image responsive-audio">
					<?php	 the_post_thumbnail($post_classes['post_image_size']); ?>
				</div>
		<?php
				}//if end
				if($sc_audio_url)
				{
		?>
					<div class="responsive-audio">
				    <audio controls>
			            <source src="<?php echo esc_url($sc_audio_url);  ?>" type="audio/mpeg">
			      </audio>
		      </div>
		<?php
				} //if end
			}//if end
			if(get_post_meta(get_the_ID(),'_wpautomate_itb-audio-option',true)=='embed_mp3')
			{
				$sc_audio_embed = get_post_meta(get_the_ID(),'_wpautomate_audio-embed',true);
				if($sc_audio_embed)
				{
		?>
			<div class="responsive-audio">
				<?php  echo wp_oembed_get($sc_audio_embed); ?>
			</div>
		<?php
	      }
	      else
	      {
	      	if (has_post_thumbnail())
					{
		?>
						<div class="wpautomate_post_featured_image responsive-video">
							<?php	 the_post_thumbnail($post_classes['post_image_size']); ?>
						</div>
		<?php
					}//if end
      	}//if end
      }//if end
		?>
		<div class="entry-content">
			<header class="entry-header">
				<?php the_title( sprintf( '<h2 class="entry-title"><a href="%s" rel="bookmark">', esc_url( get_permalink() ) ), '</a></h2>' ); ?>
				<span class="dashicons wpautomate-music"></span>
				<?php if ( 'post' === get_post_type() ) : ?>
				<div class="entry-meta">
					<?php wpautomate_posted_on(); ?>
				</div><!-- .entry-meta -->
				<?php endif; ?>
			</header><!-- .entry-header -->
			<div class="wpautomate_post_content">
				<?php	the_excerpt();	?>
			</div>
			<footer class="entry-footer">
				<?php wpautomate_entry_footer(); ?>
			</footer><!-- .entry-footer -->
		</div><!-- .entry-content -->
	</div>
</article><!-- #post-## -->
