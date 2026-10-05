<?if(!defined("B_PROLOG_INCLUDED") || B_PROLOG_INCLUDED!==true)die();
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
<div class="sale-short-list">
	<?
	$n = 0;
	foreach($arResult["ITEMS"] as $arItem):
		if (!empty($arItem["PREVIEW_PICTURE"]['ID']))
		{
			$img = CFile::ResizeImageGet(
				$arItem["PREVIEW_PICTURE"]['ID'],
				array('width' => 205, 'height' => 196),
				BX_RESIZE_IMAGE_EXACT
			);
		}
		else
		{
			$img['src'] = $templateFolder.'/images/';
		}
		$n++;
	?>
	<div class="sale-short-item">
		<a href="<?=$arItem['DETAIL_PAGE_URL']?>" class="image" style="background-image:url(<?=$img['src']?>);" title="<?=$arItem['NAME']?>"></a>
		<?php /*?><a href="<?=$arItem['DETAIL_PAGE_URL']?>" class="readmore">подробнее...</a><?php */?>
	</div>
	<? endforeach;?>
	<div class="clearfix"></div>
</div>
