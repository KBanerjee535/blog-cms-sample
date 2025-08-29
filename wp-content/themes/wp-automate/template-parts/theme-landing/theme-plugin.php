<?php
	echo get_template_part('template-parts/theme-landing/theme-welcome-header');
	$sysinfo = Redux_Helpers::compileSystemStatus( false, true );
	$selected = isset ( $_GET['page'] ) ? $_GET['page'] : 'wpautomate-welcome-page';
	global $submenu;
	$main_menu = 'themes.php';

	$plugin_info = get_option('active_plugins');

	$theme_arr=array();
	$theme_arr[0]=array('title'=>'Ze Custom Post Types','plugin'=>'Ze_Cpt/ze_cpt.php','source'=>'Pre Packaged','type'=>'required');
	$theme_arr[1]=array('title'=>'Ze Widgets Plugin','plugin'=>'ze_widgets/functions.php','source'=>'Pre Packaged','type'=>'required');
	$theme_arr[2]=array('title'=>'Visual Composer','plugin'=>'js_composer/js_composer.php','source'=>'Pre Packaged','type'=>'required');
	$theme_arr[3]=array('title'=>'Ze VC Addons','plugin'=>'Ze_VC_Addons/ze_vc_addons.php','source'=>'Pre Packaged','type'=>'required');
	$theme_arr[4]=array('title'=>'WooCommerce','plugin'=>'woocommerce/woocommerce.php','source'=>'Pre Packaged','type'=>'required');
	$theme_arr[5]=array('title'=>'Wordpress Importer','plugin'=>'wordpress-importer/wordpress-importer.php','source'=>'Pre Packaged','type'=>'required');
	$theme_arr[6]=array('title'=>'Revolution Slider','plugin'=>'revslider/revslider.php','source'=>'Pre Packaged','type'=>'required');
	$theme_arr[7]=array('title'=>'Widget Importer & Exporter','plugin'=>'widget-importer-exporter/widget-importer-exporter.php','source'=>'Pre Packaged','type'=>'required');
	$theme_arr[8]=array('title'=>'Yith WooComerce Wishlist','plugin'=>'yith-woocommerce-wishlist/init.php','source'=>'Pre Packaged','type'=>'recomended');
	$theme_arr[9]=array('title'=>'Contact Form 7','plugin'=>'contact-form-7/wp-contact-form-7.php','source'=>'Pre Packaged','type'=>'recomended');
	$theme_arr[10]=array('title'=>'Envato Market','plugin'=>'envato-market/envato-market.php','source'=>'Pre Packaged','type'=>'recomended');

?>
 <div class="wpautomate-welcome wrap ">
 <table class="redux_status_table widefat" cellspacing="0" id="status">
        <thead>
        <tr>
            <th colspan="4" data-export-label="Server Environment">
                <?php esc_html_e( 'Theme Plugins', 'wpautomate' ); ?>
            </th>
        </tr>
				<?php
        	if (isset( $submenu[ $main_menu ] )  && in_array( 'tgmpa-install-plugins', wp_list_pluck( $submenu[ $main_menu ], 2 ) )	)
					{
				?>
        <tr>
            <th colspan="4" data-export-label="Server Environment">
                 <a href="<?php echo esc_url( admin_url( add_query_arg( array( 'page' => 'wpautomate-plugins' ), 'themes.php' ) ) ); ?>"><?php esc_html_e( 'Click here to get Theme Plugin List', 'wpautomate' ); ?></a>
            </th>
        </tr>
        <?php
        	}
        ?>
        </thead>
        <tbody>
				<?php
						foreach($theme_arr as $plugin)
						{
				?>
			        <tr>
			            <td data-export-label="PHP Version">
			                <?php	printf('%s',$plugin['title']);  ?>
			            </td>
			            <td data-export-label="PHP Version">
			                <?php	printf('%s',$plugin['source']);  ?>
			            </td>
			            <td class="help">
			                 <?php	printf('%s',$plugin['type']);  ?>
			            </td>
			            <td class="installed">
			                <?php	echo in_array($plugin['plugin'],$plugin_info)?esc_html__('&#10004;','wpautomate'):esc_html__('Not Installed','wpautomate'); ?>
			            </td>

			        </tr>
        <?php
        		}
        ?>
        </tbody>
    </table>
</div>
<?php
		echo get_template_part('template-parts/theme-landing/theme-welcome-footer');
?>
