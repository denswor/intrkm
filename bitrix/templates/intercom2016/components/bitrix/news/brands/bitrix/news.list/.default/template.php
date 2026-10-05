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
<div class="manufacturer_block">
	<ul class="options_top">
		<li class="show"><a href="#">Развернуть список</a></li>
		<li class="hide"><a href="#">Свернуть список</a></li>
	</ul>
	<h3>Все производители</h3>
	<div class="clearfix"></div>
	<div class="manufacturer_list">
	    <ul>
	    <? foreach($arResult['ITEMS'] as $arItem):?>
	        <li><a href="<?=$arItem['DETAIL_PAGE_URL']?>"><?=$arItem['NAME']?></a></li>
	    <? endforeach;?>
	    </ul>
		<div class="clearfix"></div>
	</div>
	<ul class="options_bottom">
		<li class="show"><a href="#">Нажмите здесь, чтобы развернуть список</a></li>
		<li class="hide"><a href="#">Нажмите здесь, чтобы свернуть список</a></li>
	</ul>
</div>

