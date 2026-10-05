$(document).ready(function() {
	$('.manufacturer_block .show a').click(function(e) {
		
		$('.manufacturer_block .show').hide();
		$('.manufacturer_block .hide').show();
		$('.manufacturer_block .manufacturer_list').slideDown(300);
		
		return false;
	});
	$('.manufacturer_block .hide a').click(function(e) {
		
		$('.manufacturer_block .hide').hide();
		$('.manufacturer_block .show').show();
		$('.manufacturer_block .manufacturer_list').slideUp(300);
		
		return false;
	});
});