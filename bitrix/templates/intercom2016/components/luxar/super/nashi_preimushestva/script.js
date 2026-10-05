$(document).ready(function(e) {
	$('.nashi_preimushestva_container ul').waypoint(function() {
		$('.nashi_preimushestva_container ul li').addClass('bounceInUp animated').removeClass('animate');
	}, { offset: '80%' });
	$('.nashi_preimushestva_container ul').waypoint(function() {
		$('.nashi_preimushestva_container ul li').addClass('bounceInUp animated').removeClass('animate');
	}, { offset: '10%' });
	$('.nashi_preimushestva_container ul').waypoint(function() {
		$('.nashi_preimushestva_container ul li').removeClass('bounceInUp animated').addClass('animate');
	}, { offset: '-40%' });
});