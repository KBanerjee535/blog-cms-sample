<?php
	$output='';
	$output.='<div class="wp-automate-logo">';
			// ob_start();
            // wpautomate_logo();
            // $output.=ob_get_clean();
            $output.='<a href="'.esc_url( home_url( "/" ) ).' " title="'.esc_attr( get_bloginfo( "name", "display" ) ).'" rel="home">';
            $output.='<img src="'.get_template_directory_uri().'/logo.png" alt="Logo" width="HERE" height="HERE" />';
            $output.='</a>';
    $output.='</div>';