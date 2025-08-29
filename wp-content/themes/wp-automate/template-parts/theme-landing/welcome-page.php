<?php
		echo get_template_part('template-parts/theme-landing/theme-welcome-header');
		$sysinfo = Redux_Helpers::compileSystemStatus( false, true );
		$selected = isset ( $_GET['page'] ) ? $_GET['page'] : 'wpautomate-welcome-page';

?>
<div class="wpautomate-welcome wrap ">
 <table class="redux_status_table widefat" cellspacing="0" id="status">
        <thead>
        <tr>
            <th colspan="3" data-export-label="Server Environment">
                <?php esc_html_e( 'Theme Requirement', 'wpautomate' ); ?>
            </th>
        </tr>
        </thead>
        <tbody>

        <tr>
            <td data-export-label="PHP Version">
                <?php esc_html_e( 'PHP Version', 'wpautomate' ); ?>:
            </td>
             <td>
                <?php echo esc_html($sysinfo['php_ver']); ?>
            </td>
            <td class="help">
                <?php esc_html_e('5.4 or Above ( Recomended )', 'wpautomate' ); ?>
            </td>
        </tr>

        <tr>
            <td data-export-label="MySQL Version"><?php esc_html_e( 'MySQL Version', 'wpautomate' ); ?>:</td>
            <td><?php echo esc_html($sysinfo['mysql_ver']); ?></td>
             <td class="help">
                <?php esc_html_e('5.4 or Above ( Recomended )', 'wpautomate' ); ?>
            </td>
        </tr>
        <tr>
            <td data-export-label="WP Version">
                <?php esc_html_e( 'WordPress Version', 'wpautomate' ); ?>:
            </td>
            <td>
                <?php bloginfo( 'version' ); ?>
            </td>
            <td class="help">
                 <?php esc_html_e('4.3 or Above ( Recomended )', 'wpautomate' ); ?>
            </td>
        </tr>
         <tr>
            <td data-export-label="Permalink Structure">
                <?php esc_html_e( 'Permalink Structure', 'wpautomate' ); ?>:
            </td>
            <td>
                <?php echo esc_html($sysinfo['permalink_structure']); ?>
            </td>
            <td class="help">
                <?php esc_html_e('/%postname%/ ( Recomended )','wpautomate'); ?>
            </td>

        </tr>
        <?php $sof = $sysinfo['front_page_display']; ?>
        <tr>
            <td data-export-label="Front Page Display">
                <?php esc_html_e( 'Front Page Display', 'wpautomate' ); ?>:
            </td>
            <td><?php echo esc_html($sof); ?></td>
            <td class="help"><?php esc_html_e('page ( Recomended )','wpautomate'); ?></td>
        </tr>
         <?php
            if ( $sof == 'page' ) {
		?>
                <tr>
                    <td data-export-label="Front Page">
                        <?php esc_html_e( 'Front Page', 'wpautomate' ); ?>:
                    </td>
                    <td>
                        <?php echo esc_html($sysinfo['front_page']); ?>
                    </td>
                     <td class="help">
                        <?php esc_html_e('wpautomate Front Page ( Recomended * After Demo Content Imported )','wpautomate'); ?>
                    </td>
                </tr>
                <tr>
                    <td data-export-label="Posts Page">
                        <?php esc_html_e( 'Posts Page', 'wpautomate' ); ?>:
                    </td>
                    <td>
                        <?php echo esc_html($sysinfo['posts_page']); ?>
                    </td>
                     <td class="help">
                        <?php esc_html_e('wpautomate Blog Page ( Recomended * After Demo Content Imported )','wpautomate'); ?>
                    </td>
                </tr>
		<?php
		            }
		?>
		<tr>
            <td data-export-label="Language">
                <?php esc_html_e( 'Language', 'wpautomate' ); ?>:
            </td>
            <td>
                <?php echo esc_html($sysinfo['wp_lang']); ?>
            </td>
            <td class="help">
                <?php esc_html_e('N/A','wpautomate'); ?>
            </td>

        </tr>
        <tr>
            <td data-export-label="Localhost Environment">
                <?php esc_html_e( 'Child Theme Ready', 'wpautomate' ); ?>:
            </td>
            <td>
                &#10004;
            </td>
            <td class="help">
                <?php esc_html_e('N/A','wpautomate'); ?>
            </td>
         </tr>
<?php
        if ( $sysinfo['localhost'] === 'true' )
        {
?>
        <tr>
            <td data-export-label="Localhost Environment">
                <?php esc_html_e( 'Localhost Environment', 'wpautomate' ); ?>:
            </td>
            <td>
            	&#10004;
            </td>
            <td class="help">
                <?php esc_html_e('N/A','wpautomate'); ?>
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
