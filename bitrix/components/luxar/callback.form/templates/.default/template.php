<?
if (!defined("B_PROLOG_INCLUDED") || B_PROLOG_INCLUDED!==true) die();
/** @var array $arParams */
/** @var array $arResult */
/** @global CMain $APPLICATION */
/** @global CUser $USER */
/** @global CDatabase $DB */
/** @var CBitrixComponentTemplate $this */
/** @var string $templateName */
/** @var string $templateFile */
/** @var string $templateFolder */
/** @var string $componentPath */
/** @var CBitrixComponent $component */
$this->setFrameMode(true);
?>
<? if (!empty($arResult["ERRORS"])):?>
<script>
$(document).ready(function(e) {
	ShowMessage("<?=implode("\n", $arResult["ERRORS"])?>", true);
});
</script>
<? endif;
if (strlen($arResult["MESSAGE"]) > 0):
?>
<script>
var YreachGoal = 'CALLBACK';
$(document).ready(function(e) {
	ShowMessage("<?=$arResult["MESSAGE"]?>", false);
});
</script>
<? endif?>
<div class="popup-form form-zvonok" style="display:none;" id="form-zvonok">
	<div class="popup-form-container">
<form name="iblock_add" method="post" onsubmit="return intercom.checkPhones();">
	<?=bitrix_sessid_post()?>
    <input type="hidden" name="callBackAction" value="sendCallBack" />
	<input type="hidden" name="ID" value="<?=$arParams['ID']?>" />
	<? foreach($arResult['HIDDEN_FIELDS'] as $KEY => $arField):?>
	<input type="hidden" name="F_<?=$KEY?>" value="<?=$arResult["VALUES"][$KEY]?>" id="F_<?=$KEY?>" />
	<? endforeach?>
	<h2 class="title"></h2>
	<div class="form-text">
		<? foreach($arResult['FIELDS'] as $KEY => $arField):?>
		<div class="form-line">
			<? if($arField['TYPE'] == 'STRING'):?>
			<input type="text" name="F_<?=$KEY?>" value="<?=$arResult["VALUES"][$KEY]?>"<? if(in_array($KEY, $arParams['REQUIRED_FIELDS'])):?> required<? endif?> placeholder="<?=$arField['NAME']?>" id="F_<?=$KEY?>" />
			<? elseif($arField['TYPE'] == 'TEXT'):?>
			<textarea name="F_<?=$KEY?>" placeholder="<?=$arField['NAME']?>"<? if(in_array($KEY, $arParams['REQUIRED_FIELDS'])):?> required<? endif?> id="F_<?=$KEY?>"><?=$arResult["VALUES"][$KEY]?></textarea>
			<? endif?>
		</div>
		<? endforeach?>
		<div class="form-line" style="padding:0 20px;">
		<?
		$btnID = 'btn_'.rand(0, 99999)
		?>
			<?$APPLICATION->IncludeComponent(
				"luxar:super",
				"polozhenie",
				Array(
					"COMPONENT_TEMPLATE" => "polozhenie",
					"BTN_ID" => $btnID,
				)
			);?>
		</div>
		<div class="button-container">
			<button type="submit" class="btn btn-danger" id="<?=$btnID?>">Отправить</button>
		</div>
	</div>
</form>
	</div>
</div>
