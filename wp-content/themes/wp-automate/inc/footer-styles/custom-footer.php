<?php
      if($sidebar_id!='no-sidebar')
      {
?>
        <div class="widget-footer-wrapper customize-footer-area clearfix <?php echo esc_attr(strtolower(str_replace(' ','-',$sidebar_id))); ?>">
        		<div class="<?php echo esc_attr(wpautomate_layout_settings()); ?>">
              <div class="row">
                 <?php dynamic_sidebar($sidebar_id);   ?>
              </div>
            </div>
        </div>
<?php
      }
?>

