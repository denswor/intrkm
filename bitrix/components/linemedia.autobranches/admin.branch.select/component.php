<?
if (!defined("B_PROLOG_INCLUDED") || B_PROLOG_INCLUDED!==true) die();

if (!CModule::IncludeModule("iblock")) {
    ShowError(GetMessage('IBLOCK_MODULE_NOT_INSTALLED'));
    return;
}

if (!CModule::IncludeModule("sale")) {
    ShowError(GetMessage('SALE_MODULE_NOT_INSTALLED'));
    return;
}

if (!CModule::IncludeModule("linemedia.autobranches")) {
    ShowError(GetMessage('LM_AUTO_BRANCHES_MODULE_NOT_INSTALLED'));
    return;
}

// Пользователь.
$arParams['USER_ID']         = (int) $arParams['USER_ID']; 
$arParams['PERSON_TYPE_ID']  = (int) $arParams['PERSON_TYPE_ID'];

$arResult = array('ITEMS' => array(), 'PROPERTIES' => array());


$arResult['SELECTED_BRANCH_ID'] = COption::GetOptionInt('linemedia.autobranches', 'LM_AUTO_BRANCHES_COMMON_DEFAULT_BRANCH');

if ($arParams['USER_ID'] > 0) {
    $buser = new LinemediaAutoBranchesUser($arParams['USER_ID']);
    $arResult['SELECTED_BRANCH_ID'] = $buser->getBranchID();
}


$iblock_id = COption::GetOptionInt('linemedia.autobranches', 'LM_AUTO_IBLOCK_BRANCHES');


$db = CSaleOrderProps::GetList(array(), array('CODE' => array('BRANCH_ID', 'BRANCH_NAME'), 'PERSON_TYPE_ID' => $arParams['PERSON_TYPE_ID']), false, false, array('ID', 'CODE'));
while ($property = $db->Fetch()) {
    $arResult['PROPERTIES'][$property['CODE']] = $property['ID'];
}

if (!empty($arResult['PROPERTIES'])) {
    $db = CIBlockElement::GetList(array(), array('IBLOCK_ID' => $iblock_id), false, false, array('ID', 'NAME'));
    while ($arElement = $db->Fetch()) {
        $arResult['ITEMS'][$arElement['ID']] = $arElement;
    }
}



$this->IncludeComponentTemplate();

