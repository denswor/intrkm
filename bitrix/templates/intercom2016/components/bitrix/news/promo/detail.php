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
?>


<?$APPLICATION->IncludeComponent(
	"bitrix:main.include",
	"",
	Array(
		"AREA_FILE_SHOW" => "file",
		"AREA_FILE_SUFFIX" => "inc",
		"EDIT_TEMPLATE" => "",
		"AREA_FILE_RECURSIVE" => "Y",
		"PATH" => "/include/".$arParams['IBLOCK_TYPE']."_".$arParams['IBLOCK_ID']."_detail_up.php"
	)
);?>

<?$ElementID = $APPLICATION->IncludeComponent(
	"bitrix:news.detail",
	"",
	Array(
		"DISPLAY_DATE" => $arParams["DISPLAY_DATE"],
		"DISPLAY_NAME" => $arParams["DISPLAY_NAME"],
		"DISPLAY_PICTURE" => $arParams["DISPLAY_PICTURE"],
		"DISPLAY_PREVIEW_TEXT" => $arParams["DISPLAY_PREVIEW_TEXT"],
		"IBLOCK_TYPE" => $arParams["IBLOCK_TYPE"],
		"IBLOCK_ID" => $arParams["IBLOCK_ID"],
		"FIELD_CODE" => $arParams["DETAIL_FIELD_CODE"],
		"PROPERTY_CODE" => $arParams["DETAIL_PROPERTY_CODE"],
		"DETAIL_URL"	=>	$arResult["FOLDER"].$arResult["URL_TEMPLATES"]["detail"],
		"SECTION_URL"	=>	$arResult["FOLDER"].$arResult["URL_TEMPLATES"]["section"],
		"META_KEYWORDS" => $arParams["META_KEYWORDS"],
		"META_DESCRIPTION" => $arParams["META_DESCRIPTION"],
		"BROWSER_TITLE" => $arParams["BROWSER_TITLE"],
		"DISPLAY_PANEL" => $arParams["DISPLAY_PANEL"],
		"SET_TITLE" => $arParams["SET_TITLE"],
		"SET_STATUS_404" => $arParams["SET_STATUS_404"],
		"INCLUDE_IBLOCK_INTO_CHAIN" => $arParams["INCLUDE_IBLOCK_INTO_CHAIN"],
		"ADD_SECTIONS_CHAIN" => $arParams["ADD_SECTIONS_CHAIN"],
		"ACTIVE_DATE_FORMAT" => $arParams["DETAIL_ACTIVE_DATE_FORMAT"],
		"CACHE_TYPE" => $arParams["CACHE_TYPE"],
		"CACHE_TIME" => $arParams["CACHE_TIME"],
		"CACHE_GROUPS" => $arParams["CACHE_GROUPS"],
		"USE_PERMISSIONS" => $arParams["USE_PERMISSIONS"],
		"GROUP_PERMISSIONS" => $arParams["GROUP_PERMISSIONS"],
		"DISPLAY_TOP_PAGER" => $arParams["DETAIL_DISPLAY_TOP_PAGER"],
		"DISPLAY_BOTTOM_PAGER" => $arParams["DETAIL_DISPLAY_BOTTOM_PAGER"],
		"PAGER_TITLE" => $arParams["DETAIL_PAGER_TITLE"],
		"PAGER_SHOW_ALWAYS" => "N",
		"PAGER_TEMPLATE" => $arParams["DETAIL_PAGER_TEMPLATE"],
		"PAGER_SHOW_ALL" => $arParams["DETAIL_PAGER_SHOW_ALL"],
		"CHECK_DATES" => $arParams["CHECK_DATES"],
		"ELEMENT_ID" => $arResult["VARIABLES"]["ELEMENT_ID"],
		"ELEMENT_CODE" => $arResult["VARIABLES"]["ELEMENT_CODE"],
		"IBLOCK_URL" => $arResult["FOLDER"].$arResult["URL_TEMPLATES"]["news"],
		"USE_SHARE" 			=> $arParams["USE_SHARE"],
		"SHARE_HIDE" 			=> $arParams["SHARE_HIDE"],
		"SHARE_TEMPLATE" 		=> $arParams["SHARE_TEMPLATE"],
		"SHARE_HANDLERS" 		=> $arParams["SHARE_HANDLERS"],
		"SHARE_SHORTEN_URL_LOGIN"	=> $arParams["SHARE_SHORTEN_URL_LOGIN"],
		"SHARE_SHORTEN_URL_KEY" => $arParams["SHARE_SHORTEN_URL_KEY"],
		"ADD_ELEMENT_CHAIN" => (isset($arParams["ADD_ELEMENT_CHAIN"]) ? $arParams["ADD_ELEMENT_CHAIN"] : '')
	),
	$component
);?>

