(function($) {
	
	"use strict";
	var sponsors_carousel_js = function($scope, $) {
		
		var design_one = $('.sponsors-carousel'); 
        if(design_one.length){
            var slider_attr = $('#sponsors-slider').data('slider');
            $('.sponsors-carousel').owlCarousel({
                autoplay:slider_attr.autoplay,
                loop:slider_attr.infinite,
                margin:slider_attr.item_gap,
                nav: slider_attr.arrows,
                dots: slider_attr.dots,
                dotsEach: true,
                autoplaySpeed: slider_attr.autoplaySpeed,
                infinite: slider_attr.infinite,
				"navText": ["<span class=\"left fa fa-angle-left\"></span>","<span class=\"right fa fa-angle-right\"></span>"],
                responsive:{
                    0:{
					items:1,
					margin:30
					},
					480:{
						items:2,
					},
					600:{
						items:3,
					},
					800:{
						items:4,
					},		
					1200:{
						items:slider_attr.item_show
					}
                }
            });
        }
		
	};
	$(window).on('elementor/frontend/init', function () {
            elementorFrontend.hooks.addAction('frontend/element_ready/sawmall_our_clients.default', sponsors_carousel_js);
    });	

})(window.jQuery);