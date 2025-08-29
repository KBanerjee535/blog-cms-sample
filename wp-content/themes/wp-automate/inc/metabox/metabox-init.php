<?php

// Load the embedded CMB2
if ( file_exists( trailingslashit( get_template_directory() ).'inc/metabox/custom-fields.php' ) )
{
   require_once trailingslashit( get_template_directory()).'inc/metabox/custom-fields.php';
}
if ( file_exists( trailingslashit( get_template_directory() ).'inc/metabox/metabox-page.php' ) )
{
   require_once trailingslashit( get_template_directory()).'inc/metabox/metabox-page.php';
}

if ( file_exists( trailingslashit( get_template_directory() ).'inc/metabox/product-metabox.php' ) )
{
   require_once trailingslashit( get_template_directory()).'inc/metabox/product-metabox.php';
}

if( file_exists( trailingslashit( get_template_directory() ).'inc/metabox/posts/post-format/post-format-metabox.php' ))
{
	require_once trailingslashit( get_template_directory()).'inc/metabox/posts/post-format/post-format-metabox.php';
}
if( file_exists( trailingslashit( get_template_directory() ).'inc/metabox/posts/post-settings/post-settings-metabox.php' ))
{
	require_once trailingslashit( get_template_directory()).'inc/metabox/posts/post-settings/post-settings-metabox.php';
}
