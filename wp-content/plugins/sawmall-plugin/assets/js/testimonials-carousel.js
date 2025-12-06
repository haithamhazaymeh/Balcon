(function($) {
	
	"use strict";
	var testi_carousel_js = function($scope, $) {
		
		var design_one = $('.testimonial-carousel'); 
        if(design_one.length){
            var slider_attr = $('#yt-main-slider').data('slider');
            $('.testimonial-carousel').owlCarousel({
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
						items:1,
					},
					600:{
						items:1,
					},
					800:{
						items:2,
					},		
					1200:{
						items:slider_attr.item_show
					}
                }
            });
        }
		
		var design_two = $('.testimonial-carousel-two'); 
        if(design_two.length){
            var slider_attr = $('#yt-testimonial-slider-v2').data('slider');
            $('.testimonial-carousel-two').owlCarousel({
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
						items:1,
					},
					600:{
						items:1,
					},
					800:{
						items:2,
					},		
					1200:{
						items:slider_attr.item_show
					}
                }
            });
        }
		
		//Client Testimonial Carousel
		if ($('.client-testimonial-carousel').length && $('.client-thumbs-carousel').length) {

			var $sync3 = $(".client-testimonial-carousel"),
				$sync4 = $(".client-thumbs-carousel"),
				flag = false,
				duration = 500;
	
				$sync3
					.owlCarousel({
						loop:true,
						items: 1,
						margin: 0,
						nav: true,
						navText: [ '<span class="fa fa-angle-left"></span>', '<span class="fa fa-angle-right"></span>' ],
						dots: true,
						autoplay: true,
						autoplayTimeout: 5000
					})
					.on('changed.owl.carousel', function (e) {
						if (!flag) {
							flag = false;
							$sync4.trigger('to.owl.carousel', [e.item.index, duration, true]);
							flag = false;
						}
					});
	
				$sync4
					.owlCarousel({
						loop:true,
						margin:20,
						items: 1,
						nav: false,
						navText: [ '<span class="icon flaticon-left-arrow-2"></span>', '<span class="icon flaticon-right-arrow-1"></span>' ],
						dots: false,
						center: false,
						autoplay: true,
						autoplayTimeout: 5000,
						responsive: {
							0:{
								items:1,
								autoWidth: false
							},
							400:{
								items:1,
								autoWidth: false
							},
							600:{
								items:1,
								autoWidth: false
							},
							1000:{
								items:1,
								autoWidth: false
							},
							1200:{
								items:1,
								autoWidth: false
							}
						},
					})
					
			.on('click', '.owl-item', function () {
				$sync3.trigger('to.owl.carousel', [$(this).index(), duration, true]);
			})
			.on('changed.owl.carousel', function (e) {
				if (!flag) {
					flag = true;		
					$sync3.trigger('to.owl.carousel', [e.item.index, duration, true]);
					flag = false;
				}
			});
		}
		
	};
	$(window).on('elementor/frontend/init', function () {
            elementorFrontend.hooks.addAction('frontend/element_ready/sawmall_our_testimonials.default', testi_carousel_js);
    });	

})(window.jQuery);