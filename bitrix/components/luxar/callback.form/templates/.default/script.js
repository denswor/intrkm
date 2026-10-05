function ShowMessage(text, show)
{
	alert(text);
	
	if (show)
		ShowPopUpForm($('#form-zvonok #F_ACTION_TYPE').val());

	return;
}
function ShowPopUpForm(type, rGoal)
{
	var top = $(window).scrollTop();
	
	if (type != '')
	{
		$('#form-zvonok #F_ACTION_TYPE').val(type);
		$('#form-zvonok .title').html(type);
	}
	
	$('#F_PAGE').val(window.location);
	
	if (rGoal !== undefined)
		YreachGoal = rGoal;
	else
		YreachGoal = 'CALLBACK';
	
	_ShowPopUpForm();
	
	return false;
}
function _ShowPopUpForm(){
	
	var buyPopup = BX.PopupWindowManager.create("ByPopup", null, {
		autoHide: true,
		//	zIndex: 0,
		offsetLeft: 0,
		offsetTop: 0,
		overlay : true,
		draggable: {restrict:true},
		closeByEsc: true,
		closeIcon: {},
		content: BX("form-zvonok")
	});

	buyPopup.show();
	
	intercom.initPhoneMask($('#F_PHONE'));
	intercom.initPhoneMask($('#O_PHONE'));
}