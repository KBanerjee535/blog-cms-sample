<div class="col-md-12">
  
    <div class="single-question-thumbnail-css col-md-12">
    <?php
                if (has_post_thumbnail())
                {
                    $img_url=wp_get_attachment_url( get_post_thumbnail_id() );
            ?>
                <img src="<?php echo $img_url; ?>" alt="<?php echo get_the_title(); ?>" class="pull-left">
            <?php 
                }
           
        ?>

    </div>       

    <div class="question-content-css">

        <div class="single-question-hover-title">
                <h3>
                        <?php echo get_the_title(); ?>
                </h3>
        </div>  

        <div class="single-question-content-css">

            <?php the_content(); ?>
            
        </div>

    </div>

</div>