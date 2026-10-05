<?
if (!defined("B_PROLOG_INCLUDED") || B_PROLOG_INCLUDED!==true) die();

$cache = new CPHPCache();
$cache_time = 0;
$cache_id = 'city_list_'.LANGUAGE_ID;
$cache_path = '/';
if ($cache_time > 0 && $cache->InitCache($cache_time, $cache_id, $cache_path))
{
	$arResult['CITIES'] = $cache->GetVars();
}
if (!is_array($arResult['CITIES']))
{
	CModule::IncludeModule("iblock");
	
	$arSelect = array('ID', 'NAME');
	
	$arResult['CITIES'] = array();
	$res = CIBlockElement::GetList(
		array(),
		array(
			'IBLOCK_ID' => 7,
			'ACTIVE' => 'Y'
		), false, false,
		$arSelect
	);
	while ($arCity = $res->Fetch())
		$arResult['CITIES'][$arCity['ID']] = $arCity;
	
	if ($cache_time > 0)
	{
		$cache->StartDataCache($cache_time, $cache_id, $cache_path);
		$cache->EndDataCache($arResult['CITIES']);
	}
}

$arResult['CURRENT_CITY'] = $APPLICATION->get_cookie('CURRENT_CITY');
if (empty($arResult['CURRENT_CITY']) || !isset($arResult['CITIES'][$arResult['CURRENT_CITY']]))
{
	$arResult['CURRENT_CITY'] = 109; // Челябинск
	$APPLICATION->set_cookie('CURRENT_CITY', $arResult['CURRENT_CITY'], time() + 3600 * 24 * 365);
	$_SESSION['USER_CITY_ID'] = $arResult['CURRENT_CITY'];
}
?>