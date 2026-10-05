<?php
/*
 * компонент выводит автокаталог текдока из нашего API
 */
if (!defined("B_PROLOG_INCLUDED") || B_PROLOG_INCLUDED!==true) die();


/*
 * Проверка наличия необходимых модулей
 */
if (!CModule::IncludeModule("linemedia.autooriginalcatalogs")) {
    ShowError(GetMessage("LM_AUTOPORTAL_MODULE_NOT_INSTALL"));
    return;
}

/*
 * Подключим на страницу jquery
 */
if ($arParams['INCLUDE_JQUERY'] == 'Y') {
	CJSCore::Init(array('jquery'));
}

/*
 * Добавим сборщик статистики Linemedia
 */
if ($arParams['DISABLE_STATS'] != 'Y') {
	$APPLICATION->AddHeadScript('http://api.auto-expert.info/api.js');
}


$VIN = (string) $_REQUEST['vin'];
$VIN = trim(htmlspecialchars($VIN));
$arResult['VIN_CODE'] = $VIN;

if ($VIN != '') {
	/*
	 * Подключаемся к API
	 */
	$api = new LinemediaAutoOriginalCatalogsApiDriver();

	try {
		$data = $api->query('decodeVin', array('vin' => $VIN));
	} catch (Exception $e) {
		$arResult['ERROR'] = $e->GetMessage(); 
		$this->IncludeComponentTemplate();
		return;
	}
    if(!empty($data['data'])) {
        $arResult['CATALOG_URL'] = str_replace(array('#BRAND#','#MODEL#', '#TYPE#'), array($data['data']['brand_code'], $data['data']['vin']['ID_mod'], $data['data']['vin']['ID_typ']), $arParams['CATALOGS_PATH']) . '?body_code=' . $data['data']['vin']['BodyCode'] .'&engine_code=' . $data['data']['vin']['EngineCode'] .'&transm_code=' . $data['data']['vin']['TransmCode'];

        $arResult['VIN'] = $data['data']['vin'];
    }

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
