<?php
	echo get_template_part('template-parts/theme-landing/theme-welcome-header');
	$sysinfo = Redux_Helpers::compileSystemStatus( false, true );
	$selected = isset ( $_GET['page'] ) ? $_GET['page'] : 'wpautomate-welcome-page';
?>
<div class="wpautomate-welcome wrap ">
	<table class="redux_status_table widefat" cellspacing="0" id="status">
        <thead>
        <tr>
            <th data-export-label="Server Environment">
                <?php esc_html_e( 'Image Courtesy', 'wpautomate' ); ?>
            </th>
        </tr>
        </thead>
        <tbody>
        	<tr>
	            <td data-export-label="PHP Version">
	            	<p>danishprakash.deviantart.com/art/MacBook-2015-PSD-544052726</p>
								<p>images.unsplash.com/32/FrW4RJXT06kQzD4Jvj3x__MG_1292-Edit.jpg?q=80&fm=jpg&s=e7821162ddd8ce40c9c57b849e3b088e</p>
								<p>pixabay.com/en/macbook-notebook-apple-inc-336651/</p>
								<p>www.istockphoto.com/photo/young-woman-having-teeth-examined-at-dental-office-58852622?st=45e5d10</p>
								<p>stocksnap.io/photo/BA9AFFE0BF</p>
								<p>www.pinterest.com/pin/63894888439153174/</p>
								<p>www.pinterest.com/pin/113293746852296970/</p>
								<p>www.pinterest.com/pin/281756520413878810/</p>
								<p>stocksnap.io/photo/DUAHA1V312</p>
								<p>static.pexels.com/photos/6662/creative-smartphone-notebook-typography.jpg</p>
								<p>stocksnap.io/photo/X0R5VP6BSB</p>
								<p>photodune.net/item/seo/4511372</p>
								<p>photodune.net/item/seo/12453338</p>
								<p>photodune.net/item/businessman-pushing-seo-process/1966073</p>
	            </td>
        	</tr>

        </tbody>
    </table>
</div>
<?php
		echo get_template_part('template-parts/theme-landing/theme-welcome-footer');
?>
