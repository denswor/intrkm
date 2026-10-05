function ShowMessage1(text, show)
{
	alert(text);
	
	if (show)
		ShowPopUpForm($('#form-zvonok #FO_ACTION_TYPE').val());

	return;
}
function ShowPopUpFormFastOrder(type)
{
	var top = $(window).scrollTop();
	
	if (type != '')
	{
		$('#form-FastOrder #FO_ACTION_TYPE').val(type);
		$('#form-FastOrder .title').html(type);
	}
	
	$('#FO_PAGE').val(window.location);
	
	_ShowPopUpFormFastOrder();
	
	return false;
}
function _ShowPopUpFormFastOrder(){
	
	var buyPopup = BX.PopupWindowManager.create("ByPopup", null, {
		autoHide: true,
		//	zIndex: 0,
		offsetLeft: 0,
		offsetTop: 0,
		overlay : true,
		draggable: {restrict:true},
		closeByEsc: true,
		closeIcon: {},
		content: BX("form-FastOrder")
	});

	buyPopup.show();
	
	intercom.initPhoneMask($('#FO_PHONE'));
}