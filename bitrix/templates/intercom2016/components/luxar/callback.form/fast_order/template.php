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
<div class="fast-order">
	<form name="iblock_add" method="post" id="fast-order-form">
    <input type="hidden" name="callBackAction" value="sendCallBack" />
	<input type="hidden" name="ID" value="<?=$arParams['ID']?>" />
	<? foreach($arResult['HIDDEN_FIELDS'] as $KEY => $arField):?>
	<input type="hidden" name="F_<?=$KEY?>" value="<?=$arResult["VALUES"][$KEY]?>" id="O_<?=$KEY?>" />
	<? endforeach?>
	<div class="title">Заявка на товар</div>
	<div class="form-text">
		<? foreach($arResult['FIELDS'] as $KEY => $arField):?>
		<div class="form-line">
			<? if($arField['TYPE'] == 'STRING'):?>
			<input type="text" name="F_<?=$KEY?>" value="<?=$arResult["VALUES"][$KEY]?>"<? if(in_array($KEY, $arParams['REQUIRED_FIELDS'])):?> required<? endif?> placeholder="<?=$arField['NAME']?>" id="O_<?=$KEY?>" />
			<? elseif($arField['TYPE'] == 'TEXT'):?>
			<textarea name="F_<?=$KEY?>" placeholder="Я ищу..."<? if(in_array($KEY, $arParams['REQUIRED_FIELDS'])):?> required<? endif?> id="O_<?=$KEY?>"><?=$arResult["VALUES"][$KEY]?></textarea>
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
			<button type="submit" class="btn btn-black" id="<?=$btnID?>">Заказать подбор</button>
		</div>
	</div>
</form>
</div>
