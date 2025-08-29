<?php
	$hide_title = get_post_meta( get_the_ID() , '_wpautomate_page_hide_title',1 );//die();
?>

<article id="post-<?php the_ID(); ?>" <?php post_class(); ?>>
	
	<?php
			if(!$hide_title)
			{
				the_title( '<header class="entry-header"><h1 class="entry-title">', '</h1></header><!-- .entry-header -->' );
			}
		?>
	

	<div class="entry-content">
		<?php the_content(); ?>
		<?php	wp_link_pages( array('before' => '<div class="page-links">' . esc_html__( 'Pages:', 'wpautomate' ),'after'  => '</div>',) );	?>
	</div><!-- .entry-content -->

	<footer class="entry-footer">
		<?php	edit_post_link(sprintf(esc_html__( 'Edit %s', 'wpautomate' ),the_title( '<span class="screen-reader-text">"', '"</span>', false )),'<span class="edit-link">','</span>');	?>
	</footer><!-- .entry-footer -->
</article><!-- #post-## -->

