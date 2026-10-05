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

$strSectionEdit = CIBlock::GetArrayByID($arParams["IBLOCK_ID"], "SECTION_EDIT");
$strSectionDelete = CIBlock::GetArrayByID($arParams["IBLOCK_ID"], "SECTION_DELETE");
$arSectionDeleteParams = array("CONFIRM" => GetMessage('CT_BCSL_ELEMENT_DELETE_CONFIRM'));

$this->addExternalCss(SITE_TEMPLATE_PATH.'/components/bitrix/catalog.section.list/sections_list/style.css');
$this->addExternalCss(SITE_TEMPLATE_PATH.'/components/luxar/callback.form/fast_order/style.css');
?>
<div class="catalog-subsection-sections-container">
	<div class="page_container">
		<h1 class="block_title"><?=$arResult['SECTION']["NAME"]?></h1>
		<div class="fast_order_container">
			<?$APPLICATION->IncludeComponent(
				"luxar:callback.form",
				"fast_order",
				Array(
					"COMPONENT_TEMPLATE" => "fast_order",
					"IBLOCK_TYPE" => "info",
					"IBLOCK_ID" => "76",
					"FIELDS" => array("COMMENT", "NAME", "PHONE"),
					"REQUIRED_FIELDS" => array("NAME", "PHONE"),
					"SEND_OK_MESSAGE" => "Мы скоро Вам перезвоним",
					"ID" => "catalog_fast_order"
				),
                $component
			);?>
		</div>
		<div class="subsections">
			<?$APPLICATION->IncludeComponent(
				"bitrix:catalog.section.list",
				"sections_list",
				Array(
                    'FILTER_NAME' => $arParams['FILTER_NAME'],
					"SHOW_PARENT_NAME" => "Y",
					"IBLOCK_TYPE" => $arParams['IBLOCK_TYPE'],
					"IBLOCK_ID" => $arParams['IBLOCK_ID'],
					"SECTION_ID" => $arResult['SECTION']['ID'],
					"SECTION_CODE" => "",
					"SECTION_URL" => $arParams['SECTION_URL'],
					"COUNT_ELEMENTS" => "Y",
					"TOP_DEPTH" => "1",
					"SECTION_FIELDS" => array(),
					"SECTION_USER_FIELDS" => array(),
					"ADD_SECTIONS_CHAIN" => "N",
					"CACHE_TYPE" => $arParams['CACHE_TYPE'],
					"CACHE_TIME" => $arParams['CACHE_TIME'],
					"CACHE_GROUPS" => $arParams['CACHE_GROUPS'],
					"CLEAR_ELEMENT" => 4,
				),
			false
			);?>
		</div>
		<div class="clearfix"></div>
	</div>
</div>