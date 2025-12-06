(function($) {
	
	"use strict";
	var faqs_scripts_v2_js = function($scope, $) {
		
		//Accordion Box
		if($('.accordion-box').length){
			$(".accordion-box").on('click', '.acc-btn', function() {
				
				var outerBox = $(this).parents('.accordion-box');
				var target = $(this).parents('.accordion');
				
				if($(this).hasClass('active')!==true){
					$(outerBox).find('.accordion .acc-btn').removeClass('active');
				}
				
				if ($(this).next('.acc-content').is(':visible')){
					return false;
				}else{
					$(this).addClass('active');
					$(outerBox).children('.accordion').removeClass('active-block');
					$(outerBox).find('.accordion').children('.acc-content').slideUp(300);
					target.addClass('active-block');
					$(this).next('.acc-content').slideDown(300);	
				}
			});	
		}
		
	};
	$(window).on('elementor/frontend/init', function () {
            elementorFrontend.hooks.addAction('frontend/element_ready/sawmall_our_faqs_v2.default', faqs_scripts_v2_js);
    });	

})(window.jQuery);