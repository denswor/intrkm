$(document).ready(function(e) {
	$('#city_choiser_sidebar .current_city a').click(function(){
		cityChoiser.openCityList();
		return false;
	});
});