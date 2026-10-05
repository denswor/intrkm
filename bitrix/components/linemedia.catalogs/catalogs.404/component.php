<?php 

if (!defined("B_PROLOG_INCLUDED") || B_PROLOG_INCLUDED !== true) die();

if (!CModule::IncludeModule('linemedia.catalogs')) {
    ShowError('LM_CATALOGS_MODULE_NOT_INSTALLED');
    return;
}

/*
 * ?????????.
 */

$arParams['SEF_FOLDER'] = ($arParams['SEF_FOLDER']) ? (strval($arParams['SEF_FOLDER'])) : ('/catalogs/');

$arParams['ELEMENTS_COUNT'] = ($arParams['ELEMENTS_COUNT']) ? (intval($arParams['ELEMENTS_COUNT'])) : (18);



$arUrlTemplates = array(
    "index"			=> "?CATALOG=#CODE#",
    "list" 	  		=> "?CATALOG=#CODE#&SECTION_ID=#SECTION_ID#",
    "short-element" => "?CATALOG=#CODE#&ELEMENT_ID=#ELEMENT_ID#",
	"long-element" 	=> "?CATALOG=#CODE#&SECTION_ID=#SECTION_ID#&ELEMENT_ID=#ELEMENT_ID#",
);


$arUrlTemplatesSEF = array(
	"index" 		=> "#CODE#/",
	"list" 			=> "#CODE#/section/#SECTION_ID#/",
    "short-element"	=> "#CODE#/view/#ELEMENT_ID#/",
	"long-element" 	=> "#CODE#/section/#SECTION_ID#/view/#ELEMENT_ID#/",
);

$arVariables = array();


/*
 * ????????? ???????.
 */
$url = $APPLICATION->GetCurPage(true);
if ($arParams['SEF_MODE'] != 'N') {
    $arUrlTemplates = $arUrlTemplatesSEF;
}

$arResult['PAGE'] = $page = CComponentEngine::ParseComponentPath($arParams['SEF_FOLDER'], $arUrlTemplates, $arVariables, $url);

$arResult['VARIABLES'] = $arVariables;



// ??????????? ??????? ??????????.
$this->IncludeComponentTemplate();
