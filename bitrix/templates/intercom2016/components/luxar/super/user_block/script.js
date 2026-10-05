var AuthPopup = null;
var RegPopup = null;
function OpenAuthFrom() {
	AuthPopup = BX.PopupWindowManager.create("AuthPopup", null, {
		autoHide: true,
		//	zIndex: 0,
		offsetLeft: 0,
		offsetTop: 0,
		overlay : true,
		draggable: {restrict:true},
		closeByEsc: true,
		closeIcon: {},
		content: BX("popup_auth_block")
	});

	AuthPopup.show();
	
	return false;
}
function OpenRegFrom() {
	
	if (AuthPopup !== null)
		AuthPopup.close();
	
	RegPopup = BX.PopupWindowManager.create("RegPopup", null, {
		autoHide: true,
		//	zIndex: 0,
		offsetLeft: 0,
		offsetTop: 0,
		overlay : true,
		draggable: {restrict:true},
		closeByEsc: true,
		closeIcon: {},
		content: BX("popup_reg_block")
	});

	RegPopup.show();
	
	return false;
}

$(document).on('change', 'form.change_person > select', function(){
	$(this).closest('form').trigger('submit');
})