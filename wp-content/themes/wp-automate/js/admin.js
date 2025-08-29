/************* PLEASE RENAME THE FILE WITH YOUR THEME PREFIX **********/
'use strict';
jQuery(document).ready(function($){
		var global_setting='';
		jQuery('.col-4-shop,#opt-grid-number_3').on('click',function()
		{
	    jQuery('#opt-shop-layout_3').closest('label').removeClass('redux-image-select-selected');
	    jQuery('#opt-shop-layout_2').closest('label').removeClass('redux-image-select-selected');
	    jQuery('#opt-shop-layout_1').attr('checked','checked').closest('label').addClass('redux-image-select-selected');

	  });

	  jQuery('#opt-shop-layout_3, #opt-shop-layout_2').on('click',function(){

	    jQuery('#opt-grid-number_3').closest('label').removeClass('redux-image-select-selected');
	    if(!jQuery('#opt-grid-number_2').attr('checked'))
	    {
	      jQuery('#opt-grid-number_1').attr('checked','checked').closest('label').addClass('redux-image-select-selected');
	    }
	  });

	  /*******  BLOG LAYOUT ********************/
	  jQuery('.opt-blog-page_1,#opt-blog-page_1,.opt-blog-page_7,#opt-blog-page_1').on('click',function()
		{
	    jQuery('#blog-page-sidebar_2').closest('label').removeClass('redux-image-select-selected');
	    jQuery('#blog-page-sidebar_3').closest('label').removeClass('redux-image-select-selected');
	    jQuery('#blog-page-sidebar_1').attr('checked','checked').closest('label').addClass('redux-image-select-selected');

	  });

	  jQuery('#blog-page-sidebar_2, #blog-page-sidebar_3').on('click',function(){

	    if(jQuery('#opt-blog-page_1').attr('checked') || jQuery('#opt-blog-page_7').attr('checked'))
	    {
	    	jQuery('#opt-blog-page_1').attr('checked','checked').closest('label').removeClass('redux-image-select-selected');
	    	jQuery('#opt-blog-page_7').attr('checked','checked').closest('label').removeClass('redux-image-select-selected');
	      jQuery('#opt-blog-page_2').attr('checked','checked').closest('label').addClass('redux-image-select-selected');
	    }
	  });
	  /*******  SIDEBAR IN PAGE : Choose Sidebar Option Element ******/
	  $('#_wpautomate_page_main_layout').on('change',function(){
	  		if($(this).val()=='full_width')
	  		{
	  			$('.sidebar_dropdown').hide();
	  		}
	  		else
	  		{
	  			$('.sidebar_dropdown').show();
	  		}
	  });
	  if(jQuery('#_wpautomate_page_main_layout :selected').text()=='Full Width')
	  {
	    	$('.sidebar_dropdown').hide();
	  }
	  else
	  {
	    $('.sidebar_dropdown').show();
	  }
	  /******  FOOTER WIDGET SECTION ***/

	  $('#_wpautomate_page_footer_widget').on('click',function(){

	  		if($(this).is(':checked'))
	  		{
	  			$('.page-widget-area').hide();
	  		}
	  		else
	  		{
	  			$('.page-widget-area').show();
	  		}
	  });
	  if($('#_wpautomate_page_footer_widget').is(':checked'))
	  {
	  	$('.page-widget-area').hide();
	  }
	  else
	  {
	  	$('.page-widget-area').show();
	  }
	  /******  COPYRIGHT SECTION ***/
	  $('#_wpautomate_page_footer_copy').on('click',function(){

	  		if($(this).is(':checked'))
	  		{
	  			$('.footer_copyright_area').hide();
	  		}
	  		else
	  		{
	  			$('.footer_copyright_area').show();
	  		}
	  });
	  if($('#_wpautomate_page_footer_copy').is(':checked'))
	  {
	  	$('.footer_copyright_area').hide();
	  }
	  else
	  {
	  	$('.footer_copyright_area').show();
	  }


	  displayMetaboxes();
	  jQuery('.post-format').on('change', function(){
  			displayMetaboxes();
  	});
	  /************* AUDIO META BOX *********/
	  jQuery("input[name='_wpautomate_itb-audio-option']" ).on('click',function()
	  {
	     if(jQuery(this).val()=='upload_mp3')
	     {
	     		jQuery('.cmb2-id--wpautomate-audio-url').show();
	     	  jQuery('.cmb2-id--wpautomate-audio-embed').hide();
	     }
	     else
	     {
	     	  jQuery('.cmb2-id--wpautomate-audio-embed').show();
	     		jQuery('.cmb2-id--wpautomate-audio-url').hide();
	     }
	  });

	  if(jQuery("input[name='_wpautomate_itb-audio-option']:checked" ).val()=='upload_mp3')
   	{
   		jQuery('.cmb2-id--wpautomate-audio-url').show();
   	  jQuery('.cmb2-id--wpautomate-audio-embed').hide();
   	}
	  else
	  {
	  	jQuery('.cmb2-id--wpautomate-audio-embed').show();
	    jQuery('.cmb2-id--wpautomate-audio-url').hide();
	  }
	  /************* VIDEO META BOX *********/
	  jQuery("input[name='_wpautomate_itb-video-option']" ).on('click',function()
	  {
	     if(jQuery(this).val()=='upload_video')
	     {
	     		jQuery('.cmb2-id--wpautomate-video-url').show();
	     	  jQuery('.cmb2-id--wpautomate-emb-video').hide();
	     }
	     else
	     {
	     	  jQuery('.cmb2-id--wpautomate-emb-video').show();
	     		jQuery('.cmb2-id--wpautomate-video-url').hide();
	     }
	  });

	  if(jQuery("input[name='_wpautomate_itb-video-option']:checked" ).val()=='upload_video')
   	{
   		jQuery('.cmb2-id--wpautomate-video-url').show();
   	  jQuery('.cmb2-id--wpautomate-emb-video').hide();
   	}
	  else
	  {
	  	jQuery('.cmb2-id--wpautomate-emb-video').show();
	    jQuery('.cmb2-id--wpautomate-video-url').hide();
	  }
	  /****** PURCHASE CODE VALIDATION ****/
	  $("#purchase_code_submit").on('click',function(){

	  	var purchase_code=$("#purchase_code").val();
	  	if(purchase_code=='')
	  	{
	  		$('.purchase_code_label').html(adminsettings.js_msgs.blank_msg);
	  		return;
	  	}
		  var data={
				action: "verify_purchase_code",
				purchase_code: purchase_code
			};
			$.post(adminsettings.ajaxurl, data,function(res){

				if(res=='1')
				{
					$('.reg-msg').remove();
					$('.purchase_code_label').html(adminsettings.js_msgs.valid_msg);
					$('.purchase-code-form-div').remove();
					$('.dashicons-yes').removeClass("no-display");
				}
				else
				{
					$('.purchase_code_label').html(adminsettings.js_msgs.invalid_msg);
				}
			});
	  });

	  /******** HEADER OPTIONS ****/

	  jQuery('input[name="_wpautomate_page_header_option"]').each(function()
    {
      if(jQuery(this).prop('checked'))
      {
        if(jQuery(this).val()==1)
        {
         	jQuery('.predefined-header-option').hide();
         	jQuery('.custom-header-option').show();
        }
        else
        {
         	jQuery('.predefined-header-option').show();
         	jQuery('.custom-header-option').hide();
        }
      }
    });
    jQuery('input[name="_wpautomate_page_header_option"]').on('click',function()
    {
    		if(jQuery(this).val()==1)
        {
         	jQuery('.predefined-header-option').hide();
         	jQuery('.custom-header-option').show();
        }
        else
        {
         	jQuery('.predefined-header-option').show();
         	jQuery('.custom-header-option').hide();
        }
    });

    /******** FOOTER OPTIONS ****/

	  jQuery('input[name="_wpautomate_page_footer_option"]').each(function()
    {
      if(jQuery(this).prop('checked'))
      {

        if(jQuery(this).val()==1)
        {
         	jQuery('.predefined-footer-option').hide();
         	jQuery('.custom-footer-option').show();
        }
        else if(jQuery(this).val()==3)
        {

        		jQuery('.custom-footer-option').hide();
        		jQuery('.predefined-footer-option').hide();
        }
        else
        {
         	jQuery('.predefined-footer-option').show();
         	jQuery('.custom-footer-option').hide();
        }
      }
    });
    jQuery('input[name="_wpautomate_page_footer_option"]').on('click',function()
    {
    		if(jQuery(this).val()==1)
        {
         	jQuery('.predefined-footer-option').hide();
         	jQuery('.custom-footer-option').show();
        }
        else if(jQuery(this).val()==3)
        {

        		jQuery('.custom-footer-option').hide();
        		jQuery('.predefined-footer-option').hide();
        }
        else
        {
         	jQuery('.predefined-footer-option').show();
         	jQuery('.custom-footer-option').hide();
        }
    });

    /***** STICKY OPTION ******/
    jQuery('input[name="_wpautomate_page_sticky_menu"]').on('click',function()
    {
    		if(jQuery(this).val()==1)
        {
         	jQuery('.sticky_header_option').hide();
        }
        if(jQuery(this).val()==2)
        {
         	jQuery('.sticky_header_option').show();
        }
        if(jQuery(this).val()==3)
        {
        	if(jQuery('.sticky_header_option').data('global')==1)
         	{
         		jQuery('.sticky_header_option').show();
         	}
         	else
         	{
         		jQuery('.sticky_header_option').hide();
         	}
        }
    });
    jQuery('input[name="_wpautomate_page_sticky_menu"]').each(function()
    {
     		if(jQuery(this).val()==1)
        {
         	jQuery('.sticky_header_option').hide();
        }
        if(jQuery(this).val()==2)
        {
         	jQuery('.sticky_header_option').show();
        }
        if(jQuery(this).val()==3)
        {
        	if(jQuery('.sticky_header_option').data('global')==1)
         	{
         		jQuery('.sticky_header_option').show();
         	}
         	else
         	{
         		jQuery('.sticky_header_option').hide();
         	}
        }
    });


		/****BOX LAYOUT SETTINGS : METABOX : START***/
		jQuery('input[name="_wpautomate_page_box_layout_bg"]').on('click',function()
		{
				if(jQuery(this).val()==1)
				{
					jQuery('.cmb2-id--wpautomate-page-box-layout-bg-color').show();
					jQuery('.cmb2-id--wpautomate-page-box-layout-bg-pattern').hide();
					jQuery('.cmb2-id--wpautomate-page-box-layout-bg-pattern-attachment').hide();
				}
				else
				{
					jQuery('.cmb2-id--wpautomate-page-box-layout-bg-color').hide();
					jQuery('.cmb2-id--wpautomate-page-box-layout-bg-pattern').show();
					jQuery('.cmb2-id--wpautomate-page-box-layout-bg-pattern-attachment').show();
				}
		});
		jQuery('input[name="_wpautomate_page_box_layout_bg"]').each(function()
    {
      if(jQuery(this).prop('checked'))
      {
        if(jQuery(this).val()==1)
        {
         	jQuery('.cmb2-id--wpautomate-page-box-layout-bg-color').show();
					jQuery('.cmb2-id--wpautomate-page-box-layout-bg-pattern').hide();
					jQuery('.cmb2-id--wpautomate-page-box-layout-bg-pattern-attachment').hide();
        }
        else
        {
         	jQuery('.cmb2-id--wpautomate-page-box-layout-bg-color').hide();
					jQuery('.cmb2-id--wpautomate-page-box-layout-bg-pattern').show();
					jQuery('.cmb2-id--wpautomate-page-box-layout-bg-pattern-attachment').show();
        }
      }
    });

		if(jQuery('#_wpautomate_page_container_layout :selected').text()=='Global Settings')
	  {
    	global_setting=jQuery('#_wpautomate_page_container_layout').closest(".metabox-accordion-content").data('global');
			if(global_setting==2)
			{
				jQuery(".cmb2-id--wpautomate-page-main-layout-width").show();
	  		jQuery(".cmb2-id--wpautomate-page-layout-bg-color").show();
				jQuery(".boxlayout-settings").hide();

			}
	  }
	 	if(jQuery('#_wpautomate_page_container_layout :selected').text()=='Box Layout' || global_setting==3)
	  {
	  	jQuery(".boxlayout-settings").show();
	  	jQuery(".cmb2-id--wpautomate-page-main-layout-width").hide();
	  	jQuery(".cmb2-id--wpautomate-page-layout-bg-color").hide();
	  }
		if(jQuery('#_wpautomate_page_container_layout :selected').text()=='Full Width Layout' || global_setting==1 )
	  {
	  	jQuery(".boxlayout-settings").hide();
	  	jQuery(".cmb2-id--wpautomate-page-main-layout-width").hide();
  		jQuery(".cmb2-id--wpautomate-page-layout-bg-color").show();

	  }

    jQuery('#_wpautomate_page_container_layout').on('change',function(){

    	if($(this).val()=='full_layout')
  		{
  			jQuery(".boxlayout-settings").hide();
	  		jQuery(".cmb2-id--wpautomate-page-main-layout-width").hide();
	  		jQuery(".cmb2-id--wpautomate-page-layout-bg-color").show();
  		}
  		if($(this).val()=='box_layout')
  		{
  			jQuery(".boxlayout-settings").show();
	  		jQuery(".cmb2-id--wpautomate-page-main-layout-width").hide();
	  		jQuery(".cmb2-id--wpautomate-page-layout-bg-color").hide();
  		}
  		if($(this).val()=='global')
  		{
  			global_setting=jQuery('#_wpautomate_page_container_layout').closest(".metabox-accordion-content").data('global');

	  		if(global_setting==1)
				{
					jQuery(".boxlayout-settings").hide();
		  		jQuery(".cmb2-id--wpautomate-page-main-layout-width").hide();
		  		jQuery(".cmb2-id--wpautomate-page-layout-bg-color").show();

				}
				if(global_setting==2)
				{
					jQuery(".cmb2-id--wpautomate-page-main-layout-width").show();
		  		jQuery(".cmb2-id--wpautomate-page-layout-bg-color").show();
					jQuery(".boxlayout-settings").hide();

				}
				if(global_setting==3)
				{
					jQuery(".boxlayout-settings").show();
		  		jQuery(".cmb2-id--wpautomate-page-main-layout-width").hide();
		  		jQuery(".cmb2-id--wpautomate-page-layout-bg-color").hide();

				}
  		}
	  });
		/****BOX LAYOUT SETTINGS : METABOX : END***/

		/*********  SINGLE PRODUCT PAGE ****/
		jQuery('#_product_settings_sidebar').on('click',function()
		{
				if($(this).is(':checked'))
	  		{
	  			$('p._product_sidebar_field').show();
	  		}
	  		else
	  		{
	  			$('p._product_sidebar_field').hide();
	  		}
		});

		if($('#_product_settings_sidebar').is(':checked'))
	  {
	  	$('p._product_sidebar_field').show();
	  }
	  else
	  {
	  	$('p._product_sidebar_field').hide();
	  }
		/*********  SINGLE PRODUCT PAGE ****/

		var $ptemplate_select = jQuery('select#page_template');
		var $ptemplate_box = jQuery('#_wpautomate_page_metabox');

		$ptemplate_select.live('change',function(){
			var this_value = jQuery(this).val();
			switch ( this_value ) {
				case 'page_templates/page-no-header-no-footer.php':
					console.log('hi');
					jQuery('#tab-2').css('display','none');
					jQuery('#tab-3').css('display','none');
					break;
				default:
					jQuery('#tab-2').css('display','block');
					jQuery('#tab-3').css('display','block');
					break;
			}//switch
		});
		$ptemplate_select.trigger('change');

});
/************* PLEASE RENAME THE FILE WITH YOUR THEME PREFIX **********/
function displayMetaboxes()
{
  var selectedElt = jQuery(".post-format:checked").attr("id");
  switch(selectedElt){
    case 'post-format-gallery':
      jQuery('#_wpautomate_metabox-audio-format').hide();
      jQuery('#_wpautomate_metabox-video-format').hide();
      jQuery('#_wpautomate_metabox-quote-format').hide();
      jQuery('#_wpautomate_metabox-link-format').hide();
      jQuery('#_wpautomate_metabox-chat-format').hide();
      jQuery('#_wpautomate_metabox-status-format').hide();
      jQuery('#_wpautomate_metabox-gallery-format').show();
      break;

    case 'post-format-video':
      jQuery('#_wpautomate_metabox-gallery-format').hide();
      jQuery('#_wpautomate_metabox-audio-format').hide();
      jQuery('#_wpautomate_metabox-quote-format').hide();
      jQuery('#_wpautomate_metabox-link-format').hide();
      jQuery('#_wpautomate_metabox-chat-format').hide();
      jQuery('#_wpautomate_metabox-status-format').hide();
      jQuery('#_wpautomate_metabox-video-format').show();
      break;

    case 'post-format-audio':
      jQuery('#_wpautomate_metabox-gallery-format').hide();
      jQuery('#_wpautomate_metabox-video-format').hide();
      jQuery('#_wpautomate_metabox-quote-format').hide();
      jQuery('#_wpautomate_metabox-link-format').hide();
      jQuery('#_wpautomate_metabox-chat-format').hide();
      jQuery('#_wpautomate_metabox-status-format').hide();
      jQuery('#_wpautomate_metabox-audio-format').show();
      break;

    case 'post-format-quote':
      jQuery('#_wpautomate_metabox-gallery-format').hide();
      jQuery('#_wpautomate_metabox-video-format').hide();
      jQuery('#_wpautomate_metabox-audio-format').hide();
      jQuery('#_wpautomate_metabox-link-format').hide();
      jQuery('#_wpautomate_metabox-chat-format').hide();
      jQuery('#_wpautomate_metabox-status-format').hide();
      jQuery('#_wpautomate_metabox-quote-format').show();
      break;

    case 'post-format-link':
      jQuery('#_wpautomate_metabox-gallery-format').hide();
      jQuery('#_wpautomate_metabox-audio-format').hide();
      jQuery('#_wpautomate_metabox-quote-format').hide();
      jQuery('#_wpautomate_metabox-video-format').hide();
      jQuery('#_wpautomate_metabox-chat-format').hide();
      jQuery('#_wpautomate_metabox-status-format').hide();
      jQuery('#_wpautomate_metabox-link-format').show();
      break;

    case 'post-format-chat':
      jQuery('#_wpautomate_metabox-gallery-format').hide();
      jQuery('#_wpautomate_metabox-audio-format').hide();
      jQuery('#_wpautomate_metabox-quote-format').hide();
      jQuery('#_wpautomate_metabox-video-format').hide();
      jQuery('#_wpautomate_metabox-status-format').hide();
      jQuery('#_wpautomate_metabox-link-format').hide();
      jQuery('#_wpautomate_metabox-chat-format').show();
      break;

    case 'post-format-status':
      jQuery('#_wpautomate_metabox-gallery-format').hide();
      jQuery('#_wpautomate_metabox-audio-format').hide();
      jQuery('#_wpautomate_metabox-quote-format').hide();
      jQuery('#_wpautomate_metabox-video-format').hide();
      jQuery('#_wpautomate_metabox-chat-format').hide();
      jQuery('#_wpautomate_metabox-link-format').hide();
      jQuery('#_wpautomate_metabox-status-format').show();
      break;

    case 'post-format-0':

    default:
      jQuery('#_wpautomate_metabox-gallery-format').hide();
      jQuery('#_wpautomate_metabox-audio-format').hide();
      jQuery('#_wpautomate_metabox-video-format').hide();
      jQuery('#_wpautomate_metabox-quote-format').hide();
      jQuery('#_wpautomate_metabox-link-format').hide();
      jQuery('#_wpautomate_metabox-chat-format').hide();
      jQuery('#_wpautomate_metabox-status-format').hide();
      break;
  }
}
