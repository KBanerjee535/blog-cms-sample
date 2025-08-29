
<div id="primary" class="content-area col col-12">
<main id="main" class="site-main">

<div class="search-content-wrapper styling-search-bar">
    <div class="search-top">
            <h1>How can we help you?</h1>
    </div>
    <div class="search_box input_box">
        <form role="search" method="get" id="searchform" class="search-form" action="<?php esc_url( site_url( '/' ) ); ?>">
            <input type="search" class="search-field" placeholder="Ask us a question" value="<?php get_search_query(); ?>" name="s" title="<?php esc_attr_x( 'Search for:', 'label' ); ?>"><button type="submit"><span class="wpautomate wpautomate-search-icon"></span></button>
            <input type="hidden" name="post_type" value="ze_questions">
        </form>
    </div>
    <div class="search-bottom">
            <p>
           Or check out frequently asked questions down below.
      </p>
    </div>
</div>

<section class="search-contents-wrapper">

<div class="container">
<div class="row">

<?php
$categories = get_terms( array(
    'taxonomy' => 'ze_questions_category',
    'hide_empty' => true,
) );
?>

<div class="questions-category-list col-12 col-md-3">
  <div class="link-wrapper clearfix">
  <?php
    $termId = get_term_by( 'slug', get_query_var( 'term' ), get_query_var( 'taxonomy' ) )->term_id;

    foreach ( $categories as $category )
        {
            $activeClass = $termId == $category->term_id ? 'active-category' : '';
            ?>
            <div class="category-label <?php echo $activeClass; ?>">
                <a href="<?php echo get_term_link($category->term_id,'ze_questions_category'); ?>">
                    <?php echo $category->name; ?>
                </a>
            </div>
            <?php
        }
  ?>
</div>
</div>
<div class="question-answer-wrapper col-12 col-md-9">
        <?php
        $queried_object = get_queried_object();
        $term_id = $queried_object->term_id;
        $args = [
            'post_type' => 'ze_questions',
            'orderby' => 'date',
            'order'   => 'ASC',
            'nopaging' => true,
            'tax_query' => [
                [
                'taxonomy' => 'ze_questions_category',
                'terms' => $term_id,
                ],
            ],
            ];
            $allposts = get_posts($args);

        foreach ($allposts as $allpost)
            {
        ?>
                <div class="question-answer-section">
                    <div class="question-label">
                        <h2> <?php echo get_post_meta($allpost->ID,'questions_label',true); ?></h2>
                    </div>
                    <div class="question-item">
                        <div class="question-title">
                            <h3><?php echo '<span>Q.</span>'.$allpost->post_title ; ?></h3>

                          <div class="arrow-question">

                          </div>
                        </div>
                        <div class="question-content">
                            <?php echo $allpost->post_content ; ?>
                        </div>
                    </div>
                </div>
        <?php
            }
        ?>
</div>
</div>
</div>
</section>


</main><!-- #main -->

</div><!-- #primary -->

<script>
jQuery(document).ready(function(){
  jQuery(".question-item").click(function(){
    jQuery(this).toggleClass("minus-icon");
    jQuery(this).siblings().removeClass('minus-icon');
  });
});
</script>