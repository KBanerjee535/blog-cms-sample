<article id="post-<?php the_ID(); ?>" class="col-md-8">
	<?php
			$post_format=get_post_format();
			if(get_post_format()=='')
			{
				$post_format='standard';
			}
			get_template_part( 'template-parts/post-formats/content-single', $post_format );
	?>
	<div class="entry-content">
	<div class="tag-options">
		<?php
			if(wpautomate_get_option('gn-cat-checkbox')==1)
			{
		?>
				<div class="category-wrapper">
						<?php printf(__('%s','wpautomate'),wpautomate_postCategories()); ?>
				</div>
		<?php
			}
			if(wpautomate_get_option('gn-tags-checkbox')==1)
			{
		?>
				<div class="tag-wrapper">
						<?php printf(__('%s','wpautomate'),wpautomate_postTags()); ?>
				</div>
		<?php
			}
			if(wpautomate_get_option('gn-date-checkbox')==1)
			{
		?>
				<div class="date-wrapper">
						<?php printf(__('%s','wpautomate'),wpautomate_postedOn()); ?>
				</div>
		<?php
			}
			if(wpautomate_get_option('gn-like-checkbox')==1)
			{
		?>
				<div class="like-wrapper">
						<?php // printf(__('%s','wpautomate'),wpautomate_postLikeOutput()); ?>
				</div>
		<?php
			}
		?>
		<?php
		$meta = '';
			$meta.='<div class="post-author"> <a href="'.esc_url( get_author_posts_url( get_the_author_meta( 'ID' ) ) ).'"><i class="fa fa-user" aria-hidden="true"></i> By '.get_the_author().'</a></div>';
            // $posted = get_the_time('U',$allpost->ID);
			$meta.='<div class="post-suthor"><i class="fa fa-calendar" aria-hidden="true"></i> Published on '.get_the_date().'</div>';
			echo $meta;
			// human_time_diff($posted,current_time('U'))

		?>

	</div>
		<?php the_content(); ?>
		<?php
			wp_link_pages( array(
				'before' => '<div class="page-links">' . esc_html__( 'Pages:', 'wpautomate' ),
				'after'  => '</div>',
			) );
		?>
	</div><!-- .entry-content -->


</article><!-- #post-## -->
<?php $hide_sidebar ?  '' :  get_sidebar(); ?>
<div class="bottom-content col col-12">

				<?php
					$attachment_ids = attachment_url_to_postid(get_post_meta(get_the_id(), 'post-content-image', true ));
				 if(get_post_meta(get_the_id(), 'post-content-image', true )){?>
				 	<div class="image-area">
				  <?php echo wp_get_attachment_image( $attachment_ids, 'wpautomate_blog_list_tailtag',true); ?> </div> <?php } ?>
				<div class="content-area"> <?php echo get_post_meta(get_the_id(), 'banner-bottom-content', true ); ?> </div>
</div>
<footer class="entry-footer col col-12">
		<div class="below-post-content">
			<div>
				<?php
					if(wpautomate_get_option('wpautomate-share-checkbox')==1 || wpautomate_get_option('wpautomate-share-checkbox')=='')
					{
						$share_it_text=wpautomate_get_option('social-share-text');
				?>
						<div class="wpautomate-share-options col-md-4">
							<?php
								if($share_it_text!='')
								{
							?>
							<h6 class="share_it"><?php printf('%s',esc_html($share_it_text)); ?></h6>
							<?php
								}
							?>
							<?php printf(__('%s','wpautomate'),wpautomate_SocialMeta()); ?>
						</div>
						 <div class="post-tags col-md-3">
						 <i class="fa fa-tags"></i>
						 <?php
						 	$alltagssingle = '';
						    $post_tags = get_the_tags();
							$separator = ', ';
							if (!empty($post_tags)) {
								foreach ($post_tags as $tag) {
									$alltagssingle.= '<a href="' . get_tag_link($tag->term_id) . '">' . $tag->name . '</a>' . $separator;
								}

							 }
							 echo rtrim($alltagssingle, $separator);
							 ?>

						</div>

										<?php if(wpautomate_get_option('gn-like-checkbox')==1)
						{
					?>


							<div class="like-wrapper col-md-2">
									<?php printf(__('%s','wpautomate'),wpautomate_postLikeOutput()); ?>
							</div>

							<div class="post-categories col-md-3">
									<?php $categories = get_the_category( get_the_id() );

							$separator = ', ';
							echo "Category:";
							$allcatsssingle = '';
							if (!empty($categories)) {
								foreach ($categories as $category) {
									$allcatsssingle .= ' <a href="' . get_tag_link($category->term_id) . '">' . $category->name . '</a>' . $separator;
								} }
							 echo rtrim($allcatsssingle, $separator);

								?>

							</div>
					<?php
						} ?>

				<?php
					}
				?>
			</div>
		</div>
		<?php
			if(wpautomate_get_option('wpautomate-author-checkbox')==1)
      {
		?>
				<div class="author-wrapper post-author-box">
					<div>
						<?php // echo wpautomate_author_box(); ?>
					</div>
				</div>
		<?php
			}
		?>
	</footer><!-- .entry-footer -->