<?
/**
 * Bitrix Framework
 * @package bitrix
 * @subpackage main
 * @copyright 2001-2014 Bitrix
 */

/**
 * Bitrix vars
 * @global CMain $APPLICATION
 * @global CUser $USER
 * @param array $arParams
 * @param array $arResult
 * @param CBitrixComponentTemplate $this
 */

if(!defined("B_PROLOG_INCLUDED") || B_PROLOG_INCLUDED!==true)
	die();
	
if($arResult["SHOW_SMS_FIELD"] == true)
{
	CJSCore::Init('phone_auth');
}
?>
<div class="bx-auth-reg">

<?if($USER->IsAuthorized()):?>

<p><?echo GetMessage("MAIN_REGISTER_AUTH")?></p>

<?else:?>
<?
if (count($arResult["ERRORS"]) > 0):
	foreach ($arResult["ERRORS"] as $key => $error)
		if (intval($key) == 0 && $key !== 0) 
			$arResult["ERRORS"][$key] = str_replace("#FIELD_NAME#", "&quot;".GetMessage("REGISTER_FIELD_".$key)."&quot;", $error);

	ShowError(implode("<br />", $arResult["ERRORS"]));

elseif($arResult["USE_EMAIL_CONFIRMATION"] === "Y"):
?>
<p><?echo GetMessage("REGISTER_EMAIL_WILL_BE_SENT")?></p>
<?endif?>

<?if($arResult["SHOW_SMS_FIELD"] == true):?>

<form method="post" action="<?=POST_FORM_ACTION_URI?>" name="regform">
<?
if($arResult["BACKURL"] <> ''):
?>
	<input type="hidden" name="backurl" value="<?=$arResult["BACKURL"]?>" />
<?
endif;
?>
<input type="hidden" name="SIGNED_DATA" value="<?=htmlspecialcharsbx($arResult["SIGNED_DATA"])?>" />
<table>
	<tbody>
		<tr>
			<td><?echo GetMessage("main_register_sms")?><span class="starrequired">*</span></td>
			<td><input size="30" type="text" name="SMS_CODE" value="<?=htmlspecialcharsbx($arResult["SMS_CODE"])?>" autocomplete="off" /></td>
		</tr>
	</tbody>
	<tfoot>
		<tr>
			<td></td>
			<td><input type="submit" name="code_submit_button" value="<?echo GetMessage("main_register_sms_send")?>" /></td>
		</tr>
	</tfoot>
</table>
</form>

<script>
new BX.PhoneAuth({
	containerId: 'bx_register_resend',
	errorContainerId: 'bx_register_error',
	interval: <?=$arResult["PHONE_CODE_RESEND_INTERVAL"]?>,
	data:
		<?=CUtil::PhpToJSObject([
			'signedData' => $arResult["SIGNED_DATA"],
		])?>,
	onError:
		function(response)
		{
			var errorDiv = BX('bx_register_error');
			var errorNode = BX.findChildByClassName(errorDiv, 'errortext');
			errorNode.innerHTML = '';
			for(var i = 0; i < response.errors.length; i++)
			{
				errorNode.innerHTML = errorNode.innerHTML + BX.util.htmlspecialchars(response.errors[i].message) + '<br>';
			}
			errorDiv.style.display = '';
		}
});
</script>

<div id="bx_register_error" style="display:none"><?ShowError("error")?></div>

<div id="bx_register_resend"></div>

<?else:?>

<form method="post" action="<?=POST_FORM_ACTION_URI?>" name="regform" enctype="multipart/form-data">
<?
if($arResult["BACKURL"] <> ''):
?>
	<input type="hidden" name="backurl" value="<?=$arResult["BACKURL"]?>" />
