<?
require_once("functions.php");
set_time_limit(3);

if(!defined("B_PROLOG_INCLUDED") || B_PROLOG_INCLUDED!==true) die();

if(!is_array($arParams["GROUP_PERMISSIONS"]))
	$arParams["GROUP_PERMISSIONS"] = array(1);
if(empty($arParams["SITE_LIST"]))
	$arParams["SITE_LIST"] = "";

$arParams["USE_ZIP"] = $arParams["USE_ZIP"]!="N";
$arParams["EXPORT_PAYED_ORDERS"] = (($arParams["EXPORT_PAYED_ORDERS"]=="Y")?true:false);
$arParams["EXPORT_ALLOW_DELIVERY_ORDERS"] = (($arParams["EXPORT_ALLOW_DELIVERY_ORDERS"]=="Y")?true:false);
$arParams["REPLACE_CURRENCY"] = htmlspecialcharsEx($arParams["REPLACE_CURRENCY"]);

@set_time_limit(0);

$APPLICATION->RestartBuffer();
header("Pragma: no-cache");

ob_start();

$curPage = substr($APPLICATION -> GetCurPage(), 0, 22);
//$curPage = "/bitrix/admin/1c_excha";

if(!(CModule::IncludeModule('sale') && CModule::IncludeModule('catalog')))
{
	echo "failure\n",GetMessage("CC_BSC1_ERROR_MODULE");
}
else
{
	$arFilter = Array();
	$nTopCount = false;
		
	//$arFilter["UPDATED_1C"] = "N";
	//$arFilter["PAYED"] = "Y";
	//$arFilter["ALLOW_DELIVERY"] = "Y";
	
	if(strlen($arParams["SITE_LIST"])>0)
		$arFilter["LID"] = $arParams["SITE_LIST"];
	//$arFilter["=ID"] = "21774";
	$arFilter[">ID"] = "17000";
	//if(strlen(COption::GetOptionString("sale", "last_export_time_committed_".$curPage, ""))>0)
	//	$arFilter[">=DATE_UPDATE"] = ConvertTimeStamp(COption::GetOptionString("sale", "last_export_time_committed_".$curPage, ""), "FULL");
	//$arFilter[">PERSON_TYPE_ID"] = 1;
	//$arFilter["<PERSON_TYPE_ID"] = 2;

	//echo COption::GetOptionString("sale", "last_export_time_committed_".$curPage, "");
	
	COption::SetOptionString("sale", "last_export_time_committed_".$curPage, time());

	CTimeZone::Disable();
	//$arResultStat = ExportOrders2Xml($arFilter, $nTopCount, $arParams["REPLACE_CURRENCY"], false, $exportCnt);
	$arResultStat = CSaleExport::ExportOrders2Xml($arFilter, $nTopCount, $arParams["REPLACE_CURRENCY"], false, $exportCnt);
	CTimeZone::Enable();
}

$contents = ob_get_contents();
ob_end_clean();

/*
$objXML = new CDataXML();
$objXML->LoadString($contents);
$arResult = $objXML->GetArray();
$contents = json_encode($objXML);
$contents = "<pre>" . print_r($contents, true) . "</pre>";
*/

if(toUpper(LANG_CHARSET) != "WINDOWS-1251")
	$contents = $APPLICATION->ConvertCharset($contents, LANG_CHARSET, "windows-1251");

$str = (function_exists("mb_strlen")? mb_strlen($contents, 'windows-1251'): strlen($contents));

header("Content-Type: application/xml; charset=windows-1251");
header("Content-Length: ".$str);

echo $contents;

die();
?>
