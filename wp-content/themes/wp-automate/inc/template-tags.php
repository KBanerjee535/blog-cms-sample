<?php
/**
 * Custom template tags for this theme.
 *
 * Eventually, some of the functionality here could be replaced by core features.
 *
 * @package wpautomate
 */

if ( ! function_exists( 'wpautomate_posted_on' ) ) :
/**
 * Prints HTML with meta information for the current post-date/time and author.
 */
function wpautomate_posted_on($flag=0) {

	$posted_on ='';
	$result='';
	if(wpautomate_get_option('gn-date-checkbox')==1)
	{
		$date_format=wpautomate_get_option('date-format-text');
		$posted_on = sprintf('<i class="fa fa-calendar"></i>'.esc_html_x( ' %s', 'post date', 'wpautomate' ),'<a href="' . esc_url( get_permalink() ) . '" rel="bookmark">' . esc_html( get_the_date($date_format)) . '</a>');
	}
	$byline='';
	if(wpautomate_get_option('gn-author-checkbox')==1)
	{
		$byline = sprintf('<i class="fa fa-user"></i>'.esc_html_x( ' %s', 'post author', 'wpautomate' ),'<span class="author vcard"><a class="url fn n" href="' . esc_url( get_author_posts_url( get_the_author_meta( 'ID' ) ) ) . '">' . esc_html( ucwords(get_the_author()) ) . '</a></span>');
	}
	if($flag==0)
	{
		if($posted_on!='')
		{
			printf(__('<span class="posted-on">%s</span>','wpautomate'),$posted_on);
		}
		if($byline!='')
		{
			printf(__('<span class="byline">%s</span>','wpautomate'),$byline);
		}
	}
	else
	{
		$result=sprintf(__('<span class="posted-on">%1$s</span><span class="byline">%2$s</span>','wpautomate'),$posted_on,$byline);
		return $result;
	}

}
endif;

if ( ! function_exists( 'wpautomate_entry_footer' ) ) :
/**
 * Prints HTML with meta information for the categories, tags and comments.
 */
function wpautomate_entry_footer($flag=0) {
	// Hide category and tag text for pages.
	$result='';
	$postinfo_meta='';
	if ( 'post' === get_post_type() )
	{
		/* translators: used between list items, there is a space after the comma */
		$categories_list = get_the_category_list( esc_html__( ', ', 'wpautomate' ) );
		if(wpautomate_get_option('gn-cat-checkbox')==1)
		{
			if ( $categories_list && wpautomate_categorized_blog() )
			{

				$result.=sprintf( '<span class="cat-links"> <i class="fa fa-folder-open"></i>' . esc_html__( ' %1$s', 'wpautomate' ) . '</span>', $categories_list ); // WPCS: XSS OK.
			}
		}
	}
	if(wpautomate_get_option('gn-tags-checkbox')==1)
		{
			$tags_list = get_the_tag_list( '', esc_html__( ', ', 'wpautomate' ) );
			if ( $tags_list )
			{
				$result.=sprintf( '<span class="tags-links"> <i class="fa fa-tags"></i> ' . esc_html__( ' %1$s', 'wpautomate' ) . '</span>', $tags_list ); // WPCS: XSS OK.
			}
		}

	if ( ! is_single() && ! post_password_required()  )
	{
		if(wpautomate_get_option('gn-comments-checkbox')==1)
		{
				$result.=sprintf(__('<span class="comments-link">','wpautomate'));

				if(( comments_open() || get_comments_number() ))
				{
					if(get_comments_number()>0)
					{
						if(comments_open())
						{
							$result.=sprintf('<i class="fa fa-comments"></i>','wpautomate');
						}
						else
						{
							$result.=sprintf('<i class="fa fa-ban"></i>','wpautomate');
						}
					}

					$result.=wpautomate_get_comments_popup_link(esc_html__('No Comments','wpautomate'), esc_html__(' 1 Comment','wpautomate'), ' % '.esc_html__('Comments','wpautomate') );

				}
				else
				{
					if(!comments_open())
			    {
			    		$postinfo_meta= ' <i class="fa fa-ban"></i> ';
					 		$postinfo_meta .=wpautomate_get_comments_popup_link( esc_html__(' 0 comments','wpautomate'), esc_html__(' 1 comment','wpautomate'), ' %'.esc_html__(' Comments','wpautomate') );
					}
					$result.=sprintf(__('%s','wpautomate'),$postinfo_meta);

				}
				$result.=sprintf(__('</span>','wpautomate'));

			}
	}
	if($flag==0)
	{
		printf(__('%s','wpautomate'),$result);
	}
	else
	{
		return $result;
	}
}//end of function
endif;

/**
 * Returns true if a blog has more than 1 category.
 *
 * @return bool
 */
function wpautomate_categorized_blog() {
	if ( false === ( $all_the_cool_cats = get_transient( 'wpautomate_categories' ) ) ) {
		// Create an array of all the categories that are attached to posts.
		$all_the_cool_cats = get_categories( array(
			'fields'     => 'ids',
			'hide_empty' => 1,
			// We only need to know if there is more than one category.
			'number'     => 2,
		) );

		// Count the number of categories that are attached to the posts.
		$all_the_cool_cats = count( $all_the_cool_cats );

		set_transient( 'wpautomate_categories', $all_the_cool_cats );
	}

	if ( $all_the_cool_cats > 1 ) {
		// This blog has more than 1 category so wpautomate_categorized_blog should return true.
		return true;
	} else {
		// This blog has only 1 category so wpautomate_categorized_blog should return false.
		return false;
	}
}

/**
 * Flush out the transients used in wpautomate_categorized_blog.
 */
function wpautomate_category_transient_flusher() {
	if ( defined( 'DOING_AUTOSAVE' ) && DOING_AUTOSAVE ) {
		return;
	}
	// Like, beat it. Dig?
	delete_transient( 'wpautomate_categories' );
}
add_action( 'edit_category', 'wpautomate_category_transient_flusher' );
add_action( 'save_post',     'wpautomate_category_transient_flusher' );

