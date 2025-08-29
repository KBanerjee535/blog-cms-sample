<?php
// print "<pre>";
// print_r($slider_list);
// die();
$output = '';
$output.='<div class="ze-cpt-slider clearfix">';
$output.='<div class="ze-cpt-slides-list">';

if ( $slider_list->have_posts() ) : while ( $slider_list->have_posts() ) : $slider_list->the_post();   // post loop
    
    $output.='<div class="slidder-image">';
    if ( has_post_thumbnail() ) {
        $thumb = wp_get_attachment_image( get_post_thumbnail_id( get_the_ID() ), 'full' );
        // $output .= '<a href="' . get_the_permalink() . '">';
        $output .=  $thumb;
        // $output .= '</a>';
    }
    $output.='</div>';

endwhile;endif;
wp_reset_postdata();
wp_reset_query();

$output.='</div>';
$output.='</div>';
