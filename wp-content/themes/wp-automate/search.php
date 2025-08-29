<?php
get_header();

?>

<?php
    $post_type = $_GET['post_type'];

?>
<?php if ( $post_type != 'ze_questions') : ?>
  <?php  get_template_part( 'partials/search-layout' ); ?>

<?php elseif ( $post_type == 'ze_questions') : ?>
  <?php  get_template_part( 'template-parts/search-result-question-loop', '' ); ?>

<?php else : ?>
    Template should be added
<?php endif; ?>

<?php get_footer(); ?>
