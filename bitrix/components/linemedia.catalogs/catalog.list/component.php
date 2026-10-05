<?php

if (!defined("B_PROLOG_INCLUDED") || B_PROLOG_INCLUDED !== true)
    die();

if (!CModule::IncludeModule('linemedia.catalogs')) {
    ShowError('LM_CATALOGS_MODULE_NOT_INSTALLED');
    return;
}


if (!$arParams['CACHE_TIME']) {
    $arParams['CACHE_TIME'] = 36000000;
}

$arParams['SHOW_PROPS'] = (array) $arParams['SHOW_PROPS'];

$arParams['COUNT'] = (int) $arParams['COUNT'];


$arResult['CATALOG'] = $arParams['CATALOG'] = trim($arParams['CATALOG']);
$SECTION_ID = (int) $arParams['SECTION_ID'];


if (!empty($arParams['CATALOG'])) {
    try {
        $catalog = new \Linemedia\Catalogs\Catalog($arParams['CATALOG']);
    } catch (\Exception $e) {
        ShowError($e->getMessage());
        return;
    }
} else {
    ShowError(GetMessage('LM_CATALOGS_CATALOG_NOT_FOUND'));
    return;
}


if (!$catalog->isExists()) {
	ShowError(GetMessage('LM_CATALOGS_CATALOG_NOT_EXISTS'));
	return;
}

if (!$catalog->isEnabled()) {
	ShowError(GetMessage('LM_CATALOGS_CATALOG_NOT_ENABLE'));
	return;
}


/*
 * ???????? ??????????
 */
$arFilter = array();
$filter = (array) $GLOBALS[$arParams['FILTER_NAME']];
$arFilter += $filter;

if ($SECTION_ID) {
    $arFilter['section_id'] = array_keys($catalog->getRecursiveChildrenSections($SECTION_ID));
    $arFilter['section_id'] [] = $SECTION_ID;
}

// ????????????.
$filters = $catalog->getAvailableFilters();

// ??????? ??????.
if (!isset($filters['title'])) {
	$filters['title'] = array('type' => 'text', 'title' => GetMessage('LM_CATALOGS_FILTER_TITLE'));
}
if (!isset($filters['article'])) {
	$filters['article'] = array('type' => 'text', 'title' => GetMessage('LM_CATALOGS_FILTER_ARTICLE'));
}
if (!isset($filters['brand_title'])) {
	$filters['brand_title'] = array('type' => 'multiselect', 'title' => GetMessage('LM_CATALOGS_FILTER_BRAND'));
}

foreach ($arFilter as $code => $value) {
    // ???????? ??? ????????.
    if (is_array($value)) {
        if (array_key_exists('min', $value)) {
            $arFilter['>=' . $code] = $value['min'];
        }
        if (array_key_exists('max', $value)) {
            $arFilter['<=' . $code] = $value['max'];
        }

        if (array_key_exists('min', $value) || array_key_exists('max', $value)) {
            unset($arFilter[$code]);
        }
    }
    if ($filters[$code]['type'] == 'text') {
    	$arFilter['%'.$code] = $value;
    	unset($arFilter[$code]);
    }
}

$arNavParams = array(
    "nPageSize" => 1,
    "bShowAll" => false
);
$arNavigation = CDBResult::GetNavParams($arNavParams);
if ($arNavigation['PAGEN'] == 0 && $arParams['PAGER_DESC_NUMBERING_CACHE_TIME'] > 0) {
    $arParams['CACHE_TIME'] = $arParams['PAGER_DESC_NUMBERING_CACHE_TIME'];
}

define('LM_AUTO_IGNORE_REMOTE_SUPPLIERS', 1);

/*
 * ??????????? ??????.
 */
