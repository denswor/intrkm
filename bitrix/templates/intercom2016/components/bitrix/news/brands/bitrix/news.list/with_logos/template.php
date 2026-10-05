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
<div class="manufacturer_picture_block">
	<div class="manufacturer_picture_list">
	    <ul>
	    <? foreach($arResult['ITEMS'] as $arItem):?>
	        <li><a href="<?=$arItem['DETAIL_PAGE_URL']?>" style="background-image:url(<?=$arItem['PREVIEW_PICTURE']['SRC']?>);" title="<?=$arItem['NAME']?>"></a></li>
	    <?endforeach;?>
	    </ul>
		<div class="clearfix"></div>
	</div>
</div>

