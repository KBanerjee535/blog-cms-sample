<?php
			$post_classes=wpautomate_post_item_classes();
			$post_item_class=$post_classes['post_item_class'].' '.$post_classes['col_class'];
?>
<article id="post-<?php the_ID(); ?>" <?php post_class($post_item_class); ?>>
	<div class="post-wrapper">
		<?php
			if (has_post_thumbnail())
			{
				$large_image_url = wp_get_attachment_image_src( get_post_thumbnail_id() );
		?>
			<div class="wpautomate_post_featured_image image_post_format">
					<?php	 the_post_thumbnail($post_classes['post_image_size']); ?>
			</div>
		<?php
			}
		?>
		<div class="entry-content">

			<header class="entry-header">
				<?php the_title( sprintf( '<h2 class="entry-title"><a href="%s" rel="bookmark">', esc_url( get_permalink() ) ), '</a></h2>' ); ?>
				<span class="dashicons wpautomate-landscape-image"></span>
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
