(function($){

	function format(icon)
	{
    var originalOption = icon.element;
    return ' <i class="' + $(originalOption).data('icon') + '"></i> ' + icon.text;
	}
	$('.wpmse_select2').select2({
	    width: "100%",
	    formatResult: format
	});
	$('div.wpmse_select2').css('display','inline-flex');
	$('div.wpmse_select2').css('width','50%');
	$('div.wpmse_select2').css('margin-left','10px');
	$('.wpmse_select2').on('change',function()
	{
		$(this).next('span').html(' <i class="' + $(this).val() + '"></i> ');
	});

})(jQuery);/* =========== DOCUMENT READY ends ======================= */
