$(document).ready(function(e) {
	"use strict";
	if (window.outerWidth <= 768)
		return false;
	
	$('.popular-element-slider').slick({
		slidesToShow: 5,
		slidesToScroll: 5,
		arrows: true
	});
});