<?php
/**
 * Ze Custom Post Type Class.
 *
 * Used to help create custom post types for 0effort themes.
 *
 * @version 1.0
 */
class PosttypeFactory
{
    public $post_type_name;
    public $singular;
    public $add_new;

    public $args;
    public $labels;

    private $options;
    private $defaults;

    private $taxonomy;
    private $taxonomy_name;
    private $taxonomy_object_type;
    private $taxonomy_args;
    private $taxonomy_labels;
    private $default_taxonomy_args;

    public $postmeta_header;
    //public static $posttype_name;

    public function __construct($name, $post_type_detail)
    {
        $this->defaults = array(
            'public' => true,
            'publicly_queryable' => true,
            'show_ui' => true,
            'query_var' => true,
            'capability_type' => 'post',
            'hierarchical' => false,
            'menu_position' => null,
            'exclude_from_search' => true,
            'menu_icon' => 'dashicons-admin-generic',
            'has_archive' => true,
            'supports' => array('title', 'editor'),
        );

        $this->default_taxonomy_args = array(
            'hierarchical' => true,
            'show_ui' => true,
            'show_admin_column' => true,
            'query_var' => true,
        );

        if (!is_array($post_type_detail['args']) || !(is_array($post_type_detail['labels']) && count($post_type_detail['labels']))) {
            return false;
        }

        $this->args = $post_type_detail['args'];
        $this->args['labels'] = $post_type_detail['labels'];

        $this->options = array_replace_recursive($this->defaults, $this->args);
        $this->post_type_name = strtolower(str_replace(' ', '_', $name));

        if (!post_type_exists($this->post_type_name)) {
            register_post_type($this->post_type_name, $this->options);

            if (isset($post_type_detail['taxonomy']) && is_array($post_type_detail['taxonomy']) && count($post_type_detail['taxonomy'])) {
                $this->taxonomy = $post_type_detail['taxonomy'];
                $this->taxonomy_name = $this->taxonomy['name'];
                $this->taxonomy_object_type = $this->taxonomy['object_type'];
                $this->taxonomy_labels = $this->taxonomy['labels'];
                $this->taxonomy_args = array_replace_recursive($this->default_taxonomy_args, $this->taxonomy['args']);
                $this->taxonomy_args['labels'] = $this->taxonomy_labels;
                $this->ze_cpt_register_taxonomies();
            }
            if (isset($post_type_detail['metavalues']) && is_array($post_type_detail['metavalues']) && count($post_type_detail['metavalues'])) 
            {
                $this->postmeta_header = $post_type_detail['metavalues']['header'];
                $this->postmeta = $post_type_detail['metavalues'];
            }
        }
    }

    private function ze_cpt_register_taxonomies()
    {
        register_taxonomy($this->taxonomy_name, $this->taxonomy_object_type, $this->taxonomy_args);
    }
}

class ze_cpt_class
{
    private $post_type_details;
    public static $posttype_name;

    public $posttype_object;
    public $posttype_metas;
    protected $key='ze-cpt-menu-ze_services';
    protected $metabox_id='ze_cpt';
    public $post_type_meta=array();

    public function __construct($post_type_details)
    {
        $this->post_type_details = $post_type_details;
        add_action('init', array($this, 'ze_cpt_register_post_type'));
       
    }

    public function ze_cpt_register_post_type()
    {
        foreach ($this->post_type_details as $name => $post_type_detail) {
            new PosttypeFactory($name, $post_type_detail);
        }
        add_action('cmb2_admin_init', array($this, 'ze_cpt_register_metabox'));
        add_action('admin_menu', array($this, 'ze_cpt_custom_menu_order')); 
        add_action('cmb2_admin_init', array($this, 'ze_vc_settings_metabox'));   


    }

