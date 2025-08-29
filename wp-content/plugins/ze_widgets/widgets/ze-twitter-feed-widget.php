<?php
/*

*/
require_once ( plugin_dir_path( __FILE__).'classes/TwitterAPIExchange.php'); 

class ze_twitter_feeds_widget extends WP_Widget {

  public function __construct() 
  {
    $widget_ops = array('classname' => 'ibt_twitter_feed', 'description' => esc_html__( "Show any user twitter feed at your site.","ze_widgets") );
    parent::__construct('ibt-twitter-feeds', esc_html__('ZE Twitter Feed','ze_widgets'), $widget_ops);
    $this->alt_option_name = 'ibt_twitter_feed';

    add_action( 'save_post', array($this, 'flush_widget_cache') );
    add_action( 'deleted_post', array($this, 'flush_widget_cache') );
    add_action( 'switch_theme', array($this, 'flush_widget_cache') );
    // This is where we add the style and script
    add_action( 'load-widgets.php', array(&$this, 'ze_color_style_script') );
  }
  /*-----------color------------*/
  function ze_color_style_script() {    
    wp_enqueue_style( 'wp-color-picker' );        
    wp_enqueue_script( 'wp-color-picker' );    
  }
  /*-----------color------------*/
  
 
 public function widget($args, $instance) 
 {
  $cache = array();
  if ( ! $this->is_preview() ) 
  {
    $cache = wp_cache_get( 'ibt-twitter-feeds', 'widget' );
  }
  if ( ! is_array( $cache ) ) 
  {
    $cache = array();
  }
  if ( ! isset( $args['widget_id'] ) ) 
  {
    $args['widget_id'] = $this->id;
  }

  if ( isset( $cache[ $args['widget_id'] ] ) ) 
  {
    echo $cache[ $args['widget_id'] ];
    return;
  }

  ob_start();

  $title = ( ! empty( $instance['title'] ) ) ? $instance['title'] : esc_html__( 'Latest Tweets','ze_widgets' );     
  $title = apply_filters( 'widget_title', $title, $instance, $this->id_base );

  $username = apply_filters('ibt_twitter_feed', empty($instance['username']) ? '' : $instance['username'], $instance);
  $consumerkey = apply_filters('ibt_twitter_feed', empty($instance['consumerkey']) ? '' : $instance['consumerkey'], $instance);
  $consumersecret = apply_filters('ibt_twitter_feed', empty($instance['consumersecret']) ? '' : $instance['consumersecret'], $instance);
  $accesstoken = apply_filters('ibt_twitter_feed', empty($instance['accesstoken']) ? '' : $instance['accesstoken'], $instance);
  $accesstokensecret = apply_filters('ibt_twitter_feed', empty($instance['accesstokensecret']) ? '' : $instance['accesstokensecret'], $instance);
  
  $number = ( ! empty( $instance['number'] ) ) ? absint( $instance['number'] ) : 3;
  if ( ! $number ) $number = 3;

  $replace_bulet_twicon = isset( $instance['replace_bulet_twicon'] ) ? $instance['replace_bulet_twicon'] : false;
  $ibt_custom_class = apply_filters('ze_widgets', empty($instance['ibt_custom_class']) ? '' : $instance['ibt_custom_class'], $instance);
  $icon_color = apply_filters('ze_widgets', empty($instance['icon_color']) ? '' : $instance['icon_color'], $instance);
  $feed_color = apply_filters('ze_widgets', empty($instance['feed_color']) ? '' : $instance['feed_color'], $instance);
  $font_fmaily = empty($instance['font_fmaily']) ? '' : $instance['font_fmaily'];
  $font_weight = empty($instance['font_weight']) ? '' : $instance['font_weight'];
  $font_sizes = ( ! empty( $instance['font_sizes'] ) ) ? absint( $instance['font_sizes'] ) : 15;
  if ( ! $font_sizes ) $font_sizes = 15;
$line_height = ( ! empty( $instance['line_height'] ) ) ? absint( $instance['line_height'] ) : 15;
  if ( ! $line_height ) $line_height = 15;
  $allowed_tags_before_after=array('div' => array('class'=>array(),'id'=>array()),'h3'=>array('class'=>array(),),'span'=>array(),'aside'=>array('class'=>array(),'id'=>array())); 
 /*-------------enqueued style----------------*/
  if(!wp_style_is('twitter-inline-css', 'enqueued'))
  {
    wp_enqueue_style( 'twitter-inline-css', plugin_dir_url( __FILE__ ) . 'style/ze-widget-twitter-inlinestyle.css' );
  }
   /*-------------enqueued style end----------------*/
  $icon_color_css='.widget .replace-bullet-twicon ul li:before { color:'.$icon_color.'; } .widgetstwitter li.twitt-feed span { color:'.$feed_color.'; font-family:'.$font_fmaily.'; font-weight:'.$font_weight.'; font-size:'.$font_sizes.'px; line-height:'.$line_height.'px;}';

  /*-------------Add inline style----------------*/
  wp_add_inline_style( 'twitter-inline-css', $icon_color_css );
 /*-------------Add inline style end----------------*/

  echo wp_kses(__($args['before_widget'],'ze_widgets'),$allowed_tags_before_after); 

  
    //CHECK REPLACE BULLET WITH TWITTER ICON
  $css_class='';
  if($replace_bulet_twicon) $css_class='replace-bullet-twicon' ; 
  ?>
  <div class="twitter-posts<?php printf('twitter-posts %s',$css_class);?>">
    <?php if($instance['title']){?>
    <h5 class="widget-title"><?php printf(__('%s','ze_widgets'),$title);?></h5> 
    <?php } ?>           
    <?php 
    $settings = array(
      'oauth_access_token' => "$accesstoken",
      'oauth_access_token_secret' => "$accesstokensecret",
      'consumer_key' => "$consumerkey",
      'consumer_secret' => "$consumersecret"
      );

    if($accesstoken != '' & $accesstokensecret != '' & $consumerkey != '' & $consumersecret != ''){

      $url = 'https://api.twitter.com/1.1/statuses/user_timeline.json';
      $getfield = '?screen_name='.$username.'&count='.$number.'';

      $requestMethod = 'GET';

      $twitter = new TwitterAPIExchange($settings);
      $response = $twitter->setGetfield($getfield)
      ->buildOauth($url, $requestMethod)
      ->performRequest();

                        $valid_data = json_decode($response); //JSON data to PHP.   

                        if(!is_object($valid_data)) 
                        { 
                          ?>    
                          <ul class="widgetstwitter widget-twitter-feeds-<?php echo esc_attr($ibt_custom_class==''?'default-tweet-feed': $ibt_custom_class); ?>">
                            <?php 
                            foreach ($valid_data as $key=>$feed) 
                            {                                     
                              ?>
                              <li class="twitt-feed">
                                <span><?php printf(__('%s','ze_widgets'),$twitter->make_clickable($feed)); ?></span>
                              </li>
                              <?php   
                            } 
                            ?>
                          </ul>
                          <?php 
                        } 
                        else 
                        {
                          printf(__('%s','ze_widgets'),$valid_data->errors[0]->message);
                        }
                      } 
                      else 
                      {
                        ?>
                        <p><?php esc_html_e('Enter Your Twitter Details','ze_widgets'); ?></p>
                        <?php
                      } 
                      ?>
                    </div>
                    <?php echo wp_kses(__($args['after_widget'],'ze_widgets'),$allowed_tags_before_after);?>

                    <?php
                    if(!$this->is_preview() ) 
                    {
                     $cache[ $args['widget_id'] ] = ob_get_flush();
                     wp_cache_set( 'ibt-twitter-feeds', $cache, 'widget' );
                   }
                   else
                   {
                     ob_end_flush();
                   }
                 }

