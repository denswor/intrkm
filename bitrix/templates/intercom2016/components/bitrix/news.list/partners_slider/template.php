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
$k = $n = 0;
$cnt = sizeof($arResult["ITEMS"]);

foreach($arResult["ITEMS"] as $arItem):
	$this->AddEditAction($arItem['ID'], $arItem['EDIT_LINK'], CIBlock::GetArrayByID($arItem["IBLOCK_ID"], "ELEMENT_EDIT"));
	$this->AddDeleteAction($arItem['ID'], $arItem['DELETE_LINK'], CIBlock::GetArrayByID($arItem["IBLOCK_ID"], "ELEMENT_DELETE"), array("CONFIRM" => GetMessage('CT_BNL_ELEMENT_DELETE_CONFIRM')));
	
	if(!is_array($arItem["PREVIEW_PICTURE"]))
		continue;

	$img = CFile::ResizeImageGet(
		$arItem["PREVIEW_PICTURE"]['ID'],
		array('width' => 77, 'height' => 77),
		BX_RESIZE_IMAGE_PROPORTIONAL
	);
	
	$n++; $k++;
	
	if ($n == 1)
		echo '<div class="partner-slider-item">';
	?>
	<div class="partner-item" id="<?=$this->GetEditAreaId($arItem['ID']);?>">
		<!--a href="<?=$arItem["DETAIL_PAGE_URL"]?>"--><img src="<?=$img['src']?>" alt="<?=$arItem["PREVIEW_PICTURE"]["ALT"]?>" title="<?=$arItem["PREVIEW_PICTURE"]["TITLE"]?>" /></a>
	</div>
<?
if ($n == 16 || $k == $cnt)
{
	echo '<div class="clearfix"></div></div>';
	$n = 0;
}
endforeach;
?>