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
	ShowMessage1("<?=implode("\n", $arResult["ERRORS"])?>", true);
});
</script>
<? endif;
if (strlen($arResult["MESSAGE"]) > 0):
?>
<script>
$(document).ready(function(e) {
	ShowMessage1("<?=$arResult["MESSAGE"]?>", false);
});
</script>
<? endif?>
<div class="popup-form form-zvonok" style="display:none;" id="form-FastOrder">
	<div class="popup-form-container">
<form name="iblock_add" method="post" onsubmit="return intercom.checkPhones();">
	<?=bitrix_sessid_post()?>
    <input type="hidden" name="callBackAction" value="sendCallBack" />
	<input type="hidden" name="ID" value="<?=$arParams['ID']?>" />
	<? foreach($arResult['HIDDEN_FIELDS'] as $KEY => $arField):?>
	<input type="hidden" name="F_<?=$KEY?>" value="<?=$arResult["VALUES"][$KEY]?>" id="FO_<?=$KEY?>" />
	<? endforeach?>
	<h2 class="title"></h2>
	<div class="form-text">
		<? foreach($arResult['FIELDS'] as $KEY => $arField):?>
		<div class="form-line">
			<? if($arField['TYPE'] == 'STRING'):?>
			<input type="text" name="F_<?=$KEY?>" value="<?=$arResult["VALUES"][$KEY]?>"<? if(in_array($KEY, $arParams['REQUIRED_FIELDS'])):?> required<? endif?> placeholder="<?=$arField['NAME']?>" id="FO_<?=$KEY?>" />
			<? elseif($arField['TYPE'] == 'TEXT'):?>
			<textarea name="F_<?=$KEY?>" placeholder="Что Вы ищете?"<? if(in_array($KEY, $arParams['REQUIRED_FIELDS'])):?> required<? endif?> id="FO_<?=$KEY?>"><?=$arResult["VALUES"][$KEY]?></textarea>
			<? endif?>
		</div>
		<? endforeach?>
		<?php /*?><div class="form-line" style="padding:0 20px;">
		<?
		$btnID = 'btn_'.rand(0, 99999)
		?>
			<label><input type="checkbox" checked="checked" onclick="checkPrivancy(this, '<?=$btnID?>');" /> Я согласен(на) на обработку персональных данных в соответствии с <a href="/upload/Polozhenie_ob_obrabotke_personalnyh_dannyh.pdf" target="_blank">Положением об обработке персональных данных</a>. *</label>
		</div><?php */?>
		<div class="button-container">
			<button type="submit" class="btn btn-danger" id="<?=$btnID?>">Отправить</button>
		</div>
	</div>
</form>
	</div>
</div>
