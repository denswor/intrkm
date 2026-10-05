<?php
if (!defined("B_PROLOG_INCLUDED") || B_PROLOG_INCLUDED!==true) die();

if (!CModule::IncludeModule("iblock")) {
    ShowError(GetMessage("IBLOCK_MODULE_NOT_INSTALL"));
    return;
}

if (!CModule::IncludeModule("sale")) {
    ShowError(GetMessage("SALE_MODULE_NOT_INSTALL"));
    return;
}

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
$arParams['USER_ID'] = (int) ($arParams['USER_ID']) ? ($arParams['USER_ID']) : (CUser::GetID());

$arParams['IBLOCK_ID'] = (int) COption::GetOptionInt('linemedia.autobranches', 'LM_AUTO_IBLOCK_BRANCHES');

$arParams['BRANCH_ID'] = (int) $_REQUEST['BRANCH_ID'];

if ($arParams['USER_ID'] <= 0) {
    ShowError(GetMessage("LM_AUTO_BRANCHES_MODULE_NO_USER"));
    return;
}

$arResult = array('ERRORS' => array());

/*
 * Менеджер.
 */
$manager = new LinemediaAutoBranchesManager($arParams['USER_ID']);


/*
 * Получение права доступка к филиалу.
 */
$bAllowAccess = (CUser::IsAdmin() || $manager->canAccessBranch($arParams['BRANCH_ID']));

if (!$bAllowAccess) {
    ShowError(GetMessage("LM_AUTO_BRANCHES_ACCESS_DENIED"));
    return;
}


/*
 * Список филиалов.
 */
$arResult['BRANCHES'] = LinemediaAutoBranchesDealer::GetList(array('PROPERTY_managers' => $arParams['USER_ID']));


/*
 * Список поставщиков.
 */
$arResult['SUPPLIERS'] = LinemediaAutoSupplier::GetList();
$arResult['SUPPLIERS']['all'] = array('NAME' => GetMessage('LM_AUTO_BRANCHES_SUPPLIERS_ALL'));


/*
 * Тип наценки.
 */
$db = CIBlockPropertyEnum::GetList(array('DEF' => 'ASC'), array('CODE' => 'margin_type', 'IBLOCK_ID' => $arParams['IBLOCK_ID']));
$arResult['MARGIN_TYPES'] = array();
while ($prop = $db->Fetch()) {
    $arResult['MARGIN_TYPES'][$prop['ID']] = $prop['VALUE'];
} 


/*
 * Сохранение данных.
 */
if (!empty($_POST) && $arParams['BRANCH_ID'] > 0 && $_POST['action'] == 'change') {
    $fields = array();
    
    // Город.
    
    if (!in_array('city', $arParams['HIDE_FIELDS']) && !empty($_REQUEST['city'])) {
        $fields['city'] = (array) $_REQUEST['city'];
    }
    
    // Карта.
    
    // Телефоны.
    if (!in_array('phones', $arParams['HIDE_FIELDS']) && !empty($_REQUEST['phones'])) {
        $fields['phones'] = (array) $_REQUEST['phones'];
    }
    
    // E-mail.
    if (!in_array('email', $arParams['HIDE_FIELDS']) && !empty($_REQUEST['email'])) {
        $fields['email'] = (string) $_REQUEST['email'];
    }
    
    // Домены.
    if (!in_array('domains', $arParams['HIDE_FIELDS']) && !empty($_REQUEST['domains'])) {
        $fields['domains'] = (array) $_REQUEST['domains'];
    }
    
    // Описание.
    if (!in_array('description', $arParams['HIDE_FIELDS']) && !empty($_REQUEST['description'])) {
        $fields['description'] = (string) $_REQUEST['description'];
    }
    
    // Логотип.
    if (!in_array('logo', $arParams['HIDE_FIELDS']) && !empty($_FILES['logo'])) {
        $fields['logo'] = array((array) $_FILES['logo']);
    }
    
    // Удаление логотипа.
    if (isset($_REQUEST['logo-del']) && $_REQUEST['logo-del'] == 'Y') {
        $fields['logo'] = array('MODULE_ID' => 'linemedia.autobranches', 'del' => 'Y');
    }
    
    // Наценка.
    if (!in_array('margin', $arParams['HIDE_FIELDS']) && !empty($_REQUEST['margin'])) {
        $fields['margin'] = array();
        foreach ((array) $_REQUEST['margin']['VALUE'] as $i => $value) {
            if (intval($value) < 1) {
                continue;
            }
            $fields['margin'] []= array('VALUE' => $value, 'DESCRIPTION' => $_REQUEST['margin']['DESCRIPTION'][$i]);
        }
    }
    
    // Тип наценки.
    if (!in_array('margin_type', $arParams['HIDE_FIELDS']) && !empty($_REQUEST['margin_type'])) {
        $fields['margin_type'] = array('n0' => array('VALUE' => (int) $_REQUEST['margin_type']));
    }
    
    // Срок поставки (часов).
    if (!in_array('delivery_time', $arParams['HIDE_FIELDS']) && !empty($_REQUEST['delivery_time']['VALUE'])) {
        $fields['delivery_time'] = array();
        foreach ((array) $_REQUEST['delivery_time']['VALUE'] as $i => $value) {
            if (intval($value) < 1) {
                continue;
            }
            $fields['delivery_time'] []= array('VALUE' => $value, 'DESCRIPTION' => $_REQUEST['delivery_time']['DESCRIPTION'][$i]);
        }
    }
    
    // Адрес.
    if (!in_array('address', $arParams['HIDE_FIELDS']) && !empty($_REQUEST['address'])) {
        $fields['address'] = (string) $_REQUEST['address'];
    }
    
    
    if (!empty($fields)) {
        CIBlockElement::SetPropertyValuesEx($arParams['BRANCH_ID'], $arParams['IBLOCK_ID'], $fields);
    }
}


/*
 * Филиал.
 */
if ($arParams['BRANCH_ID'] > 0) {
    $dealer = new LinemediaAutoBranchesDealer($arParams['BRANCH_ID']);
    $arResult['BRANCH'] = $dealer->getData();
}

$this->IncludeComponentTemplate();




