$(document).ready(function(e) {
	"use strict";
	if (window.outerWidth <= 768)
		return false;

	$('#slider-partners').slick({
		slidesToShow: 1,
		slidesToScroll: 1,
		arrows: true,
		dots: false,
		autoplay: false,
		fade: true,
		lazyLoad: 'ondemand'
	});
});
