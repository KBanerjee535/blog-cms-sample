<?php
	if (has_post_thumbnail())
	{
		$large_image_url = wp_get_attachment_image_src( get_post_thumbnail_id() );
?>
	<div class="wpautomate_post_featured_image">
		<?php	 the_post_thumbnail('thumbnail'); ?>
	</div>
<?php
	}
?>
<div class="wpautomate-chat-overlay"> <!-- Will COME OVERLAY OF THUMBNAIL -->
<?php
		$sc_chat_conversation = get_post_meta(get_the_ID(),'_wpautomate_itb-chat-conversation',true);
		printf("%s",$sc_chat_conversation);
?>
</div>

<header class="entry-header singles">
	<span class="dashicons wpautomate-chat"></span>
	<?php the_title( '<h1 class="entry-title">', '</h1>' ); ?>

	<div class="entry-meta">
		<?php wpautomate_posted_on(); ?>
	</div><!-- .entry-meta -->
</header><!-- .entry-header -->

