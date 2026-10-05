var gallery_inits = {};
$(document).ready(function(e) {
	$('.catalog-tab-list .tabs li a').click(function(){
		var id = $(this).attr('href').substr(1);
		
		$('.catalog-tab-list .tabs li.active').removeClass('active');
		$(this).parent('li').addClass('active');
		
		$('.catalog-tab-list .catalog-tab-item').removeClass('active');
		$('.catalog-tab-list .catalog-tab-item.tab_'+ id).addClass('active');
		
		startGallery(id);
		
		return false;
	});
	
	startGallery('news');
});
function startGallery(id)
{
	if (gallery_inits[id] === undefined)
	{
		$('#slider-'+ id).slick({
			slidesToShow: 2,
			slidesToScroll: 2,
			arrows: true,
			dots: false,
			autoplay: false,
			lazyLoad: 'ondemand'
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