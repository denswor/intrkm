<?php

if (!defined("B_PROLOG_INCLUDED") || B_PROLOG_INCLUDED !== true) die();

if (!CModule::IncludeModule('linemedia.catalogs')) {
    ShowError('LM_CATALOGS_MODULE_NOT_INSTALLED');
    return;
}


if (!function_exists('AjaxResponse')) {
	/**
	 * ??????? AJAX-??????.
	 */
	function AjaxResponse($status = true, $result)
	{
	    $response = array(
	        'status' => intval($status),
	        'result' => $result,
	    );
	    
	    header('Content-type: application/json');
	    
	    echo json_encode($response);
	    exit();
	}
}


/*
 * Каталог.
 */

// Код каталога.
$arParams['CATALOG'] = trim($arParams['CATALOG']);

if (!empty($arParams['CATALOG'])) {
	try {
    	$arResult['CATALOG'] = $catalog = new Linemedia\Catalogs\Catalog($arParams['CATALOG']);
	} catch (Exception $e) {
	    ShowError(GetMessage('LM_CATALOGS_CATALOG_NOT_FOUND'));
	    return;
	}
}

if (!$catalog->isExists()) {
	ShowError(GetMessage('LM_CATALOGS_CATALOG_NOT_EXISTS'));
	return;
}

if (!$catalog->isEnabled()) {
	ShowError(GetMessage('LM_CATALOGS_CATALOG_NOT_ENABLE'));
	return;
}



// ????????.
$arParams['FIELDS'] = (array) $arParams['FIELDS'];

// ??????.
$arParams['FILTER_NAME'] = (string) $arParams['FILTER_NAME'];

// ??????.
$arParams['SECTION_ID'] = intval($arParams['SECTION_ID']);

// ????????? ????????????.
$arParams['SECTION_ID'] = intval($arParams['SECTION_ID']);

// ????????? ???????.
$arParams['GLOBAL_FILTER'] = ($arParams['GLOBAL_FILTER'] != 'N');



if (!empty($_POST) && isset($_POST['ajax']) && isset($_POST['catalog-filter'])) {
	$arParams['FILTER_NAME'] = (string) $_REQUEST['catalog-filter'];
}

$isAjax = (!empty($_POST) && isset($_POST['ajax']) && isset($_POST['catalog-filter']));


/*
 * ???????? ??????????.
 */

// ???????? ?? ???????.
$arResult['FILTER_VALUES'] = (array) $_REQUEST[$arParams['FILTER_NAME']];

// ?????? ?? ?????????? ????????.
if ($arParams['GLOBAL_FILTER']) {
	$arGlobalFilter = (array) $GLOBALS[$arParams['FILTER_NAME']];
} else {
	$arGlobalFilter = array();
}

// ?????? ?? ??????????.
$arComponentFilter = (array) $_REQUEST[$arParams['FILTER_NAME']];

// ? ?????????? ??????? ?????????? ?????? ??????? ? ????????????.
$arGlobalFilter = array_diff_assoc($arGlobalFilter, $arComponentFilter);

// ???????.
if ($arParams['SECTION_ID'] > 0) {
	$arGlobalFilter['section_id'] = array_keys($catalog->getRecursiveChildrenSections($arParams['SECTION_ID']));
	$arGlobalFilter['section_id'] []= $arParams['SECTION_ID'];
}

// ???????????? (?????????? ?? ?????????? ???????????? ? $GLOBALS).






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

// ???????????????? ????????? ????????.
if (!empty($arParams['FILTERS'])) {
	$filters = array_intersect_key($filters, $arParams['FILTERS']);
	foreach ($filters as $fcode => &$filter) {
		if (array_key_exists($fcode, $arParams['FILTERS'])) {
			$filter['type'] = $arParams['FILTERS'][$fcode];
		}
	}
}


// ???????? ????????.
$fields = $catalog->getAvailableFields();
$props  = $catalog->getMultipleProps(); 

foreach ($arComponentFilter as $code => $value) {
	// ???????? ??? ????????.
	if (is_array($value)) {
		if (array_key_exists('min', $value)) {
			$arComponentFilter['>='.$code] = $value['min'];
		}
		if (array_key_exists('max', $value)) {
			$arComponentFilter['<='.$code] = $value['max'];
		}
		
		if (array_key_exists('min', $value) || array_key_exists('max', $value)) {
			unset($arComponentFilter[$code]);
		}
	}
	if ($filters[$code]['type'] == 'text') {
		$arComponentFilter['%'.$code] = $value;
		unset($arComponentFilter[$code]);
	}
}

$arResult['FIELDS']  = $fields;
$arResult['FILTERS'] = array();

if ($isAjax) {
	$arGlobalFilter += $arComponentFilter;
}