<?
$arFilterData = false;

$cache = new CPHPCache();
$cache_time = 3600000;
$cache_id = 'actions_detail_'.$ElementID;
$cache_path = '/';
if ($cache_time > 0 && $cache->InitCache($cache_time, $cache_id, $cache_path))
{
    $arFilterData = $cache->GetVars();
}
if (!is_array($arFilterData))
{
	CModule::IncludeModule("iblock");
	
	$arFilterData = array(
        'filter' => [],
        'counts' => [],
    );
	
	$orArray = array();
	/*$res = CIBlockElement::GetProperty(
		$arParams['IBLOCK_ID'],
		$ElementID,
		array(),
		array(
			'CODE' => 'SECTIONS',
			'EMPTY' => 'N',
		)
	);
	while ($row = $res->Fetch())
		$orArray['SECTION_ID'][] = $row['VALUE'];
	
	$res = CIBlockElement::GetProperty(
		$arParams['IBLOCK_ID'],
		$ElementID,
		array(),
		array(
			'CODE' => 'ELEMENTS',
			'EMPTY' => 'N',
		)
	);
	while ($row = $res->Fetch())
		$orArray['ID'] = $row['VALUE'];*/
	
	$row = CIBlockElement::GetProperty(
		$arParams['IBLOCK_ID'],
		$ElementID,
		array(),
		array(
			'CODE' => 'ELEMENT_CODE',
			'EMPTY' => 'N',
		)
	)->GetNext();
	if (!empty($row))
	{
		$ex = explode(',', $row['VALUE']);
		foreach ($ex as $k => &$e)
		{
			$e = trim($e);
			if (empty($e))
				unset($ex[$k]);
		}
		
		if (sizeof($ex) > 0)
			$orArray['PROPERTY_ID'] = $ex;
	}
	
	if (sizeof($orArray) > 1)
	{
		$arFilter = array('LOGIC' => 'OR');
		foreach ($orArray as $k =>$v)
			$arFilter[0][] = array($k => $v);
	}
	elseif (sizeof($orArray) == 1)
		$arFilter = $orArray;

    $arIds = [];
    $arFilter = (array) $arFilter;
    $resIds = CIBlockElement::GetList(
        [],
        ['IBLOCK_ID' => 33, 'ACTIVE' => 'Y'] + $arFilter,
        false, false,
        ['ID', 'IBLOCK_SECTION_ID']
    );
    while ($row = $resIds->Fetch()) {
        $arIds[] = $row['ID'];

        if (isset($arFilterData['counts'][$row['IBLOCK_SECTION_ID']])) {
            $arFilterData['counts'][$row['IBLOCK_SECTION_ID']]++;
        }
        else {
            $arFilterData['counts'][$row['IBLOCK_SECTION_ID']] = 1;
        }
    }

    if (count($arIds) > 0)
        $arFilter = ['=ID' => $arIds];
    else {
        $arFilter = [];
    }

    $arFilterData['filter'] = $arFilter;

	if ($cache_time > 0)
	{
		$cache->StartDataCache($cache_time, $cache_id, $cache_path);
		$cache->EndDataCache($arFilterData);
	}
}

