$(document).ready(function(e) {
	$('a#emptycompare').click(function(e) {
		alert('Добавьте для сравнения хотябы один товар');
		return false;
	});
	
	$('#catalog_element_form select').on('change', function(){
		$('#catalog_element_form').submit();
	});
});