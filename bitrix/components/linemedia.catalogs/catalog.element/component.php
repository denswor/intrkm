<?php

if (!defined("B_PROLOG_INCLUDED") || B_PROLOG_INCLUDED !== true)
    die();

if (!CModule::IncludeModule('linemedia.catalogs')) {
    ShowError(GetMessage('LM_CATALOGS_MODULE_NOT_INSTALLED'));
    return;
}


// Каталог.
$arParams['CATALOG'] = trim($arParams['CATALOG']);

if (!empty($arParams['CATALOG'])) {
    $catalog = new \Linemedia\Catalogs\Catalog($arParams['CATALOG']);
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


// ID элемента.
$arParams['ELEMENT_ID'] = (int) $arParams['ELEMENT_ID'];

// Код элемента.
$arParams['ELEMENT_CODE'] = (string) $arParams['ELEMENT_CODE'];

// Поля, которые надо скрыть.
$arParams['HIDE'] = (array) $arParams['HIDE'];

// Исключение удаленных поставщиков
$arParams['IGNORE_REMOTE_SUPPLIERS'] = ($arParams['IGNORE_REMOTE_SUPPLIERS'] != 'N') ? ('Y') : ('N');

// Установка заголовка страницы.
$arParams['SET_TITLE'] = ($arParams['SET_TITLE'] != 'N') ? ('Y') : ('N');

// Добавление в цепочку навигации.
$arParams['ADD_NAV_CHAIN'] = ($arParams['ADD_NAV_CHAIN'] != 'N') ? ('Y') : ('N');


/*
 * Использование модуля linemedia.auto для проценки.
 */
$arParams['MODULE_AUTO_USE'] = ($arParams['MODULE_AUTO_USE'] == 'N') ? ('N') : ('Y');

$arParams['CACHE_TIME'] = (int) $arParams['CACHE_TIME'];

if ($arParams['CACHE_TIME'] <= 0) {
    $arParams['CACHE_TIME'] = 3600;
}




if ($this->StartResultCache($arParams['CACHE_TIME'], array($arParams))) {
	
	if ($arParams['ELEMENT_ID'] > 0) {
	    $element = $catalog->GetElementByID($arParams['ELEMENT_ID'])->Fetch();
	} else {
	    $item = $catalog->GetElementByField('code', $arParams['ELEMENT_CODE']);
	    if ($item) {
	        $element = $item->Fetch();
	    } else {
	        ShowError(GetMessage('LM_CATALOGS_ELEMENT_NOT_FOUND'));
	        return;
	    }
	}
	
	// add titles and types
	$available_fields = $catalog->getAvailableFields();
	$new_element = array();
	foreach ($element as $k => $v) {
		if (in_array($k, $arParams['HIDE'])) {
			continue;
		}
		
	    if (!empty($v)) {
	        $new_element['fields'][$k] = array(
	            'code' => $k,
	            'value' => $v,
	            'title' => $available_fields[$k]['title'],
	            'type' => $available_fields[$k]['type'],
	        );
	    }
	}
	
	$new_element['id'] = $new_element['fields']['id'];
	unset($new_element['fields']['id']);
	$element = $new_element;
	
	// add image path
	if (isset($element['fields']['image'])) {
	    $element['fields']['image']['value'] = $catalog->getPublicFilePath($element['fields']['image']['value']);
	}
	
	// Add multiple props
	$element['PROPS'] = array();
	foreach ($catalog->getMultipleProps() as $code => $title) {
	    $available_fields_prop = $catalog->getAvailableFields($code);
		
	    $prop_res = $catalog->getElementMultipleProperty($element['id']['value'], $code);
	    while ($prop = $prop_res->fetch()) {
	        foreach ($prop as $k => $v) {
	            // prefix for images
	            if ($available_fields_prop[$k]['type'] == 'image') {
	                $v = $catalog->getPublicFilePath($v);
	            }
	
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
		
	    // if elements exists
	    if (isset($element['PROPS'][$code]['values']) && count($element['PROPS'][$code]['values'])) {
	        $element['PROPS'][$code]['title'] = $title;
	        $element['PROPS'][$code]['type'] = $available_fields_prop[$k]['type'];
	    }
	}
	
	// URL ????????.
	$element['DETAIL_URL'] = str_replace(
		array('#CODE#', '#SECTION_ID#', '#SECTION_CODE#', '#ELEMENT_ID#', '#ELEMENT_CODE#'), array($arParams['CATALOG'], $element['SECTION']['ID'], $element['SECTION']['UF_CODE'], $element['id'], $element['UF_CODE']), $arParams['URL']
	);
	
	//$element['PRICES'] = Linemedia\Catalogs\Helper::getAutoPrices($element['article'], $element['brand']);
	
	$catalog->beautifyApplianceProperty($element);
	$arResult['sections'] = $catalog->getParentSectionsChain($element['fields']['section_id']['value']);
	
	$arResult['ITEM'] = $element;
	
	if ($arParams['IGNORE_REMOTE_SUPPLIERS'] == 'Y') {
		define('LM_AUTO_IGNORE_REMOTE_SUPPLIERS', true);
	}
	
	$this->IncludeComponentTemplate();
}

// ????????? ?????????.
if ($arParams['SET_TITLE'] != 'N') {
	
	// ??????? ????????? ????????????.
	$appliance = array();
	if (!empty($_SESSION[Linemedia\Catalogs\Appliance::SESSION_KEY])) {
		foreach ($_SESSION[Linemedia\Catalogs\Appliance::SESSION_KEY] as $element) {
			$appliance[$element['type']] = $element;
		}
	}
	
	// ????????? ?????????.
	$title = $arResult['ITEM']['fields']['title']['value'].' '.$arResult['ITEM']['fields']['brand_title']['value'];
	
	if (isset($appliance['brand'])) {
		$title .= ' '.GetMessage('LM_CATALOGS_CATALOG_FOR');
		$title .= ' '.$appliance['brand']['title'];
		
		if (isset($appliance['model'])) {
			$title .= ' '.$appliance['model']['title'];
			
			if (isset($appliance['modification'])) {
				$title .= ' '.$appliance['modification']['title'];
				// $title .= ' ('.GetMessage('LM_CATALOGS_CATALOG_SINCE').' '.substr($appliance['modification']['start'], 3, 4).' '.GetMessage('LM_CATALOGS_CATALOG_YEAR');
				// $title .= ' '.$appliance['modification']['horsepower'].' '.GetMessage('LM_CATALOGS_CATALOG_HORSEPOWER');
				// $title .= ' '.$appliance['modification']['ccm'].' '.GetMessage('LM_CATALOGS_CATALOG_CCM').')';
			}
		}
	}
	
	// ????????? ?????????.
    $APPLICATION->SetTitle($title);
}

// ???????????? ??????? ?????????.
if ($arParams['ADD_NAV_CHAIN'] != 'N') {
	$base_folder = COption::GetOptionString('linemedia.catalogs', 'LM_CATALOGS_DEMO_FOLDER', '/catalogs/');
	$APPLICATION->AddChainItem($catalog->getTitle(), $base_folder . $arParams['CATALOG'] . '/');
	
	foreach ($arResult['sections'] AS $section) {
	    $url = str_replace(
			array('#SECTION_ID#', '#SECTION_CODE#'), array($section['id'], $section['code']), $arParams['SECTION_URL']
	    );
	    $APPLICATION->AddChainItem($section['title'], $url);
	}
}
