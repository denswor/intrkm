<?php

require ($_SERVER['DOCUMENT_ROOT'] . '/bitrix/modules/main/include/prolog_before.php');

if (!check_bitrix_sessid()) {
    exit();
}

/*
 * Подключение языкового файла.
 */
include('lang/' . LANGUAGE_ID . '/' . basename(__FILE__));


if (!CModule::IncludeModule('linemedia.catalogs')) {
	exit();
}

// Параметры запроса.
$code 	= (string) $_REQUEST['catalog'];
$action = (string) $_REQUEST['action'];


if (!function_exists('titlesort')) {
	function titlesort($a, $b)
	{
		return (strcmp($a['title'], $b['title']));
	}
}



/*
 * Класс применимости.
 */
$appliance = new Linemedia\Catalogs\Appliance();


/*
 * Получение списка марок.
 */
if (!empty($code)) {
	$catalog = new Linemedia\Catalogs\Catalog($code);

	if ($catalog->isExists()) {
		$appliance->setCatalog($catalog);
	} else {
		exit();
	}
}


// Получение списка лет.
if ($action == 'get-years') {
	try {
		$items = $appliance->getYears($_REQUEST['brand_id']);
	} catch (Exception $e) {
		$items = array();
	}
	if (empty($items)) {
		$items = null;
	} else {
		uasort($items, 'titlesort');
	}
	
	die(json_encode(array('years' => $items)));
}

// Получение списка моделей.
if ($action == 'get-models') {
	try {
		$items = $appliance->getModels($_REQUEST['brand_id'], $_REQUEST['year']);
	} catch (Exception $e) {
		$items = array();
	}
	
	if (empty($items)) {
		$items = null;
	} else {
		uasort($items, 'titlesort');
	}
	
	die(json_encode(array('models' => $items)));
}

// Получение списка модификаций.
if ($action == 'get-modifications') {
	try {
		$items = $appliance->getModifications($_REQUEST['model_id'], $_REQUEST['year']);
	} catch (Exception $e) {
		$items = array();
	}
	if (empty($items)) {
		$items = null;
	} else {
		uasort($items, 'titlesort');
	}
	
	die(json_encode(array('modifications' => $items)));
}

// Сохранение применимости.
if ($action == 'apply') {
	$data = array();
	foreach ((array) $_REQUEST['data'] as $item) {
		if ($item['name'] == 'brand_id') {
			$data['brand_id'] = (string) $item['value'];
		}
		if ($item['name'] == 'year') {
			$data['year'] = (string) $item['value'];
		}
		if ($item['name'] == 'model_id') {
			$data['model_id'] = (string) $item['value'];
		}
		if ($item['name'] == 'modification_id') {
			$data['modification_id'] = (string) $item['value'];
		}
	}
	$appliance->apply($data);
}

// Сброс применимости. 
if ($action == 'reset') {
	$appliance->reset();
}
