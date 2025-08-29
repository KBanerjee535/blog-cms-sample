<?php
		$theme = wp_get_theme();
		$sysinfo = Redux_Helpers::compileSystemStatus( false, true );
		$selected = isset ( $_GET['page'] ) ? $_GET['page'] : 'wpautomate-welcome-page';
		$wpautomate_validate=new Wpautomate_Validate_Purchase();
		global $submenu;
		$main_menu = 'themes.php';
?>
<div class="wpautomate-main">
	<div class="wrap clearfix">

		<div class="wpautomate-welcome about-text">
			<h1><?php printf( __( 'Welcome to %s Theme %s', 'wpautomate' ),ucwords($theme->get( 'Name' )) , $theme->get( 'Version' )  ); ?></h1>
			<div class="wpautomate-logo redux-badge">
				<div class="logo"><img src="<?php echo get_template_directory_uri(); ?>/images/theme-logo.png" /></div>
				<div class="info"><?php printf( __( 'Version %s', 'wpautomate' ),$theme->get('Version') ); ?></div>
			</div>
			<p><?php printf( __( 'Thank you for activating and using the latest version of %s Theme. Please follow the instruction in documentation to get the best output.<b> Please Setup theme using our Theme Option Panel.</b> ', 'wpautomate' ),ucwords($theme->get( 'Name' ))); ?></p>
		</div>

		<p class="redux-actions">
			<a href="<?php echo esc_url( admin_url( add_query_arg( array( 'page' => 'theme_options','tab'=>31 ), 'themes.php' ) ) ); ?>" class="review-us button button-primary"><?php esc_html_e('One Click Demo Importer','wpautomate'); ?></a>
			<a href="<?php echo esc_url( admin_url( add_query_arg( array( 'page' => 'theme_options' ), 'themes.php' ) ) ); ?>" class="review-us button button-primary"><?php esc_html_e('Theme Option Panel','wpautomate'); ?></a>
			<?php
        	if (isset( $submenu[ $main_menu ] )  && in_array( 'tgmpa-install-plugins', wp_list_pluck( $submenu[ $main_menu ], 2 ) )	)
					{
			?>
						<a href="<?php echo esc_url( admin_url( add_query_arg( array( 'page' => 'wpautomate-plugins' ), 'themes.php' ) ) ); ?>" class="review-us button button-primary"><?php esc_html_e('Theme Plugins','wpautomate'); ?></a>
			<?php
					}
			?>
			<a href="<?php esc_html_e('http://','wpautomate'); ?>52.21.107.249/wpautomate-documentation/" class="docs button button-primary" target="_blank"><?php esc_html_e('Online Docs','wpautomate'); ?></a>
			<a href="<?php esc_html_e('http://','wpautomate'); ?>www.0effortthemes.com/support/" class="docs button button-primary target="_blank""><?php esc_html_e('Support Forum','wpautomate'); ?></a>
		</p>
	</div>
	<?php
		/***************** VERIFICATION STARTS HERE ******************************/
		$purchase_code=$wpautomate_validate->wpautomate_is_validate();
		if($purchase_code['is_validate']!=1)
		{
	?>
	<div class="purchase-code-form-container">
					<p class="reg-msg"><?php esc_html_e('Please enter your Themeforest Purchase Code to complete registration.','wpautomate'); ?></p>
					<div class="purchase_code_label"></div>
					<span class="dashicons dashicons-yes no-display"></span>
					<div class="purchase-code-form-div">
							<span class="dashicons dashicons-admin-network"></span>
							<input type="text" name="purchase_code" id="purchase_code" value="" size="30" placeholder="<?php esc_html_e('Enter Envato Purchase Key to Validate','wpautomate'); ?>">
							<input type="button" name="purchase_code_submit" id="purchase_code_submit" class="button button-primary button-large purchase-code-verify" value="Submit">
					</div>
	</div>
	<?php
		}
		/***************** VERIFICATION ENDS HERE ******************************/
	?>

	<h2 class="nav-tab-wrapper">
		<a class="nav-tab <?php echo esc_attr($selected == 'wpautomate-welcome-page' ? 'nav-tab-active' : ''); ?>"
			href="<?php echo esc_url( admin_url( add_query_arg( array( 'page' => 'wpautomate-welcome-page' ), 'themes.php' ) ) ); ?>">
			<?php esc_attr_e( "Theme Deatils", 'wpautomate' ); ?>
		</a>
		<a class="nav-tab <?php echo esc_attr($selected == 'wpautomate-theme-plugin' ? 'nav-tab-active' : ''); ?>" href="<?php echo esc_url( admin_url( add_query_arg( array( 'page' => 'wpautomate-theme-plugin' ), 'themes.php' ) ) ); ?>">
			<?php esc_attr_e( 'Theme Plugins', 'wpautomate' ); ?>
		</a>
		<a class="nav-tab <?php echo esc_attr($selected == 'wpautomate-theme-courtesy' ? 'nav-tab-active' : ''); ?>"
			href="<?php echo esc_url( admin_url( add_query_arg( array( 'page' => 'wpautomate-theme-courtesy' ), 'themes.php' ) ) ); ?>">
			<?php esc_html_e( 'Courtsey', 'wpautomate' ); ?>
		</a>
		<a class="nav-tab <?php echo esc_attr($selected == 'wpautomate-theme-update' ? 'nav-tab-active' : ''); ?>"
			href="<?php echo esc_url( admin_url( add_query_arg( array( 'page' => 'wpautomate-theme-update' ), 'themes.php' ) ) ); ?>">
			<?php esc_html_e( 'Auto Update', 'wpautomate' ); ?>
		</a>
  </h2>

