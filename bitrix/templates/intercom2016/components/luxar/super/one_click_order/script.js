function Buy1Click(ELEMENT_ID, ELEMENT_NAME, ELEMENT_PRICE) {
	
	$('#ONE_CLICK_ELEMENT_ID').val(ELEMENT_ID);
	$('#ONE_CLICK_ELEMENT_NAME').html(ELEMENT_NAME);
	$('#ONE_CLICK_ELEMENT_PRICE').html(ELEMENT_PRICE);
	
	var ByOneClickPopup = BX.PopupWindowManager.create("ByOneClickPopup", null, {
		autoHide: true,
		offsetLeft: 0,
		offsetTop: 0,
		overlay : true,
		draggable: {restrict:true},
		closeByEsc: true,
		closeIcon: {top: 20, right: 20},
		content: BX("one_click_form")
	});

	ByOneClickPopup.show();
	
	intercom.initPhoneMask($('#OK_USER_PHONE'));

	$('#BRANCH_ID').on('change', function (){
		OneClickChangeFilial();
	});

	OneClickSetFilials(currentCity);
	
	return false;
}

function OneClickSetFilials(cityId) {
	$.cookie('BRANCH_CITY', cityId);
	
	var html = '';
	var current_id = $.cookie('BRANCH_CITY_'+ cityId);
	$.each(oneClickFilials[cityId], function(filialID, arFilial){
		html+= '<option value="'+ arFilial.NAME +'"'+ (current_id == arFilial.NAME?' selected':'') +' data-store="'+ arFilial.PROPERTY_STORE_ID_VALUE +'">'+ arFilial.NAME +'</option>';
	});
	
	BX('BRANCH_ID').innerHTML = html;

	var Store = $('#BRANCH_ID option[value="'+ $('#BRANCH_ID').val() +'"]').data('store');

	$('#store_id').val(
		Store
	);

	$('#BRANCH_ID').on('change', function(){
		$.cookie('BRANCH_CITY_'+ cityId, $(this).val());

		$('#store_id').val(
			$('#BRANCH_ID option[value="'+ $(this).val() +'"]').data('store')
		);
	});

	OneClickChangeFilial();
}

function OneClickChangeFilial() {
	var Store = $('#BRANCH_ID option[value="'+ $('#BRANCH_ID').val() +'"]').data('store');

	var mainStore = 0;
	if (oneClickItem.AMOUNT[3] !== undefined) {
		mainStore = parseInt(oneClickItem.AMOUNT[3]);
	}

	var count = mainStore;

	if (oneClickItem.AMOUNT[Store] !== undefined) {
		count+= parseInt(oneClickItem.AMOUNT[Store]);
	}
	if (count > 0) {
		var countHtml = '';

		for (var i = 1; i <= count; i++) {
			countHtml+= '<option value="'+ i +'">'+ i +'</option>';
		}
		$('#OK_COUNT').html(countHtml);
	}
	else {
		$('#OK_COUNT').html('');
	}
}

function OneClickSubmitOrder() {
	
	if (intercom.checkPhones($('#form_1click')) == false)
		return false;
	
	var wait = BX.showWait('one_click_form');
	$('#oneClickSendBtn').hide();
	
	$.ajax({
			url: window.location,
			type: 'POST',
			dataType: 'json',
			data: $('#form_1click').formSerialize(),
			success: function(data) {
				
				BX.closeWait('one_click_form', wait);
				$('#oneClickSendBtn').show();
				
				if (data.status == 'error')
				{
					if (data.msg !== undefined)
						alert(data.msg);
					return false;
				}
				else if (data.status == 'ok')
				{
					$("#one_click_form h2").html('Ваш заказ успешно создан');
					
					var html = '';
					
					html+= '<h3>Заказ №'+ data.order_id +'</h3>';
					html+= '<p><a href="/order/print_order.php?order_id='+ data.order_id +'&print" target="_blank" class="btn btn-white">Распечатать заказ</a></p>';
					html+= '<p>Среднее время отгрузки товара в магазин - 1 день. Пожалуйста, дождитесь уведомления о выполнении заказа. Когда заказ будет в выбранной точке, мы оповестим Вас звонком.</p>';
					html+= '<p><strong>Запомните или сфотографируйте номер Вашего заказа и называйте его при любом обращении в интернет-магазин, либо при получении товара.</strong></p>';
					html+= '<p>Телефон интернет-магазина +7(351)220-18-88</p>';
					
					$('#one_click_form .form-text').html(html);
				}
			}
		});
	
	return false;
}