                 public function update( $new_instance, $old_instance ) {
                  $instance = $old_instance;
                  $instance['title'] = strip_tags($new_instance['title']);

                  $instance['username'] = strip_tags($new_instance['username']);
                  $instance['consumerkey'] = strip_tags($new_instance['consumerkey']);
                  $instance['consumersecret'] = strip_tags($new_instance['consumersecret']);
                  $instance['accesstoken'] = strip_tags($new_instance['accesstoken']);
                  $instance['accesstokensecret'] = strip_tags($new_instance['accesstokensecret']);

                  $instance['number'] = (int) $new_instance['number'];
                  $instance['replace_bulet_twicon'] = isset( $new_instance['replace_bulet_twicon'] ) ? (bool) $new_instance['replace_bulet_twicon'] : false;
                  $instance['ibt_custom_class']  = sanitize_text_field( $new_instance['ibt_custom_class'] );
                  $instance['icon_color'] = $new_instance['icon_color'];
                  $instance['feed_color'] = $new_instance['feed_color'];
                  $instance['font_fmaily'] = $new_instance['font_fmaily'];
                  $instance['font_weight'] = $new_instance['font_weight'];
                  $instance['font_sizes'] = $new_instance['font_sizes'];
                  $instance['line_height'] = $new_instance['line_height'];
                  $this->flush_widget_cache();

                  $alloptions = wp_cache_get( 'alloptions', 'options' );
                  if ( isset($alloptions['ibt_twitter_feed']) )
                   delete_option('ibt_twitter_feed');

                 return $instance;
               }

