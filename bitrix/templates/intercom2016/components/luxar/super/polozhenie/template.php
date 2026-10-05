<? if(!defined("B_PROLOG_INCLUDED") || B_PROLOG_INCLUDED!==true)die();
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
<label><input type="checkbox" checked="checked" onclick="checkPrivancy(this, '<?=$arParams['BTN_ID']?>');" /> Я согласен(на) на обработку персональных данных в соответствии с <a href="/upload/polozhenie.pdf" target="_blank">Положением об обработке персональных данных</a>. *</label>