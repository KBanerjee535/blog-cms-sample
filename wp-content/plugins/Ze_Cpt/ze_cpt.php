<?php
/*
Plugin Name: Ze Custom Post Types
Plugin URI: http://0effortthemes.com/
Description: Creates your necessary post types with absolute ease.
Author: 0effort Theme
Version: 1.0
Author URI: http://0effortthemes.com/
Text Domain: ze_cpt
*/
define( 'ZERO_EFFORT_CPT_VERSION', '1.0' );
if ( ! defined( 'ZE_CPT_PLUGIN_JS_URI' ) ) {
		define( 'ZE_CPT_PLUGIN_JS_URI', plugins_url( 'js/',__FILE__ ) );
}
if ( ! defined( 'ZE_CPT_VERSION' ) ) {
	define( 'ZE_CPT_VERSION', '1.0.0' );
}
if ( ! defined( 'ZE_CPT_PLUGIN_CSS_URI' ) ) {
	define( 'ZE_CPT_PLUGIN_CSS_URI', plugins_url( 'css/',__FILE__ ) );
}
if ( ! defined( 'ZE_CPT_TEMPLATE_DIR' ) ) {
		define( 'ZE_CPT_TEMPLATE_DIR', plugin_dir_path( __FILE__ ) );
}
if ( ! defined( 'ZE_CPT_SHORTCODE_DIR' ) ) {
	define( 'ZE_CPT_SHORTCODE_DIR', plugin_dir_path( __FILE__ ).'shortcodes' );
}
require_once( 'classes/ze_cpt_class.php' );
require_once( 'fields/ze_cpt_icon_selector.php' );

