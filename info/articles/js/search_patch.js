$(document).ready(function() {
	var input_wrap = $( '#article_section_search' ).parent().parent().parent();
	var parent_input = input_wrap[0].nodeName;
	
	if(parent_input != 'FORM') {
		input_wrap.append('<form class="search" id="search_form" action="/search/"></form>');
		$( 'form#search_form' ).append($( 'input[type=hidden][name=where]' ));
		$( 'form#search_form' ).append($( 'dl.form_list' ));
	}
	
});
