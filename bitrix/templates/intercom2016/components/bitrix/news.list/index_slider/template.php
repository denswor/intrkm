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
<div class="index-slider-list page_container">
	<div class="index-slider-big">
	<? foreach($arResult["ITEMS"] as $arItem):?>
		<div class="index-slider-item">
			<a href="<?=$arItem["DISPLAY_PROPERTIES"]['LINK']['VALUE']?>" target="_blank">
				<img src="<?=$arItem["DISPLAY_PROPERTIES"]['FILE_1']['FILE_VALUE']["SRC"]?>" class="file_1" alt="" />
				<img src="<?=$arItem["DISPLAY_PROPERTIES"]['FILE_2']['FILE_VALUE']["SRC"]?>" class="file_2" alt="" />
				<img src="<?=$arItem["DISPLAY_PROPERTIES"]['FILE_3']['FILE_VALUE']["SRC"]?>" class="file_3" alt="" />
			</a>
		</div>
	<? endforeach;?>
	</div>
</div>
