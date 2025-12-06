(function($) {
	
	"use strict";
	var slider_carousel_js = function($scope, $) {
		
		var design_one = $('.main-slider-carousel'); 
        if(design_one.length){
            var slider_attr = $('#yt-main-slider').data('slider');
            $('.main-slider-carousel').owlCarousel({
                autoplay:slider_attr.autoplay,
                loop:slider_attr.infinite,
                margin:slider_attr.item_gap,
                nav: slider_attr.arrows,
                dots: slider_attr.dots,
                dotsEach: true,
                autoplaySpeed: slider_attr.autoplaySpeed,
                infinite: slider_attr.infinite,
				"navText": ["<span class=\"left flaticon-angle-arrow-down\"></span>","<span class=\"right flaticon-up-arrow\"></span>"],
                responsive:{
                    0:{
					items:1
					},
					600:{
						items:1
					},
					800:{
						items:1
					},
					1024:{
						items:1
					},		
					1200:{
						items:slider_attr.item_show
					}
                }
            });
        }
		
	};
	$(window).on('elementor/frontend/init', function () {
            elementorFrontend.hooks.addAction('frontend/element_ready/sawmall_slider.default', slider_carousel_js);
    });	

})(window.jQuery);