<?
endif;
?>
<div class="row">
	<div class="col-md-6">
		<table class="table-auth-form">
			<thead>
				<tr class="head-separate">
					<td colspan="2"><b>Ваши контактные данные</b></td>
				</tr>
			</thead>
			<tbody>

			<tr>
				<td><?=GetMessage("REGISTER_FIELD_LAST_NAME")?>:<span class="starrequired">*</span></td>
				<td><input size="30" type="text" name="REGISTER[LAST_NAME]" value="<?=$arResult["VALUES"]['LAST_NAME']?>" required/></td>
			</tr>
			
			<tr>
				<td><?=GetMessage("REGISTER_FIELD_NAME")?>:<span class="starrequired">*</span></td>
				<td><input size="30" type="text" name="REGISTER[NAME]" value="<?=$arResult["VALUES"]['NAME']?>" required/></td>
			</tr>
			
			<tr>
				<td><?=GetMessage("REGISTER_FIELD_SECOND_NAME")?>:<span class="starrequired">*</span></td>
				<td><input size="30" type="text" name="REGISTER[SECOND_NAME]" value="<?=$arResult["VALUES"]['SECOND_NAME']?>" required/></td>
			</tr>
			
			<tr>
				<td><?=GetMessage("REGISTER_FIELD_PERSONAL_PHONE")?>:<span class="starrequired">*</span></td>
				<td><input size="30" type="tel" name="REGISTER[PERSONAL_PHONE]" value="<?=$arResult["VALUES"]['PERSONAL_PHONE']?>" required/></td>
			</tr>
			
			<tr>
				<td><?=GetMessage("REGISTER_FIELD_EMAIL")?>:<span class="starrequired">*</span></td>
				<td><input size="30" type="email" name="REGISTER[EMAIL]" value="<?=$arResult["VALUES"]['EMAIL']?>" required/></td>
			</tr>
			
			<!-- ИНН -->
			<? $arUserField = $arResult['USER_PROPERTIES']['DATA']['UF_CORP_INN']; ?>
			<tr>
				<td><?=$arUserField["EDIT_FORM_LABEL"]?>:<span class="starrequired">*</span></td>
				<td>
					<?$APPLICATION->IncludeComponent(
						"bitrix:system.field.edit",
						$arUserField["USER_TYPE"]["USER_TYPE_ID"],
						array(
							"bVarsFromForm" => $arResult["bVarsFromForm"], 
							"arUserField" => $arUserField, 
							"form_name" => "regform"
						), null, array("HIDE_ICONS"=>"Y")
					);?>
				</td>
			</tr>

			<!-- КПП -->
			<? $arUserField = $arResult['USER_PROPERTIES']['DATA']['UF_CORP_KPP']; ?>
			<tr>
				<td><?=$arUserField["EDIT_FORM_LABEL"]?>:<span class="starrequired">*</span></td>
				<td>
					<?$APPLICATION->IncludeComponent(
						"bitrix:system.field.edit",
						$arUserField["USER_TYPE"]["USER_TYPE_ID"],
						array(
							"bVarsFromForm" => $arResult["bVarsFromForm"], 
							"arUserField" => $arUserField, 
							"form_name" => "regform"
						), null, array("HIDE_ICONS"=>"Y")
					);?>
				</td>
			</tr>
			</tbody>
		</table>
	</div>
	<div class="col-md-6">
		<table class="table-auth-form">
			<tbody>
			<tr class="head-separate">
				<td colspan="2"><b>Юридический адрес</b></td>
			</tr>
			
			<!-- Название организации -->
			<? $arUserField = $arResult['USER_PROPERTIES']['DATA']['UF_CORP_NAME']; ?>
			<tr>
				<td><?=$arUserField["EDIT_FORM_LABEL"]?>:<span class="starrequired">*</span></td>
				<td>
					<?$APPLICATION->IncludeComponent(
						"bitrix:system.field.edit",
						$arUserField["USER_TYPE"]["USER_TYPE_ID"],
						array(
							"bVarsFromForm" => $arResult["bVarsFromForm"], 
							"arUserField" => $arUserField, 
							"form_name" => "regform"
						), null, array("HIDE_ICONS"=>"Y")
					);?>
				</td>
			</tr>

			<!-- Индекс -->
			<? $arUserField = $arResult['USER_PROPERTIES']['DATA']['UF_CORP_ZIP']; ?>
			<tr>
				<td><?=$arUserField["EDIT_FORM_LABEL"]?>:<span class="starrequired">*</span></td>
				<td>
					<?$APPLICATION->IncludeComponent(
						"bitrix:system.field.edit",
						$arUserField["USER_TYPE"]["USER_TYPE_ID"],
						array(
							"bVarsFromForm" => $arResult["bVarsFromForm"], 
							"arUserField" => $arUserField, 
							"form_name" => "regform"
						), null, array("HIDE_ICONS"=>"Y")
					);?>
				</td>
			</tr>

			<!-- Регион -->
			<? $arUserField = $arResult['USER_PROPERTIES']['DATA']['UF_CORP_REGION']; ?>
			<tr>
				<td><?=$arUserField["EDIT_FORM_LABEL"]?>:<span class="starrequired">*</span></td>
				<td>
					<?$APPLICATION->IncludeComponent(
						"bitrix:system.field.edit",
						$arUserField["USER_TYPE"]["USER_TYPE_ID"],
						array(
							"bVarsFromForm" => $arResult["bVarsFromForm"], 
							"arUserField" => $arUserField, 
							"form_name" => "regform"
						), null, array("HIDE_ICONS"=>"Y")
					);?>
				</td>
			</tr>

			<!-- Город -->
			<? $arUserField = $arResult['USER_PROPERTIES']['DATA']['UF_CORP_CITY']; ?>
			<tr>
				<td><?=$arUserField["EDIT_FORM_LABEL"]?>:<span class="starrequired">*</span></td>
				<td>
					<?$APPLICATION->IncludeComponent(
						"bitrix:system.field.edit",
						$arUserField["USER_TYPE"]["USER_TYPE_ID"],
						array(
							"bVarsFromForm" => $arResult["bVarsFromForm"], 
							"arUserField" => $arUserField, 
							"form_name" => "regform"
						), null, array("HIDE_ICONS"=>"Y")
					);?>
				</td>
			</tr>

			<!-- Улица -->
			<? $arUserField = $arResult['USER_PROPERTIES']['DATA']['UF_CORP_STREET']; ?>
			<tr>
				<td><?=$arUserField["EDIT_FORM_LABEL"]?>:<span class="starrequired">*</span></td>
				<td>
					<?$APPLICATION->IncludeComponent(
						"bitrix:system.field.edit",
						$arUserField["USER_TYPE"]["USER_TYPE_ID"],
						array(
							"bVarsFromForm" => $arResult["bVarsFromForm"], 
							"arUserField" => $arUserField, 
							"form_name" => "regform"
						), null, array("HIDE_ICONS"=>"Y")
					);?>
				</td>
			</tr>

			<!-- Дом/Корпус -->
			<? $arUserField = $arResult['USER_PROPERTIES']['DATA']['UF_BUILDING']; ?>
			<tr>
				<td><?=$arUserField["EDIT_FORM_LABEL"]?>:<span class="starrequired">*</span></td>
				<td>
					<?$APPLICATION->IncludeComponent(
						"bitrix:system.field.edit",
						$arUserField["USER_TYPE"]["USER_TYPE_ID"],
						array(
							"bVarsFromForm" => $arResult["bVarsFromForm"], 
							"arUserField" => $arUserField, 
							"form_name" => "regform"
						), null, array("HIDE_ICONS"=>"Y")
					);?>
				</td>
			</tr>

			<!-- Квартира/Офис -->
			<? $arUserField = $arResult['USER_PROPERTIES']['DATA']['UF_FLAT']; ?>
			<tr>
				<td><?=$arUserField["EDIT_FORM_LABEL"]?>:<span class="starrequired">*</span></td>
				<td>
					<?$APPLICATION->IncludeComponent(
						"bitrix:system.field.edit",
						$arUserField["USER_TYPE"]["USER_TYPE_ID"],
						array(
							"bVarsFromForm" => $arResult["bVarsFromForm"], 
							"arUserField" => $arUserField, 
							"form_name" => "regform"
						), null, array("HIDE_ICONS"=>"Y")
					);?>
				</td>
			</tr>

			<!-- Квартира/Офис -->
			<? $arUserField = $arResult['USER_PROPERTIES']['DATA']['UF_EQUAL_CORP']; ?>
			<tr>
				<td><b><?=$arUserField["EDIT_FORM_LABEL"]?></b></td>
				<td>
					<?$APPLICATION->IncludeComponent(
						"bitrix:system.field.edit",
						$arUserField["USER_TYPE"]["USER_TYPE_ID"],
						array(
							"bVarsFromForm" => $arResult["bVarsFromForm"], 
							"arUserField" => $arUserField, 
							"form_name" => "regform"
						), null, array("HIDE_ICONS"=>"Y")
					);?>
				</td>
			</tr>

			<tr class="delivery_data" data-type="STATE">
				<td><?=GetMessage("REGISTER_FIELD_PERSONAL_STATE")?>:<span class="starrequired">*</span></td>
				<td><input size="30" type="text" name="REGISTER[PERSONAL_STATE]" value="<?=$arResult["VALUES"]['PERSONAL_STATE']?>"/></td>
			</tr>

			<tr class="delivery_data" data-type="CITY">
				<td><?=GetMessage("REGISTER_FIELD_PERSONAL_CITY")?>:<span class="starrequired">*</span></td>
				<td><input size="30" type="text" name="REGISTER[PERSONAL_CITY]" value="<?=$arResult["VALUES"]['PERSONAL_CITY']?>"/></td>
			</tr>

			<tr class="delivery_data" data-type="ZIP">
				<td><?=GetMessage("REGISTER_FIELD_PERSONAL_ZIP")?>:<span class="starrequired">*</span></td>
				<td><input size="30" type="text" name="REGISTER[PERSONAL_ZIP]" value="<?=$arResult["VALUES"]['PERSONAL_ZIP']?>"/></td>
			</tr>

			<tr class="delivery_data" data-type="STREET">
				<td><?=GetMessage("REGISTER_FIELD_PERSONAL_STREET")?>:<span class="starrequired">*</span></td>
				<td><input size="30" type="text" name="REGISTER[PERSONAL_STREET]" value="<?=$arResult["VALUES"]['PERSONAL_STREET']?>"/></td>
			</tr>
			</tbody>
		</table>
	</div>
	<div class="col-md-6">
		<table class="table-auth-form">
		<tbody>
			<tr class="head-separate">
				<td colspan="2"><b>Данные для входа</b></td>
			</tr>
			<tr>
				<td><?=GetMessage("REGISTER_FIELD_LOGIN")?>:<span class="starrequired">*</span></td>
				<td><input size="30" type="text" name="REGISTER[LOGIN]" value="<?=$arResult["VALUES"]['LOGIN']?>" required/></td>
			</tr>
			
			<tr>
				<td><?=GetMessage("REGISTER_FIELD_PASSWORD")?>:<span class="starrequired">*</span></td>
				<td><input size="30" type="password" name="REGISTER[PASSWORD]" autocomplete="off" value="<?=$arResult["VALUES"]['PASSWORD']?>" required/></td>
			</tr>
			
			<tr>
				<td><?=GetMessage("REGISTER_FIELD_CONFIRM_PASSWORD")?>:<span class="starrequired">*</span></td>
				<td><input size="30" type="password" name="REGISTER[CONFIRM_PASSWORD]" autocomplete="off" value="<?=$arResult["VALUES"]['CONFIRM_PASSWORD']?>" required/></td>
			</tr>
		<?
		/* CAPTCHA */
		if ($arResult["USE_CAPTCHA"] == "Y")
		{
			?>
				<tr>
					<td colspan="2"><b><?=GetMessage("REGISTER_CAPTCHA_TITLE")?></b></td>
				</tr>
				<tr>
					<td></td>
					<td>
						<input type="hidden" name="captcha_sid" value="<?=$arResult["CAPTCHA_CODE"]?>" />
						<img src="/bitrix/tools/captcha.php?captcha_sid=<?=$arResult["CAPTCHA_CODE"]?>" width="180" height="40" alt="CAPTCHA" />
					</td>
				</tr>
				<tr>
					<td><?=GetMessage("REGISTER_CAPTCHA_PROMT")?>:<span class="starrequired">*</span></td>
					<td><input type="text" name="captcha_word" maxlength="50" value="" autocomplete="off" /></td>
				</tr>
			<?
		}
		/* !CAPTCHA */
		?>
			</tbody>
		</table>
	</div>
	<div class="col-md-12">
		<table class="table-auth-form">
			<tfoot>
				<tr>
					<td colspan="2" style="padding-bottom: 3rem;">
						<span class="field-wrap fields boolean">
							<span class="field-item fields boolean">
								<label><input type="checkbox" name="policy-check" required checked>Согласен на обратботку персональных данных и с условиями соглашения</label>
							</span>
						</span>
					</td>
				</tr>
				<tr>
					<td colspan="2" style="width: 100%; max-width: 100%;"><b>Согласие потребителя на обработку персональных данных</b></td>
				</tr>
				<tr>
					<td colspan="2" style="width: 100%; max-width: 100%;">
					<p>
						Покупатель даёт согласие на обработку своих персональных данных, как с использованием средств автоматизации, так и без использования таких средств, 
						т.е. совершение, в том числе следующих действий: сбор, систематизацию, накопление, хранение, уточнение, использование, блокирование, уничтожение, 
						а также право на передачу такой информации третьим лицам (сервисным организациям, изготовителям, поставщикам) и получение информации и документов 
						от третьих лиц для осуществления проверки обоснованности предъявленных потребителем к продавцу требований в отношении товара (проведение диагностики, 
						проверки качества, экспертизы, направление и получение корреспонденции, заявлений, запросов, ответов, уведомлений и т.д., 
						телефонные переговоры, электронная переписка и т.д.). Используя Карту Оператора в магазинах Оператора и приобретая товар по Карте, 
						субъект персональных данных выражает свое согласие и дает разрешение на обработку своих персональных данных в порядке, предусмотренном настоящим Положением. 
						Если субъект персональных данных не согласен с нормами настоящего Положения, следует воздержаться от использования Карты Оператора и передачи Оператору своих персональных данных.  
						Используя Карту Оператора в сети Интернет на сайте Оператора и нажимая «Я согласен», 
						субъект персональных данных выражает свое согласие и дает разрешение на обработку своих персональных данных в порядке, 
						предусмотренном настоящим Положением. Если субъект персональных данных не согласен с нормами настоящего Положения, 
						следует воздержаться от использования Карты и/или Интернет-сайта Оператора и передачи Оператору своих персональных данных.
					</p>
					</td>
				</tr>
				<tr>
					<td colspan="2"><input type="submit" name="register_submit_button" value="<?=GetMessage("AUTH_REGISTER")?>" /></td>
				</tr>
			</tfoot>
		</table>
	</div>
