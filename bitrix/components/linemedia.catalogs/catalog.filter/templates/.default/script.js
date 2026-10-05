$(document).ready(function() {
    
	$('.s-h-filter').click(function() {
		var t = $(this);
		if (t.next().height() == '1') {
			t.next().css({'height':'auto', 'opacity':'1', 'padding-top':'3px', 'padding-bottom':'3px'});
		} else {
			t.next().css({'height':'1px', 'opacity':'0.0001', 'padding-top':'0', 'padding-bottom':'0'});
		}
	});
	
});