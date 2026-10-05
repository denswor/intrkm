<?require($_SERVER["DOCUMENT_ROOT"]."/bitrix/header.php");
$APPLICATION->AddHeadScript("/bitrix/js/main/ajax.js");
?>
<?

global $USER;
global $USER_FIELD_MANAGER;
?>

<? $APPLICATION->SetTitle('Опт') ?>
	<?$APPLICATION->IncludeComponent("bitrix:catalog", "opt", array(
		"CUSTOM_OPT_IS_ROZN_PRICE" => $USER_FIELD_MANAGER->GetUserFieldValue("USER", "UF_OPT_IS_ROZN_PRICE", $USER->GetID()),
		"HIDE_NOT_AVAILABLE" => "N",
		"IBLOCK_TYPE" => "catalog",
		"IBLOCK_ID" => "33",
		"BASKET_URL" => "/personal/basket.php",
		"ACTION_VARIABLE" => "action",
		"PRODUCT_ID_VARIABLE" => "id",
		"SECTION_ID_VARIABLE" => "SECTION_ID",
		"SEF_MODE" => "Y",
		"SEF_FOLDER" => "/opt/",
		"AJAX_MODE" => "N",
		"AJAX_OPTION_JUMP" => "N",
		"AJAX_OPTION_STYLE" => "Y",
		"AJAX_OPTION_HISTORY" => "N",
		"CACHE_TYPE" => "A",
		"CACHE_TIME" => "36000",
		"CACHE_FILTER" => "Y",
		"CACHE_GROUPS" => "Y",
		"SET_TITLE" => "Y",
		"SET_STATUS_404" => "N",
		"USE_FILTER" => "Y",
		"FILTER_NAME" => "arrFilter",
		"FILTER_FIELD_CODE" => array(
			0 => "SECTION_ID",
			1 => "",
		),
		"FILTER_PROPERTY_CODE" => array(
			0 => "SKLADSKAYA_PROGRAMMA",
			1 => "MANUFACTURER",
			2 => "KATEGORIYA",
		),
		"FILTER_PRICE_CODE" => array(
			0 => "Интернет магазин",
			1 => "Мелкооптовая",
			2 => "Розничная",
			3 => "Розничная опт",
			4 => "Оптовая",
			5 => "Для своих"
		),
		"USE_REVIEW" => "N",
		"USE_COMPARE" => "N",
		"PRICE_CODE" => array(
			0 => "Интернет магазин",
			1 => "Мелкооптовая",
			2 => "Розничная",
			3 => "Розничная опт",
			4 => "Оптовая",
			5 => "Для своих"
		),
		"USE_PRICE_COUNT" => "N",
		"SHOW_PRICE_COUNT" => "1",
		"PRICE_VAT_INCLUDE" => "Y",
		"PRICE_VAT_SHOW_VALUE" => "N",
		"SHOW_TOP_ELEMENTS" => "N",
		"PAGE_ELEMENT_COUNT" => 100,
		"LINE_ELEMENT_COUNT" => "3",
		"ELEMENT_SORT_FIELD" => "name",
		"ELEMENT_SORT_ORDER" => "asc",
		"ELEMENT_SORT_FIELD2" => "sort",
		"ELEMENT_SORT_ORDER2" => "asc",
		"LIST_PROPERTY_CODE" => array(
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
		"LIST_BROWSER_TITLE" => "UF_ALTER_TITLE",
		"DETAIL_PROPERTY_CODE" => array(
			0 => "",
			1 => "",
		),
		"DETAIL_META_KEYWORDS" => "METAKEYWORDS",
		"DETAIL_META_DESCRIPTION" => "METADESCRIPTION",
		"DETAIL_BROWSER_TITLE" => "NAME",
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
		"SEF_URL_TEMPLATES" => array(
			"sections" => "",
			"section" => "/catalog/#SECTION_CODE#/",
			"element" => "/catalog/#SECTION_CODE#/#ELEMENT_CODE#/",
			"compare" => "compare.php?action=#ACTION_CODE#",
		),
		"VARIABLE_ALIASES" => array(
			"compare" => array(
				"ACTION_CODE" => "action",
			),
		)
		),
		false,
		array(
			"ACTIVE_COMPONENT" => "Y",
		)
	);?>

<?require($_SERVER["DOCUMENT_ROOT"]."/bitrix/footer.php");?>	
