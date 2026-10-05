/* calc block */
var szdUpdateUserCreditLine = function () {
	var credit = $("#js-user-basket-credit").text();
	var balance = $("#js-user-basket-balance").text();
	var totalPrice = $("#js-user-basket-total-price").text();
	
	var sumFuturePay = 0;
	$('.js-szd-future-pay input.future-sum').each( function () {
		if ($(this).val())
		{
			var sVal = $(this).val();
			var fVal = parseFloat(sVal);
			sVal = fVal;
			if (isNaN(fVal))
			{
				sVal = '';
				fVal = 0;
			}
			$(this).val(sVal);
			sumFuturePay += fVal;
		}
	});
	
	var sum = credit - balance - totalPrice + sumFuturePay;
	if (sum >= 0)
	{
		$("#js-user-basket-calc-result").html("<span class='user-basket-ok'>Ваша заявка в рамках кредита</span>");
		$("#js-user-basket-calc-result-input").val("Заявка в рамках кредита");
	}
	else
	{
		$("#js-user-basket-calc-result").html("<span class='user-basket-error'>Ваша заявка превышает размер кредита</span>");
		$("#js-user-basket-calc-result-input").val("Заявка превышает размер кредита!");
	}
}

$(document).ready(function () {

	/* calc block */
	
	$('body').on('change', '.js-szd-future-pay input.future-date', function () {
		if ($(this).val())
		{
			$(this).parent().find('input.future-sum').removeAttr('disabled');
		}
		else
		{
			$(this).parent().find('input.future-sum').attr('disabled');
			$(this).parent().find('input.future-sum').val('');
		}
	});
	
	$('body').on('keyup', '.js-szd-future-pay input.future-sum', function () {
		var isAddNewLine = true;
		$('.js-szd-future-pay input').each( function () {
			if (!$(this).val())
			{
				isAddNewLine = false;
			}
		});
		if (isAddNewLine)
		{
			$("#js-szd-future-pay-c").append('<div class="js-szd-future-pay"><input type="text" placeholder="дата" name="USER_FUTURE_PAY_DATE[]" class="future-date pay_date"/>&nbsp;&mdash;&nbsp;<input type="text" class="future-sum" disabled="disabled" name="USER_FUTURE_PAY_SUM[]" placeholder="сумма" /></div>');
			$('.js-szd-future-pay').last().find('input.future-date').datepicker({
				dateFormat: 'dd.mm.yy',
				showOn: "both",
				buttonImage: "/bitrix/templates/interkoml/images/icon_datapicker.gif",
				buttonImageOnly: true,
				minDate: new Date()
			});	
		}
		szdUpdateUserCreditLine();
	});
	
	
	/* */
	function OrderBasket()
	{
		if (confirm("Вы подтверждаете оформление заказа?")) {
			$('#order_block').load(
				'/opt/order.php',
				 $('#order_form').serialize(),
				 function(data){
				 	$('#basket_block').html("");
					window.UpdateBasket();
				 }
			);
		}
		
	}

	//$('.offer-basket').click(function(e){
	$('body').on('click', '.offer-basket', function(e){
		OrderBasket();
		e.preventDefault();
	});

	//$('#make_order').click(function(){
	$('body').on('click', '#make_order', function(e){
		OrderBasket();
		e.preventDefault();
	});

	//$('#assortiment_table').change(function(e){
	$('body').on('change', '#assortiment_table', function(e){
		var count = 0;
		var str_index = 1;
		$( "#assortiment_table .first_input" ).each(function( index ) {
			if(this.value=='')
			{
				count = count + 1;
			}
			str_index = str_index + 1;
		});
		if(count==1)
		{
			var str_html = '<tr line-count="1"><td><input type="text" class="first_input" name="assortiment_name_' + str_index + '" placeholder="Наименование, артикул"/></td><td><input name="assortiment_model_' + str_index + '" type="text" placeholder="Модель автомобиля"/></td></tr>';
			$('#assortiment_table').append(str_html);
		}
	});
})