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
require_once (__DIR__ . '/functions.php');
if($arResult["SHOW_SMS_FIELD"] == true)
{
	CJSCore::Init('phone_auth');
}
?>
<div class="bx-auth" style="padding: 0 1rem;">
<h1>Регистрация</h1>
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
		<td><?=GetMessage("REGISTER_FIELD_PERSONAL_PHONE")?>:<span class="starrequired">*</span></td>
		<td><input size="30" type="tel" name="REGISTER[PERSONAL_PHONE]" value="<?=$arResult["VALUES"]['PERSONAL_PHONE']?>" required/></td>
	</tr>
	
	<tr>
		<td><?=GetMessage("REGISTER_FIELD_EMAIL")?>:<span class="starrequired">*</span></td>
		<td><input size="30" type="email" name="REGISTER[EMAIL]" value="<?=$arResult["VALUES"]['EMAIL']?>" required/></td>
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
			<td colspan="2"><input type="submit" name="register_submit_button" value="<?=GetMessage("AUTH_REGISTER")?>" /></td>
		</tr>
	</tfoot>
</table>
<input type="hidden" name="person_type" value="3" />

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
</script>