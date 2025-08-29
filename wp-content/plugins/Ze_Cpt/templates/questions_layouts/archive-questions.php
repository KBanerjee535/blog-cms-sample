<?php

           $post_classes=wpautomate_post_item_classes();
           $post_item_class=$post_classes['post_item_class'].' '.$post_classes['col_class'];

?>
<article id="post-<?php the_ID(); ?>" <?php post_class($post_item_class); ?>>
   <div class="post-wrapper question_list">
       
           <div class="wpautomate_post_featured_image team-list">
               <a href="<?php echo esc_url( get_permalink()); ?>">
               <?php    the_post_thumbnail($post_classes['post_image_size']); ?>
               </a>
               <div class="overlay">
                   <div class="team-hover-title">
                     <h3>
                        <a href="<?php echo esc_url( get_permalink()); ?>">
                           <?php echo get_the_title(); ?>
                        </a>  
                    </h3>
                   </div>                        
               </div>

               <div class="overlay">
                   <div class="team-hover-content">
                       
                           <?php the_excerpt(); ?>
                       
                   </div> 
                                
               </div>
           </div>
     

       <!-- Info Section Eended -->
   </div>
</article><!-- #post-## -->