// Фильтры с учетом применимости по автомобилю.
foreach ($fields as $code => $field) {
	if (!array_key_exists($code, $filters)) {
		continue;
	}
	
	$cache = new CPHPCache();
	$ctime = 3600 * 8;
	$ckey  = md5(json_encode(array($filters, $arGlobalFilter)));
	$cpath =  '/lm_catalogs/filters/'.$arParams['CATALOG'].'/';
	
	if ($cache->InitCache($ctime, 'appliance-brands-'.$code.'-'.$ckey, $cpath)) {
		$arResult['FILTERS'][$code] = $cache->GetVars();
	} else {
		if ($filters[$code]['type'] == 'text') {
			$arResult['FILTERS'][$code] = array('title' => $field['title'], 'type' => $filters[$code]['type'], 'name' => $code, 'values' => array());
			continue;
		}
		
		// ?????????? ?? ?????? ?????????? ???????.
		$subquery = $catalog->getQuery(array('select' => array('%tables_prefix%.id'), 'filter' => $arGlobalFilter, 'order' => array()));
		$sub_result = $catalog->query($subquery);
		$ids = array();
		while ($res = $sub_result->fetch()) {
			$ids []= $res['id'];
		}
		
		$arResult['FILTERS'][$code] = array('title' => $field['title'], 'type' => $filters[$code]['type'], 'name' => $code, 'values' => array());
		
		if (count($ids) > 0) {
			$where = "WHERE `id` IN (".join(', ', $ids).")";
			$result = $catalog->query("SELECT DISTINCT `".$code."` FROM `%tables_prefix%` $where ORDER BY `".$code."` ASC;");
			while ($item = $result->Fetch()) {
				$arResult['FILTERS'][$code]['values'] []= $item[$code];
			}
		}
		
		// Типы данных.
		if (!in_array($field['type'], array('integer', 'double'))) {
			$arResult['FILTERS'][$code]['values'] = array_unique(array_filter($arResult['FILTERS'][$code]['values']));
		} else {
			$arResult['FILTERS'][$code]['values'] = array_map('intval', $arResult['FILTERS'][$code]['values']); // double ????????.
			$arResult['FILTERS'][$code]['values'] = array_unique($arResult['FILTERS'][$code]['values']);
		}
		if ($field['type'] == 'boolean') {
			$arResult['FILTERS'][$code]['values'] = array(true);
		}
		
		// Удаление пустых фильтров.
		if (empty($arResult['FILTERS'][$code]['values'])) {
			unset($arResult['FILTERS'][$code]);
		}
		unset($ids);
		
		$cache->EndDataCache($arResult['FILTERS'][$code]);
	}
}


// Список данных фильтров по каталогу.
foreach ($props as $code => $field) {
	if (!array_key_exists($code, $filters)) {
		continue;
	}
	
	$cache = new CPHPCache();
	$ctime = 3600 * 8;
	$ckey  = md5(json_encode(array($filters, $arGlobalFilter)));
	$cpath = '/lm_catalogs/filters/'.$arParams['CATALOG'].'/';
	
	if ($cache->InitCache($ctime, 'appliance-brands-'.$code.'-'.$ckey, $cpath)) {
		$arResult['FILTERS'][$code] = $cache->GetVars();
	} else {
		if ($filters[$code]['type'] == 'text') {
			$arResult['FILTERS'][$code] = array('title' => $field['title'], 'type' => $filters[$code]['type'], 'name' => $code, 'values' => array());
			continue;
		}
		
		if (count($arGlobalFilter)) {
			$ids = array();
			$res = $catalog->getList(array('filter' => $arGlobalFilter));
			while ($item = $res->Fetch()) {
				$ids []= (int) $item['id'];
			}
			$where = (count($ids)) ? ' WHERE `element_id` IN ('.join(', ', $ids).')' : '';
		}
		
		$result = $catalog->query("SELECT DISTINCT `".$code."` FROM `%tables_prefix%_".$code."` $where ORDER BY `".$code."` ASC;");
		
		$arResult['FILTERS'][$code] = array('title' => $field, 'type' => $filters[$code]['type'], 'name' => $code.'.'.$code, 'values' => array());
		while ($item = $result->Fetch()) {
			$arResult['FILTERS'][$code]['values'] []= $item[$code];
		}
		$arResult['FILTERS'][$code]['values'] = array_unique(array_filter($arResult['FILTERS'][$code]['values']));
		
		if (empty($arResult['FILTERS'][$code]['values'])) {
			unset($arResult['FILTERS'][$code]);
		}
		unset($ids);
		
		$cache->EndDataCache($arResult['FILTERS'][$code]);
	}
}


/*
 * AJAX-запрос.
 */
if ($isAjax) {
	
	// ????????? ??????.
	$arFilter = $arGlobalFilter + $arComponentFilter;
	
	// ????????? ?????????.
	$result = $catalog->getList(array('filter' => $arFilter, 'group' => 'id'));
	
	/*
	 * ????????? ????? ? ????????? ??????????.
	 */
	$APPLICATION->RestartBuffer();
	
	$response = array(
		'count'  => (int) $result->getSelectedRowsCount(),
		'filter' => $arResult['FILTERS'],
	);
	AjaxResponse(true, $response);
	
	exit();
}


// ??????????? ??????? ??????????.
$this->IncludeComponentTemplate();

