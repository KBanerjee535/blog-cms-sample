(function($){
	'use strict';
    //console.log($(this).data('cols'));
  /* --------------- carousel -----------------*/
	$('.ze-cpt-slides-list').each(function(){

        $(this).slick({
        slidesToShow: 1,
        autoplay:true,
		    dots: true,
            arrows: false,
            nextArrow: '<div class="next"><i class="fa fa-angle-right"></i></div>',
            prevArrow: '<div class="prev"><i class="fa fa-angle-left"></i></div>'
        });
        
    });

  	/*-----------Creative recent works slider end here ----------*/

 })(jQuery);