/*if ($USER->IsAdmin()) {
    var_dump($arFilterData);
}*/

if (sizeof($arFilterData['filter']) > 0):

    $GLOBALS['arFilterItems'] = $arFilterData['filter'];
?>

	<?$GLOBALS['arrFilterRelated'] = array('SECTION_ID' => $arResult['SECTIONS_RELATED']);?>
	<?
    /*$cacheTime = 36000000; // 1 час
    $cacheId = 'actions_detail_2_'.$ElementID;
    $cacheDir = '/';

    $cache = Bitrix\Main\Data\Cache::createInstance();
    $sectionIds = [];


    if ($cache->initCache($cacheTime, $cacheId, $cacheDir)) {
        $vars = $cache->getVars();
        $sectionIds = $vars['sectionIds'];
    } elseif ($cache->startDataCache()) {
        $sectionIds = array();

        $res = CIBlockElement::GetList(
            Array(),
            $arFilter,
            ['IBLOCK_SECTION_ID'],
            false,
            ['IBLOCK_SECTION_ID']
        );
        while($ar_fields = $res->GetNext()) {
            $sectionIds[$ar_fields['IBLOCK_SECTION_ID']] = $ar_fields;
        }

        $cache->endDataCache(['sectionIds' => $sectionIds]);
    }*/

    $GLOBALS['sectionsFilter']['ID'] = array_keys($arFilterData['counts']);

    $parent = false;
    if (isset($_GET['section']) && intval($_GET['section'])) {
        $parent = (int)$_GET['section'];
    }

		if (!$parent) {
            if ($ElementID == 458354) {
                $APPLICATION->IncludeComponent(
                    "bitrix:catalog.section",
                    "block",
                    Array(
                        'SECTION_ID' => $parent,

                        "ACTION_VARIABLE" => "action",
                        "ADD_PICT_PROP" => "MORE_PHOTO",
                        "ADD_PROPERTIES_TO_BASKET" => "Y",
                        "ADD_TO_BASKET_ACTION" => "ADD",
                        "BASKET_URL" => "/order/",
                        "CACHE_FILTER" => "Y",
                        "CACHE_GROUPS" => "N",
                        "CACHE_TIME" => "36000000",
                        "CACHE_TYPE" => "A",
                        "COMPARE_NAME" => "CATALOG_COMPARE_LIST",
                        "COMPATIBLE_MODE" => "Y",
                        "CONVERT_CURRENCY" => "N",
                        "CUSTOM_FILTER" => "{\"CLASS_ID\":\"CondGroup\",\"DATA\":{\"All\":\"AND\",\"True\":\"True\"},\"CHILDREN\":[]}",
                        "DETAIL_URL" => "",
                        "DISPLAY_COMPARE" => "N",
                        "ELEMENT_COUNT" => "20",
                        "ELEMENT_SORT_FIELD" => "sort",
                        "ELEMENT_SORT_FIELD2" => "id",
                        "ELEMENT_SORT_ORDER" => "asc",
                        "ELEMENT_SORT_ORDER2" => "desc",
                        "ENLARGE_PRODUCT" => "STRICT",
                        "FILTER_NAME" => "arFilterItems",
                        "HIDE_NOT_AVAILABLE" => "N",
                        "HIDE_NOT_AVAILABLE_OFFERS" => "N",
                        "IBLOCK_ID" => "33",
                        "IBLOCK_TYPE" => "catalog",
                        "LABEL_PROP" => "",
                        "LINE_ELEMENT_COUNT" => "3",
                        "MESS_BTN_ADD_TO_BASKET" => "В корзину",
                        "MESS_BTN_BUY" => "Купить",
                        "MESS_BTN_COMPARE" => "Сравнить",
                        "MESS_BTN_DETAIL" => "Подробнее",
                        "MESS_NOT_AVAILABLE" => "Нет в наличии",
                        "OFFERS_LIMIT" => "5",
                        "PARTIAL_PRODUCT_PROPERTIES" => "N",
                        "PRICE_CODE" => array(
                            0 => "Интернет магазин",
                        ),
                        "PRICE_VAT_INCLUDE" => "Y",
                        "PRODUCT_BLOCKS_ORDER" => "price,props,sku,quantityLimit,quantity,buttons",
                        "PRODUCT_ID_VARIABLE" => "id",
                        "PRODUCT_PROPS_VARIABLE" => "prop",
                        "PRODUCT_QUANTITY_VARIABLE" => "quantity",
                        "PRODUCT_ROW_VARIANTS" => "[{'VARIANT':'2','BIG_DATA':false},{'VARIANT':'2','BIG_DATA':false},{'VARIANT':'2','BIG_DATA':false}]",
                        "PRODUCT_SUBSCRIPTION" => "N",
                        "PROPERTY_CODE_MOBILE" => "",
                        "ROTATE_TIMER" => "30",
                        "SECTION_URL" => "",
                        "SEF_MODE" => "N",
                        "SHOW_CLOSE_POPUP" => "Y",
                        "SHOW_DISCOUNT_PERCENT" => "N",
                        "SHOW_MAX_QUANTITY" => "N",
                        "SHOW_OLD_PRICE" => "Y",
                        "SHOW_PAGINATION" => "N",
                        "SHOW_PRICE_COUNT" => "1",
                        "SHOW_SLIDER" => "Y",
                        "SLIDER_INTERVAL" => "3000",
                        "SLIDER_PROGRESS" => "N",
                        "TEMPLATE_THEME" => "blue",
                        "USE_ENHANCED_ECOMMERCE" => "N",
                        "USE_PRICE_COUNT" => "N",
                        "USE_PRODUCT_QUANTITY" => "N",
                        "VIEW_MODE" => "SECTION",
                        "TITLE" => 'Сопутствующие товары',
                        'ID_JS' => 'soput',
                        'PRODUCT_DISPLAY_MODE' => 'Y',
                    ), $component
                );
            }
		    else {
                $APPLICATION->IncludeComponent(
                    "bitrix:catalog.section.list",
                    "sections_list",
                    Array(
                        'COUNTS' => $arFilterData['counts'],

                        "SHOW_PARENT_NAME" => "N",
                        "IBLOCK_TYPE" => '',
                        "IBLOCK_ID" => 33,
                        "SECTION_ID" => '',
                        "SECTION_CODE" => "",
                        "SECTION_URL" => $APPLICATION->GetCurDir().'?section=#SECTION_ID#',
                        "COUNT_ELEMENTS" => "Y",
                        "TOP_DEPTH" => "10",
                        "SECTION_FIELDS" => array(),
                        "SECTION_USER_FIELDS" => array(),
                        "ADD_SECTIONS_CHAIN" => "N",
                        "CACHE_TYPE" => 'A',
                        "CACHE_TIME" => 36000000,
                        "CACHE_GROUPS" => 'N',
                        "CACHE_FILTER" => 'Y',
                        "USE_FILTER" => "Y",

                        "FILTER_NAME" => 'sectionsFilter',
                    ),
                    $component
                );
            }
		}
		else {
			// $parent
			?>
			<a style="margin: 20px 0" href="#" class="btn btn-black" onclick="history.back();return false;">вернуться</a>
			<?php
			$APPLICATION->IncludeComponent(
				"bitrix:catalog.section",
				"block",
				Array(
					'SECTION_ID' => $parent,

					"ACTION_VARIABLE" => "action",
					"ADD_PICT_PROP" => "MORE_PHOTO",
					"ADD_PROPERTIES_TO_BASKET" => "Y",
					"ADD_TO_BASKET_ACTION" => "ADD",
					"BASKET_URL" => "/order/",
					"CACHE_FILTER" => "Y",
					"CACHE_GROUPS" => "N",
					"CACHE_TIME" => "36000000",
					"CACHE_TYPE" => "A",
					"COMPARE_NAME" => "CATALOG_COMPARE_LIST",
					"COMPATIBLE_MODE" => "Y",
					"CONVERT_CURRENCY" => "N",
					"CUSTOM_FILTER" => "{\"CLASS_ID\":\"CondGroup\",\"DATA\":{\"All\":\"AND\",\"True\":\"True\"},\"CHILDREN\":[]}",
					"DETAIL_URL" => "",
					"DISPLAY_COMPARE" => "N",
					"ELEMENT_COUNT" => "20",
					"ELEMENT_SORT_FIELD" => "sort",
					"ELEMENT_SORT_FIELD2" => "id",
					"ELEMENT_SORT_ORDER" => "asc",
					"ELEMENT_SORT_ORDER2" => "desc",
					"ENLARGE_PRODUCT" => "STRICT",
					"FILTER_NAME" => "arFilterItems",
					"HIDE_NOT_AVAILABLE" => "N",
					"HIDE_NOT_AVAILABLE_OFFERS" => "N",
					"IBLOCK_ID" => "33",
					"IBLOCK_TYPE" => "catalog",
					"LABEL_PROP" => "",
					"LINE_ELEMENT_COUNT" => "3",
					"MESS_BTN_ADD_TO_BASKET" => "В корзину",
					"MESS_BTN_BUY" => "Купить",
					"MESS_BTN_COMPARE" => "Сравнить",
					"MESS_BTN_DETAIL" => "Подробнее",
					"MESS_NOT_AVAILABLE" => "Нет в наличии",
					"OFFERS_LIMIT" => "5",
					"PARTIAL_PRODUCT_PROPERTIES" => "N",
					"PRICE_CODE" => array(
						0 => "Интернет магазин",
					),
					"PRICE_VAT_INCLUDE" => "Y",
					"PRODUCT_BLOCKS_ORDER" => "price,props,sku,quantityLimit,quantity,buttons",
					"PRODUCT_ID_VARIABLE" => "id",
					"PRODUCT_PROPS_VARIABLE" => "prop",
					"PRODUCT_QUANTITY_VARIABLE" => "quantity",
					"PRODUCT_ROW_VARIANTS" => "[{'VARIANT':'2','BIG_DATA':false},{'VARIANT':'2','BIG_DATA':false},{'VARIANT':'2','BIG_DATA':false}]",
					"PRODUCT_SUBSCRIPTION" => "N",
					"PROPERTY_CODE_MOBILE" => "",
					"ROTATE_TIMER" => "30",
					"SECTION_URL" => "",
					"SEF_MODE" => "N",
					"SHOW_CLOSE_POPUP" => "Y",
					"SHOW_DISCOUNT_PERCENT" => "N",
					"SHOW_MAX_QUANTITY" => "N",
					"SHOW_OLD_PRICE" => "Y",
					"SHOW_PAGINATION" => "N",
					"SHOW_PRICE_COUNT" => "1",
					"SHOW_SLIDER" => "Y",
					"SLIDER_INTERVAL" => "3000",
					"SLIDER_PROGRESS" => "N",
					"TEMPLATE_THEME" => "blue",
					"USE_ENHANCED_ECOMMERCE" => "N",
					"USE_PRICE_COUNT" => "N",
					"USE_PRODUCT_QUANTITY" => "N",
					"VIEW_MODE" => "SECTION",
					"TITLE" => 'Сопутствующие товары',
					'ID_JS' => 'soput',
					'PRODUCT_DISPLAY_MODE' => 'Y',
				), $component
			);
		}

	?>


<? endif?>