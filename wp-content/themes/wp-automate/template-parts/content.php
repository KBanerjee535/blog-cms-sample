<?php

			$post_classes=wpautomate_post_item_classes();
			$post_item_class=$post_classes['post_item_class'].' '.$post_classes['col_class'];
?>
<article class="col-md-6 col-12" id="post-<?php the_ID(); ?>" <?php post_class($post_item_class); ?>>
	<div class="post-wrapper">
		<?php
			if (has_post_thumbnail())
			{
				$large_image_url = wp_get_attachment_image_src( get_post_thumbnail_id() );
		?>
			<div class="wpautomate_post_featured_image">
				<?php	 the_post_thumbnail($post_classes['post_image_size']); ?>
			</div>
		<?php
			}
		?>
		<div class="entry-content">

			<!-- Info Section Started -->
			<header class="entry-header">
				<?php the_title( sprintf( '<h2 class="entry-title"><a href="%s" rel="bookmark">', esc_url( get_permalink() ) ), '</a></h2>' ); ?>
			</header><!-- .entry-header -->
			<div class="wpautomate_post_content">
				<?php the_excerpt();	?>
			</div>
			<div class="blog-post-footer">
				 <a href="<?php echo get_the_permalink(); ?>" class="blog-main-btn"> Read more... </a>
		</div>	


			
		</div><!-- .entry-content -->

		<!-- Info Section Eended -->
	</div>
</article><!-- #post-## -->
