<?php 

if (!defined("B_PROLOG_INCLUDED") || B_PROLOG_INCLUDED !== true) die();

if (!CModule::IncludeModule('linemedia.catalogs')) {
    ShowError('LM_CATALOGS_MODULE_NOT_INSTALLED');
    return;
}

if (!CModule::IncludeModule('highloadblock')) {
    ShowError('HLBLOCK_MODULE_NOT_INSTALLED');
    return;
}


$arParams['HIDE'] = (array) $arParams['HIDE'];
 

// ?????? ??? ?????? ?? ???????.
$arParams['URL'] = trim($arParams['URL']);
if (empty($arParams['URL'])) {
	$arParams['URL'] = COption::GetOptionString('linemedia.catalogs', 'LM_CATALOGS_DEMO_FOLDER', '/catalogs/').'#CODE#/';
}


/*
 * ???????? ?????????.
 */
$manager = new Linemedia\Catalogs\Manager();

/*
 * ?????? ????????????? ?????????.
 */
$catalogs = $manager->GetList(array('filter' => array('PARENT' => null, 'SECTION' => false)));

$arResult['CATALOGS'] = array();
foreach ($catalogs as $catalog) {
	// ???? ??? ?????????? ???? ??? ??????? ??????? - ?????????? ???.
	if (in_array($catalog['CODE'], $arParams['HIDE']) || $catalog['CODE'] == 'catalog') { 
		continue;
	}
	
	$cmanager = new Linemedia\Catalogs\CatalogManager($catalog['CODE'], $catalog['ENTITY']);
	$settings = $cmanager->GetSettings();
	
	$catalog['TITLE'] 		= $settings['settings']['TITLE'];
	$catalog['DESCRIPTION'] = $settings['settings']['DESCRIPTION'];
	$catalog['URL']   		= str_replace(array('#CODE#'), array($catalog['CODE']), $arParams['URL']);
	
	$arResult['CATALOGS'] []= $catalog;
}


// ?????????? ??????? ??????????.
$this->IncludeComponentTemplate();