    public function ze_cpt_custom_menu_order()
    {
        $post_types=array_keys($this->post_type_details);  
        foreach($post_types as $post_type)
        {   
            $this->options_page=add_submenu_page('edit.php?post_type='.$post_type,'Permalink', 'Permalink', 'manage_options','ze-cpt-menu-'.$post_type ,array($this,'ze_vc_api_key'));
            add_action( "admin_print_styles-{$this->options_page}", array( 'CMB2_hookup', 'enqueue_cmb_css' ) );                                
        }
    }//end of function
    function ze_vc_api_key() {
        cmb2_metabox_form( $this->metabox_id, $this->key );
    }
    function ze_vc_settings_metabox() {

        if(isset($_GET['post_type']))
        {
            $re = '/^ze_[a-zA-Z]+/';
            if (!preg_match_all($re, $_GET['post_type'], $matches, PREG_SET_ORDER, 0)==1) 
            {
                return;
            }
            $post_type=$_GET['post_type'];   
            if(!array_key_exists($post_type, $this->post_type_details)) 
            {
                return;
            }
            $post_type_name=$this->post_type_details[$post_type]['labels']['name'];  

            $metabox_id=$post_type;
            $key='ze-cpt-menu-'.$post_type;
            $permalink=array();
            if($_SERVER['REQUEST_METHOD']=='POST')
            {   
                $field_name=$post_type.'_permalink';
                $permalink=array();
                if(!get_option( 'ze_cpt_permalink' ))
                {               
                    if($_POST[$field_name]!='')
                    { 
                        $permalink[$post_type]=$_POST[$field_name];
                        update_option( 'ze_cpt_permalink',$permalink );
                    }
                }
                else
                {

                    $permalink=get_option('ze_cpt_permalink');
                    if($_POST[$field_name]!='')
                    { 
                        $permalink[$post_type]=$_POST[$field_name];
                    }
                    else
                    {
                        $permalink[$post_type]='';
                    }
                    update_option( 'ze_cpt_permalink',$permalink );
                }           
            }
            else
            {   
                if(get_option( 'ze_cpt_permalink' ))
                {
                    $permalink=get_option('ze_cpt_permalink');
                }
            }
            add_action( "cmb2_save_options-page_fields_{$metabox_id}", array( $this, 'ze_cpt_settings_notices' ), 10, 2 );
            $cmb = new_cmb2_box( array(
                'id'         => $this->metabox_id,
                'hookup'     => false,
                'cmb_styles' => false,
                'show_on'    => array(
                    // These are important, don't remove
                    'key'   => 'option-page',
                    'value' => array( $this->key ),
                ),
                
            ) );
            $default_val='';
            if(!empty($permalink[$post_type]))
            {
                $default_val=$permalink[$post_type];
            }
            // Set our CMB2 fields
            $cmb->add_field( array(
                'name' => esc_html__( 'Permalink for '.$post_type_name, 'ze_vc' ),
                'desc' => esc_html__( 'if blank default will be taken', 'ze_vc' ),
                'id'   => $metabox_id . '_permalink',
                'default'=>  $default_val,
                'type' => 'text',
            ) );  
        }
    }
    public function ze_cpt_settings_notices( $object_id, $updated ) 
    {
        if ( $object_id !== $this->key || empty( $updated ) ) {
            return;
        }
        add_settings_error( $this->key . '-notices', '', __( 'Settings updated.', 'ze_vc' ), 'updated' );
        settings_errors( $this->key . '-notices' );
    }//end ze_settings_notices()
    public function __get( $field ) 
    {
        // Allowed fields to retrieve
        if ( in_array( $field, array( 'key', 'metabox_id', 'title', 'options_page' ), true ) ) {
            return $this->{$field};
        }
        throw new Exception( 'Invalid property: ' . $field );
    }//end __get()


    public function ze_cpt_register_metabox()
    {
        foreach ($this->post_type_details as $post_type_name => $post_type_detail) {
            if (isset($post_type_detail['metavalues'])) {
                $prefix = '_ze_cpt_';
                $cmb_page = new_cmb2_box(array(
                    'id' => $prefix.$post_type_name.'_metabox',
                    'title' => esc_html__($post_type_detail['metavalues']['header'], 'ze'),
                    'object_types' => array($post_type_name),
                ));
                foreach ($post_type_detail['metavalues']['fields'] as $index => $field) {
                    if (isset($field['dependency']) && $field['dependency']) {
                        self::$posttype_name = $index;
                        unset($field['dependency']);
                    }
                    if ($field['type']=='group') {
                        $group_field_id = $cmb_page->add_field($field);
                        if (isset($field['subfields']) && count($field['subfields'] > 0)) {
                            foreach ($field['subfields'] as $id => $subfield) {
                                if (isset($subfield['dependency']) && $subfield['dependency']) {
                                    self::$posttype_name = $id;
                                    unset($subfield['dependency']);
                                }
                                $cmb_page->add_group_field($group_field_id, $subfield);                                
                            }
                            $this->post_type_meta[$post_type_name][]=trim($group_field_id);
                        }
                        continue;
                    }
                    $cmb_page->add_field($field);
                    if($field['type']!='title')
                    {
                        $this->post_type_meta[$post_type_name][]=trim($field['id']);
                    }
                }
            }
        }
        update_option('ze_cpt_meta_keys',$this->post_type_meta);
    }
}
