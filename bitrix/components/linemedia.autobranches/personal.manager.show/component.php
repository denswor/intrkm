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


/*
 * Установка параметров.
 */
$arParams['USER_ID'] = (int) (intval($arParams['USER_ID']) > 0) ? ($arParams['USER_ID']) : (CUser::GetID());
$arParams['MANAGER_ALL'] = ($arParams['MANAGER_ALL'] != 'N');
$arParams['SHOW_FIELDS'] = (array) $arParams['SHOW_FIELDS'];
if (empty($arParams['SHOW_FIELDS'])) {
    $arParams['SHOW_FIELDS'] = array('NAME', 'LAST_NAME', 'EMAIL');
}
$arParams['USE_DETAIL_PAGE'] = ($arParams['USE_DETAIL_PAGE'] == 'Y');
$arParams['SEF_URL_TEMPLATES']['DETAIL_URL'] = (string) $arParams['SEF_URL_TEMPLATES']['DETAIL_URL'];

if ($arParams['USER_ID'] <= 0) {
    ShowError(GetMessage("LM_AUTO_BRANCHES_MODULE_NO_USER"));
    return;
}

$arResult['MANAGERS'] = array();

$arResult['USER'] = CUser::getByID($arParams['USER_ID'])->Fetch();

// Пользователь.
$user = new LinemediaAutoBranchesUser($arParams['USER_ID']);

// Список стран.
$arCountries = GetCountryArray();

$db = CUser::GetList(($b="ID"), ($o="ASC"), array('ID' => $user->getManagerID()), array('FIELDS' => $arParams['SHOW_FIELDS']));
if ($arParams['MANAGER_ALL']) {
    while ($arUser = $db->Fetch()) {
        if ($arParams['USE_DETAIL_PAGE']) {
            $arUser['URL'] = str_replace('#MANAGER_ID#', $arUser['ID'], $arParams['SEF_URL_TEMPLATES']['DETAIL_URL']);
        }
        if (!empty($arUser['WORK_COUNTRY'])) {
            $arUser['WORK_COUNTRY'] = $arCountries['reference'][array_search($arUser['WORK_COUNTRY'], $arCountries['reference_id'])];
        }
        
        $arResult['MANAGERS'][$arUser['ID']] = $arUser;
    }
} else {
    $arUser = $db->Fetch();
    $arResult['MANAGERS'][$arUser['ID']] = $arUser;
    if ($arParams['USE_DETAIL_PAGE']) {
        $arUser['URL'] = str_replace('#MANAGER_ID#', $arUser['ID'], $arParams['SEF_URL_TEMPLATES']['DETAIL_URL']);
    }
    if (!empty($arUser['WORK_COUNTRY'])) {
        $arUser['WORK_COUNTRY'] = $arCountries['reference'][array_search($arUser['WORK_COUNTRY'], $arCountries['reference_id'])];
    }
    
    $arResult['MANAGERS'][$arUser['ID']] = $arUser;
}

$this->IncludeComponentTemplate();



