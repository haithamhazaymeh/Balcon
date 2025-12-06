(function($) {
	
	"use strict";
	var project_tab_carousel_js = function($scope, $) {
		
		var design_one = $('.project-carousel'); 
        if(design_one.length){
            var slider_attr = $('#yt-project-tab-slider').data('slider');
            $('.project-carousel').owlCarousel({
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
						items:1
					},
					600:{
						items:2
					},
					800:{
						items:2
					},
					1024:{
						items:3
					},
					1200:{
						items:4
					},
					1400:{
						items:4
					},
					1600:{
						items:slider_attr.item_show
					}
                }
            });
        }
		
	};
	
	//Product Tabs
	if($('.project-tab').length){
		$('.project-tab .product-tab-btns .p-tab-btn').on('click', function(e) {
			e.preventDefault();
			var target = $($(this).attr('data-tab'));
			
			if ($(target).hasClass('actve-tab')){
				return false;
			}else{
				$('.project-tab .product-tab-btns .p-tab-btn').removeClass('active-btn');
				$(this).addClass('active-btn');
				$('.project-tab .p-tabs-content .p-tab').removeClass('active-tab');
				$(target).addClass('active-tab');
			}
		});
	}
	
	$(window).on('elementor/frontend/init', function () {
            elementorFrontend.hooks.addAction('frontend/element_ready/sawmall_projects_tabs.default', project_tab_carousel_js);
    });	

})(window.jQuery);