<?php 

if (!defined("B_PROLOG_INCLUDED") || B_PROLOG_INCLUDED !== true) die();

if (!CModule::IncludeModule('linemedia.catalogs')) {
    ShowError('LM_CATALOGS_MODULE_NOT_INSTALLED');
    return;
}


// ???????.
$arParams['CATALOG'] = trim($arParams['CATALOG']);

if (!$arParams['CACHE_TIME']) {
	$arParams['CACHE_TIME'] = 86400;
}

if (!empty($arParams['CATALOG'])) {
	$arResult['CATALOG'] = $catalog = new \Linemedia\Catalogs\Catalog($arParams['CATALOG']);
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


// ??????.
$arParams['SECTION_ID'] = intval($arParams['SECTION_ID']);


// ????????.
$arResult['TITLE'] = htmlspecialchars(trim($arParams['TITLE']));

// ???? ? ???????????.
$arResult['IMAGE'] = trim($arParams['IMAGE']);

// URL.
$arResult['URL'] = trim($arParams['URL']);

// ??????.
$arFilter = (array) $GLOBALS[$arParams['FILTER_NAME']];

if ($arParams['SECTION_ID'] > 0) {
	$arFilter['section_id'] = array_keys($catalog->getRecursiveChildrenSections($arParams['SECTION_ID']));
    $arFilter['section_id'] []= $arParams['SECTION_ID'];
}

// ???? ?????? ???? ???????????.
$arFilter['>price'] = 0;

/*
 * ????????? ? ??????????? ??????.
 */
if ($this->StartResultCache($arParams['CACHE_TIME'], array($arParams['SECTION_ID'], $arFilter))) {
	
	// ????? ??????????? ????.
	$result = $catalog->getList(array(
		'filter' => $arFilter,
		'order'  => array('price' => 'asc'),
		'limit'  => 1,
	));
	$element = $result->Fetch();
	
	$arResult['ELEMENT_MIN'] = $element;
	$arResult['PRICE_MIN']   = (float) $element['price'];
	
	// ????? ???????????? ????.
	$result = $catalog->getList(array(
		'filter' => $arFilter,
		'order'  => array('price' => 'desc'),
		'limit'  => 1,
	));
	$element = $result->Fetch();
	
	$arResult['ELEMENT_MAX'] = $element;
	$arResult['PRICE_MAX']   = (float) $element['price'];
	
	
	// ??????? "????? ??????????????? ????".
	$event = new \Bitrix\Main\Event('linemedia.catalogs', 'OnPricesGroupResult', array($arParams['CATALOG'], &$arResult));
	$event->send();
	
	// ?????????????? ???.
	if (CModule::IncludeModule('currency')) {
		$arResult['PRICE_MIN_FORMATTED'] = CurrencyFormat($arResult['PRICE_MIN'], CCurrency::GetBaseCurrency());
		$arResult['PRICE_MAX_FORMATTED'] = CurrencyFormat($arResult['PRICE_MAX'], CCurrency::GetBaseCurrency());
		$arResult['CURRENCY'] = CCurrencyLang::getById(CCurrency::GetBaseCurrency(), LANGUAGE_ID);
		$arResult['CURRENCY'] = trim(str_replace('#', '', $arResult['CURRENCY']['FORMAT_STRING']));
	} else {
		$arResult['PRICE_MIN_FORMATTED'] = number_format($arResult['PRICE_MIN'], 0, '.', ' ');
		$arResult['PRICE_MAX_FORMATTED'] = number_format($arResult['PRICE_MAX'], 0, '.', ' ');
		$arResult['CURRENCY'] = GetMessage('LM_CATALOGS_CURRENCY');
	}
	
	// ??????????? ??????? ??????????.
	$this->IncludeComponentTemplate();
}


return $arResult;
