<?php
      if (is_active_sidebar('footer-widget-area'))
      {
?>
        <div class="widget-footer-wrapper default-footer-area clearfix ">
          <div class="<?php echo esc_attr(wpautomate_layout_settings()); ?>">
              <div class="row">
                 <?php dynamic_sidebar('footer-widget-area');   ?>
              </div>
          </div>
        </div>
<?php
      }
?>

