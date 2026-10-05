var gallery_inits = {};
$(document).ready(function(e) {
	$('.articles-tab-list .tabs li a').click(function(){
		var id = $(this).attr('href').substr(1);
		
		$('.articles-tab-list .tabs li.active').removeClass('active');
		$(this).parent('li').addClass('active');
		
		$('.articles-tab-list .articles-tab-item').removeClass('active');
		$('.articles-tab-list .articles-tab-item.tab_'+ id).addClass('active');
		
		startGallery(id);
		
		return false;
	});
	
	startGallery('news');
});
function startGallery(id)
{
	"use strict";
	if (window.outerWidth <= 768)
		return false;
	
	if (gallery_inits[id] === undefined)
	{
		$('#slider-'+ id).slick({
			slidesToShow: 2,
			slidesToScroll: 2,
			arrows: true,
			dots: false,
			autoplay: false,
			focusOnSelect: false,
			lazyLoad: 'ondemand',
			responsive: [
				{
					breakpoint: 768,
					settings: {
						slidesToShow: 1,
						slidesToScroll: 1,
						arrows: false
					}
				}
			]
		});
		gallery_inits[id] = 1;
	}
	else
	{
		$('#slider-'+ id).slick('unslick');
		
		gallery_inits[id] = undefined;
		startGallery(id);
	}
}