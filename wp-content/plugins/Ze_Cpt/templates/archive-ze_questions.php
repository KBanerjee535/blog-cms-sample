<?php

/******* Archive Page ***/
get_header();

/**** SIDEBAR SETTINGS STARTS ******/
$hide_sidebar = wpautomate_get_option('blog-page-sidebar');
$primary_grid_class =  $hide_sidebar==1 ? 'col-md-12' :  'col-md-8';
$sidebar_position_class='';
if($hide_sidebar==1)
{
$sidebar_position_class='sidebar-position-left'; //defined in style.css
}
if($hide_sidebar==3)
{
$sidebar_position_class='sidebar-position-right';
}
/**** SIDEBAR SETTINGS ENDS ******/
?>
<div id="primary" class="content-area <?php echo esc_attr($sidebar_position_class); ?>">
<main id="main" class="site-main">
<?php if ( have_posts() ) : ?>

<?php if ( is_home() && ! is_front_page() ) : ?>
<header>
<h1 class="page-title screen-reader-text"><?php single_post_title(); ?></h1>
</header>
<?php endif; ?>
<div class="<?php echo esc_attr(wpautomate_archive_container_classes()); ?> cpt-pagination-class">
<?php
while ( have_posts() ) : the_post();

    $filename=ZE_CPT_TEMPLATE_DIR."templates/questions_layouts/archive-questions.php";
    require($filename);

endwhile;
?>
</div>
<!-- PAGINATION BLOCK -->
<?php do_action('wpautomate_pagination_block'); ?>
<!-- PAGINATION BLOCK -->
<?php else : ?>
<?php get_template_part( 'template-parts/content', 'none' ); ?>
<?php endif; ?>

</main><!-- #main -->
</div><!-- #primary -->

<?php $hide_sidebar==1?'':get_sidebar(); ?>
<?php get_footer(); ?>