function sunbscribe()
{
	var email = $('#SUBSCRIBE_EMAIL').val();
	
	if (email.length < 3)
	{
		alert('Укажите правильный e-mail');
		return false;
	}
	
	BX.showWait('email-text-container');
	
	$.ajax({
		url: window.location,
		type: 'POST',
		dataType: 'json',
		data: {
			subscribeAction: 'subscribe_do_it',
			email: email,
			sessid: BX.bitrix_sessid()
		},
		success: function(data){
			
			BX.closeWait('email-text-container');
			
			if (data.status == 'error')
			{
				alert(data.msg);
				return false;
			}
			else if (data.status == 'ok')
			{
				$('#SUBSCRIBE_EMAIL').val('');
				alert('Вы успешно подписаны на нашу рассылку');
			}
		}
	});
	
	return false;
}