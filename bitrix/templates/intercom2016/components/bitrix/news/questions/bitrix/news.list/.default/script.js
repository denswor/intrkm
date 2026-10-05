$(document).ready(function(e) {
	$('.question_item h3 a, .question_item .more a').click(function(e) {
		
		var id = $(this).attr('data-id');
		var $div = $(this).parent().parent('.question_item');
		
		if ($div.children('.more').hasClass('opened'))
		{
			$div.children('.more').removeClass('opened');
			$div.children('.answer').slideUp(300);
			
			$div.children('.more').children('a').html('<span></span> Показать ответ');
		}
		else
		{
			$div.children('.more').addClass('opened');
			$div.children('.answer').slideDown(300);
			
			$div.children('.more').children('a').html('<span></span> Скрыть ответ');
		}
		
		return false;
	});
});