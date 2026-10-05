<?php

include ($_SERVER['DOCUMENT_ROOT'].'/bitrix/modules/main/include/prolog_before.php');

if (!CModule::IncludeModule('linemedia.auto')) {
	return;
}

if (!CModule::IncludeModule('linemedia.catalogs')) {
	return;
}


if (!function_exists('SortPartsByDelivery')) {
	function SortPartsByDelivery($x1, $x2) {
		return ($x1['delivery'] - $x2['delivery']);
	}
}


// Данные.
$code		= (string) $_REQUEST['code'];
$sectionID 	= (int) $_REQUEST['section_id'];


// Фильтр по применимости.
$appliance = new Linemedia\Catalogs\Appliance();
$appliance->setFilter('F');

// Установка фильтра.
$filter = $appliance->filter();

// Выбор раздела.
$filter['section_id'] = $sectionID;

$cache = new CPHPCache();
$ckey  = md5(serialize(array($code, $filter)));
$ctime = 86400;
if ($cache->InitCache($ctime, 'lm-catalogs-prices-'.$ckey)) {
	$query = $cache->GetVars();
} else {
	$query = '';
	
	// Каталог ТО.
	$catalog = new Linemedia\Catalogs\Catalog($code);
	
	if ($catalog->isExists() && $catalog->isEnabled()) {
		
		$isempty = false;
		$limit   = 50;
		$offset  = 0;
		$queries = array();
		
		// Получим все данные, не смотря на длину пакета.
		while (!$isempty) {
			$subquery = $catalog->getQuery(array(
				'select' => "CONCAT(`article`, '|', `brand_title`) AS `q`",
				'filter' => $filter,
				'limit'  => $limit,
				'offset' => $offset,
				'order'  => array('sort' => 'ASC'),
			));
			
			$sql = "SELECT GROUP_CONCAT(`q` SEPARATOR ',') as `query` FROM (".$subquery.") AS `concats`";
			$res = $catalog->query($sql);
			if ($item = $res->fetch()) {
				if (!empty($item['query'])) {
					$queries []= $item['query'];
				} else {
					$isempty = true;
				}	
			} else {
				$isempty = true;
			}
			unset($item, $res, $sql, $subquery);
			
			$offset += $limit;
		}
	}
	$query = implode(',', $queries);
	
	unset($queries);
	
	$cache->EndDataCache($query);
}

unset($items);


// Не включаем результаты от Sphinx.
define('LM_AUTO_IGNORE_SPHINX', true);
// define('LM_AUTO_IGNORE_REMOTE_SUPPLIERS', true);


// Подключаем компонент поиска.
$results = $APPLICATION->IncludeComponent(
	"linemedia.auto:search.results",
	"empty",
	array(
		"ACTION_VAR" => "s_action",
		"QUERY" => $query,
		"HIDE_FIELDS" => array(
			"weight",
			"supplier",
		),
		"SHOW_CUSTOM_FIELDS" => array(),
		"USE_GROUP_SEARCH" => "Y",
		"SHOW_SUPPLIER" => array(),
		"REMAPPING" => "N",
		"SHOW_BLOCKS" => "results",
		"MERGE_GROUPS" => "N",
		"ANTI_BOTS" => "N",
		"SORT" => "delivery",
		"ORDER" => "asc",
		"LIMIT" => "0",
		"SHOW_ANALOGS" => "Y",
		"NO_SHOW_WORDFORMS" => "Y",
		"SHOW_ANALOGS_STATISTICS" => "Y",
		"USE_REQUEST_FORM" => "N",
		"SET_TITLE" => "N",
		"QUANTITY_ROUNDING" => "0"
	),
	false
);

// Выбираем только искомые артикулы.
$parts   = (array) $results['PARTS']['analog_type_N']; unset($results);
$element = array();


// Обработка списка запчастей.
if (!empty($parts)) {
	$element = reset($parts);
	foreach ($parts as $part) {
		if ($element['delivery'] > $part['delivery']) {
			$element = $part;
			// Ищем первую деталь, имеющуюся на складе.
			if ($element['delivery'] == 0) {
				break;
			}
		}
	}
	unset($parts, $part);
	unset($element['supplier']);
	
	$element['catalog-article'] = $element['article'];
	$element['catalog-brand']   = $element['brand_title'];
	
	header('Content-type: application/json');
	echo json_encode($element);
} else {
	$queries = explode(',', $query);
	list($article, $brand) = explode('|', reset($queries));
	
	$article = trim($article);
	$brand   = trim($brand);
	
	// Если нет данных, проводим поиск по аналогам.
	$results = $APPLICATION->IncludeComponent(
		"linemedia.auto:search.results",
		"empty",
		array(
			"ACTION_VAR" => "s_action",
			"QUERY" => $article,
			"BRAND_TITLE" => $brand,
			"HIDE_FIELDS" => array(
				"weight",
				"supplier",
			),
			"SHOW_CUSTOM_FIELDS" => array(),
			"USE_GROUP_SEARCH" => "N",
			"SHOW_SUPPLIER" => array(),
			"REMAPPING" => "N",
			"SHOW_BLOCKS" => "results",
			"MERGE_GROUPS" => "N",
			"ANTI_BOTS" => "N",
			"SORT" => "delivery",
			"ORDER" => "asc",
			"LIMIT" => "0",
			"SHOW_ANALOGS" => "Y",
			"NO_SHOW_WORDFORMS" => "Y",
			"SHOW_ANALOGS_STATISTICS" => "Y",
			"USE_REQUEST_FORM" => "Y",
			"SET_TITLE" => "N",
			"QUANTITY_ROUNDING" => "0",
		),
		false
	);
	
	// Очистак буфера.
	$APPLICATION->RestartBuffer();
	
	// Поиск запчасти с минимальным сроком доставки.
	$delivery = INF;
	$element  = array();
	foreach ($results['PARTS'] as $group) {
		$item = reset($group);
		if ($item['delivery'] < $delivery) {
			$delivery = $first['delivery'];
			$element  = $item;
		}
		
		// В наличии на складе.
		if ($delivery == 0) {
			break;
		}
	}
	unset($element['supplier']);
	
	$element['catalog-article'] = $article;
	$element['catalog-brand']   = $brand;
	
	header('Content-type: application/json');
	echo json_encode($element);
}

exit();