if ( class_exists( 'ze_cpt_class' ) ) {
	$ze_cpt_teams = get_posts( array( 'post_type' => 'team' ) );
	$team = array();
	foreach ( $ze_cpt_teams as $ze_cpt_team ) {
		$team[ $ze_cpt_team->ID ] = $ze_cpt_team->post_title;
	}

	$ze_cpt_players = get_posts( array( 'post_type' => 'player' ) );
	$players = array();
	foreach ( $ze_cpt_players as $ze_cpt_player ) {
		$players[ $ze_cpt_player->ID ] = $ze_cpt_player->post_title;
	}

	$ze_cpt_details = array(
		/****************Projects Post Type*****************/
		'ze_projects' => array(
			'labels' => array(
				'name' => esc_html__( 'Projects', 'ze_cpt' ),
				'singular_name' => esc_html__( 'Project', 'ze_cpt' ),
				'add_new' => esc_html__( 'Add New', 'ze_cpt' ),
				'add_new_item' => esc_html__( 'Add New Project', 'ze_cpt' ),
				'edit_item' => esc_html__( 'Edit Project', 'ze_cpt' ),
				'new_item' => esc_html__( 'New Project', 'ze_cpt' ),
				'view_item' => esc_html__( 'View Project', 'ze_cpt' ),
				'search_items' => esc_html__( 'Search Project', 'ze_cpt' ),
				'not_found' => esc_html__( 'No Project found', 'ze_cpt' ),
				'not_found_in_trash' => esc_html__( 'No Project found in Trash', 'ze_cpt' ),
				'menu_name' => esc_html__( 'Projects', 'ze_cpt' ),
			),
			'args' => array(
				'rewrite' => apply_filters( 'ze_projects_posttype_rewrite_args', array( 'slug' => 'ze_projects', 'with_front' => false ) ),
				'supports' => array( 'title','editor','thumbnail','excerpt','custom-fields','custom-fields','author' ),
				'menu_icon' => 'dashicons-portfolio',
			),
			'taxonomy' => array(
				'name' => 'ze_projects_category',
				'object_type' => 'ze_projects',
				'labels' => array(
					'name' => esc_html__( 'Project Categories', 'ze_cpt' ),
					'singular_name' => esc_html__( 'Project Category', 'ze_cpt' ),
					'search_items' => esc_html__( 'Search Categories', 'ze_cpt' ),
					'all_items' => esc_html__( 'All Categories', 'ze_cpt' ),
					'parent_item' => esc_html__( 'Parent Category', 'ze_cpt' ),
					'parent_item_colon' => esc_html__( 'Parent Category:', 'ze_cpt' ),
					'edit_item' => esc_html__( 'Edit Category', 'ze_cpt' ),
					'update_item' => esc_html__( 'Update Category', 'ze_cpt' ),
					'add_new_item' => esc_html__( 'Add New Category', 'ze_cpt' ),
					'new_item_name' => esc_html__( 'New Category Name', 'ze_cpt' ),
					'menu_name' => esc_html__( 'Project Categories', 'ze_cpt' ),
				),
				'args'  => array(),
			),
		),


		/****************Testimonials Post Type*****************/
		'ze_testimonials' => array(
			'labels' => array(
				'name' => esc_html__( 'Testimonials', 'ze_cpt' ),
				'singular_name' => esc_html__( 'Testimonial', 'ze_cpt' ),
				'add_new' => esc_html__( 'Add New', 'ze_cpt' ),
				'add_new_item' => esc_html__( 'Add New Testimonial', 'ze_cpt' ),
				'edit_item' => esc_html__( 'Edit Testimonial', 'ze_cpt' ),
				'new_item' => esc_html__( 'New Testimonial', 'ze_cpt' ),
				'view_item' => esc_html__( 'View Testimonial', 'ze_cpt' ),
				'search_items' => esc_html__( 'Search Testimonials', 'ze_cpt' ),
				'not_found' => esc_html__( 'No Testimonials found', 'ze_cpt' ),
				'not_found_in_trash' => esc_html__( 'No Testimonials found in Trash', 'ze_cpt' ),
				'menu_name' => esc_html__( 'Testimonials', 'ze_cpt' ),
			),
			'args' => array(
				'rewrite' => apply_filters( 'ze_testimonials_posttype_rewrite_args', array( 'slug' => 'ze_testimonials', 'with_front' => false ) ),
				'supports' => array( 'title','editor','thumbnail','excerpt','custom-fields','custom-fields','author' ),
				'menu_icon' => 'dashicons-testimonial',
			),
			'taxonomy' => array(
				'name' => 'ze_testimonial_category',
				'object_type' => 'ze_testimonials',
				'labels' => array(
					'name' => esc_html__( 'Testimonial Categories', 'ze_cpt' ),
					'singular_name' => esc_html__( 'Testimonial Category', 'ze_cpt' ),
					'search_items' => esc_html__( 'Search Categories', 'ze_cpt' ),
					'all_items' => esc_html__( 'All Categories', 'ze_cpt' ),
					'parent_item' => esc_html__( 'Parent Category', 'ze_cpt' ),
					'parent_item_colon' => esc_html__( 'Parent Category:', 'ze_cpt' ),
					'edit_item' => esc_html__( 'Edit Category', 'ze_cpt' ),
					'update_item' => esc_html__( 'Update Category', 'ze_cpt' ),
					'add_new_item' => esc_html__( 'Add New Category', 'ze_cpt' ),
					'new_item_name' => esc_html__( 'New Category Name', 'ze_cpt' ),
					'menu_name' => esc_html__( 'Testimonial Categories', 'ze_cpt' ),
				),
				'args'  => array(),
			),
			'metavalues'  => array(
				'metabox' => true,
				'header'  => esc_html__( 'Testimonial ', 'ze_cpt' ),
				'fields'  => array(
					'header-testimonial' => array(
					   'name' => 'Testimonial Settings',
					   'id'   => 'testimonial-service',
					   'type' => 'title',
					   'before_row' => '<div id="tab-1" class="metabox-tab-container">',
					),
					'author_name' => array(
						'name' => 'Author',
						'type' => 'text',
						'id' => 'author_name',
					),
					'Venue' => array(
						'name' => 'Designation',
						'type' => 'text',
						'id' => 'testimonial_designation',
						'after_row' => '</div>'
					),

				),
			),
		),

		/****************Questions Post Type*****************/
		'ze_questions' => array(
			'labels' => array(
				'name' => esc_html__( 'Questions', 'ze_cpt' ),
				'singular_name' => esc_html__( 'Question', 'ze_cpt' ),
				'add_new' => esc_html__( 'Add New', 'ze_cpt' ),
				'add_new_item' => esc_html__( 'Add New Question', 'ze_cpt' ),
				'edit_item' => esc_html__( 'Edit Question', 'ze_cpt' ),
				'new_item' => esc_html__( 'New Question', 'ze_cpt' ),
				'view_item' => esc_html__( 'View Question', 'ze_cpt' ),
				'search_items' => esc_html__( 'Search Questions', 'ze_cpt' ),
				'not_found' => esc_html__( 'No Questions found', 'ze_cpt' ),
				'not_found_in_trash' => esc_html__( 'No Questions found in Trash', 'ze_cpt' ),
				'menu_name' => esc_html__( 'Questions', 'ze_cpt' ),
				'has_archive' => true,
			),
			'args' => array(
				'rewrite' => apply_filters( 'ze_questions_posttype_rewrite_args', array( 'slug' => 'ze_questions', 'with_front' => false ) ),
				'supports' => array( 'title','editor','thumbnail','excerpt','custom-fields','custom-fields','author' ),
				'menu_icon' => 'dashicons-hammer',
				'public' => true,
				'publicly_queryable' => true,
			),
			'taxonomy' => array(
				'name' => 'ze_questions_category',
				'object_type' => 'ze_questions',
				'labels' => array(
					'name' => esc_html__( 'Question Categories', 'ze_cpt' ),
					'singular_name' => esc_html__( 'Question Category', 'ze_cpt' ),
					'search_items' => esc_html__( 'Search Categories', 'ze_cpt' ),
					'all_items' => esc_html__( 'All Categories', 'ze_cpt' ),
					'parent_item' => esc_html__( 'Parent Category', 'ze_cpt' ),
					'parent_item_colon' => esc_html__( 'Parent Category:', 'ze_cpt' ),
					'edit_item' => esc_html__( 'Edit Category', 'ze_cpt' ),
					'update_item' => esc_html__( 'Update Category', 'ze_cpt' ),
					'add_new_item' => esc_html__( 'Add New Category', 'ze_cpt' ),
					'new_item_name' => esc_html__( 'New Category Name', 'ze_cpt' ),
					'menu_name' => esc_html__( 'Question Categories', 'ze_cpt' ),
				),
				'args'  => array(),
			),
			'supports' => array('editor'),
			'exclude_from_search'   => true,
			'metavalues'  => array(
				'metabox' => true,
				'header'  => esc_html__( 'Question Elements', 'ze_cpt' ),
				'fields'  => array(
					'header-team1' => array(
					   'name' => 'Question Settings',
					   'id'   => 'header-Question',
					   'type' => 'title',
					   'before_row' => '<div id="tab-1" class="metabox-tab-container">',
					),
					'questions_label' => array(
                        'name' => 'Label',
                        'type' => 'text',
                        'id' => 'questions_label',
					),

				),
			),
		),

		'ze_humans' => array(
			'labels' => array(
				'name' => esc_html__( 'Humans', 'ze_cpt' ),
				'singular_name' => esc_html__( 'Human', 'ze_cpt' ),
				'add_new' => esc_html__( 'Add New', 'ze_cpt' ),
				'add_new_item' => esc_html__( 'Add New Human', 'ze_cpt' ),
				'edit_item' => esc_html__( 'Edit Human', 'ze_cpt' ),
				'new_item' => esc_html__( 'New Human', 'ze_cpt' ),
				'view_item' => esc_html__( 'View Human', 'ze_cpt' ),
				'search_items' => esc_html__( 'Search Humans', 'ze_cpt' ),
				'not_found' => esc_html__( 'No Humans found', 'ze_cpt' ),
				'not_found_in_trash' => esc_html__( 'No Humans found in Trash', 'ze_cpt' ),
				'menu_name' => esc_html__( 'Humans', 'ze_cpt' ),
			),
			'args' => array(
				'rewrite' => apply_filters( 'ze_humans_posttype_rewrite_args', array( 'slug' => 'ze_humans', 'with_front' => false ) ),
				'supports' => array( 'title','editor','thumbnail','excerpt','custom-fields','custom-fields','author' ),
				'menu_icon' => 'dashicons-hammer',
				'public' => true,
				'publicly_queryable' => true,
			),
			'taxonomy' => array(
				'name' => 'ze_humans_category',
				'object_type' => 'ze_humans',
				'labels' => array(
					'name' => esc_html__( 'Human Categories', 'ze_cpt' ),
					'singular_name' => esc_html__( 'Human Category', 'ze_cpt' ),
					'search_items' => esc_html__( 'Search Categories', 'ze_cpt' ),
					'all_items' => esc_html__( 'All Categories', 'ze_cpt' ),
					'parent_item' => esc_html__( 'Parent Category', 'ze_cpt' ),
					'parent_item_colon' => esc_html__( 'Parent Category:', 'ze_cpt' ),
					'edit_item' => esc_html__( 'Edit Category', 'ze_cpt' ),
					'update_item' => esc_html__( 'Update Category', 'ze_cpt' ),
					'add_new_item' => esc_html__( 'Add New Category', 'ze_cpt' ),
					'new_item_name' => esc_html__( 'New Category Name', 'ze_cpt' ),
					'menu_name' => esc_html__( 'Human Categories', 'ze_cpt' ),
				),
				'args'  => array(),
			),
			'metavalues'  => array(
				'metabox' => true,
				'header'  => esc_html__( 'Human Elements', 'ze_cpt' ),
				'fields'  => array(
					'header-team1' => array(
					   'name' => 'Human Settings',
					   'id'   => 'header-Human',
					   'type' => 'title',
					   'before_row' => '<div id="tab-1" class="metabox-tab-container">',
					),
					'human_profession' => array(
                        'name' => 'Profession',
                        'type' => 'text',
                        'id' => 'human_profession',
					),
					'_human_social_link_group' => array(
						'id'   => '_human_social_link_group',
						'type' => 'group',
						'before_group' => '<div class="metabox-tab-content">',
						'after_group' => '</div>',
						'options' => array(
							 'group_title'   => esc_html__('Social Link {#}', 'ze_cpt'),
							 'add_button'    => esc_html__('Add Another Link', 'ze_cpt'),
							 'remove_button' => esc_html__('Remove Social Link', 'ze_cpt'),
							 'sortable'      => true,
							 'closed'        => true,
						 ),
						'subfields' => array(
											 'player_image' => array(
												 'name' => 'Social Link',
												 'id'   => 'social_link',
												 'type' => 'select',
												 'options' => ze_cpt_social_icons_cmb2(),
											 ),
											 'player_score' => array(
												 'name' => 'Social Url',
												 'type' => 'text',
												 'id' => 'social_url',
											 ),
									 ),
					 ),

				),
			),
		),

		'ze_advisors' => array(
			'labels' => array(
				'name' => esc_html__( 'Advisors', 'ze_cpt' ),
				'singular_name' => esc_html__( 'Advisor', 'ze_cpt' ),
				'add_new' => esc_html__( 'Add New', 'ze_cpt' ),
				'add_new_item' => esc_html__( 'Add New Advisor', 'ze_cpt' ),
				'edit_item' => esc_html__( 'Edit Advisor', 'ze_cpt' ),
				'new_item' => esc_html__( 'New Advisor', 'ze_cpt' ),
				'view_item' => esc_html__( 'View Advisor', 'ze_cpt' ),
				'search_items' => esc_html__( 'Search Advisors', 'ze_cpt' ),
				'not_found' => esc_html__( 'No Advisors found', 'ze_cpt' ),
				'not_found_in_trash' => esc_html__( 'No Advisors found in Trash', 'ze_cpt' ),
				'menu_name' => esc_html__( 'Advisors', 'ze_cpt' ),
			),
			'args' => array(
				'rewrite' => apply_filters( 'ze_advisors_posttype_rewrite_args', array( 'slug' => 'ze_advisors', 'with_front' => false ) ),
				'supports' => array( 'title','editor','thumbnail','excerpt','custom-fields','custom-fields','author' ),
				'menu_icon' => 'dashicons-groups',
				'public' => true,
				'publicly_queryable' => true,
			),
			'taxonomy' => array(
				'name' => 'ze_advisors_category',
				'object_type' => 'ze_advisors',
				'labels' => array(
					'name' => esc_html__( 'Advisor Categories', 'ze_cpt' ),
					'singular_name' => esc_html__( 'Advisor Category', 'ze_cpt' ),
					'search_items' => esc_html__( 'Search Categories', 'ze_cpt' ),
					'all_items' => esc_html__( 'All Categories', 'ze_cpt' ),
					'parent_item' => esc_html__( 'Parent Category', 'ze_cpt' ),
					'parent_item_colon' => esc_html__( 'Parent Category:', 'ze_cpt' ),
					'edit_item' => esc_html__( 'Edit Category', 'ze_cpt' ),
					'update_item' => esc_html__( 'Update Category', 'ze_cpt' ),
					'add_new_item' => esc_html__( 'Add New Category', 'ze_cpt' ),
					'new_item_name' => esc_html__( 'New Category Name', 'ze_cpt' ),
					'menu_name' => esc_html__( 'Advisor Categories', 'ze_cpt' ),
				),
				'args'  => array(),
			),
			'metavalues'  => array(
				'metabox' => true,
				'header'  => esc_html__( 'Advisor Elements', 'ze_cpt' ),
				'fields'  => array(
					'header-team1' => array(
					   'name' => 'Advisor Settings',
					   'id'   => 'header-Advisor',
					   'type' => 'title',
					   'before_row' => '<div id="tab-1" class="metabox-tab-container">',
					),
					'advisory_profession' => array(
                        'name' => 'Profession',
                        'type' => 'text',
                        'id' => 'advisory_profession',
					),

				),
			),
		),

		'ze_sliders' => array(
			'labels' => array(
				'name' => esc_html__( 'Sliders', 'ze_cpt' ),
				'singular_name' => esc_html__( 'Slider', 'ze_cpt' ),
				'add_new' => esc_html__( 'Add New', 'ze_cpt' ),
				'add_new_item' => esc_html__( 'Add New Slider', 'ze_cpt' ),
				'edit_item' => esc_html__( 'Edit Slider', 'ze_cpt' ),
				'new_item' => esc_html__( 'New Slider', 'ze_cpt' ),
				'view_item' => esc_html__( 'View Slider', 'ze_cpt' ),
				'search_items' => esc_html__( 'Search Sliders', 'ze_cpt' ),
				'not_found' => esc_html__( 'No Sliders found', 'ze_cpt' ),
				'not_found_in_trash' => esc_html__( 'No Sliders found in Trash', 'ze_cpt' ),
				'menu_name' => esc_html__( 'Sliders', 'ze_cpt' ),
			),
			'args' => array(
				'rewrite' => apply_filters( 'ze_sliders_posttype_rewrite_args', array( 'slug' => 'ze_sliders', 'with_front' => false ) ),
				'supports' => array( 'title','editor','thumbnail','excerpt','custom-fields','custom-fields','author' ),
				'menu_icon' => 'dashicons-hammer',
				'public' => true,
				'publicly_queryable' => true,
			),
			'taxonomy' => array(
				'name' => 'ze_sliders_category',
				'object_type' => 'ze_sliders',
				'labels' => array(
					'name' => esc_html__( 'Slider Categories', 'ze_cpt' ),
					'singular_name' => esc_html__( 'Slider Category', 'ze_cpt' ),
					'search_items' => esc_html__( 'Search Categories', 'ze_cpt' ),
					'all_items' => esc_html__( 'All Categories', 'ze_cpt' ),
					'parent_item' => esc_html__( 'Parent Category', 'ze_cpt' ),
					'parent_item_colon' => esc_html__( 'Parent Category:', 'ze_cpt' ),
					'edit_item' => esc_html__( 'Edit Category', 'ze_cpt' ),
					'update_item' => esc_html__( 'Update Category', 'ze_cpt' ),
					'add_new_item' => esc_html__( 'Add New Category', 'ze_cpt' ),
					'new_item_name' => esc_html__( 'New Category Name', 'ze_cpt' ),
					'menu_name' => esc_html__( 'Slider Categories', 'ze_cpt' ),
				),
				'args'  => array(),
			),
			'metavalues'  => array(
				'metabox' => true,
				'header'  => esc_html__( 'Slider Elements', 'ze_cpt' ),
				'fields'  => array(
					'header-team1' => array(
					   'name' => 'Slider Settings',
					   'id'   => 'header-Slider',
					   'type' => 'title',
					   'before_row' => '<div id="tab-1" class="metabox-tab-container">',
					),
					'file_uploader' => array(
						'name'    => 'Upload Video',
						'id'      => 'file_uploader',
						'type'    => 'file',
						'query_args' => array(
							 'type' => array(
								'image/gif',
								'image/jpeg',
								'image/png',
								'image/svg+xml',
							 ),
						),
						'preview_size' => 'large',
					),

				),
			),
		),


		/****************Match Post Type*****************/
	);
	new ze_cpt_class( $ze_cpt_details );
}
add_filter( 'register_post_type_args', 'ze_cpt_permalink_change', 10, 2 );
function ze_cpt_permalink_change( $args, $post_type )
{
	$re = '/^ze_[a-zA-Z]+/';
    if (preg_match_all($re, $post_type, $matches, PREG_SET_ORDER, 0)==1)
    {
      	$permalink=array();
      	if(get_option( 'ze_cpt_permalink' ))
        {
            $permalink=get_option('ze_cpt_permalink');
        }
        if(array_key_exists($post_type,$permalink))
        {
        	$args['rewrite']['slug'] = $permalink[$post_type];
        }
    }
    return $args;
}//end of function
function ze_cpt_social_icons_cmb2()
{
	$social_arr=array();
	$social_arr['fa-facebook']='Facebook';
	$social_arr['fa-google-plus']='Google Plus';
	$social_arr['fa-pinterest']='Pinterest';
	$social_arr['fa-tumblr']='Tumblr';
	$social_arr['fa-twitter']='Twitter';
	$social_arr['fa-flickr']='Flickr';
	$social_arr['fa-vimeo-square']='Vimeo';
	$social_arr['fa-youtube']='Youtube';
	$social_arr['fa-linkedin']='Linkedin';
	$social_arr['fa-rss']='RSS';
	$social_arr['fa-instagram']='Instagram';

	return $social_arr;
}//end of function

function ze_cpt_posttype_single_template( $single_template )
{
	$object = get_queried_object();
	// echo '<pre>';
	// print_r($object->ID);
	// echo '</pre>';
	$single_postType_postName_template = ZE_CPT_TEMPLATE_DIR."templates/single-{$object->post_type}.php";
	if( file_exists( $single_postType_postName_template ) )
	{
		return $single_postType_postName_template;
	}
	else
	{
	 	return locate_template('single.php');
	}
}
add_filter( 'single_template', 'ze_cpt_posttype_single_template', 10, 1 );

function ze_cpt_posttype_archive_template( $template)
{
	$object = get_queried_object();
	$archive_postType_postName_template = ZE_CPT_TEMPLATE_DIR."templates/archive-{$object->name}.php";

	if( file_exists( $archive_postType_postName_template ) )
	{
		return $archive_postType_postName_template;
	}
	else
	{
		return locate_template('archive.php');
	}
	return $archive_postType_postName_template;
}
add_filter( 'archive_template', 'ze_cpt_posttype_archive_template' );


foreach ( glob(ZE_CPT_SHORTCODE_DIR . '/*.php' ) as $file ) {
	require_once $file;
}