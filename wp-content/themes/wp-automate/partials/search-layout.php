<?php
$paged = (get_query_var('paged')) ? get_query_var('paged') : 1;

// WP_Query arguments
$args = array(
  's' => get_search_query(),
  'offset'            => ($paged -1) * 10,
  'paged'             => $paged,
);

// The Query
  $query = new WP_Query( $args );


?>


<div id="primary" class="content-area container blog-search-layout">
  <h1>Search For: <?php echo get_search_query(); ?></h1>
  <main id="main">
    
      
      <?php if (  $query->have_posts() ) : ?>
      <div class="row">
        <?php while (  $query->have_posts() ) : $query->the_post();	?>
         
          <?php   get_template_part( 'template-parts/content' ); ?>
         
        <?php endwhile; ?>
      </div>
        <?php else : ?>
          <?php get_template_part( 'template-parts/content', 'none' ); ?>
        <?php endif; ?>
      
    

  </main><!-- #main -->


  <?php  wp_reset_postdata(); ?>
  <?php do_action('wpautomate_pagination_block'); ?>

</div>


