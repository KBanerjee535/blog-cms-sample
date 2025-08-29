<?php

$output = '';

$output.='<div class="ze-cpt-advisor clearfix container">';
$output.='<div class="row">';

if ( $advisor_list->have_posts() ) : while ( $advisor_list->have_posts() ) : $advisor_list->the_post();   // post loop
    
$output.='<div class="ze-cpt-advisors-list col col-md-4">';

    $output.='<div class="advisor-image">';
    if ( has_post_thumbnail() ) {
        $thumb = wp_get_attachment_image( get_post_thumbnail_id( get_the_ID() ), 'full' );
        $output .= '<a href="javascript:void(0);">';
        $output .=  $thumb;
        $output .= '</a>'; 
    }
    $output.='</div>';

    $output.='<div class="advisor-title">';
    $output.= '<a href="javascript:void(0);">';
    $output.=get_the_title();
    $output.= '</a>';    
    $output.='</div>'; 

    $output.='<div class="advisor-profession">';
    $output.=get_post_meta( get_the_ID(), 'advisory_profession', TRUE );
    $output.='</div>'; 

    $output.='</div>';


endwhile;endif;
wp_reset_postdata();
wp_reset_query();

$output.='</div>';
$output.='</div>';

