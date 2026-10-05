<?if(!defined("B_PROLOG_INCLUDED") || B_PROLOG_INCLUDED!==true)die();?>
<?if(!$arResult["ORDER_ID"] && $arResult["IS_SHOW_ORDER_BLOCK"]):?>
<form id="order_form">
	<input type="hidden" name="make_order" value="Y" />
	<table id="order_data">
		<tr>
			<td style="width: 300px;"></td>
			<td style="text-align: left;">
				<table class="balance">
					<tr>
						<td>Текущий долг: </td>
						<td>
							<span id="js-user-basket-balance"><?=$arResult["USER"]["UF_BALANCE"]?></span> руб.
							<input type="hidden" name="USER_BALANCE" value="<?=$arResult["USER"]["UF_BALANCE"]?>" />
						</td>
					</tr>
					<tr>
						<td>Установленный размер кредита: </td>
						<td>
							<span id="js-user-basket-credit"><?=$arResult["USER"]["UF_CREDIT"]?></span> руб.
							<input type="hidden" name="USER_CREDIT" value="<?=$arResult["USER"]["UF_CREDIT"]?>" />
						</td>
					</tr>
					<tr>
						<td>Обещанный платеж: <br/></td>
						<td id="js-szd-future-pay-c">
							<div class="js-szd-future-pay">
								<input type="text" name="USER_FUTURE_PAY_DATE[]" class="future-date pay_date" placeholder="дата" />&nbsp;&mdash;&nbsp;<input type="text" class="future-sum" disabled="disabled" name="USER_FUTURE_PAY_SUM[]" placeholder="сумма" />
							</div>
						</td>
					</tr>
					<tr>
						<td>Сумма заказа: </td>
						<td>
							<span id="js-user-basket-total-price"><?=$arResult["TOTAL_PRICE"]?></span> руб.
							<input type="hidden" name="TOTAL_PRICE" value="<?=$arResult["TOTAL_PRICE"]?>" />
						</td>
					</tr>
					<tr>
						<td colspan="2">
							<span id="js-user-basket-calc-result"></span>
							<input type="hidden" name="USER_ORDER_CALC_RESULT" id="js-user-basket-calc-result-input" />
						</td>
					</tr>
					<?if($arResult["BILLS"]):?>
					<tr>
						<td colspan="2">
							Плановые платежи<br/>
							<table id="plan_bills">
								<tr>
									<th>Дата</th>
									<th>Сумма</th>
									<th>Номер счета</th>
								</tr>
								<?foreach ($arResult["BILLS"] as $key => $arBill):?>
									<tr>
										<td><?=$arBill["ACTIVE_FROM"]?></td>
										<td><?=$arBill["PROPERTY_SUM_VALUE"]?></td>
										<td><?=$arBill["NAME"]?></td>
									</tr>
								<?endforeach;?>
							</table>
						</td>
					</tr>
					<?endif;?>
				</table>
				<br/>
			</td>
		</tr>
		<tr style="display: none;"><td colspan="2"><hr/></td></tr>
		<tr>
			<td>
				Ваш комментарий к заказу:
			</td>
			<td>
				<textarea name="ORDER_COMMENT" id="order_comment"></textarea> 
			</td>
		</tr>
		<tr>
			<td>
				Что необходимо ввести в ассортимент магазина:
			</td>
			<td>
				<table id="assortiment_table">
					<tr line-count="1"><td style="width: 70%;"><input name="assortiment_name_1" type="text" class="first_input" placeholder="Наименование, артикул"/></td><td><input name="assortiment_model_1" type="text" placeholder="Модель автомобиля"/></td></tr>
					<tr line-count="1"><td><input name="assortiment_name_2" type="text" class="first_input" placeholder="Наименование, артикул"/></td><td><input name="assortiment_model_2" type="text" placeholder="Модель автомобиля"/></td></tr>
					<tr line-count="1"><td><input name="assortiment_name_3" type="text" class="first_input" placeholder="Наименование, артикул"/></td><td><input name="assortiment_model_3" type="text" placeholder="Модель автомобиля"/></td></tr>
					<tr line-count="1"><td><input name="assortiment_name_4" type="text" class="first_input" placeholder="Наименование, артикул"/></td><td><input name="assortiment_model_4" type="text" placeholder="Модель автомобиля"/></td></tr>
				</table>
			</td>
		</tr>
		<?if(count($arResult["RECOMMEND"])>0):?>
		<tr id="recommend-container">
			<td>
				Ваши рекомендации по совершенствованию ассортимента:
			</td>
			<td style="padding-right: 12px;">
				<table id="recommend">
					<tr>
						<th>Группа</th>
						<th class="wide70">Наименование товара</th>
						<th class="checkbox_td">Нужен</th>
						<th class="checkbox_td"><nowrap>Не нужен</nowrap></th>
					</tr>
					<?foreach ($arResult["RECOMMEND"] as $key => $arItem):?>
					<tr>
						<td><?=$arResult["SECTIONS"][$arItem["IBLOCK_SECTION_ID"]]?></td>
						<td><?=$arItem["NAME"]?></td>
						<td class="checkbox_td"><input type="radio" name="PROD_<?=$arItem["ID"]?>" value="PROD_NEED_<?=$arItem["ID"]?>" /></td>
						<td class="checkbox_td"><input type="radio" name="PROD_<?=$arItem["ID"]?>" value="PROD_NOT_<?=$arItem["ID"]?>" /></td>
					</tr>
					<?endforeach;?>
					
				</table> 
			</td>
		</tr>
		<?endif;?>
		<tr style="text-align: center;">
			<td colspan="2" style="padding-top: 20px;">
				<a href="/order/"><div class="offer-basket bottom"></div></a>
				<!-- input type="button" id="make_order" value = "Оформить" /-->
			</td>
		</tr>
				
	</table>
</form>
<script>
	$(function() {
		$('#order_block').show();
	});
</script>
<?elseif ($arResult["ORDER_ID"]):?>
<script>
	alert('Ваш заказ №<?=$arResult["ORDER_ID"]?> успено оформлен.');
	$(function () {
		$('.table-number').val('0');
	});
</script>
<?endif;?>

<?/*
	if (!$arResult["ORDER_ID"] && isset($_SESSION["szd.alertAfterOrderMake"])):?>
	<?$_SESSION["szd.alertAfterOrderMake"] = 'Ваш заказ №'.$arResult["ORDER_ID"].' успено оформлен.'?>
	<div style="text-align: center;"><?=strip_tags($_SESSION["szd.alertAfterOrderMake"]);?></div>
	<?unset($_SESSION["szd.alertAfterOrderMake"]);?>
*/?>

<script>
	$(function () {
	
		szdUpdateUserCreditLine(); 
	
		$(".plan_date").datepicker({
			dateFormat: 'dd.mm.yy',
			showOn: "both",
			buttonImage: "/bitrix/templates/interkoml/images/icon_datapicker.gif",
			buttonImageOnly: true,
			minDate: new Date()
		});

		$(".pay_date").datepicker({
			dateFormat: 'dd.mm.yy',
			showOn: "both",
			buttonImage: "/bitrix/templates/interkoml/images/icon_datapicker.gif",
			buttonImageOnly: true,
			minDate: new Date()
		});
	});
</script>