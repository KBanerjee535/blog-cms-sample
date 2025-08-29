<?php
	if(get_post_meta(get_the_ID(),'_wpautomate_itb-audio-option',true)=='upload_mp3')
	{
		$sc_audio_url = get_post_meta(get_the_ID(),'_wpautomate_audio_url',true);
		if (has_post_thumbnail())
		{
?>
	<div class="responsive-audio">
		<div class="wpautomate_post_featured_image">
			<?php	 the_post_thumbnail('thumbnail'); ?>
		</div>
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
			<div class="responsive-audio">
				<div class="wpautomate_post_featured_image">
					<?php	 the_post_thumbnail('thumbnail'); ?>
				</div>
			</div>
<?php
			}//if end
  	}//if end
  }//if end
?>

<header class="entry-header singles">
	<span class="dashicons wpautomate-music"></span>
	<?php the_title( '<h1 class="entry-title">', '</h1>' ); ?>

	<div class="entry-meta">
		<?php wpautomate_posted_on(); ?>
	</div><!-- .entry-meta -->
</header><!-- .entry-header -->

