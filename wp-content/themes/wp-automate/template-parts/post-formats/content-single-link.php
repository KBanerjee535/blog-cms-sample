<?php
			$post_classes=wpautomate_post_item_classes();
			$post_item_class=$post_classes['post_item_class'].' '.$post_classes['col_class'];
			$link_url= get_post_meta(get_the_ID(), '_wpautomate_link_text', true);
?>

<header class="entry-header singles">
  <span class="dashicons wpautomate-chain-links"></span>
		<?php the_title( sprintf( '<h2 class="entry-title"><a href="%s" rel="bookmark">', esc_url( $link_url ) ), '</a></h2>' ); ?>
		<span class="dashicons wpautomate-chain-links"></span>
</header><!-- .entry-header -->
