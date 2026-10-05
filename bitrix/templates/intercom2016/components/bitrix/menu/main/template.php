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
$this->setFrameMode(true);?>
<? if (!empty($arResult)):?>
<ul class="main-menu">
<?
$n = 0;
foreach($arResult as $arItem):
	if($arParams["MAX_LEVEL"] == 1 && $arItem["DEPTH_LEVEL"] > 1) 
		continue;
	$n++;
?>
	<li class="main-menu-item">
		<div class="button"><a href="<?=$arItem["LINK"]?>"<? if($arItem["SELECTED"]):?> class="selected"<? endif?>><?=$n==1?'<span></span>':''?><?=$arItem["TEXT"]?></a></div>
		<?
		if (strpos($arItem["LINK"], 'catalog/') !== false):
		
		$parent_id = false;
		$parent_code = false;
		$link = trim($arItem["LINK"], '/');
		if ($arItem["LINK"] == 'catalog')
			$parent_id = 0;
		else
		{
			$link = str_replace('catalog/', '', $arItem["LINK"]);
			$link = trim($link, '/');
			$ex = explode('/', $link);
			$parent_code = $ex[sizeof($ex) - 1];
		}
		?>
		<?$APPLICATION->IncludeComponent(
			"bitrix:catalog.section.list",
			"top_menu",
			Array(
				"VIEW_MODE" => "LINE",
				"SHOW_PARENT_NAME" => "Y",
				"IBLOCK_TYPE" => "catalog",
				"IBLOCK_ID" => "33",
				"SECTION_ID" => $parent_id,
				"SECTION_CODE" => $parent_code,
				"SECTION_URL" => "/catalog/#SECTION_CODE_PATH#/",
				"COUNT_ELEMENTS" => "N",
				"TOP_DEPTH" => "2",
				"SECTION_FIELDS" => array(),
				"SECTION_USER_FIELDS" => array(),
				"ADD_SECTIONS_CHAIN" => "N",
				"CACHE_TYPE" => "A",
				"CACHE_TIME" => "36000000",
				"CACHE_GROUPS" => "N"
			)
		);?>
		<? endif?>
	</li>
<? endforeach?>
</ul>
<div class="clearfix"></div>
<? endif?>