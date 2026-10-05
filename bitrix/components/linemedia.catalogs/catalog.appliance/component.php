<?php

if (!defined("B_PROLOG_INCLUDED") || B_PROLOG_INCLUDED !== true) {
    die();
}

if (!CModule::IncludeModule('linemedia.catalogs')) {
    ShowError('LM_CATALOGS_MODULE_NOT_INSTALLED');
    return;
}

$arParams['CATALOG'] = (string) $arParams['CATALOG'];

$arParams['FILTER_NAME'] = (string) $arParams['FILTER_NAME'];

$arParams['URL'] = (string) $arParams['URL'];





$arResult['CATALOG_CODE'] = (string) $arParams['CATALOG'];

if (!$arParams['CACHE_TIME']) {
	$arParams['CACHE_TIME'] = 36000000;
}


/*
 * Класс применимости.
 */
$appliance = new Linemedia\Catalogs\Appliance();


/*
 * Установка каталога.
 */
if (!empty($arParams['CATALOG'])) {
	$catalog = new Linemedia\Catalogs\Catalog($arParams['CATALOG']);
	
	if ($catalog->isExists()) {
		$appliance->setCatalog($catalog);
	}
}

/*
 * Установка глобального фильтра.
 */
$appliance->setFilter($arParams['FILTER_NAME']);

/*
 * Применение фильтрации.
 */
$appliance->filter();


// Конфигурация каталога.
$arResult['CONFIG'] = $appliance->getConfig();


/*
 * Событие "Добавление предустановленных применимостей".
 */
$event = new \Bitrix\Main\Event('linemedia.catalogs', 'OnPresetApplianceList', array($appliance->getConfig(), $arParams['CATALOG']));
$event->send();

$arResult['CARS'] = array();
foreach ((array) $event->getResults() as $result) {
	$cars = $result->getParameters();
	foreach ($cars as $i => $car) {
		if (!isset($car['brand_id']) || !isset($car['model_id']) || !isset($car['modif_id'])) {
			unset($cars[$i]);
		}
		if ($arResult['CONFIG']['type'] == 'lm_cars_dictionary' && !isset($car['year'])) {
			unset($cars[$i]);
		}
	}
	$arResult['CARS'] = array_merge($arResult['CARS'], $cars);
}


// Получение выбранной применимости.
$arResult['selected'] = $appliance->getSelected();

if (!empty($arResult['selected'])) {
	try {
		$_SESSION[Linemedia\Catalogs\Appliance::SESSION_KEY] = $appliance->getSelectedElements();
	} catch (Exception $e) {
		ShowError($e->getMessage());
		return;
	}
}
$arResult['elements'] = $_SESSION[Linemedia\Catalogs\Appliance::SESSION_KEY];


// Получение уникального ID компонента.
$arResult['UNIQID'] = uniqid(time());


$cache = new CPHPCache();
if ($cache->InitCache($arParams['CACHE_TIME'], 'appliance-brands-'.$arResult['CATALOG_CODE'])) {
	$arResult['BRANDS'] = $cache->GetVars();
} else {
	try {
		$arResult['BRANDS'] = $appliance->getBrands();
	} catch (Exception $e) {
		ShowError($e->getMessage());
		return;
	}
	$cache->EndDataCache($arResult['BRANDS']);
}



// Подключение jQuery.
CUtil::InitJSCore(array('jquery'));

// Подключение шаблона компонента.
$this->IncludeComponentTemplate();

