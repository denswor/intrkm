<?php 

if (!defined("B_PROLOG_INCLUDED") || B_PROLOG_INCLUDED !== true) die();

if (!CModule::IncludeModule('linemedia.catalogs')) {
    ShowError('LM_CATALOGS_MODULE_NOT_INSTALLED');
    return;
}

$arParams['HIDE'] = (array) $arParams['HIDE'];

$arParams['SHOW_ELEMENTS_QUANTITY'] = ($arParams['SHOW_ELEMENTS_QUANTITY'] == 'Y');

$arParams['FILTER_NAME'] = (string) ($arParams['FILTER_NAME']) ? ($arParams['FILTER_NAME']) : ('arElementsFilter');

$arParams['HIDE_EMPTY_CATALOGS'] = ($arParams['HIDE_EMPTY_CATALOGS'] == 'Y');

$arParams['EMPTY_TEXT'] = ($arParams['EMPTY_TEXT']) ? (strval($arParams['EMPTY_TEXT'])) : (GetMessage('LM_CATALOGS_PARAM_EMPTY_TEXT_DEFAULT'));


// ?????? ??? ?????????.
$arFilter = (array) $GLOBALS[$arParams['FILTER_NAME']];

// ?????? URL ??? ???????? ?? ???????.
$arParams['URL'] = trim($arParams['URL']);
if (empty($arParams['URL'])) {
	$arParams['URL'] = COption::GetOptionString('linemedia.catalogs', 'LM_CATALOGS_DEMO_FOLDER', '/catalogs/').'#CODE#/';
}


/*
 * ???????? ?????????.
 */
$manager = new Linemedia\Catalogs\Manager();

/*
 * ?????? ?????????.
 */
$arCatalogs = $manager->GetList();

$arResult['CATALOGS'] = array();

foreach ($arCatalogs as $arCatalog) {
	// ???? ??? ?????????? ??????????? ??? ??????? ??????? - ?????????? ???.
	if (in_array($arCatalog['code'], $arParams['HIDE']) || $arCatalog['code'] == 'cars_dictionary') { 
		continue;
	}
	
	$catalog = new Linemedia\Catalogs\Catalog($arCatalog['code']);
	
	$arCatalog['TITLE'] 		= $catalog->getTitle();
	$arCatalog['DESCRIPTION']	= $catalog->getDescription();
	$arCatalog['URL']   		= str_replace(array('#CODE#'), array($arCatalog['code']), $arParams['URL']);
	$arCatalog['IMAGE']       	= 'http://api.auto-expert.info/data/catalogs/images/'.$arCatalog['code'].'.jpg';
    
	if ($arParams['SHOW_ELEMENTS_QUANTITY']) {
		$arCatalog['ELEMENTS_QUANTITY'] = $catalog->getElementsQuantity($arFilter);
	}
	
	if (!$arParams['HIDE_EMPTY_CATALOGS'] || $arCatalog['ELEMENTS_QUANTITY'] > 0) {
		$arResult['CATALOGS'] []= $arCatalog;
	}
}


// ??????????? ??????? ??????????.
$this->IncludeComponentTemplate();

