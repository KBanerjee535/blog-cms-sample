

<div id="primary" class="clearfix question-search-result">
<main id="main" class="site-main">
	<div class="search-content-wrapper styling-search-bar">
			<div class="search-top">
							<h1>How can we help you?</h1>
			</div>
			<div class="search_box input_box">
					<form role="search" method="get" id="searchform" class="search-form" action="<?php esc_url( site_url( '/' ) ); ?>">
							<input type="search" class="search-field" placeholder="Ask us a question" value="<?php get_search_query(); ?>" name="s" title="<?php esc_attr_x( 'Search for:', 'label' ); ?>"><button type="submit"><span class="wpautomate wpautomate-search-icon"></span></button>
							<input type="hidden" name="post_type" value="ze_questions">
					</form>
			</div>
			<div class="search-bottom">
							<p>
						Or check out frequently asked questions down below.
				</p>
			</div>
	</div>


<?php if ( have_posts() ) : ?>

<div class="outer-wrapper clearfix">
	<div class="clearfix tabbed-category ze-vc-elements-main-wrapper container">

		<div class="clearfix title-bar">
			<h1 class="category-title"><?php printf( esc_html__( 'Search for: %s', 'wpautomate' ), '<span>' . get_search_query() . '</span>' ); ?></h1>
			<div class="search_result_count"><?php if(get_post_type()=='ze_questions') { printf(esc_html__('Found %s Questions','wpautomate'),wpautomate_searchResultCount()); }else{ printf(esc_html__('Found %s Post','wpautomate'),wpautomate_searchResultCount()); }  ?>
			</div>
		</div>

		<?php if(get_post_type()=='ze_questions')
		{
			while ( have_posts() ) : the_post();
			echo '<div id="exTab2" class="exTab2">';
			the_title('<h2 class="post-title">','</h2>');
			print '<div class="search-answer-content">'.get_the_content();
			echo '</div>';
			endwhile;
			do_action('wpautomate_pagination_block');
			wp_reset_query();
		}
		else{ ?>

			<div class="right-section">
				<div class="masonry bordered grid">

					<?php while ( have_posts() ) : the_post(); 	?>

						<div class="item brick" id="post-<?php echo get_the_ID(); ?>" >
							<div class="content">
								<div class="image-wrapper">
								<?php
								if (has_post_thumbnail())
									{
								?>
									<div class="post-feature-image">
										<img src="<?php echo get_the_post_thumbnail_url($allpost->ID,'full'); ?>">
									</div>
								<?php
									}
								?>
									<div class="social_share">
										<?php printf(__('%s','wpautomate'),wpautomate_SocialMeta(get_the_permalink(get_the_ID()))); ?>
									</div>
								</div>


								<div class="post-content-area">
									<?php the_title('<h2 class="post-title"><a href="'.get_the_permalink(get_the_ID()).'">','</a></h2>'); ?>
									<div class="posted-by">
										<div class="post-author">
											<a href="<?php echo get_author_posts_url( get_the_author_meta( 'ID' ) ); ?>"><?php esc_html_e('by ','wpautomate'); echo get_the_author(); ?></a>
										</div>
										<div class="post-date"><?php echo human_time_diff(get_the_time('U',get_the_ID()),current_time('U')); ?> ago</div>
									</div>
									<div class="post-excerpt"><?php echo  get_the_excerpt(get_the_ID(),100) ?></div>
									<div class="post-read-more">
										<a href="<?php the_permalink(); ?>"><?php esc_html_e('Read Full Post','wpautomate'); ?></a>
									</div>
								</div>
							</div>
						</div>

					<?php  endwhile; ?>
				</div>
				</div> 
								<?php } ?>
			</div>


		</main><!-- #main -->

<?php else : ?>
	<div class="outer-wrapper search-no-result clearfix">
		<div class="container text-center">
				<p><?php esc_html_e( 'Sorry, but nothing matched your search terms. Please try again with some different keywords.', 'wpautomate' ); ?></p>
		</div>
  </div>
	<?php endif; ?>
</div><!-- #primary -->

<?php //$hide_sidebar==1?'':get_sidebar(); ?>

<script>
jQuery( document ).ready(function($) {
    $('body').addClass('serch-result-template');
});
</script>

