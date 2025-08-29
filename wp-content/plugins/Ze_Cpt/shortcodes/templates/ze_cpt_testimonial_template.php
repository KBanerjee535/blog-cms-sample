<?php

$output='';

$output.='<div class="ze-cpt-testimonial clearfix container">';
$output.='<div class="row">';


if ( $testimonial_list->have_posts() ) : while ( $testimonial_list->have_posts() ) : $testimonial_list->the_post();   // post loop
    
$output.='<div class="ze-cpt-testimonials-list col col-12 col-sm-12 col-md-4">';

  $output.='<div class="testimonial-box">';

    $output.='<div class="testimonial-title">';
    $output.= '<a href="javascript:void(0);">';
    $output.=get_the_title();
    $output.= '</a>';    
    $output.='</div>'; 

    $output.='<div class="testimonial-content">';
    $output.=get_the_content();
    $output.='</div>'; 

    $output.='<div class="author-row">';
    $output.='<div class="testimonial-image">';
    if ( has_post_thumbnail() ) {
        $thumb = wp_get_attachment_image( get_post_thumbnail_id( get_the_ID() ), 'full' );
        $output .= '<a href="javascript:void(0);">';
        $output .=  $thumb;
        $output .= '</a>';    
    }
    $output.='</div>';

    $output.='<div class="testimonial-author-content-wrapper">';

        $output.='<div class="testimonial-author">';
        $output.=get_post_meta( get_the_ID(), 'author_name', TRUE );
        $output.='</div>'; 

        $output.='<div class="testimonial-profession">';
        $output.=get_post_meta( get_the_ID(), 'testimonial_designation', TRUE );
        $output.='</div>'; 
        
    $output.='</div>'; 
    $output.='</div>';
    $output.='</div>';
    $output.='</div>';
    


endwhile;endif;
wp_reset_postdata();
wp_reset_query();

$output.='</div>';
$output.='</div>';

