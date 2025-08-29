jQuery(document).ready(function($){
        'use strict';
        function setUpOptionsTabs () {
            $('.metabox-accordion-container .cmb-type-title').click(function(){
                var wrapper = $(this).parent();
                var currentContent = wrapper.find('.metabox-accordion-content');
                if (wrapper.hasClass('metabox-accordion-openstate')===false) {
                    $('.metabox-accordion-container').removeClass('metabox-accordion-openstate');
                    $('.metabox-accordion-content').hide();
                    wrapper.addClass('metabox-accordion-openstate');
                    currentContent.slideDown();
                }
             });
        }

        setUpOptionsTabs();
    });
