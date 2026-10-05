<?if (!defined("B_PROLOG_INCLUDED") || B_PROLOG_INCLUDED!==true)die();?>
<? if (!empty($arResult)):?>
<ul class="header-top-menu">
<?
foreach($arResult as $arItem):
	if($arParams["MAX_LEVEL"] == 1 && $arItem["DEPTH_LEVEL"] > 1) 
		continue;
?>
	<li><a href="<?=$arItem["LINK"]?>"<? if($arItem["SELECTED"]):?> class="selected"<? endif?><? if($arItem["LINK"] == 'http://i.interkom-l.ru/'):?> target="_blank"<? endif?>><?=$arItem["TEXT"]?></a></li>
<? endforeach?>
</ul>
<div class="clearfix"></div>
<? endif?>