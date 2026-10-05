<?php
/*
 * компонент выводит автокаталог текдока из нашего API
 */
if (!defined("B_PROLOG_INCLUDED") || B_PROLOG_INCLUDED!==true) die();


/*
* Проверка наличия необходимых модулей
*/
if (!CModule::IncludeModule("linemedia.auto")) {
    ShowError(GetMessage("LM_AUTOPORTAL_MODULE_NOT_INSTALL"));
    return;
}

/*
* Подключим на страницу jquery
*/
if ($arParams['INCLUDE_JQUERY'] == 'Y')
	CJSCore::Init(array('jquery'));

/*
* Добавим сборщик статистики Linemedia
*/
if($arParams['DISABLE_STATS'] != 'Y')
	$APPLICATION->AddHeadScript('http://api.auto-expert.info/api.js');





$VIN = (string) $_REQUEST['vin'];

$VIN = trim((strip_tags($VIN)));
$arResult['VIN_CODE'] = $VIN;

if($VIN != '') {
	/*
	* Подключаемся к API
	*/
	$api = new LinemediaAutoApiDriver();

	try {
		$data = $api->query('decodeVinUniversal', array('vin' => addslashes($VIN)));
	} catch (Exception $e) {
		$arResult['ERROR'] = $e->GetMessage(); 
		$this->IncludeComponentTemplate();
		return;
	}

	$arResult['CATALOG_URL'] = str_replace(array('#BRAND#','#MODEL#', '#TYPE#'), array($data['data']['brand_code'], $data['data']['vin']['ID_mod'], $data['data']['vin']['ID_typ']), $arParams['CATALOGS_PATH']) .
		'?body_code=' . $data['data']['vin']['BodyCode'] .'&engine_code=' . $data['data']['vin']['EngineCode'] .'&transm_code=' . $data['data']['vin']['TransmCode'] . '&year=' . $data['data']['vin']['Year'];

	/*
	 * Дата: 26.11.13 17:45
	 * Кто: Назарков Илья
	 * Задача: 6088
	 * Пояснения: для каталогов opel и chevrolet нельзя получить модификацию,
	 * поэтому заменяем // на / в url для перехода в каталог
	 */
	if (!$data['data']['vin']['ID_typ']) {
		$arResult['CATALOG_URL'] = str_replace('//', '/', $arResult['CATALOG_URL']);
	}

	$arResult['VIN'] = $data['data']['vin'];
}


/*
* Подключение шаблона
*/
$this->IncludeComponentTemplate();


/*
 *  Хлебные крошки.
 */
if ($arParams['SET_TITLE'] == 'Y') {
	$APPLICATION->SetTitle(GetMessage('LM_AUTOPORTAL_VIN_TITLE') . ' ' . $VIN);
}