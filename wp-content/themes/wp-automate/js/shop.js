'use strict';
jQuery(document).ready(function($){

	$(document).on('click','#product-compare',function()
	{
		if(jQuery(this).attr('checked'))
	    {
	    	$('.compare').trigger('click');
	    }
	});

	$('.woocommerce-cart .cross-sells li.product .add_to_cart_button').removeClass("ajax_add_to_cart");
	// writte theme script

	$('.woocommerce-cart .cross-sells li.product .add_to_cart_button').removeClass("ajax_add_to_cart");
	/*------------- cart button------------*/
	$('.add_to_cart_button').on('click',function(){


			/******* ONLY FOR WOOCOMMERCE ***/
		  if($(this).hasClass("ze-vc-cart-button")==false)
		  {
				cartUpdate(1);
		  }
	});
	/******  REMOVE THIS CODE TO DISABLE AJAX DELETE FROM MINI CART : START *****/
 	$('.menu-cart .mini_cart_item .remove').live('click',function(e){

 		/****** ONLY IF THE SHOPPING WIDGET IS IN SIDEBAR ***/
 		if($('.widget_shopping_cart').length==0)
 		{
 			 e.preventDefault();
 		}
 		/*****************************************************/
 		var data={action:'miniCartDeleteAjax',product_id:$(this).data('product_id')};
		$.post(sitesettings.ajaxurl,data,function(res)
		{
			if(res>=0)
			{
				$('.item-count').html(res);
			}

		 	if($('.mini-cart-menu').length)
			{
				var datainner={action:"miniCartMenuUpdate"};
				$.post(sitesettings.ajaxurl,datainner,function(res_amount)
				{
					$('.mini-cart-menu').html(res_amount);
				});
			}
		});
	}); //minicart delete item
	/******  REMOVE THIS CODE TO DISABLE AJAX DELETE FROM MINI CART : END *****/

	function cartUpdate(flag)
	{
		var data={action:"cartMenuUpdate"};
		$('.item-count').addClass('animate-cart');
		$.post(sitesettings.ajaxurl,data,function(res)
		{
			if($('.item-count').hasClass("display_none"))
			{
				$('.item-count').removeClass("display_none")
			}
			var res=$('.item-count').html();
			if(flag==1)
			{
				res=parseInt(res)+1;
			}
			else
			{
				res=parseInt(res)-1;
			}
			$('.item-count').removeClass('animate-cart');
			if(res>=0)
			{
				$('.item-count').html(res);
			}
			var datainner={action:"cartMenuTextUpdate"};
			$.post(sitesettings.ajaxurl,datainner,function(res_amount)
			{
				$('.cart-amount').html(res_amount);
			});
			/***** FOR MINI CART MENU **/
			if($('.mini-cart-menu').length)
			{
				var datainner={action:"miniCartMenuUpdate"};
				$.post(sitesettings.ajaxurl,datainner,function(res_amount)
				{
					$('.mini-cart-menu').html(res_amount);

				});
			}

		});
	}
	/******* MOVE THE REMOVE CART ITEM TO LAST COLUMN :STARTS *****/
	if($('.woocommerce-cart').length)
	{
		// $('.shop_table.cart thead tr, .shop_table.cart tbody tr.cart_item').each(function()
		// {
		// 	$('th:first',this).remove().insertAfter($('th:last',this));
	 //    $('td:first',this).remove().insertAfter($('td:last',this));
		// });
	}
	/******* MOVE THE REMOVE CART ITEM TO LAST COLUMN :ENDS *****/

	$('.single-product .qty').bootstrapNumber({ center: true  });
	/******** START : FOR + and - button operation in CART PAGE ******/
	cart_page_update();
	$(document).on('updated_wc_div', function()
	{
		cart_page_update();
  });
  function cart_page_update()
  {
  	$('.woocommerce-cart .qty').bootstrapNumber({ center: true  });
   	var prev  = $('.woocommerce-cart .qty').prev();
	  var next = $('.woocommerce-cart .qty').next();
	  next.on('click', function(){
	      $('.woocommerce-cart .qty').trigger("change");
	  });
	  prev.on('click', function(){
	      $('.woocommerce-cart .qty').trigger("change");
	  });
  }
  /******** END : FOR + and - button operation in CART PAGE ******/

	$('.single-product .thumbnails').slick({

		slidesToShow: 3,
		arrow:true,
		nextArrow: '<div class="next"><i class="fa fa-angle-right"></i></div>',
		prevArrow: '<div class="prev"><i class="fa fa-angle-left"></i></div>',
		dots:true,
		responsive: [
		{
			breakpoint: 992,
			settings: {
				slidesToShow: 3,
			}
		},
		{
			breakpoint: 768,
			settings: {
				arrows: false,
				slidesToShow: 3
			}
		},
		{
			breakpoint: 480,
			settings: {
				arrows: false,
				slidesToShow: 3
			}
		}
		]
	});

	if(sitesettings.related_product_slider==1)
  {
  	if($('.single-product').length>0)
  	{
  		if(!$('.ze-spl-product-upsells').length)
  		{
 				$('.woocommerce ul.products li').removeClass('first');
 			}
 			if(!$('.ze-spl-product-cross-sells').length)
  		{
 				$('.woocommerce ul.products li').removeClass('first');
 			}
  		$('.single-product .related.products ul.products').slick({

				arrows:false,
				dots:true,
				slide: 'li',
				cssEase: 'linear',
				slidesToShow:4,
				responsive: [
				{
					breakpoint: 992,
					settings: {
						slidesToShow: 3,
					}
				},
				{
					breakpoint: 768,
					settings: {
						slidesToShow: 2,
					}
				},
				{
					breakpoint: 480,
					settings: {
						slidesToShow: 1,
					}
				}
				]
			});
		}
  } //if end
});
