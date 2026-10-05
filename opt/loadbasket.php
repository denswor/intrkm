<?php

require_once($_SERVER["DOCUMENT_ROOT"]."/bitrix/modules/main/include/prolog_before.php");

CModule::IncludeModule("sale");

$dbBasketItems = array();
$arFilterIDS = array();	
$arFilterIDS[] = 0;
$dbBasketItems = CSaleBasket::GetList(
     array(
"NAME" => "ASC",
"ID" => "ASC"
),
array(
"FUSER_ID" => CSaleBasket::GetBasketUserID(),
"LID" => SITE_ID,
"ORDER_ID" => "NULL"
),
false,
false,
array("ID", "PRODUCT_ID")
);
while ($arItems = $dbBasketItems->Fetch())
{
	$arFilterIDS[] = $arItems["PRODUCT_ID"];
}

if (true || !empty($arFilterIDS)):
	$arrFilter["ID"] = $arFilterIDS;
$APPLICATION->IncludeComponent(
	"bitrix:catalog.section",
	"basket",
	Array(
		"IBLOCK_TYPE" => "catalog",
		"IBLOCK_ID" => "33",
		"AJAX_MODE" => "Y",
		"CACHE_TYPE" => "N",
		"CACHE_TIME" => "36000",
		"CACHE_FILTER" => "Y",
		"CACHE_GROUPS" => "Y",
		"ELEMENT_SORT_FIELD" => "name",
		"ELEMENT_SORT_ORDER" => "asc",
		"ELEMENT_SORT_FIELD2" => "sort",
		"ELEMENT_SORT_ORDER2" => "asc",
		"FILTER_NAME" => "arrFilter",
		"PROPERTY_CODE" => array(
				0 => "ID",
				1 => "PICTURE",
				2 => "COUNTRY",
				3 => "UPDATE_DATE",
				4 => "",
				5 => "CML2_ARTICLE",
				6 => "CML2_BASE_UNIT",
				7 => "MODEL",
				8 => "CML2_TRAITS",
				9 => "PRICE_ORDER_ASC",
				10 => "PRICE_ORDER_DESC",
				11 => "CML2_TAXES",
				12 => "CML2_ATTRIBUTES",
				13 => "CML2_BAR_CODE",
				14 => "MANUFACTURER",
				15 => "ZAVODSKOY_NOMER",
			),
		"INCLUDE_SUBSECTIONS" => "Y",
		"LIST_META_KEYWORDS" => "UF_KEYWORDS",
		"LIST_META_DESCRIPTION" => "UF_DESCRIPTION",
		"BROWSER_TITLE" => "UF_ALTER_TITLE",
		"DETAIL_PROPERTY_CODE" => array(
			0 => "",
			1 => "",
		),
		"LINK_IBLOCK_TYPE" => "",
		"LINK_IBLOCK_ID" => "",
		"LINK_PROPERTY_SID" => "",
		"LINK_ELEMENTS_URL" => "link.php?PARENT_ELEMENT_ID=#ELEMENT_ID#",
		"USE_ALSO_BUY" => "N",
		"DISPLAY_TOP_PAGER" => "Y",
		"DISPLAY_BOTTOM_PAGER" => "Y",
		"PAGER_TITLE" => "Товары",
		"PAGER_SHOW_ALWAYS" => "N",
		"PAGER_TEMPLATE" => "",
		"PAGER_DESC_NUMBERING" => "N",
		"PAGER_DESC_NUMBERING_CACHE_TIME" => "36000",
		"PAGER_SHOW_ALL" => "N",
		"AJAX_OPTION_ADDITIONAL" => "",
		"SHOW_ALL_WO_SECTION" => "Y",

		"SECTION_ID" => $arResult["VARIABLES"]["SECTION_ID"],
		//"SECTION_ID" => 2139,
		"SECTION_CODE" => $arResult["VARIABLES"]["SECTION_CODE"],
		//"SECTION_CODE" => "",
		"SECTION_URL" => $arResult["FOLDER"].$arResult["URL_TEMPLATES"]["section"],
		"DETAIL_URL" => $arResult["FOLDER"].$arResult["URL_TEMPLATES"]["element"],
		"PRICE_CODE" => array(
			0 => "Интернет магазин",
			1 => "Мелкооптовая",
			2 => "Розничная",
			3 => "Розничная опт",
			4 => "Оптовая",
			5 => "Для своих"
		),
	),
	false
);
endif;
?>