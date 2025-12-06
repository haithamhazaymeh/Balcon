(function($) {
	
	"use strict";
	var project_masonry_js = function($scope, $) {
		
		//Sortable Masonary with Filters
		function enableMasonry() {
			if($('.sortable-masonry').length){
		
				var winDow = $(window);
				// Needed variables
				var $container=$('.sortable-masonry .items-container');
				var $filter=$('.filter-btns');
		
				$container.isotope({
					filter:'*',
					 masonry: {
						columnWidth : '.masonry-item.col-lg-4'
					 },
					animationOptions:{
						duration:0,
						easing:'linear'
					}
				});
				
		
				// Isotope Filter 
				$filter.find('li').on('click', function(){
					var selector = $(this).attr('data-filter');
		
					try {
						$container.isotope({ 
							filter	: selector,
							animationOptions: {
								duration: 0,
								easing	: 'linear',
								queue	: false
							}
						});
					} catch(err) {
		
					}
					return false;
				});
		
		
				winDow.on('resize', function(){
					var selector = $filter.find('li.active').attr('data-filter');
	
					$container.isotope({ 
						filter	: selector,
						animationOptions: {
							duration: 0,
							easing	: 'linear',
							queue	: false
						}
					});
				});
		
		
				var filterItemA	= $('.filter-btns li');
		
				filterItemA.on('click', function(){
					var $this = $(this);
					if ( !$this.hasClass('active')) {
						filterItemA.removeClass('active');
						$this.addClass('active');
					}
				});
			}
		}
	
		enableMasonry();
		
		//Gallery Filters
		if($('.filter-list').length){
			$('.filter-list').mixItUp({});
		}
	
	};
	
	$(window).on('elementor/frontend/init', function () {
            elementorFrontend.hooks.addAction('frontend/element_ready/sawmall_our_projects.default', project_masonry_js);
    });	

})(window.jQuery);
