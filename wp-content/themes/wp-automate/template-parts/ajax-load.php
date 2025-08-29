<?php

		$post_classes=primestudio_post_item_classes();
		$post_item_class=$post_classes['post_item_class'];
		$post_class=implode(' ',get_post_class($post_item_class));
		$col_no=primestudio_post_col_class_ajax();
		/***** CONTENT ***/
		$count=0;
		if($ajax_posts->have_posts())
    {
    	while ($ajax_posts->have_posts()) : $ajax_posts->the_post();


    		$count++;
    		if($count>$col_no)
    		{
    			$count=1;
    		}
    		$format=get_post_format(get_the_ID())==''?'aside':get_post_format(get_the_ID());

    		$icon_class=$format;
    		switch($format)
    		{
    			case 'audio':
    									$icon_class="music";
    									break;
    			case 'image':
    									$icon_class="landscape-image";
    									break;
    			case 'quote':
    									$icon_class="quotes";
    									break;
    			case 'link':
    									$icon_class="chain-links";
    									break;
    			case 'standard':
    									$icon_class="document";
    									break;
    			case 'aside':
    									$icon_class="document";
    									break;
    			case 'status':
    									$icon_class="document";
    									break;
    		}

    		$col_class="col-no-".$count;
    		$link_url=$format=='link'?get_post_meta(get_the_ID(), '_primestudio_link_text', true):get_permalink();

    			WPBMap::addAllMappedShortcodes();
				ob_start();
				if(get_post_format()=='' || get_post_format()=='post-format-0' || get_post_format()=='aside')
				{	
					get_template_part( 'template-parts/content');
				}
				else
				{
				 	get_template_part( 'template-parts/post-formats/content', get_post_format() );
				}
				$output.=ob_get_clean();
				



			endwhile;
			$result['status']=1;
		}
		else
		{
			$output.='<div class="no-post-data"><span class="no-data-found">'.esc_html('No More Post Available','primestudio').'</span></div>';
			$result['status']=0;
		}
		$result['output']=$output;
