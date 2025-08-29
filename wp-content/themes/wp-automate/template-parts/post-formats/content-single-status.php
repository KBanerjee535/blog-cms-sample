<?php
	$status=get_post_meta(get_the_ID(),'_wpautomate_itb-status-field',true);
	if (has_post_thumbnail())
	{
?>
	<div class="wpautomate_post_featured_image">
		<?php	 the_post_thumbnail('thumbnail'); ?>
	</div>
<?php
	}
	if(!empty($status))
	{
?>
	<div class="wpautomate-status-overlay">
			<?php printf('%s',$status); ?>
	</div>
<?php
	}
?>

<header class="entry-header singles">
  <span class="dashicons wpautomate-tags"></span>
	<?php the_title( '<h1 class="entry-title">', '</h1>' ); ?>
</header><!-- .entry-header -->

