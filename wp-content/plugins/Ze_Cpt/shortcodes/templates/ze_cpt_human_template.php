<?php

$output='';

$output.='<div class="ze-cpt-human clearfix container">';
$output.='<div class="row">';


if ( $human_list->have_posts() ) : while ( $human_list->have_posts() ) : $human_list->the_post();   // post loop
    
$output.='<div class="ze-cpt-humans-list col col-md-4">';

    $output.='<div class="human-image">';
    if ( has_post_thumbnail() ) {
        $thumb = wp_get_attachment_image( get_post_thumbnail_id( get_the_ID() ), 'full' );
        $output .= '<a href="javascript:void(0);">';
        $output .=  $thumb;
        $output .= '</a>';
    $output.='<div class="overlay">';
    $social_links=get_post_meta(get_the_ID(),'_human_social_link_group',true);
    
        foreach($social_links as $link)
        {
            $output.='<a class="social-links" target="_blank" href="'.$link["social_url"].'">';
            $output.='<i class="fa '.$link["social_link"].'"></i>';
            $output.= '</a>';    
        }
    
    $output.='</div>';     

    }
    $output.='</div>';

    $output.='<div class="human-title">';
    $output.= '<a href="javascript:void(0);">';
    $output.=get_the_title();
    $output.= '</a>';    
    $output.='</div>'; 

    $output.='<div class="human-profession">';
    $output.=get_post_meta( get_the_ID(), 'human_profession', TRUE );
    $output.='</div>'; 

    
    $output.='</div>';
    


endwhile;endif;
wp_reset_postdata();
wp_reset_query();

$output.='</div>';
$output.='</div>';

