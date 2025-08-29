<?php
	$sc_quote_text = get_post_meta(get_the_ID(),'_wpautomate_itb-quote',true);
  $sc_quote_author = get_post_meta(get_the_ID(),'_wpautomate_itb-quote-author',true);
	if (has_post_thumbnail())
	{
		$large_image_url = wp_get_attachment_image_src( get_post_thumbnail_id() );
?>
	<div class="wpautomate_post_featured_image">
		<?php	 the_post_thumbnail('thumbnail'); ?>
	</div>
<?php
	}
	if($sc_quote_text)
	{
?>
	<div class="wpautomate-quote-overlay">
		<div class="quote-icon">
			<span class="dashicons wpautomate-quotes"></span>
		</div>
		<blockquote><p>
		<?php
				printf(__('%s','wpautomate'),$sc_quote_text);
		?>
		<br>
		<cite>
			<?php	printf(__('%s','wpautomate'),$sc_quote_author); ?>
		</cite>
		</p>
		</blockquote>
	</div>
<?php
	}
?>
<header class="entry-header">
	<?php the_title( '<h1 class="entry-title">', '</h1>' ); ?>
</header><!-- .entry-header -->