</div>

<input type="hidden" name="person_type" value="4" />
</form>

<p><?echo $arResult["GROUP_POLICY"]["PASSWORD_REQUIREMENTS"];?></p>

<?endif //$arResult["SHOW_SMS_FIELD"] == true ?>

<p><span class="starrequired">*</span><?=GetMessage("AUTH_REQ")?></p>

<?endif?>
</div>
<script>
	$(function(){
		$(document).on('change', 'input[name="UF_EQUAL_CORP"]', function() {
			if($(this).is(":checked")) {
				$('.delivery_data').hide();
			} else {
				$('.delivery_data').show();
			}
		})
	});

	$(document).ready(function(){
		// $('input[name="UF_CORP_INN"]').inputmask({ mask: "9999999999" });
		// $('input[name="UF_CORP_KPP"]').inputmask({ mask: "999999999" });

		const api_key = '117157ab6b1d2514ef25df3327c2f8783d527089';
		const api_type = 'PARTY';
		const set_urcont = (suggestion) => {
			$('input[name="UF_CORP_INN"]').val(suggestion.data.inn);
			$('input[name="UF_CORP_KPP"]').val(suggestion.data.kpp);
			$('input[name="UF_CORP_NAME"]').val(suggestion.value);
			$('input[name="UF_CORP_REGION"]').val(suggestion.data.address.data.city_district_with_type);
			$('input[name="UF_CORP_CITY"]').val(suggestion.data.address.data.city_with_type);
			$('input[name="UF_CORP_STREET"]').val(suggestion.data.address.data.street_with_type);
			$('input[name="UF_BUILDING"]').val(suggestion.data.address.data.house);
			$('input[name="UF_CORP_ZIP"]').val(suggestion.data.address.data.postal_code);
		}
		
		$('input[name="UF_CORP_INN"]').suggestions({token: api_key, type: api_type, onSelect: function(data) { set_urcont(data); }});
		$('input[name="UF_CORP_KPP"]').suggestions({token: api_key, type: api_type, onSelect: function(data) { set_urcont(data); }});
		$('input[name="UF_CORP_NAME"]').suggestions({token: api_key, type: api_type, onSelect: function(data) { set_urcont(data); }});
		$('input[name="UF_CORP_REGION"]').suggestions({token: api_key, type: api_type, onSelect: function(data) { set_urcont(data); }});
		$('input[name="UF_CORP_CITY"]').suggestions({token: api_key, type: api_type, onSelect: function(data) { set_urcont(data); }});
		$('input[name="UF_CORP_STREET"]').suggestions({token: api_key, type: api_type, onSelect: function(data) { set_urcont(data); }});
		$('input[name="UF_BUILDING"]').suggestions({token: api_key, type: api_type, onSelect: function(data) { set_urcont(data); }});
		$('input[name="UF_CORP_ZIP"]').suggestions({token: api_key, type: api_type, onSelect: function(data) { set_urcont(data); }});

		$('input[type="tel"]').inputmask({ mask: "+7 (999) 999-9999" });
	})
</script>