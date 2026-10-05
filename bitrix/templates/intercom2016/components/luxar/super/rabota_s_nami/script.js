$(document).ready(function(e) {
	$('.rabota_s_name_container').waypoint(function() {
		$('.rabota_s_name_container li').addClass('bounceInUp animated').removeClass('animate');
	}, { offset: '80%' });
	$('.rabota_s_name_container').waypoint(function() {
		$('.rabota_s_name_container li').addClass('bounceInUp animated').removeClass('animate');
	}, { offset: '10%' });
	$('.rabota_s_name_container').waypoint(function() {
		$('.rabota_s_name_container li').removeClass('bounceInUp animated').addClass('animate');
	}, { offset: '-70%' });
});