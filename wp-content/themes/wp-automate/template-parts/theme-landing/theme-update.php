<?php
	echo get_template_part('template-parts/theme-landing/theme-welcome-header');
	$theme = wp_get_theme();
	$sysinfo = Redux_Helpers::compileSystemStatus( false, true );
	$selected = isset ( $_GET['page'] ) ? $_GET['page'] : 'wpautomate-welcome-page';
	global $submenu;
	$main_menu = 'themes.php';
?>
 <div class="wpautomate-welcome wrap ">
 <table class="redux_status_table widefat" cellspacing="0" id="status">
        <tbody>
	        <tr>
	            <td data-export-label="PHP Version">
	                To get the automatic update for theme, you need to install the Recomended plugin, named Envato Market Plugin.
	                <p><b>Envato Toolkit</b> the easiest way for Themeforest users. These plugins come with Hyper-X by default, when you install the theme plugin installation popup box will ask you to install Envato Toolkit plugin as well. to get it work you will need:
									</p>
									<ol>
											<li>Generate an API key to link your WordPress site to your Themeforest account. Go to your
											<b>Themeforest Account > Settings > API Keys </b> and generate it.</li>
											<li>Go to your Dashboard > Envato Toolkit and  enter your marketplace username and secret API key. Click "Save Settings."</li>
											<li>Go to Themes tab, find <b><?php echo ucwords($theme->get( 'Name' )); ?></b>  theme and click on "Update Automatically" link.</li>
											<li>The plugin will now alert you to theme updates.</li>
									</ol>

	            </td>
	        </tr>
        </tbody>
    </table>
</div>
<?php
		echo get_template_part('template-parts/theme-landing/theme-welcome-footer');
?>