               public function flush_widget_cache() {
                wp_cache_delete('ibt-twitter-feeds', 'widget');
              }

              public function form( $instance ) {
           
                $instance = wp_parse_args( (array) $instance, array( 'title' => '', 'username'=>'','consumerkey'=>'','consumersecret'=>'' , 'accesstoken'=>'','accesstokensecret' =>'' , 'icon_color'=>'inherit','feed_color'=>'inherit') );
                $title     = isset( $instance['title'] ) ? esc_attr( $instance['title'] ) : '';

                $username = esc_html($instance['username']);
                $consumerkey = esc_html($instance['consumerkey']);
                $consumersecret = esc_html($instance['consumersecret']);
                $accesstoken = esc_html($instance['accesstoken']);
                $accesstokensecret = esc_html($instance['accesstokensecret']);
                $number    = isset( $instance['number'] ) ? absint( $instance['number'] ) : 5;
                $replace_bulet_twicon = isset( $instance['replace_bulet_twicon'] ) ? (bool) $instance['replace_bulet_twicon'] : false;
                $ibt_custom_class = isset( $instance['ibt_custom_class'] ) ? esc_attr( $instance['ibt_custom_class'] ) : '';
                $icon_color = isset( $instance['icon_color'] ) ? esc_attr( $instance['icon_color'] ) : 'inherit';
                $feed_color = isset( $instance['feed_color'] ) ? esc_attr( $instance['feed_color'] ) : 'inherit';
                
                $font_fmaily = isset( $instance['font_fmaily'] ) ? esc_attr( $instance['font_fmaily'] ) : 'Open Sans';
                $font_weight = isset( $instance['font_weight'] ) ? esc_attr( $instance['font_weight'] ) : '400';
                $font_sizes    = isset( $instance['font_sizes'] ) ? absint( $instance['font_sizes'] ) : 15;
                $line_height    = isset( $instance['line_height'] ) ? absint( $instance['line_height'] ) : 15;
                ?>
                <p>
                  <label for="<?php echo esc_attr($this->get_field_id( 'title' )); ?>">
                    <?php esc_html_e( 'Twitter feed widget title:','ze_widgets' ); ?>
                  </label>
                  <input class="widefat" id="<?php echo esc_attr($this->get_field_id('title')); ?>" name="<?php echo esc_attr($this->get_field_name( 'title')); ?>" type="text" value="<?php printf(__('%s','ze_widgets'),$title); ?>" />
                </p>
                <p>
                  <label for="<?php echo $this->get_field_id( 'ibt_custom_class' ); ?>"><?php esc_html_e( 'Enter custom class','ze_widgets' ); ?>
                  </label>
                  <input class="widefat" id="<?php echo esc_attr($this->get_field_id('ibt_custom_class')); ?>" name="<?php echo esc_attr($this->get_field_name( 'ibt_custom_class')); ?>" type="text" value="<?php printf(__('%s','ze_widgets'),$ibt_custom_class); ?>" />
                </p>
                <p>
                  <label for="<?php echo $this->get_field_id( 'username' ); ?>">
                    <?php esc_html_e( 'Screen Name:','ze_widgets' ); ?>
                  </label>
                  <input class="widefat" id="<?php echo esc_attr($this->get_field_id( 'username' )); ?>" name="<?php echo esc_attr($this->get_field_name( 'username' )); ?>" type="text" value="<?php printf(__('%s','ze_widgets'),$username); ?>" />
                </p>
                <p>
                  <label for="<?php echo esc_attr($this->get_field_id( 'consumerkey' )); ?>">
                    <?php esc_html_e( 'Consumer Key :','ze_widgets' ); ?>
                  </label>
                  <input class="widefat" id="<?php echo esc_attr($this->get_field_id( 'consumerkey' )); ?>" name="<?php echo esc_attr($this->get_field_name( 'consumerkey' )); ?>" type="text" value="<?php printf(__('%s','ze_widgets'),$consumerkey); ?>" />
                </p>
                <p>
                  <label for="<?php echo esc_attr($this->get_field_id( 'consumersecret' )); ?>">
                    <?php esc_html_e( 'Consumer Secret :','ze_widgets' ); ?>
                  </label>
                  <input class="widefat" id="<?php echo esc_attr($this->get_field_id( 'consumersecret' )); ?>" name="<?php echo esc_attr($this->get_field_name( 'consumersecret' )); ?>" type="text" value="<?php printf(__('%s','ze_widgets'),$consumersecret); ?>" />
                </p>
                <p>
                  <label for="<?php echo esc_attr($this->get_field_id( 'accesstoken' )); ?>">
                    <?php esc_html_e( 'Access Token:','ze_widgets' ); ?>
                  </label>
                  <input class="widefat" id="<?php echo esc_attr($this->get_field_id( 'accesstoken' )); ?>" name="<?php echo esc_attr($this->get_field_name( 'accesstoken' )); ?>" type="text" value="<?php printf(__('%s','ze_widgets'),$accesstoken); ?>" />
                </p>
                <p>
                  <label for="<?php echo esc_attr($this->get_field_id( 'accesstokensecret' )); ?>">
                    <?php esc_html_e( 'Access Token Secret:','ze_widgets' ); ?>
                  </label>
                  <input class="widefat" id="<?php echo esc_attr($this->get_field_id( 'accesstokensecret' )); ?>" name="<?php echo esc_attr($this->get_field_name( 'accesstokensecret' )); ?>" type="text" value="<?php printf(__('%s','ze_widgets'),$accesstokensecret); ?>" />
                </p> 
                <p>
                  <label for="<?php echo esc_attr($this->get_field_id( 'number' )); ?>">
                    <?php esc_html_e( 'Number of tweet to show:','ze_widgets' ); ?>
                  </label>
                  <input id="<?php echo esc_attr($this->get_field_id( 'number' )); ?>" name="<?php echo esc_attr($this->get_field_name( 'number' )); ?>" type="text" value="<?php printf(__('%s','ze_widgets'),$number); ?>" size="3" />
                </p>

                <p><input class="checkbox" type="checkbox"<?php checked( $replace_bulet_twicon ); ?> id="<?php echo $this->get_field_id( 'replace_bulet_twicon' ); ?>" name="<?php echo $this->get_field_name( 'replace_bulet_twicon' ); ?>" />
                  <label for="<?php echo $this->get_field_id( 'replace_bulet_twicon' ); ?>"><?php esc_html_e( 'Replace bullet with twitter icon','ze_widgets' ); ?></label></p>
                  
                  <p>
                    <label style="vertical-align: top;line-height: 26px; margin-right: 6px" for="<?php echo $this->get_field_id( 'icon_color' ); ?>"><?php esc_html_e( 'Icon Color', 'ze_widgets' ); ?></label>
                    <input class="color-field" type="text" id="<?php echo $this->get_field_id( 'icon_color' ); ?>" name="<?php echo $this->get_field_name( 'icon_color' ); ?>" value="<?php echo esc_attr( $instance['icon_color'] ); ?>" />
                  
                    <label style="vertical-align: top;line-height: 26px; margin-right: 6px" for="<?php echo $this->get_field_id( 'feed_color' ); ?>"><?php esc_html_e( 'Feed Color', 'ze_widgets' ); ?></label>
                    <input class="color-field" type="text" id="<?php echo $this->get_field_id( 'feed_color' ); ?>" name="<?php echo $this->get_field_name( 'feed_color' ); ?>" value="<?php echo esc_attr( $instance['feed_color'] ); ?>" />
                  </p>
                  <p>
                  <label for="<?php echo $this->get_field_id( 'title' ); ?>"><?php esc_html_e( 'Select fonts :','ze_widgets' ); ?></label>
                  <?php 
                     $fonts= get_theme_fonts();
                      //print_r($fonts);
                  ?>
                  <select class='widefat' id="<?php echo $this->get_field_id( 'font_fmaily' ); ?>" name="<?php echo $this->get_field_name('font_fmaily'); ?>" type="text">
                  <?php 

                  foreach ($fonts as $fonts_names): 
                    //echo $fonts_names['font_name'];
                  ?>
                  <option <?php selected($fonts_names['font_name'],  $font_fmaily); ?> value="<?php printf(__( '%s', 'ze_widgets' ),$fonts_names['font_name']); ?>" ><?php printf(__( '%s', 'ze_widgets' ),$fonts_names['font_name']); ?></option>
                  <?php endforeach; ?>
                  </select>
                  </p>
                <p>
                <label for="<?php echo $this->get_field_id('text'); ?>"><?php esc_html_e('Select weight ','ze_widgets'); ?> 

                <select class='widefat' id="<?php echo $this->get_field_id('font_weight'); ?>"
                name="<?php echo $this->get_field_name('font_weight'); ?>" type="text">

                <option value='300'<?php echo ($font_weight=='300')?'selected':''; ?>>
                <?php esc_html_e('300','ze_widgets'); ?>
                </option>

                <option value='400'<?php echo ($font_weight=='400')?'selected':''; ?>>
                <?php esc_html_e('400','ze_widgets'); ?>
                </option>

                <option value='500'<?php echo ($font_weight=='500')?'selected':''; ?>>
                <?php esc_html_e('500','ze_widgets'); ?>
                </option>

                <option value='600'<?php echo ($font_weight=='600')?'selected':''; ?>>
                <?php esc_html_e('600','ze_widgets'); ?>
                </option>

                <option value='700'<?php echo ($font_weight=='700')?'selected':''; ?>>
                <?php esc_html_e('700','ze_widgets'); ?>
                </option>

                </select>                
                </label>
                </p>
              <p>
              <label for="<?php echo $this->get_field_id( 'font_sizes' ); ?>">
                <?php esc_html_e( 'Font size:','ze_widgets' ); ?>
              </label>
              <input class="tiny-text" id="<?php echo $this->get_field_id( 'font_sizes' ); ?>" name="<?php echo $this->get_field_name( 'font_sizes' ); ?>" type="font_sizes" step="1" min="1" value="<?php echo esc_html($font_sizes); ?>" size="14" />
              <label for="<?php echo $this->get_field_id( 'line_height' ); ?>">
                <?php esc_html_e( 'Line Height :','ze_widgets' ); ?>
              </label>
              <input class="tiny-text" id="<?php echo $this->get_field_id( 'line_height' ); ?>" name="<?php echo $this->get_field_name( 'line_height' ); ?>" type="line_height" step="1" min="1" value="<?php echo esc_html($line_height); ?>" size="14" />
              </p>
                    <?php   }
                  }

/*
* Register Widget for twitter 
*/
register_widget('ze_twitter_feeds_widget'); 