if ($this->StartResultCache($arParams['CACHE_TIME'], array($arFilter, $arParams, $arNavigation))) {
	
    $arResult['SECTION'] = $catalog->getSectionById($SECTION_ID)->fetch();
	
    $pager = new \Linemedia\Catalogs\CatalogPager($catalog);
    $pager->setLimit($arParams['COUNT']);
    
    define('LM_AUTO_FORCE_SKIP_API_ANALOGS', 1);
    
    /*
     * ????? ?? ?????????.
     */
    $result = $catalog->getList(array(
        'filter' => (array) $arFilter,
        'order'  => (array) $arOrder,
        'offset' => $pager->getOffset(),
        'limit'  => $pager->getLimit(),
        'group'  => 'id',
    ));
    
    // Not paged result.
    $pager->setTotal($catalog->getElementsQuantity($arFilter));
    
    $available_fields = $catalog->getAvailableFields();
	
    $arResult['ITEMS'] = array();
    
    // ???? ?? ?????-?? ???????? ?? ??????? ???????????? ? ??????????? ?????????? ????????? ???,
    // ??? ??????? ???????? ????????? ?????? - ?????????? ? ??????.
    if ($pager->getOffset() > 0 && $result->getSelectedRowsCount() == 0) {
    	LocalRedirect(COption::GetOptionString('linemedia.catalogs', 'LM_CATALOGS_DEMO_FOLDER', '/catalogs/').$arResult['CATALOG'].'/');
    	exit();
    }
    
    while ($item = $result->fetch()) {
        // Add titles and types.
        $new_element = array();
        foreach ($item as $k => $v) {
            $new_element['fields'][$k] = array(
                'code' => $k,
                'value' => $v,
                'title' => $available_fields[$k]['title'],
                'type' => $available_fields[$k]['type'],
            );
            if (empty($v)) {
                unset($new_element['fields'][$k]);
            }
        }
		
        $new_element['id'] = $new_element['fields']['id']['value'];
        unset($new_element['fields']['id']);
        $element = $new_element;


        // add image path
        if (isset($element['fields']['image'])) {
            $element['fields']['image']['value'] = $catalog->getPublicFilePath($element['fields']['image']['value']);
        }
		
		
        // Add multiple props
        $element['PROPS'] = array();
        foreach ($catalog->getMultipleProps() as $code => $title) {
        	
        	if (!in_array($code, $arParams['SHOW_PROPS'])) {
        		continue;
        	}
            $available_fields_prop = $catalog->getAvailableFields($code);

            $element['PROPS'][$code] = array(
                'title' => $title
            );
            $prop_res = $catalog->getElementMultipleProperty($element['id'], $code);
            while ($prop = $prop_res->fetch()) {

                foreach ($prop as $k => $v) {
                    $prop[$k] = array(
                        'code' => $k,
                        'value' => $v,
                        'title' => $available_fields_prop[$k]['title'],
                        'type' => $available_fields_prop[$k]['type'],
                    );
                }
                unset($prop['id'], $prop['element_id']);

                $element['PROPS'][$code]['values'][] = $prop;
            }
        }
		
        // ULR ????????.
        $element['DETAIL_URL'] = str_replace(
			array('#CODE#', '#SECTION_ID#', '#SECTION_CODE#', '#ELEMENT_ID#', '#ELEMENT_CODE#'), array($arParams['CATALOG'], $item['section_id'], $item['SECTION']['UF_CODE'], $item['id'], $item['UF_CODE']), $arParams['ELEMENT_URL']
        );

        // $element['PRICES'] = Linemedia\Catalogs\Helper::getAutoPrices($element['fields']['article']['value'], $element['fields']['brand_title']['value']);

        $arResult['ITEMS'][] = $element;
    }
	
    // ??????? "????? ?????????".
    $event = new \Bitrix\Main\Event('linemedia.catalogs', 'OnElementsListResult', array($arParams['CATALOG'], &$arResult['ITEMS']));
    $event->send();
    
    $arResult['sections'] = $catalog->getParentSectionsChain($arResult['SECTION']['id']);
	
    $arResult['NAV_STRING'] = $pager->GetPageNavStringEx($navComponentObject, '', '', false);
    //$arResult['NAV_STRING'] = $arResult['NAV']->GetPageNavStringEx($navComponentObject, '', '', false);
    //$arResult['NAV_CACHED_DATA'] = $navComponentObject->GetTemplateCachedData();

    $this->SetResultCacheKeys(array(
        "CATALOG",
        "ITEMS",
        "NAV_CACHED_DATA",
        "SECTION",
        "sections",
    ));
	
    $this->IncludeComponentTemplate();
}


/*
 * ??????? ?????????.
 */
if ($arParams['SET_TITLE'] != 'N') {
    if (!empty($arResult['SECTION'])) {
        $APPLICATION->SetTitle($arResult['SECTION']['title']);
    } else {
        $APPLICATION->SetTitle($catalog->getTitle());
    }
}


// add catalog
$base_folder = COption::GetOptionString('linemedia.catalogs', 'LM_CATALOGS_DEMO_FOLDER', '/catalogs/');
$APPLICATION->AddChainItem($catalog->getTitle(), $base_folder . $arParams['CATALOG'] . '/');



// add each parent
foreach ($arResult['sections'] AS $section) {
    $url = str_replace(
            array('#SECTION_ID#', '#SECTION_CODE#'), array($section['id'], $section['code']), $arParams['SECTION_URL']
    );
    $APPLICATION->AddChainItem($section['title'], $url);
}


