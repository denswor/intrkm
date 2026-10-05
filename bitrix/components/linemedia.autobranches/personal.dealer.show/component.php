<?php
if (!defined("B_PROLOG_INCLUDED") || B_PROLOG_INCLUDED!==true) die();

if (!CModule::IncludeModule("linemedia.auto")) {
    ShowError(GetMessage("LM_AUTO_MAIN_MODULE_NOT_INSTALL"));
    return;
}

if (!CModule::IncludeModule("linemedia.autobranches")) {
    ShowError(GetMessage("LM_AUTO_BRANCHES_MODULE_NOT_INSTALL"));
    return;
}

global $USER;
/*
 * Установка параметров.
 */

if ((!isset($arParams['DEALER_ID']) || $arParams['DEALER_ID'] == 'none') && $USER->IsAuthorized()) {

	CModule::IncludeModule('linemedia.autobranches');

	$branch_user = new LinemediaAutoBranchesUser(CUser::GetID());
	$branch_id = $branch_user->getBranchID();

	$arParams['DEALER_ID'] = (int) $branch_id;
}

$arParams['DEALER_ID'] = (int) $arParams['DEALER_ID'];
$arParams['CACHE_TIME'] = (int) (!empty($arParams['CACHE_TIME'])) ? ($arParams['CACHE_TIME']) : (3600);


if (empty($arParams['SHOW_PARAMS'])) {
    $arParams['SHOW_PARAMS'] = array(
        'address',
        'phones',
        'email',
        'description',
        'map',
		'branch'
    );
}




if (!(bool) $arParams['DEALER_ID'] && $USER->IsAuthorized()) {
    $userBranch = new LinemediaAutoBranchesUser($USER->GetID());
    $arParams['DEALER_ID'] = $userBranch->getBranchID();
}

//Название филиала.




// Список флилиалов.
$cache = new CPHPCache();
$ctime = $arParams['CACHE_TIME'];
$ckey  = 'lm-auto-branches-dealer-show-'.$arParams['DEALER_ID'];
if ($cache->InitCache($ctime, $ckey)) {
    $arResult['DEALER'] = $cache->GetVars();
} else {
    $branch = new LinemediaAutoBranchesDealer($arParams['DEALER_ID']);
    $arResult['DEALER']['PROPERTIES'] = $branch->getProperties();
    $arResult['DEALER']['NAME'] = $branch->getField('NAME');
    $cache->StartDataCache();
    $cache->EndDataCache($arResult['DEALER']);
}


$this->IncludeComponentTemplate();



