$(document).ready(function(e) {
	$('#fast-order-form').on('submit', function(){
		
		/*if (intercom.checkPhones() == false)
			return false;*/
		
		$('#fast-order-form #O_ACTION_TYPE').val('Заявка на товар');
		$('#O_PAGE').val(window.location);
	
		var wait = BX.showWait('fast-order-form');
		var options = { 
			url: window.location,
			type: 'post',
			dataType: 'json',
			data: {
				ajax: 'Y',
				sessid: BX.bitrix_sessid()
			},
			success: function(data){
				
				BX.closeWait('fast-order-form', wait);
				
				if (data.status == 'error')
					alert(data.msg);
				else if (data.status == 'ok')
				{
					var html = '<div class="form-result"><p>Заявка на товар успешно отправлена.</p>';
					html+= '<p>В ближайшее время мы с Вами свяжемся для уточнения деталей.</p></div>';
					$('#fast-order-form .form-text').html(html);
				}
			}	 		
		};
		$('#fast-order-form').ajaxSubmit(options);
	
		return false;
	});
	intercom.initPhoneMask($('#O_PHONE'));
});